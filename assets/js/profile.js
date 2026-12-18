   var BASE_URL = (window.ITANOH_BASE_URL || window.BASE_URL || "").replace(/\/$/, "");
    function itanohCsrfPair() {
        var $el = $('.txt_csrfname').first();
        return {
            name: $el.attr('name') || 'csrf_test_name',
            hash: $el.val() || ''
        };
    }
    function itanohUploadBusy($btn, on) {
        if (!$btn || !$btn.length) { return; }
        if (on) {
            $btn.addClass('is-uploading').css('pointer-events', 'none').attr('aria-busy', 'true');
        } else {
            $btn.removeClass('is-uploading').css('pointer-events', '').removeAttr('aria-busy');
        }
    }
    $(document).ready(function () {
        $("#from").datepicker();
        $("#to").datepicker();
        $('#form1').validate({ 
            rules: {
                name:'required',
                email: {
                    required: true,
                    email: true
                },
                phone_number:{
                    required:true,
                    digits:true,
                    // mobileValidation: $("#phone").val(),
                },
                country:"required",
                state:"required",
                city:"required"
            },
            messages:
            {
                name:'Ce champ est obligatoire.',
                email:{
                    required:'Ce champ est obligatoire.',
                    email:"S'il vous plaît, mettez une adresse email valide.",
                },
                phone_number:{
                    required:'Ce champ est obligatoire.',
                    digits:"Merci de n'entrer que des chiffres.",
                },
                country:{
                    required:'Ce champ est obligatoire.', 
                },
                state:{
                    required:'Ce champ est obligatoire.',
                },
                city:{
                    required:'Ce champ est obligatoire.',
                }
            },
            submitHandler: function(form,event) {
                event.preventDefault();
                 /*if (!iti.isValidNumber()) {
                    const errorCode = iti.getValidationError();
                    let errorMessage = "Invalid phone number.";

                    switch (errorCode) {
                        case intlTelInputUtils.validationError.TOO_SHORT:
                            errorMessage = "The phone number is too short.";
                            break;
                        case intlTelInputUtils.validationError.TOO_LONG:
                            errorMessage = "The phone number is too long.";
                            break;
                        case intlTelInputUtils.validationError.INVALID_COUNTRY_CODE:
                            errorMessage = "The country code is invalid.";
                            break;
                        case intlTelInputUtils.validationError.NOT_A_NUMBER:
                            errorMessage = "The input is not a number.";
                            break;
                        case intlTelInputUtils.validationError.IS_POSSIBLE_LOCAL_ONLY:
                            errorMessage = "This number is valid only locally. Try adding country code.";
                            break;
                        default:
                            errorMessage = "Invalid phone number.";
                    }

                    alert(errorMessage);
                    return false;
                }*/


                const dialCode = iti.getSelectedCountryData().dialCode;
                $('#phone_code').val("+" + dialCode);

                const formatted=iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                const cleaned = formatted.replace(/\D/g, '');
                $('#number').val(cleaned);
                var $saveBtn = $('#form1').find('input[type="submit"], button[type="submit"]').first();
                var oldSave = $saveBtn.val() || $saveBtn.text();
                $saveBtn.prop('disabled', true);
                if ($saveBtn.is('input')) { $saveBtn.val('Veuillez patienter…'); }
                else { $saveBtn.text('Veuillez patienter…'); }
                toastr.options.positionClass = 'toast-bottom-right';
                toastr.info('', 'Enregistrement du profil…');
                $.ajax({
                    url: BASE_URL+"/profile",
                    type: "post",
                    data: $('#form1').serialize(),
                    cache: false,
                    success: function(html) {
                        $('#myModal').modal('hide');
                        toastr.success('', 'Profil mis à jour.');
                        location.reload();
                    },
                    error: function() {
                        toastr.error('', 'Échec de la mise à jour. Réessayez.');
                    },
                    complete: function() {
                        $saveBtn.prop('disabled', false);
                        if ($saveBtn.is('input')) { $saveBtn.val(oldSave); }
                        else { $saveBtn.text(oldSave); }
                    }
                });
                return false;
            },
        });
        $('#edu-form').validate({ 
            rules: {
                school:'required',
                class:'required',
                passing_year:{
                    required:true,
                    digits:true,
                },
            },
            submitHandler: function(form,event) {
                event.preventDefault();
                var add_type = 'new';
                if($('#education-table').length)
                {
                    add_type = 'add_more';
                }
                $.ajax({
                    url: BASE_URL+"/add-education", 
                    type: "post",             
                    data: $('#edu-form').serialize()+'&type='+add_type,
                    cache: false,             
                    processData: false,      
                    success: function(html) {
                        // console.log(html);
                        $('#edu-form')[0].reset();
                        if(add_type=='new')
                        {
                            $('#edu-detail').html(html);
                        }
                        else
                        {
                           $('#edu-body').append(html); 
                        }
                        togglediv('education');
                        toastr.options.positionClass='toast-bottom-right';
                        toastr.success("",'Detail successfully updated.');
                    }
                });
                return false;
            },
        });
        $('#workform').validate({ 
            rules: {
                company:'required',
                designation:'required',
                from:'required',
                to:'required',
            },
            submitHandler: function(form,event) {
                event.preventDefault();
                var add_type = 'new';
                if($('#worktable').length)
                {
                    add_type = 'add_more';
                }
                $.ajax({
                    url: BASE_URL+"/add-work", 
                    type: "post",             
                    data: $('#workform').serialize()+'&type='+add_type,
                    cache: false,             
                    processData: false,      
                    success: function(html) {
                        // console.log(html);
                        $('#workform')[0].reset();
                        if(add_type=='new')
                        {
                            $('#work-detail').html(html);
                        }
                        else
                        {
                           $('#work-body').append(html); 
                        }
                        togglediv('work');
                        toastr.options.positionClass='toast-bottom-right';
                        toastr.success("",'Detail successfully updated.');
                    }
                });
                return false;
            },
        });
        
        $('#hobbyform').validate({ 
            rules: {
                hobbies:'required',
            },
            submitHandler: function(form,event) {
                event.preventDefault();
                $.ajax({
                    url: BASE_URL+"/profile", 
                    type: "POST",             
                    data: $(form).serialize(),
                    cache: false,             
                    processData: false,      
                    success: function(hobby) {
                        $('#hobbies').val('');
                        var html = '<label class="hobby '+hobby+'">'+hobby+' <a href="javascript:void(0);" style="color: red;" onclick="remove_hobby('+hobby+');"><i class="fa-regular fa-circle-xmark"></i></a></label>';
                        $('#hobby-detail').append(html);
                        togglediv('hobby');
                        toastr.options.positionClass='toast-bottom-right';
                        toastr.success("",'Detail successfully updated.');
                    }
                });
                return false;
            },
        });
        $('#bioform').validate({
            rules:{
                bio:'required',
            },
            submitHandler: function(form,event) {
                event.preventDefault();
                // var bio = $('#bio').val();
                $.ajax({
                    url: BASE_URL+"/profile", 
                    type: "POST",             
                    data: $(form).serialize(),
                    cache: false,             
                    processData: false,      
                    success: function(data) {
                        // console.log(data);
                        $('#bio-detail').text(data);
                        togglediv('bio');
                        toastr.options.positionClass='toast-bottom-right';
                        toastr.success("",'Detail successfully updated.');
                    }
                });
                return false;
            },
        });
        $("#profilePic").change(function() {
            var files = $('#profilePic')[0].files;
            if (!files.length) {
                toastr.options.positionClass = 'toast-bottom-right';
                toastr.error('', 'Veuillez sélectionner une image.');
                return;
            }
            var fd = new FormData();
            var csrf = itanohCsrfPair();
            fd.append(csrf.name, csrf.hash);
            fd.append('file', files[0]);
            var $cam = $('#profilePic').closest('form').find('a.edit');
            itanohUploadBusy($cam, true);
            toastr.options.positionClass = 'toast-bottom-right';
            toastr.info('', 'Téléversement de la photo de profil…');
            $.ajax({
                url: BASE_URL + '/profile-pic',
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function(response) {
                    var url = String(response || '').trim();
                    if (url && url !== '0' && url.indexOf('http') === 0) {
                        $("#pro_img, #pro_img1, #pro_img2").attr("src", url);
                        toastr.success('', 'Photo de profil mise à jour.');
                    } else {
                        toastr.error('', 'Échec du téléversement. Réessayez.');
                    }
                },
                error: function() {
                    toastr.error('', 'Échec du téléversement. Réessayez.');
                },
                complete: function() {
                    itanohUploadBusy($cam, false);
                    $('#profilePic').val('');
                }
            });
        });

        $("#cover_img1").hide();
        $("#coverPic").change(function() {
            var files = $('#coverPic')[0].files;
            if (!files.length) {
                toastr.options.positionClass = 'toast-bottom-right';
                toastr.error('', 'Veuillez sélectionner une image.');
                return;
            }
            var fd = new FormData();
            var csrf = itanohCsrfPair();
            fd.append(csrf.name, csrf.hash);
            fd.append('file', files[0]);
            var $cam = $('a.edit').filter(function(){ return $(this).attr('onclick') === 'cverpic();'; }).first();
            if (!$cam.length) { $cam = $('.cover-image a.edit').first(); }
            itanohUploadBusy($cam, true);
            toastr.options.positionClass = 'toast-bottom-right';
            toastr.info('', 'Téléversement de la photo de couverture…');
            $.ajax({
                url: BASE_URL + '/cover-pic',
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function(response) {
                    var url = String(response || '').trim();
                    if (url && url !== '0' && url.indexOf('http') === 0) {
                        $("#dummy_pro").hide();
                        $("#cover_img").hide();
                        $("#cover_img1").show().attr("src", url);
                        if ($("#cover_img").length) {
                            $("#cover_img").attr("src", url).show();
                            $("#cover_img1").hide();
                        }
                        toastr.success('', 'Photo de couverture mise à jour.');
                    } else {
                        toastr.error('', 'Échec du téléversement. Réessayez.');
                    }
                },
                error: function() {
                    toastr.error('', 'Échec du téléversement. Réessayez.');
                },
                complete: function() {
                    itanohUploadBusy($cam, false);
                    $('#coverPic').val('');
                }
            });
        });
        
        // Fetch states when country changes
        $('#country').change(function () {
            let countryId = $(this).val();
            $('#state').html('<option value="">Loading...</option>');
            $('#city').html('<option value="">Select City</option>');
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: BASE_URL+"/get-states",
                method: "POST",
                data: {
                    country_id: countryId,
                    [csrfName]:csrfHash
                },
                dataType: "json",
                success: function (response) {
                    let options = '<option value="">Select State</option>';
                    $.each(response, function (i, state) {
                        options+=`<option value="${state.id}">${state.name}</option>`;
                    });
                    $('#state').html(options);
                }
            });
        });

        // Fetch cities when state changes
        $('#state').change(function () {
            let stateId = $(this).val();
            $('#city').html('<option value="">Loading...</option>');
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url:BASE_URL+"/get-cities",
                method: "POST",
                data: {
                    state_id: stateId,
                    [csrfName]:csrfHash
                },
                dataType: "json",
                success: function (response) {
                    let options = '<option value="">Select City</option>';
                    $.each(response, function (i, city) {
                        options += `<option value="${city.id}">${city.name}</option>`;
                    });
                    $('#city').html(options);
                }
            });
        });
    });
    $('#myModal').on('shown.bs.modal', function () {
        $('.select2-field').select2({
            dropdownParent: $('#myModal')
        });
    });

    function delete_work(id) {
        $.ajax({
          url: BASE_URL+'/remove-work',
          type: 'get',
          data: {id:id},
          success: function(response){
            $('.work-'+id).hide();
            toastr.options.positionClass='toast-bottom-right';
            toastr.success("",'Detail successfully removed.');
          },
       });
    }
    function delete_education(id) {
        $.ajax({
          url: BASE_URL+'/remove-education',
          type: 'get',
          data: {id:id},
          success: function(response){
            $('.education-'+id).hide();
            toastr.options.positionClass='toast-bottom-right';
            toastr.success("",'Detail successfully removed.');
          },
       });
    }
    function togglediv(id) {
        var div = document.getElementById(id+'Div');
        div.style.display = div.style.display == "none" ? "block" : "none";
    }
    function remove_hobby(hobby) {
        $.ajax({
          url: BASE_URL+'/remove-hobby',
          type: 'get',
          data: {hobby:hobby},
          success: function(response){
            $('.'+hobby).hide();
            toastr.options.positionClass='toast-bottom-right';
            toastr.success("",'Hobby successfully removed.');
          },
       });
    }
    function pic() {
        $('#profilePic').click();
    }
    function cverpic() {
        $('#coverPic').click();
    }
   
    
    var input = document.querySelector("#number");
    var iti = window.intlTelInput(input, {
        separateDialCode: true,
        initialCountry: 'ca',
        preferredCountries: ["us", "co", "in", "de", "zw"],
        formatOnDisplay: false,
        nationalMode: false,
        autoPlaceholder: "off",
    });
    var old_number = $('#old_number').val();
    var old_code = $('#old_code').val();
    var numb = old_code+old_number;
    var existingPhoneNumber = numb; // Only use the phone once

    if (existingPhoneNumber) {
        iti.setNumber(existingPhoneNumber); // Set number with country code
    }
    