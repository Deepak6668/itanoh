(function () {
    var MAX_SECONDS = 30;
    var MIN_SECONDS = 1;
    var input = document.getElementById("videoInput");
    var editor = document.getElementById("videoStoryEditor");
    var chooser = document.getElementById("storyadd");
    var photoEditor = document.getElementById("previewStory");
    var video = document.getElementById("videoPreview");
    var playBtn = document.getElementById("itanohVideoPlay");
    var postBtn = document.getElementById("itanohVideoPost");
    var trimWrap = document.getElementById("itanohVideoTrim");
    var track = document.getElementById("itanohVideoTrack");
    var film = document.getElementById("itanohVideoFilm");
    var windowEl = document.getElementById("itanohVideoWindow");
    var shadeLeft = document.getElementById("itanohVideoShadeLeft");
    var shadeRight = document.getElementById("itanohVideoShadeRight");
    var playhead = document.getElementById("itanohVideoPlayhead");
    var timeEl = document.getElementById("itanohVideoTime");
    var help = document.getElementById("itanohVideoHelp");
    var ask = document.getElementById("itanohVideoAsk");
    var startLabel = document.getElementById("itanohVideoTrimStart");
    var endLabel = document.getElementById("itanohVideoTrimEnd");
    var lenLabel = document.getElementById("itanohVideoTrimLen");
    if (!input || !editor || !video) { return; }

    var file = null;
    var objectUrl = "";
    var duration = 0;
    var trimStart = 0;
    var trimEnd = 0;
    var posting = false;
    var trimming = false;
    var dragMode = "";
    var filmToken = 0;
    var filmBusy = false;

    function toast(type, message) {
        if (window.toastr) { toastr[type]("", message); }
    }

    function formatTime(value) {
        var total = Math.max(0, Math.floor(value || 0));
        var minutes = Math.floor(total / 60);
        var seconds = total % 60;
        return minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
    }

    function clipLength() {
        return Math.max(0, (trimEnd || 0) - (trimStart || 0));
    }

    function needsTrim() {
        return duration > MAX_SECONDS + 0.05 || clipLength() < duration - 0.05;
    }

    function setPlayUi(playing) {
        var stage = video.closest(".itanoh-story-video-stage");
        if (stage) { stage.classList.toggle("is-playing", playing); }
        if (playBtn) {
            playBtn.setAttribute("aria-label", playing ? "Pause" : "Lecture");
            playBtn.innerHTML = '<i class="bi ' + (playing ? "bi-pause-fill" : "bi-play-fill") + '"></i>';
        }
    }

    function updatePlayhead() {
        if (!playhead || !duration) { return; }
        var pct = Math.min(100, Math.max(0, (video.currentTime / duration) * 100));
        playhead.style.left = pct + "%";
    }

    function updateTrimUi() {
        if (trimWrap) { trimWrap.hidden = !(duration > 0); }
        var longVideo = duration > MAX_SECONDS + 0.05;
        if (ask) {
            ask.textContent = longVideo
                ? "This video is longer than 30 seconds."
                : "Your video will be added as a story.";
        }
        if (help) {
            help.textContent = longVideo
                ? "Choose up to 30 seconds. Drag the sides to make the clip smaller or bigger."
                : "Videos up to 30 seconds are added in full. Drag the sides if you want a shorter clip.";
        }
        if (!track || !windowEl || !duration) { return; }
        var leftPct = (trimStart / duration) * 100;
        var widthPct = (clipLength() / duration) * 100;
        windowEl.style.left = leftPct + "%";
        windowEl.style.width = widthPct + "%";
        if (shadeLeft) { shadeLeft.style.width = leftPct + "%"; }
        if (shadeRight) { shadeRight.style.width = Math.max(0, 100 - leftPct - widthPct) + "%"; }
        if (startLabel) { startLabel.textContent = formatTime(trimStart); }
        if (endLabel) { endLabel.textContent = formatTime(trimEnd); }
        if (lenLabel) { lenLabel.textContent = Math.round(clipLength()) + "s clip"; }
        if (timeEl && video.paused) {
            timeEl.textContent = "0:00 / " + formatTime(clipLength());
        }
        updatePlayhead();
    }

    function seekToTrim() {
        if (video.currentTime < trimStart || video.currentTime >= trimEnd - 0.05) {
            video.currentTime = trimStart;
        }
    }

    function pickMime() {
        var types = [
            "video/mp4",
            "video/webm;codecs=vp9,opus",
            "video/webm;codecs=vp8,opus",
            "video/webm"
        ];
        for (var i = 0; i < types.length; i++) {
            if (window.MediaRecorder && MediaRecorder.isTypeSupported(types[i])) {
                return types[i];
            }
        }
        return "";
    }

    function captureThumb(atTime) {
        return new Promise(function (resolve) {
            var waitFilm = function () {
                if (filmBusy) {
                    setTimeout(waitFilm, 80);
                    return;
                }
                captureThumbNow(atTime, resolve);
            };
            waitFilm();
        });
    }

    function captureThumbNow(atTime, resolve) {
            var temp = document.getElementById("videoTemp");
            var canvas = document.getElementById("videoCanvas");
            if (!temp || !canvas) {
                resolve(null);
                return;
            }
            temp.muted = true;
            temp.playsInline = true;
            temp.src = objectUrl;
            temp.onloadeddata = function () {
                temp.currentTime = Math.min(Math.max(atTime, 0.1), Math.max(duration - 0.1, 0.1));
            };
            temp.onseeked = function () {
                canvas.width = temp.videoWidth || 720;
                canvas.height = temp.videoHeight || 1280;
                canvas.getContext("2d").drawImage(temp, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(function (blob) { resolve(blob); }, "image/jpeg", 0.9);
            };
    }

    function buildFilmstrip() {
        if (!film || !duration) { return; }
        var token = ++filmToken;
        filmBusy = true;
        film.innerHTML = "";
        var count = duration > 45 ? 16 : (duration > 20 ? 12 : 8);
        var temp = document.getElementById("videoTemp");
        var canvas = document.getElementById("videoCanvas");
        if (!temp || !canvas) {
            filmBusy = false;
            return;
        }
        temp.muted = true;
        temp.playsInline = true;
        temp.src = objectUrl;
        var index = 0;
        var frames = [];

        function drawNext() {
            if (token !== filmToken) { return; }
            if (index >= count) {
                film.innerHTML = "";
                frames.forEach(function (src) {
                    var img = document.createElement("img");
                    img.src = src;
                    img.alt = "";
                    film.appendChild(img);
                });
                filmBusy = false;
                return;
            }
            var at = Math.min(duration - 0.05, Math.max(0.05, ((index + 0.5) / count) * duration));
            temp.currentTime = at;
        }

        temp.onloadeddata = function () {
            if (token !== filmToken) { return; }
            drawNext();
        };
        temp.onseeked = function () {
            if (token !== filmToken) { return; }
            canvas.width = 80;
            canvas.height = 120;
            var ctx = canvas.getContext("2d");
            var vw = temp.videoWidth || 80;
            var vh = temp.videoHeight || 120;
            var scale = Math.max(canvas.width / vw, canvas.height / vh);
            var dw = vw * scale;
            var dh = vh * scale;
            ctx.fillStyle = "#0b1220";
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(temp, (canvas.width - dw) / 2, (canvas.height - dh) / 2, dw, dh);
            frames.push(canvas.toDataURL("image/jpeg", 0.7));
            index += 1;
            drawNext();
        };
    }

    function trimVideo(start, length) {
        return new Promise(function (resolve, reject) {
            if (!video.captureStream && !video.mozCaptureStream) {
                reject(new Error("trim-unsupported"));
                return;
            }
            var mime = pickMime();
            var stream = video.captureStream ? video.captureStream() : video.mozCaptureStream();
            var recorder = mime ? new MediaRecorder(stream, { mimeType: mime }) : new MediaRecorder(stream);
            var chunks = [];
            recorder.ondataavailable = function (e) {
                if (e.data && e.data.size) { chunks.push(e.data); }
            };
            recorder.onerror = function () {
                trimming = false;
                reject(new Error("trim-failed"));
            };
            recorder.onstop = function () {
                trimming = false;
                var type = recorder.mimeType || mime || "video/webm";
                resolve(new Blob(chunks, { type: type }));
            };

            trimming = true;
            video.pause();
            video.muted = false;
            video.currentTime = start;
            var onSeeked = function () {
                video.removeEventListener("seeked", onSeeked);
                recorder.start(200);
                var playPromise = video.play();
                if (playPromise && playPromise.catch) {
                    playPromise.catch(function () {
                        video.muted = true;
                        video.play();
                    });
                }
                var stopAt = start + length;
                var timer = setInterval(function () {
                    if (timeEl) { timeEl.textContent = formatTime(Math.max(0, video.currentTime - start)) + " / " + formatTime(length); }
                    updatePlayhead();
                    if (video.currentTime >= stopAt - 0.12 || video.ended) {
                        clearInterval(timer);
                        video.pause();
                        if (recorder.state !== "inactive") { recorder.stop(); }
                    }
                }, 120);
            };
            video.addEventListener("seeked", onSeeked);
        });
    }

    function showEditor() {
        if (chooser) { chooser.style.display = "none"; }
        if (photoEditor) { photoEditor.style.display = "none"; }
        editor.style.display = "block";
    }

    function readDuration(done) {
        if (isFinite(video.duration) && video.duration > 0) {
            done(video.duration);
            return;
        }
        var onTime = function () {
            video.removeEventListener("timeupdate", onTime);
            var value = video.duration;
            video.currentTime = 0;
            done(value);
        };
        video.addEventListener("timeupdate", onTime);
        try {
            video.currentTime = 1e101;
        } catch (err) {
            done(video.duration);
        }
    }

    input.addEventListener("change", function () {
        file = input.files && input.files[0] ? input.files[0] : null;
        if (!file) { return; }
        if (objectUrl) { URL.revokeObjectURL(objectUrl); }
        objectUrl = URL.createObjectURL(file);
        trimStart = 0;
        trimEnd = 0;
        duration = 0;
        video.src = objectUrl;
        video.controls = false;
        showEditor();
        video.onloadedmetadata = function () {
            readDuration(function (value) {
                duration = value || 0;
                if (!isFinite(duration) || duration <= 0) {
                    toast("error", "Could not read this video.");
                    return;
                }
                trimStart = 0;
                trimEnd = Math.min(duration, MAX_SECONDS);
                updateTrimUi();
                buildFilmstrip();
                video.currentTime = 0;
                if (timeEl) { timeEl.textContent = "0:00 / " + formatTime(clipLength()); }
            });
        };
    });

    function togglePlay() {
        if (video.paused) {
            seekToTrim();
            var playPromise = video.play();
            if (playPromise && playPromise.catch) { playPromise.catch(function () {}); }
        } else {
            video.pause();
        }
    }

    if (playBtn) { playBtn.addEventListener("click", togglePlay); }
    video.addEventListener("click", togglePlay);
    video.addEventListener("play", function () { setPlayUi(true); });
    video.addEventListener("pause", function () { setPlayUi(false); });
    video.addEventListener("timeupdate", function () {
        if (trimming) { return; }
        var shown = Math.max(0, video.currentTime - trimStart);
        if (timeEl) { timeEl.textContent = formatTime(shown) + " / " + formatTime(clipLength()); }
        updatePlayhead();
        if (video.currentTime >= trimEnd - 0.05) {
            video.pause();
            video.currentTime = trimStart;
            updatePlayhead();
        }
    });

    function timeFromClientX(clientX) {
        var rect = track.getBoundingClientRect();
        var ratio = (clientX - rect.left) / rect.width;
        return Math.min(duration, Math.max(0, ratio * duration));
    }

    function applyDrag(clientX) {
        if (!track || !duration) { return; }
        var time = timeFromClientX(clientX);
        if (dragMode === "left") {
            trimStart = Math.min(time, trimEnd - MIN_SECONDS);
            trimStart = Math.max(0, trimStart);
            if (trimEnd - trimStart > MAX_SECONDS) {
                trimStart = trimEnd - MAX_SECONDS;
            }
        } else if (dragMode === "right") {
            trimEnd = Math.max(time, trimStart + MIN_SECONDS);
            trimEnd = Math.min(duration, trimEnd);
            if (trimEnd - trimStart > MAX_SECONDS) {
                trimEnd = trimStart + MAX_SECONDS;
            }
        } else {
            var length = clipLength();
            trimStart = Math.min(Math.max(0, time - length / 2), Math.max(0, duration - length));
            trimEnd = trimStart + length;
        }
        updateTrimUi();
        video.pause();
        video.currentTime = dragMode === "right" ? Math.max(trimStart, trimEnd - 0.05) : trimStart;
        updatePlayhead();
    }

    if (track) {
        track.addEventListener("pointerdown", function (e) {
            var handle = e.target.closest("[data-handle]");
            dragMode = handle ? handle.getAttribute("data-handle") : "move";
            track.setPointerCapture(e.pointerId);
            applyDrag(e.clientX);
        });
        track.addEventListener("pointermove", function (e) {
            if (dragMode) { applyDrag(e.clientX); }
        });
        track.addEventListener("pointerup", function () { dragMode = ""; });
        track.addEventListener("pointercancel", function () { dragMode = ""; });
    }

    if (postBtn) {
        postBtn.addEventListener("click", function () {
            if (posting || !file) { return; }
            posting = true;
            postBtn.classList.add("btn-loading");
            postBtn.textContent = needsTrim() ? "Preparing clip..." : "Posting...";

            var uploadBlob = Promise.resolve(file);
            var fileName = file.name || "story.mp4";
            if (needsTrim()) {
                uploadBlob = trimVideo(trimStart, clipLength()).then(function (blob) {
                    fileName = (blob.type || "").indexOf("mp4") !== -1 ? "story.mp4" : "story.webm";
                    return blob;
                });
            }

            Promise.all([uploadBlob, captureThumb(trimStart + 0.2)]).then(function (result) {
                var blob = result[0];
                var thumb = result[1];
                var formData = new FormData();
                var csrf = document.querySelector(".txt_csrfname");
                if (csrf) { formData.append(csrf.getAttribute("name"), csrf.value); }
                formData.append("user_id", window.ITANOH_STORY_USER || "");
                formData.append("video_story", blob, fileName);
                if (thumb) { formData.append("video_thumb", thumb, "thumb.jpg"); }
                return fetch(window.ITANOH_VIDEO_STORY_SUBMIT, {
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
                    toast("success", "Video story posted!");
                    window.location.href = window.ITANOH_STORY_HOME;
                } else {
                    toast("error", "Failed to upload video story.");
                }
            }).catch(function () {
                toast("error", "Failed to upload video story.");
            }).finally(function () {
                posting = false;
                postBtn.classList.remove("btn-loading");
                postBtn.textContent = "Post";
            });
        });
    }
})();
