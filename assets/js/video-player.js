(function () {
    var player = document.getElementById("itanohPlayer");
    var video = document.getElementById("itanohPlayerVideo");
    if (!player || !video) { return; }

    var bigPlay = document.getElementById("itanohPlayerBigPlay");
    var playBtn = document.getElementById("itanohPlayerPlay");
    var muteBtn = document.getElementById("itanohPlayerMute");
    var fullBtn = document.getElementById("itanohPlayerFull");
    var seek = document.getElementById("itanohPlayerSeek");
    var volume = document.getElementById("itanohPlayerVolume");
    var currentEl = document.getElementById("itanohPlayerCurrent");
    var durationEl = document.getElementById("itanohPlayerDuration");
    var hideTimer = null;
    var seeking = false;

    video.removeAttribute("controls");
    video.controls = false;
    video.setAttribute("controlslist", "nodownload noplaybackrate noremoteplayback");
    video.disablePictureInPicture = true;

    function formatTime(value) {
        var total = Math.max(0, Math.floor(value || 0));
        var minutes = Math.floor(total / 60);
        var seconds = total % 60;
        return minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
    }

    function setPlayUi(playing) {
        player.classList.toggle("is-playing", playing);
        var icon = playing ? "bi-pause-fill" : "bi-play-fill";
        var label = playing ? "Pause" : "Lecture";
        if (playBtn) {
            playBtn.setAttribute("aria-label", label);
            playBtn.innerHTML = '<i class="bi ' + icon + '"></i>';
        }
        if (bigPlay) {
            bigPlay.setAttribute("aria-label", label);
        }
    }

    function setMuteUi() {
        var muted = video.muted || video.volume === 0;
        if (muteBtn) {
            muteBtn.setAttribute("aria-label", muted ? "Activer le son" : "Couper le son");
            muteBtn.innerHTML = '<i class="bi ' + (muted ? "bi-volume-mute-fill" : "bi-volume-up-fill") + '"></i>';
        }
        if (volume) {
            volume.value = muted ? 0 : video.volume;
        }
    }

    function showControls() {
        player.classList.remove("is-controls-hidden");
        clearTimeout(hideTimer);
        if (!video.paused && !video.ended) {
            hideTimer = setTimeout(function () {
                player.classList.add("is-controls-hidden");
            }, 2400);
        }
    }

    function togglePlay() {
        if (video.paused || video.ended) {
            var playPromise = video.play();
            if (playPromise && typeof playPromise.catch === "function") {
                playPromise.catch(function () {});
            }
        } else {
            video.pause();
        }
        showControls();
    }

    function updateSeek() {
        if (!seek || seeking) { return; }
        var duration = video.duration || 0;
        var current = video.currentTime || 0;
        seek.value = duration ? Math.round((current / duration) * 1000) : 0;
        if (currentEl) { currentEl.textContent = formatTime(current); }
        if (durationEl) { durationEl.textContent = formatTime(duration); }
    }

    function isFullscreen() {
        return document.fullscreenElement === player || document.webkitFullscreenElement === player;
    }

    function setFullUi() {
        player.classList.toggle("is-fullscreen", isFullscreen());
        if (fullBtn) {
            fullBtn.setAttribute("aria-label", isFullscreen() ? "Quitter le plein écran" : "Plein écran");
            fullBtn.innerHTML = '<i class="bi ' + (isFullscreen() ? "bi-fullscreen-exit" : "bi-fullscreen") + '"></i>';
        }
    }

    function toggleFullscreen() {
        if (isFullscreen()) {
            if (document.exitFullscreen) { document.exitFullscreen(); }
            else if (document.webkitExitFullscreen) { document.webkitExitFullscreen(); }
        } else if (player.requestFullscreen) {
            player.requestFullscreen();
        } else if (player.webkitRequestFullscreen) {
            player.webkitRequestFullscreen();
        } else if (video.webkitEnterFullscreen) {
            video.webkitEnterFullscreen();
        }
        showControls();
    }

    player.addEventListener("contextmenu", function (e) {
        e.preventDefault();
    });
    video.addEventListener("contextmenu", function (e) {
        e.preventDefault();
    });
    video.addEventListener("dragstart", function (e) {
        e.preventDefault();
    });

    video.addEventListener("play", function () {
        setPlayUi(true);
        showControls();
    });
    video.addEventListener("pause", function () {
        setPlayUi(false);
        showControls();
    });
    video.addEventListener("ended", function () {
        setPlayUi(false);
        showControls();
    });
    video.addEventListener("timeupdate", updateSeek);
    video.addEventListener("loadedmetadata", updateSeek);
    video.addEventListener("durationchange", updateSeek);
    video.addEventListener("volumechange", setMuteUi);
    video.addEventListener("click", togglePlay);

    if (bigPlay) { bigPlay.addEventListener("click", function (e) { e.stopPropagation(); togglePlay(); }); }
    if (playBtn) { playBtn.addEventListener("click", togglePlay); }
    if (muteBtn) {
        muteBtn.addEventListener("click", function () {
            video.muted = !video.muted;
            if (!video.muted && video.volume === 0) { video.volume = 1; }
            setMuteUi();
            showControls();
        });
    }
    if (fullBtn) { fullBtn.addEventListener("click", toggleFullscreen); }
    if (seek) {
        seek.addEventListener("input", function () {
            seeking = true;
            var duration = video.duration || 0;
            var next = duration ? (parseInt(seek.value, 10) / 1000) * duration : 0;
            if (currentEl) { currentEl.textContent = formatTime(next); }
        });
        seek.addEventListener("change", function () {
            var duration = video.duration || 0;
            video.currentTime = duration ? (parseInt(seek.value, 10) / 1000) * duration : 0;
            seeking = false;
            updateSeek();
            showControls();
        });
    }
    if (volume) {
        volume.addEventListener("input", function () {
            video.volume = parseFloat(volume.value);
            video.muted = video.volume === 0;
            setMuteUi();
            showControls();
        });
    }

    player.addEventListener("mousemove", showControls);
    player.addEventListener("touchstart", showControls, { passive: true });
    document.addEventListener("fullscreenchange", setFullUi);
    document.addEventListener("webkitfullscreenchange", setFullUi);

    document.addEventListener("keydown", function (e) {
        if (!player.contains(document.activeElement) && document.activeElement !== document.body) {
            var tag = (document.activeElement && document.activeElement.tagName) || "";
            if (tag === "INPUT" || tag === "TEXTAREA") { return; }
        }
        if (e.key === " " || e.key === "k") {
            if ((document.activeElement && document.activeElement.tagName) === "INPUT") { return; }
            e.preventDefault();
            togglePlay();
        } else if (e.key === "ArrowRight") {
            video.currentTime = Math.min((video.duration || 0), video.currentTime + 5);
            showControls();
        } else if (e.key === "ArrowLeft") {
            video.currentTime = Math.max(0, video.currentTime - 5);
            showControls();
        } else if (e.key === "m") {
            video.muted = !video.muted;
            setMuteUi();
        } else if (e.key === "f") {
            toggleFullscreen();
        }
    });

    setPlayUi(false);
    setMuteUi();
    updateSeek();
    showControls();
})();
