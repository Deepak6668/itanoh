var BASE_URL = (window.ITANOH_BASE_URL || window.BASE_URL || "").replace(/\/$/, "");
var itanohCropper = null;
var itanohCropTarget = "profile";
var itanohCropModal = null;

function itanohCsrfPair() {
    var $el = $(".txt_csrfname").first();
    return {
        name: $el.attr("name") || "csrf_test_name",
        hash: $el.val() || ""
    };
}

function itanohUploadBusy($btn, on) {
    if (!$btn || !$btn.length) { return; }
    if (on) {
        $btn.addClass("is-uploading").css("pointer-events", "none").attr("aria-busy", "true");
    } else {
        $btn.removeClass("is-uploading").css("pointer-events", "").removeAttr("aria-busy");
    }
}

function itanohToast(type, message) {
    if (!window.toastr) { return; }
    toastr.options.positionClass = "toast-bottom-right";
    toastr[type]("", message);
}

function itanohDestroyCropper() {
    if (itanohCropper) {
        itanohCropper.destroy();
        itanohCropper = null;
    }
}

function itanohCoverFrame() {
    var cover = document.querySelector(".itanoh-profile-cover");
    var rect = cover ? cover.getBoundingClientRect() : { width: 860, height: 220 };
    var width = Math.max(1, Math.round(rect.width));
    var height = Math.max(1, Math.round(rect.height));
    var outputWidth = Math.max(width * 2, 1200);
    var outputHeight = Math.max(1, Math.round(outputWidth * (height / width)));
    return {
        width: width,
        height: height,
        ratio: width / height,
        outputWidth: outputWidth,
        outputHeight: outputHeight
    };
}

function itanohOpenCropper(file, target) {
    if (!file || !window.Cropper) {
        itanohToast("error", "Veuillez sélectionner une image.");
        return;
    }
    itanohCropTarget = target;
    $("#itanohCropTitle").text(target === "cover" ? "Crop cover photo" : "Crop profile photo");
    if (target === "cover") {
        var frame = itanohCoverFrame();
        $("#itanohCropHelp").text("Cover size " + frame.width + " × " + frame.height + " px. Drag the box to choose the area. Resize the corners to set how much of the photo to keep.");
    } else {
        $("#itanohCropHelp").text("Drag the box to choose the area. Resize the corners to set how much of the photo to keep.");
    }
    var reader = new FileReader();
    reader.onload = function (event) {
        var image = document.getElementById("itanohCropImage");
        image.src = event.target.result;
        itanohDestroyCropper();
        itanohCropModal = bootstrap.Modal.getOrCreateInstance(document.getElementById("itanohCropModal"));
        itanohCropModal.show();
    };
    reader.readAsDataURL(file);
}

function itanohUploadCropped(blob) {
    var fd = new FormData();
    var csrf = itanohCsrfPair();
    fd.append(csrf.name, csrf.hash);
    fd.append("file", blob, itanohCropTarget === "cover" ? "cover.jpg" : "profile.jpg");
    var url = itanohCropTarget === "cover" ? "/cover-pic" : "/profile-pic";
    var $btn = itanohCropTarget === "cover" ? $(".itanoh-profile-cover-btn") : $(".itanoh-profile-avatar-btn");
    itanohUploadBusy($btn, true);
    itanohToast("info", itanohCropTarget === "cover" ? "Téléversement de la photo de couverture…" : "Téléversement de la photo de profil…");
    $.ajax({
        url: BASE_URL + url,
        type: "post",
        data: fd,
        contentType: false,
        processData: false,
        success: function (response) {
            var uploaded = String(response || "").trim();
            if (uploaded && uploaded !== "0" && uploaded.indexOf("http") === 0) {
                if (itanohCropTarget === "cover") {
                    $("#cover_img, #cover_img1, #dummy_pro").attr("src", uploaded);
                    $("#cover_img").show();
                    $("#dummy_pro, #cover_img1").hide();
                    itanohToast("success", "Photo de couverture mise à jour.");
                } else {
                    $("#pro_img, #pro_img1, #pro_img2, .itanoh-profile-avatar").attr("src", uploaded);
                    itanohToast("success", "Photo de profil mise à jour.");
                }
                if (itanohCropModal) { itanohCropModal.hide(); }
            } else {
                itanohToast("error", "Échec du téléversement. Réessayez.");
            }
        },
        error: function () {
            itanohToast("error", "Échec du téléversement. Réessayez.");
        },
        complete: function () {
            itanohUploadBusy($btn, false);
            $("#profilePic, #coverPic").val("");
        }
    });
}

