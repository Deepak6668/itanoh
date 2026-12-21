<?php
include 'include/header.php';

$vimeoRaw = '';
if (!empty($video->Video_ID)) {
    $vimeoRaw = (string) $video->Video_ID;
} elseif (!empty($video->video_id) && strlen(preg_replace('/\D/', '', (string) $video->video_id)) >= 6) {
    $vimeoRaw = (string) $video->video_id;
}
$vimeoParts = array_filter(array_map('trim', explode(',', $vimeoRaw)));
$vimeoId = '';
if (!empty($vimeoParts[0])) {
    $vimeoId = preg_replace('/\D/', '', (string) $vimeoParts[0]);
}
$hasVimeo = strlen($vimeoId) >= 6;
$poster = !empty($video->img) ? base_url() . '/' . $video->img : '';
$mp4 = '';
if (!empty($video->videoUrl) && strpos((string) $video->videoUrl, 'http') === 0) {
    $mp4 = (string) $video->videoUrl;
} elseif (!empty($video->video_file)) {
    $mp4 = base_url() . '/' . ltrim((string) $video->video_file, '/');
}
$hasLocalVideo = $mp4 !== '';
$likeTotal = (isset($like_val) && isset($like_val->like_val)) ? (int) $like_val->like_val : 0;
$logged_id = $detail['user_id'] ?? 0;
$userLiked = !empty($video->val) && (int) $video->val === 1;
if (!$userLiked && !empty($like_data)) {
    foreach ($like_data as $val) {
        if ((int) ($val->user_id ?? 0) === (int) $logged_id) {
            $userLiked = true;
            break;
        }
    }
}
$profileImg = !empty($detail['profile_pic']) ? base_url() . '/' . $detail['profile_pic'] : base_url() . '/assets/images/user.jpg';
?>

