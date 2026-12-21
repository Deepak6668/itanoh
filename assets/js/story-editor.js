(function () {
    var input = document.getElementById("image");
    var editor = document.getElementById("previewStory");
    var chooser = document.getElementById("storyadd");
    if (!input || !editor) { return; }

    var items = [];
    var current = 0;
    var cropper = null;
    var posting = false;

    var fullWrap = document.getElementById("itanohStoryFull");
    var cropWrap = document.getElementById("itanohStoryCrop");
    var fullBg = document.getElementById("itanohStoryFullBg");
    var fullImg = document.getElementById("itanohStoryFullImg");
    var cropImg = document.getElementById("itanohStoryCropImg");
    var thumbs = document.getElementById("itanohStoryThumbs");
    var help = document.getElementById("itanohStoryHelp");
    var tools = document.querySelector(".itanoh-story-tools");
    var postBtn = document.getElementById("create");

    function toast(type, message) {
        if (window.toastr) {
            toastr[type]("", message);
        }
    }

    function destroyCropper() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    }

    function saveCropState() {
        if (!cropper || !items[current] || items[current].mode !== "crop") { return; }
        items[current].cropData = cropper.getData(true);
        items[current].canvasData = cropper.getCanvasData();
        items[current].rotate = cropper.getData().rotate || 0;
    }

    function setModeButtons(mode) {
        document.querySelectorAll(".itanoh-story-mode button").forEach(function (btn) {
            btn.classList.toggle("is-active", btn.getAttribute("data-mode") === mode);
        });
        if (help) {
            help.textContent = mode === "crop"
                ? "Drag and resize the box to crop. Pinch or zoom to choose how much to keep."
                : "The whole photo will be added. Nothing will be cut.";
        }
        if (tools) {
            tools.classList.toggle("is-full", mode !== "crop");
        }
    }

    function renderThumbs() {
        if (!thumbs) { return; }
        thumbs.innerHTML = "";
        if (items.length < 2) { return; }
        items.forEach(function (item, index) {
            var btn = document.createElement("button");
            btn.type = "button";
            btn.className = index === current ? "is-active" : "";
            btn.setAttribute("aria-label", "Photo " + (index + 1));
            var img = document.createElement("img");
            img.src = item.url;
            img.alt = "";
            btn.appendChild(img);
            btn.addEventListener("click", function () {
                saveCropState();
                current = index;
                renderCurrent();
            });
            thumbs.appendChild(btn);
        });
    }

    function applyFullRotation(item) {
        var deg = item.rotate || 0;
        fullImg.style.transform = "rotate(" + deg + "deg)";
        fullBg.style.transform = "scale(1.08) rotate(" + deg + "deg)";
    }

    function startCropper(item) {
        destroyCropper();
        cropImg.src = item.url;
        cropWrap.hidden = false;
        fullWrap.hidden = true;
        cropper = new Cropper(cropImg, {
            aspectRatio: 9 / 16,
            viewMode: 1,
            autoCropArea: 1,
            cropBoxResizable: true,
            cropBoxMovable: true,
            dragMode: "move",
            background: false,
            responsive: true,
            restore: false,
            ready: function () {
                if (item.rotate) {
                    cropper.rotateTo(item.rotate);
                }
                if (item.cropData) {
                    cropper.setData(item.cropData);
                }
            }
        });
    }

    function renderCurrent() {
        var item = items[current];
        if (!item) { return; }
        setModeButtons(item.mode);
        renderThumbs();
        if (item.mode === "crop") {
            startCropper(item);
        } else {
            destroyCropper();
            cropWrap.hidden = true;
            fullWrap.hidden = false;
            fullBg.src = item.url;
            fullImg.src = item.url;
            applyFullRotation(item);
        }
    }

    function loadImage(url) {
        return new Promise(function (resolve, reject) {
            var img = new Image();
            img.onload = function () { resolve(img); };
            img.onerror = reject;
            img.src = url;
        });
    }

    function canvasToBlob(canvas) {
        return new Promise(function (resolve) {
            canvas.toBlob(function (blob) {
                resolve(blob);
            }, "image/jpeg", 0.92);
        });
    }

    function drawRotatedImage(img, rotate) {
        var deg = ((rotate % 360) + 360) % 360;
        var canvas = document.createElement("canvas");
        var swap = deg === 90 || deg === 270;
        canvas.width = swap ? img.height : img.width;
        canvas.height = swap ? img.width : img.height;
        var ctx = canvas.getContext("2d");
        ctx.translate(canvas.width / 2, canvas.height / 2);
        ctx.rotate((deg * Math.PI) / 180);
        ctx.drawImage(img, -img.width / 2, -img.height / 2);
        return canvas;
    }

    function exportFull(item) {
        return loadImage(item.url).then(function (img) {
            var source = drawRotatedImage(img, item.rotate || 0);
            var canvas = document.createElement("canvas");
            var width = 1080;
            var height = 1920;
            canvas.width = width;
            canvas.height = height;
            var ctx = canvas.getContext("2d");
            var cover = Math.max(width / source.width, height / source.height);
            var coverW = source.width * cover;
            var coverH = source.height * cover;
            ctx.filter = "blur(28px)";
            ctx.drawImage(source, (width - coverW) / 2, (height - coverH) / 2, coverW, coverH);
            ctx.filter = "none";
            ctx.fillStyle = "rgba(11, 18, 32, 0.28)";
            ctx.fillRect(0, 0, width, height);
            var fit = Math.min(width / source.width, height / source.height);
            var fitW = source.width * fit;
            var fitH = source.height * fit;
            ctx.drawImage(source, (width - fitW) / 2, (height - fitH) / 2, fitW, fitH);
            return canvasToBlob(canvas);
        });
    }

    function exportCrop(item, index) {
        return new Promise(function (resolve) {
            var finish = function (activeCropper) {
                var canvas = activeCropper.getCroppedCanvas({
                    width: 1080,
                    height: 1920,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: "high"
                });
                canvasToBlob(canvas).then(resolve);
            };

            if (index === current && cropper) {
                saveCropState();
                finish(cropper);
                return;
            }

            var temp = document.createElement("img");
            temp.style.position = "fixed";
            temp.style.left = "-9999px";
            temp.src = item.url;
            document.body.appendChild(temp);
            var tempCropper = new Cropper(temp, {
                aspectRatio: 9 / 16,
                viewMode: 1,
                autoCropArea: 1,
                ready: function () {
                    if (item.rotate) { tempCropper.rotateTo(item.rotate); }
                    if (item.cropData) { tempCropper.setData(item.cropData); }
                    finish(tempCropper);
                    tempCropper.destroy();
                    temp.remove();
                }
            });
        });
    }

    function exportItem(item, index) {
        if (item.mode === "crop") {
            return exportCrop(item, index);
        }
        return exportFull(item);
    }

    input.addEventListener("change", function (e) {
        var files = Array.from(e.target.files || []);
        if (!files.length) { return; }
        if (files.length > 5) {
            toast("warning", "You can only upload a maximum of 5 images.");
            input.value = "";
            return;
        }

        items.forEach(function (item) {
            if (item.url) { URL.revokeObjectURL(item.url); }
        });
        items = files.map(function (file) {
            return {
                file: file,
                url: URL.createObjectURL(file),
                mode: "full",
                rotate: 0,
                cropData: null
            };
        });
        current = 0;
        if (chooser) { chooser.style.display = "none"; }
        editor.style.display = "block";
        renderCurrent();
    });

    document.querySelectorAll(".itanoh-story-mode button").forEach(function (btn) {
        btn.addEventListener("click", function () {
            if (!items[current]) { return; }
            saveCropState();
            items[current].mode = btn.getAttribute("data-mode") === "crop" ? "crop" : "full";
            renderCurrent();
        });
    });

    document.getElementById("itanohStoryZoomIn").addEventListener("click", function () {
        if (cropper) { cropper.zoom(0.1); }
    });
    document.getElementById("itanohStoryZoomOut").addEventListener("click", function () {
        if (cropper) { cropper.zoom(-0.1); }
    });
    document.getElementById("itanohStoryRotateLeft").addEventListener("click", function () {
        if (!items[current]) { return; }
        if (items[current].mode === "crop" && cropper) {
            cropper.rotate(-90);
            items[current].rotate = cropper.getData().rotate || 0;
        } else {
            items[current].rotate = ((items[current].rotate || 0) - 90) % 360;
            applyFullRotation(items[current]);
        }
    });
    document.getElementById("itanohStoryRotateRight").addEventListener("click", function () {
        if (!items[current]) { return; }
        if (items[current].mode === "crop" && cropper) {
            cropper.rotate(90);
            items[current].rotate = cropper.getData().rotate || 0;
        } else {
            items[current].rotate = ((items[current].rotate || 0) + 90) % 360;
            applyFullRotation(items[current]);
        }
    });

    if (postBtn) {
        postBtn.addEventListener("click", function (e) {
            e.preventDefault();
            if (posting || !items.length) { return; }
            posting = true;
            postBtn.classList.add("btn-loading");
            postBtn.textContent = "Posting...";
            saveCropState();

            Promise.all(items.map(exportItem)).then(function (blobs) {
                var formData = new FormData();
                var csrf = document.querySelector(".txt_csrfname");
                if (csrf) {
                    formData.append(csrf.getAttribute("name"), csrf.value);
                }
                blobs.forEach(function (blob, index) {
                    formData.append("images[]", blob, "story_" + index + ".jpg");
                });
                return fetch(window.ITANOH_STORY_SUBMIT, {
                    method: "POST",
                    body: formData,
                    credentials: "same-origin"
                }).then(function (res) { return res.text(); });
            }).then(function (response) {
                var ok = false;
                try {
                    var json = JSON.parse(response);
                    ok = json && json.status === "success";
                } catch (err) {
                    ok = String(response || "").indexOf("success") !== -1;
                }
                if (ok) {
                    toast("success", "Story created successfully!");
                    window.location.href = window.ITANOH_STORY_HOME;
                } else {
                    toast("error", "Something went wrong.");
                }
            }).catch(function () {
                toast("error", "Something went wrong.");
            }).finally(function () {
                posting = false;
                postBtn.classList.remove("btn-loading");
                postBtn.textContent = "Post";
            });
        });
    }
})();