$(document).ready(function () {
    if ($("#from").length) { $("#from").datepicker(); }
    if ($("#to").length) { $("#to").datepicker(); }

    $("#itanohCropModal").on("shown.bs.modal", function () {
        var image = document.getElementById("itanohCropImage");
        itanohDestroyCropper();
        var coverFrame = itanohCoverFrame();
        itanohCropper = new Cropper(image, {
            aspectRatio: itanohCropTarget === "cover" ? coverFrame.ratio : 1,
            viewMode: 1,
            autoCropArea: 0.9,
            cropBoxResizable: true,
            cropBoxMovable: true,
            dragMode: "move",
            background: false,
            responsive: true
        });
    });
    $("#itanohCropModal").on("hidden.bs.modal", function () {
        itanohDestroyCropper();
        $("#profilePic, #coverPic").val("");
    });
    $("#itanohCropZoomIn").on("click", function () {
        if (itanohCropper) { itanohCropper.zoom(0.1); }
    });
    $("#itanohCropZoomOut").on("click", function () {
        if (itanohCropper) { itanohCropper.zoom(-0.1); }
    });
    $("#itanohCropRotate").on("click", function () {
        if (itanohCropper) { itanohCropper.rotate(90); }
    });
    $("#itanohCropSave").on("click", function () {
        if (!itanohCropper) { return; }
        var coverFrame = itanohCoverFrame();
        var canvas = itanohCropper.getCroppedCanvas({
            width: itanohCropTarget === "cover" ? coverFrame.outputWidth : 600,
            height: itanohCropTarget === "cover" ? coverFrame.outputHeight : 600,
            imageSmoothingQuality: "high"
        });
        if (!canvas) {
            itanohToast("error", "Impossible de recadrer cette image.");
            return;
        }
        canvas.toBlob(function (blob) {
            if (!blob) {
                itanohToast("error", "Impossible de recadrer cette image.");
                return;
            }
            itanohUploadCropped(blob);
        }, "image/jpeg", 0.9);
    });

    $("#profilePic").on("change", function () {
        var files = this.files;
        if (!files.length) { return; }
        itanohOpenCropper(files[0], "profile");
    });
    $("#coverPic").on("change", function () {
        var files = this.files;
        if (!files.length) { return; }
        itanohOpenCropper(files[0], "cover");
    });

    $("#form1").validate({
        rules: {
            name: "required",
            email: { required: true, email: true },
            phone_number: { required: true, digits: true }
        },
        messages: {
            name: "Ce champ est obligatoire.",
            email: {
                required: "Ce champ est obligatoire.",
                email: "S'il vous plaît, mettez une adresse email valide."
            },
            phone_number: {
                required: "Ce champ est obligatoire.",
                digits: "Merci de n'entrer que des chiffres."
            }
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            if (window.iti && typeof iti.getSelectedCountryData === "function") {
                var dialCode = iti.getSelectedCountryData().dialCode;
                var oldCode = $("#old_code").val() || "";
                var oldNumber = String($("#old_number").val() || "").replace(/\D/g, "");
                var currentNumber = String($("#number").val() || "").replace(/\D/g, "");
                if (oldCode !== "" || currentNumber !== oldNumber) {
                    $("#phone_code").val("+" + dialCode);
                } else {
                    $("#phone_code").val(oldCode);
                }
                if (window.intlTelInputUtils) {
                    var formatted = iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                    $("#number").val(String(formatted || currentNumber).replace(/\D/g, ""));
                }
            }
            var $saveBtn = $("#form1").find('button[type="submit"], input[type="submit"]').first();
            var oldSave = $saveBtn.text();
            $saveBtn.prop("disabled", true).text("Veuillez patienter…");
            itanohToast("info", "Enregistrement du profil…");
            $.ajax({
                url: BASE_URL + "/profile",
                type: "post",
                data: $("#form1").serialize(),
                cache: false,
                success: function () {
                    var modalEl = document.getElementById("myModal");
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) { modal.hide(); }
                    itanohToast("success", "Profil mis à jour.");
                    location.reload();
                },
                error: function () {
                    itanohToast("error", "Échec de la mise à jour. Réessayez.");
                },
                complete: function () {
                    $saveBtn.prop("disabled", false).text(oldSave);
                }
            });
            return false;
        }
    });

    $("#edu-form").validate({
        rules: {
            school: "required",
            class: "required",
            passing_year: { required: true, digits: true }
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            var add_type = $("#education-table").length ? "add_more" : "new";
            $.ajax({
                url: BASE_URL + "/add-education",
                type: "post",
                data: $("#edu-form").serialize() + "&type=" + add_type,
                cache: false,
                success: function (html) {
                    $("#edu-form")[0].reset();
                    if (add_type === "new") {
                        $("#edu-detail").html(html);
                    } else {
                        $("#edu-body").append(html);
                    }
                    togglediv("education");
                    itanohToast("success", "Detail successfully updated.");
                },
                error: function () {
                    itanohToast("error", "Échec de la mise à jour. Réessayez.");
                }
            });
            return false;
        }
    });

    $("#workform").validate({
        rules: {
            company: "required",
            designation: "required",
            from: "required",
            to: "required"
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            var add_type = $("#worktable").length ? "add_more" : "new";
            $.ajax({
                url: BASE_URL + "/add-work",
                type: "post",
                data: $("#workform").serialize() + "&type=" + add_type,
                cache: false,
                success: function (html) {
                    $("#workform")[0].reset();
                    if (add_type === "new") {
                        $("#work-detail").html(html);
                    } else {
                        $("#work-body").append(html);
                    }
                    togglediv("work");
                    itanohToast("success", "Detail successfully updated.");
                },
                error: function () {
                    itanohToast("error", "Échec de la mise à jour. Réessayez.");
                }
            });
            return false;
        }
    });

    $("#hobbyform").validate({
        rules: { hobbies: "required" },
        submitHandler: function (form, event) {
            event.preventDefault();
            $.ajax({
                url: BASE_URL + "/profile",
                type: "POST",
                data: $(form).serialize(),
                cache: false,
                success: function (hobby) {
                    var value = String(hobby || "").trim();
                    $("#hobbies").val("");
                    $("#hobby-detail .itanoh-profile-empty").remove();
                    var html = '<label class="hobby ' + value + '">' + $("<div>").text(value).html() + ' <a href="javascript:void(0);" onclick="remove_hobby(\'' + value.replace(/'/g, "\\'") + '\');"><i class="fa-regular fa-circle-xmark"></i></a></label>';
                    $("#hobby-detail").append(html);
                    togglediv("hobby");
                    itanohToast("success", "Detail successfully updated.");
                },
                error: function () {
                    itanohToast("error", "Échec de la mise à jour. Réessayez.");
                }
            });
            return false;
        }
    });

    $("#bioform").validate({
        rules: { bio: "required" },
        submitHandler: function (form, event) {
            event.preventDefault();
            $.ajax({
                url: BASE_URL + "/profile",
                type: "POST",
                data: $(form).serialize(),
                cache: false,
                success: function (data) {
                    var bio = String(data || "").trim();
                    $("#bio-detail").text(bio !== "" ? bio : "You have not added bio.").toggleClass("is-empty", bio === "");
                    togglediv("bio");
                    itanohToast("success", "Bio mise à jour.");
                },
                error: function () {
                    itanohToast("error", "La bio n'a pas pu être mise à jour.");
                }
            });
            return false;
        }
    });

    $("#country").change(function () {
        var countryId = $(this).val();
        $("#state").html('<option value="">Loading...</option>');
        $("#city").html('<option value="">Select City</option>');
        var csrf = itanohCsrfPair();
        $.ajax({
            url: BASE_URL + "/get-states",
            method: "POST",
            data: { country_id: countryId, [csrf.name]: csrf.hash },
            dataType: "json",
            success: function (response) {
                var options = '<option value="">Select State</option>';
                $.each(response, function (i, state) {
                    options += '<option value="' + state.id + '">' + state.name + "</option>";
                });
                $("#state").html(options);
            }
        });
    });

    $("#state").change(function () {
        var stateId = $(this).val();
        $("#city").html('<option value="">Loading...</option>');
        var csrf = itanohCsrfPair();
        $.ajax({
            url: BASE_URL + "/get-cities",
            method: "POST",
            data: { state_id: stateId, [csrf.name]: csrf.hash },
            dataType: "json",
            success: function (response) {
                var options = '<option value="">Select City</option>';
                $.each(response, function (i, city) {
                    options += '<option value="' + city.id + '">' + city.name + "</option>";
                });
                $("#city").html(options);
            }
        });
    });
});