<div class="d-flex itanoh-video-detail-page">
    <?php include 'include/sidebar.php'; ?>

        <div class="content w-100 marketplace-section">
        <div class="container-fluid p-0 itanoh-video-detail-wrap">
            <?php include 'include/verify-reminder.php'; ?>

                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <input type="hidden" name="page_video_id" id="page_video_id" value="<?php echo (int) $video->id; ?>">

            <div class="itanoh-video-detail">
                <div class="itanoh-video-player-shell videos-list video-page d-block">
                    <div class="itanoh-video-frame-wrap">
                        <?php if ($hasLocalVideo) { ?>
                            <div class="itanoh-player" id="itanohPlayer">
                                <video
                                    id="itanohPlayerVideo"
                                    class="itanoh-player-video"
                                    playsinline
                                    preload="metadata"
                                    controlslist="nodownload noplaybackrate noremoteplayback"
                                    disablepictureinpicture
                                    disableremoteplayback
                                    oncontextmenu="return false;"
                                    <?php if ($poster) { ?>poster="<?php echo htmlspecialchars($poster, ENT_QUOTES, 'UTF-8'); ?>"<?php } ?>
                                    title="<?php echo htmlspecialchars($video->title ?? 'Vidéo', ENT_QUOTES, 'UTF-8'); ?>">
                                    <source src="<?php echo htmlspecialchars($mp4, ENT_QUOTES, 'UTF-8'); ?>" type="video/mp4">
                                </video>
                                <button type="button" class="itanoh-player-bigplay" id="itanohPlayerBigPlay" aria-label="Lecture">
                                    <i class="bi bi-play-fill"></i>
                                </button>
                                <div class="itanoh-player-controls" id="itanohPlayerControls">
                                    <button type="button" class="itanoh-player-btn" id="itanohPlayerPlay" aria-label="Lecture">
                                        <i class="bi bi-play-fill"></i>
                                    </button>
                                    <span class="itanoh-player-time" id="itanohPlayerCurrent">0:00</span>
                                    <input type="range" class="itanoh-player-seek" id="itanohPlayerSeek" min="0" max="1000" value="0" step="1" aria-label="Progression">
                                    <span class="itanoh-player-time" id="itanohPlayerDuration">0:00</span>
                                    <button type="button" class="itanoh-player-btn" id="itanohPlayerMute" aria-label="Couper le son">
                                        <i class="bi bi-volume-up-fill"></i>
                                    </button>
                                    <input type="range" class="itanoh-player-volume" id="itanohPlayerVolume" min="0" max="1" value="1" step="0.05" aria-label="Volume">
                                    <button type="button" class="itanoh-player-btn" id="itanohPlayerFull" aria-label="Plein écran">
                                        <i class="bi bi-fullscreen"></i>
                                    </button>
                                </div>
                            </div>
                        <?php } elseif ($hasVimeo) { ?>
                            <iframe
                                class="itanoh-video-frame"
                                src="https://player.vimeo.com/video/<?php echo $vimeoId; ?>?title=0&byline=0&portrait=0&dnt=1"
                                allow="autoplay; fullscreen; picture-in-picture; encrypted-media"
                                allowfullscreen
                                title="<?php echo htmlspecialchars($video->title ?? 'Vidéo', ENT_QUOTES, 'UTF-8'); ?>">
                            </iframe>
                        <?php } else { ?>
                            <div class="itanoh-video-frame-fallback"<?php if ($poster) { ?> style="background-image:url('<?php echo htmlspecialchars($poster, ENT_QUOTES, 'UTF-8'); ?>')"<?php } ?>>
                                <p>Lecteur vidéo indisponible</p>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="itanoh-video-detail-body txt">
                        <div class="itanoh-video-detail-top">
                            <h1><?php echo ucwords(strtolower($video->title)); ?></h1>
                            <div class="itanoh-video-detail-stats">
                                <span><i class="bi bi-eye"></i> <?php echo (int) $viewCount; ?> vues</span>
                                <span id="itanohLikeStat" class="<?php echo $userLiked ? 'is-liked' : ''; ?>">
                                    <i class="bi <?php echo $userLiked ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up'; ?>"></i>
                                    <span id="like_count"><?php echo $likeTotal; ?></span> j'aime
                                </span>
                            </div>
                                </div>

                        <?php if (!empty($video->description)) { ?>
                            <p class="itanoh-video-detail-desc"><?php echo nl2br(htmlspecialchars($video->description, ENT_QUOTES, 'UTF-8')); ?></p>
                        <?php } ?>

                        <div class="itanoh-video-detail-actions post-body">
                            <button type="button"
                                class="itanoh-video-act like_clic <?php echo $userLiked ? 'is-liked' : ''; ?>"
                                id="video_like"
                                value="1"
                                data-liked="<?php echo $userLiked ? '1' : '0'; ?>"
                                aria-pressed="<?php echo $userLiked ? 'true' : 'false'; ?>">
                                <i class="bi <?php echo $userLiked ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up'; ?>"></i>
                                <span class="itanoh-like-label"><?php echo $userLiked ? 'Aimé' : 'Comme'; ?></span>
                            </button>
                            <a href="javascript:void(0);" class="itanoh-video-act" onclick="shareVideo('<?php echo (int) $video->id; ?>')">
                                <i class="bi bi-share"></i>
                                <span>Partager</span>
                            </a>
                            <a href="<?php echo base_url(); ?>/videos" class="itanoh-video-act">
                                <i class="bi bi-collection-play"></i>
                                <span>Toutes les vidéos</span>
                            </a>
                        </div>
                                </div>

                    <div class="itanoh-video-comments">
                        <h2>Commentaires</h2>
                        <div id="cmnt" class="itanoh-video-comments-list" aria-live="polite"></div>
                        <div class="itanoh-vcomments-loading" id="itanohVCommentsLoading" aria-live="polite">
                            <span></span>
                            <p>Loading comments...</p>
                        </div>
                        <div class="itanoh-video-comments-empty" id="itanohVCommentsEmpty" style="display:none;">Aucun commentaire</div>

                        <div class="itanoh-video-comment-form post-body">
                            <div class="itanoh-video-comment-avatar">
                                <img src="<?php echo $profileImg; ?>" alt="" class="img-fluid">
                            </div>
                            <div class="itanoh-video-comment-input form form1">
                                <div class="position-relative itanoh-vcomment-field">
                                    <input class="form-control post_comment" name="post_comment" id="post_comment" placeholder="Écrire un commentaire..." autocomplete="off">
                                    <button type="button" class="emoji-button comment-emoji itanoh-vcomment-emoji" id="itanohVCommentEmoji" aria-label="Emoji">&#x1f604;</button>
                                    <button type="button" class="itanoh-vcomment-send" id="itanohVCommentSend" aria-label="Envoyer">
                                        <i class="bi bi-send-fill"></i>
                                    </button>
                                </div>
                                <p class="itanoh-video-comment-hint" id="itanohVCommentHint">Appuyez sur Entrée pour publier.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="share_video" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header align-items-center">
            <h5 class="modal-title" id="modalBasicLabel">Écrire un message</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form method="get" id="form101" action="<?php echo base_url(); ?>/add-post" class="form form1" enctype="multipart/form-data">
                    <input type="hidden" name="video_id" id="video_id">
                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                <div id="video-preview"></div>
                <div class="mb-3">
                        <?php $exp = explode(' ', $detail['name']); ?>
                    <div data-emojiarea data-type="unicode" data-global-picker="false" class="position-relative">
                        <div class="emoji-button d-flex align-items-center fw-500 text-muted create-post-emoji">
                                <i class="far fa-smile me-1 text-main"></i> Emoji's
                            </div>
                            <textarea class="form-control" name="post_content" id="post_content101" placeholder="Qu'est-ce qui préoccupe votre esprit, <?php echo ucwords(strtolower($exp[0])); ?>?" style="height: 100px;"></textarea>
                        </div>
                    </div>
            </form>
        </div>
        <div class="modal-footer">
            <div class="text-center mt-3">
                <a class="btn btn1 mt-2" href="javascript:void(0);" onclick="shareVideos();">Partager</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
(function () {
    var videoId = "<?php echo (int) ($video->id ?? 0); ?>";
    var page = 0;
    var busy = false;
    var done = false;
    var posting = false;
    var liking = false;
    var baseUrl = "<?php echo base_url(); ?>";
    var myName = <?php echo json_encode(ucwords(strtolower((string) ($detail['name'] ?? 'Moi')))); ?>;
    var myImg = <?php echo json_encode($profileImg); ?>;
    var hintTimer = null;

    function csrf() {
        return {
            name: $('.txt_csrfname').attr('name'),
            hash: $('.txt_csrfname').val()
        };
    }

    function stripMeta(html) {
        var meta = /<!--itanoh-vcomments more="(\d)" next="(\d+)"-->/.exec(html || '');
        return {
            more: meta ? meta[1] === '1' : false,
            next: meta ? parseInt(meta[2], 10) || 0 : 0,
            html: (html || '').replace(/<!--itanoh-vcomments[\s\S]*?-->/, '')
        };
    }

    function showLoader(on) {
        $('#itanohVCommentsLoading').toggleClass('is-on', !!on);
    }

    function lastCommentId() {
        var $last = $('#cmnt .itanoh-vcomment').not('.is-pending').last();
        return $last.length ? (parseInt($last.attr('data-comment-id'), 10) || 0) : 0;
    }

    function updateEmpty() {
        var has = $('#cmnt .itanoh-vcomment').length > 0;
        $('#itanohVCommentsEmpty').toggle(!has && done);
        $('#cmnt').toggleClass('has-comments', has);
    }

    function setHint(msg, ok) {
        var $hint = $('#itanohVCommentHint');
        $hint.text(msg).toggleClass('is-ok', !!ok).toggleClass('is-err', ok === false);
        clearTimeout(hintTimer);
        hintTimer = setTimeout(function () {
            $hint.text('Appuyez sur Entrée pour publier.').removeClass('is-ok is-err');
        }, 2200);
    }

    function scrollCommentsBottom() {
        var el = $('#cmnt')[0];
        if (!el) { return; }
        requestAnimationFrame(function () {
            el.scrollTop = el.scrollHeight;
        });
    }

    function setLikeUi(liked, count) {
        var $btn = $('#video_like');
        var $icon = $btn.find('i');
        var $stat = $('#itanohLikeStat');
        liked = !!liked;
        $btn.toggleClass('is-liked', liked)
            .removeClass('text-main')
            .attr('data-liked', liked ? '1' : '0')
            .attr('aria-pressed', liked ? 'true' : 'false');
        $btn.find('.itanoh-like-label').text(liked ? 'Aimé' : 'Comme');
        $icon.removeClass('bi-hand-thumbs-up bi-hand-thumbs-up-fill')
            .addClass(liked ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up');
        $stat.toggleClass('is-liked', liked);
        $stat.find('i').removeClass('bi-hand-thumbs-up bi-hand-thumbs-up-fill')
            .addClass(liked ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up');
        if (typeof count === 'number') {
            $('#like_count').text(count);
        }
        if (liked) {
            $btn.removeClass('itanoh-like-pop');
            void $btn[0].offsetWidth;
            $btn.addClass('itanoh-like-pop');
        }
    }

    function loadComments() {
        if (!videoId || busy || done) { return; }
        busy = true;
        showLoader(true);
        var token = csrf();
        $.ajax({
            url: baseUrl + '/get_videopage_comment',
            type: 'POST',
            data: { video_id: videoId, page: page, [token.name]: token.hash },
            cache: false
        }).done(function (response) {
            var parsed = stripMeta(response);
            if ($.trim(parsed.html) !== '') {
                $('#cmnt').append(parsed.html);
            }
            if (!parsed.more) {
                done = true;
            } else {
                page = parsed.next;
            }
            updateEmpty();
            var el = $('#cmnt')[0];
            if (!done && el && el.scrollHeight <= el.clientHeight + 4) {
                setTimeout(loadComments, 50);
            }
        }).always(function () {
            showLoader(false);
            busy = false;
        });
    }

    function pollNewComments() {
        if (!videoId || posting) { return; }
        var afterId = lastCommentId();
        if (afterId < 1 && !done) { return; }
        var token = csrf();
        $.ajax({
            url: baseUrl + '/get_videopage_comment',
            type: 'POST',
            data: { video_id: videoId, after_id: afterId, mode: 'new', [token.name]: token.hash },
            cache: false
        }).done(function (response) {
            var html = (response || '').replace(/<!--itanoh-vcomments[\s\S]*?-->/, '');
            if ($.trim(html) === '') { return; }
            var $wrap = $('<div>').html(html);
            $wrap.find('.itanoh-vcomment').each(function () {
                var id = $(this).attr('data-comment-id');
                if (id && !$('#vcomment' + id).length) {
                    var $row = $(this.outerHTML).addClass('is-new');
                    $('#cmnt').append($row);
                }
            });
            updateEmpty();
        });
    }

    function postComment() {
        var $input = $('#post_comment');
        var $send = $('#itanohVCommentSend');
        var text = $.trim($input.val() || '');
        if (!text || !videoId || posting) { return; }
        posting = true;
        $input.prop('disabled', true).addClass('is-sending');
        $send.addClass('is-sending').prop('disabled', true);
        setHint('Envoi...', null);

        var tempId = 'tmp' + Date.now();
        var safeText = $('<div>').text(text).html();
        var $pending = $(
            '<div class="post-body comme itanoh-vcomment is-pending is-new" data-comment-id="' + tempId + '" id="vcomment' + tempId + '">' +
            '<div class="d-flex mb-2">' +
            '<div class="img1 me-2"><img src="' + myImg + '" alt="" class="img-fluid user"></div>' +
            '<div class="w-100"><div class="comment-text">' +
            '<h5 class="mb-1 fs-6 fw-500">' + myName + '</h5>' +
            '<p class="text-muted fs-11 mb-1">À l\'instant</p>' +
            '<p class="mb-0">' + safeText + '</p>' +
            '</div></div></div></div>'
        );
        $('#cmnt').append($pending);
        updateEmpty();
        scrollCommentsBottom();
        $input.val('');

        var token = csrf();
        $.ajax({
            url: baseUrl + '/add-videocomment',
            type: 'POST',
            data: { video_id: videoId, post_comment: text, [token.name]: token.hash },
            cache: false
        }).done(function (response) {
            if ($.trim(response || '') !== '') {
                var $row = $(response).addClass('is-new');
                var id = $row.attr('data-comment-id');
                $pending.replaceWith($row);
                if (id && $('#vcomment' + id).length > 1) {
                    $('#vcomment' + id).not(':first').remove();
                }
                setHint('Commentaire publié', true);
            } else {
                $pending.removeClass('is-pending').addClass('is-failed');
                setHint('Erreur, réessayez', false);
                pollNewComments();
            }
            updateEmpty();
            scrollCommentsBottom();
        }).fail(function () {
            $pending.remove();
            $input.val(text);
            setHint('Erreur, réessayez', false);
            updateEmpty();
        }).always(function () {
            posting = false;
            $input.prop('disabled', false).removeClass('is-sending').focus();
            $send.removeClass('is-sending').prop('disabled', false);
        });
    }

    $('#video_like').on('click', function () {
        if (!videoId || liking) { return; }
        var $btn = $(this);
        var wasLiked = $btn.attr('data-liked') === '1';
        var nextLiked = !wasLiked;
        var count = parseInt($('#like_count').text(), 10) || 0;
        var nextCount = Math.max(0, count + (nextLiked ? 1 : -1));

        liking = true;
        setLikeUi(nextLiked, nextCount);

        var token = csrf();
        $.ajax({
            url: baseUrl + '/video_like',
            type: 'post',
            data: { val: 1, video_id: videoId, [token.name]: token.hash },
            cache: false
        }).done(function (response) {
            var ok = $.trim(String(response)) === '1';
            // Server toggles: 1 = now liked, 0 = now unliked
            if (ok !== nextLiked) {
                setLikeUi(ok, Math.max(0, count + (ok ? 1 : -1)));
            } else {
                setLikeUi(ok, nextCount);
            }
        }).fail(function () {
            setLikeUi(wasLiked, count);
        }).always(function () {
            liking = false;
       });
    });

    $(document).on('keydown', '#post_comment', function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            postComment();
        }
    });

    $(document).on('click', '#itanohVCommentSend', function (e) {
        e.preventDefault();
        postComment();
    });

    $('#cmnt').on('scroll', function () {
        if (busy || done) { return; }
        var el = this;
        if (el.scrollTop + el.clientHeight >= el.scrollHeight - 60) {
            loadComments();
        }
    });

    $(document).ready(function () {
        if (videoId) {
            loadComments();
            setInterval(pollNewComments, 4000);
        }

        var emojiBtn = document.getElementById('itanohVCommentEmoji');
        var commentInput = document.getElementById('post_comment');
        if (emojiBtn && commentInput && typeof EmojiButton !== 'undefined') {
            var picker = new EmojiButton({ position: 'top-end', autoHide: false, zIndex: 5000 });
            picker.on('emoji', function (emoji) {
                var start = typeof commentInput.selectionStart === 'number' ? commentInput.selectionStart : commentInput.value.length;
                var end = typeof commentInput.selectionEnd === 'number' ? commentInput.selectionEnd : commentInput.value.length;
                commentInput.value = commentInput.value.slice(0, start) + emoji + commentInput.value.slice(end);
                var pos = start + emoji.length;
                try { commentInput.setSelectionRange(pos, pos); } catch (err) {}
                commentInput.focus();
            });
            emojiBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                picker.togglePicker(emojiBtn);
            });
            $(document).on('mousedown', '#itanohVCommentEmoji, .emoji-picker, body > .wrapper', function (e) {
                e.stopPropagation();
            });
        }
    });
})();
</script>

<?php if (!empty($hasLocalVideo)) { ?>
<script src="<?php echo base_url(); ?>/assets/js/video-player.js?v=20261221j"></script>
<?php } ?>
<?php include 'include/footer.php'; ?>