$("#myModal").on("shown.bs.modal", function () {
    $(".select2-field").select2({
        dropdownParent: $("#myModal")
    });
});

function delete_work(id) {
    $.ajax({
        url: BASE_URL + "/remove-work",
        type: "get",
        data: { id: id },
        success: function () {
            $(".work-" + id).hide();
            itanohToast("success", "Detail successfully removed.");
        }
    });
}

function delete_education(id) {
    $.ajax({
        url: BASE_URL + "/remove-education",
        type: "get",
        data: { id: id },
        success: function () {
            $(".education-" + id).hide();
            itanohToast("success", "Detail successfully removed.");
        }
    });
}

function togglediv(id) {
    var div = document.getElementById(id + "Div");
    if (!div) { return; }
    var opening = div.style.display === "none" || div.style.display === "";
    div.style.display = opening ? "block" : "none";
    if (id === "bio") {
        var detail = document.getElementById("bio-detail");
        if (detail) { detail.style.display = opening ? "none" : "block"; }
    }
}

function remove_hobby(hobby) {
    $.ajax({
        url: BASE_URL + "/remove-hobby",
        type: "get",
        data: { hobby: hobby },
        success: function () {
            $("." + hobby).hide();
            itanohToast("success", "Hobby successfully removed.");
        }
    });
}

function pic() {
    $("#profilePic").click();
}

function cverpic() {
    $("#coverPic").click();
}

var input = document.querySelector("#number");
var iti = null;
if (input && window.intlTelInput) {
    iti = window.intlTelInput(input, {
        separateDialCode: true,
        initialCountry: "ca",
        preferredCountries: ["us", "co", "in", "de", "zw"],
        formatOnDisplay: false,
        nationalMode: false,
        autoPlaceholder: "off"
    });
    window.iti = iti;
    var old_number = $("#old_number").val();
    var old_code = $("#old_code").val();
    var existingPhoneNumber = (old_code || "") + (old_number || "");
    if (existingPhoneNumber) {
        iti.setNumber(existingPhoneNumber);
    }
}
