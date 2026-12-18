<?php include 'include/header.php'; ?>

<div class="d-flex itanoh-videos-page">
    <?php include 'include/sidebar.php'; ?>

    <div class="content w-100 marketplace-section">
        <div class="container-fluid p-0 itanoh-videos-wrap">
            <?php include 'include/verify-reminder.php'; ?>

            <div class="itanoh-videos-head">
                <h1>Vidéos</h1>
                <p>Découvrez et partagez des vidéos</p>
            </div>

            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

            <div class="row g-3 itanoh-videos-grid">
                <?php
                if (empty($like_data)) {
                    ?>
                    <div class="col-12">
                        <div class="itanoh-videos-empty">Aucune vidéo pour le moment</div>
                    </div>
                    <?php
                } else {
                    foreach ($like_data as $val) {
                        $liked = [];
                        $logged_id = $detail['user_id'];
                        if ($val->video_id == $val->v_id && (int) $val->like_val === 1 && $val->user_id == $logged_id) {
                            $liked[] = $val->v_id;
                        }
                        $desc = (string) ($val->description ?? '');
                        $descShort = strlen($desc) > 50 ? substr($desc, 0, 45) . '...' : $desc;
                        $thumb = !empty($val->img) ? base_url() . '/' . $val->img : base_url() . '/assets/images/user.jpg';
                        $likeCount = (isset($val->count_sum) && $val->count_sum !== '' && $val->count_sum !== null) ? (int) $val->count_sum : 0;
                        ?>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-12">
                            <article class="itanoh-video-card-list videos-list">
                                <a class="itanoh-video-thumb img" href="<?php echo base_url() . '/video/' . $val->v_id; ?>" data-id="<?php echo htmlspecialchars((string) $val->Video_ID, ENT_QUOTES, 'UTF-8'); ?>">
                                    <img src="<?php echo $thumb; ?>" class="img-fluid w-100 img1" alt="">
                                    <span class="itanoh-video-play"><i class="bi bi-play-fill"></i></span>
                                    <video muted loop playsinline preload="none">
                                        <source src="<?php echo base_url() . '/' . $val->video_file; ?>" type="video/mp4">
                                    </video>
                                </a>
                                <div class="txt">
                                    <h5><a href="<?php echo base_url() . '/video/' . $val->v_id; ?>"><?php echo ucfirst($val->title); ?></a></h5>
                                    <?php if ($descShort !== '') { ?>
                                        <p><?php echo $descShort; ?></p>
                                    <?php } ?>
                                    <div class="itanoh-video-card-actions post-body">
                                        <?php $isLiked = in_array($val->v_id, $liked); ?>
                                        <button type="button"
                                            class="itanoh-video-act like_clic <?php echo $isLiked ? 'is-liked' : ''; ?>"
                                            id="video_like<?php echo $val->v_id; ?>"
                                            value="1"
                                            data-liked="<?php echo $isLiked ? '1' : '0'; ?>"
                                            aria-pressed="<?php echo $isLiked ? 'true' : 'false'; ?>">
                                            <i class="bi <?php echo $isLiked ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up'; ?>"></i>
                                            <span class="itanoh-like-label"><?php echo $isLiked ? 'Aimé' : 'Comme'; ?></span>
                                            <span>(<span id="like_count<?php echo $val->v_id; ?>"><?php echo $likeCount; ?></span>)</span>
                                        </button>
                                        <a href="javascript:void(0);" class="itanoh-video-act" onclick="shareVideo('<?php echo $val->v_id; ?>')">
                                            <i class="bi bi-share"></i>
                                            <span>Partager</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <?php
                    }
                }
                ?>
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
                        <textarea class="form-control" name="post_content" id="post_content101" placeholder="Qu'est-ce qui préoccupe votre esprit, <?php echo ucwords(strtolower($exp[0])); ?>?" style="height: 100px;"></textarea>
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
$(document).ready(function () {
    $(".itanoh-video-thumb").hover(
        function () {
            var videoId = $(this).data("id");
            var videoTag = $(this).find("video");
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            if (!videoTag.length) { return; }
            $.ajax({
                url: "<?php echo base_url(); ?>/get-vimeo-video",
                type: "POST",
                data: { video_id: videoId, [csrfName]: csrfHash },
                success: function (response) {
                    if (response != "") {
                        videoTag.find("source").attr("src", response);
                        videoTag[0].load();
                        videoTag.show();
                        videoTag[0].play();
                    } else {
                        videoTag.show();
                        videoTag[0].play();
                    }
                },
                error: function () {
                    console.log("Error fetching video file.");
                }
            });
        },
        function () {
            var videoTag = $(this).find("video");
            if (!videoTag.length || !videoTag[0]) { return; }
            videoTag[0].pause();
            videoTag.hide();
        }
    );

    $('.like_clic').click(function () {
        var $btn = $(this);
        if ($btn.data('liking')) { return; }
        $btn.data('liking', 1);
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        var like_id = $btn.attr('id');
        var video_id = like_id.replace(/\D/g, "");
        var wasLiked = $btn.attr('data-liked') === '1';
        var count = parseInt($('#like_count' + video_id).text(), 10) || 0;

        function paint(liked, nextCount) {
            $btn.toggleClass('is-liked', liked)
                .removeClass('text-main')
                .attr('data-liked', liked ? '1' : '0')
                .attr('aria-pressed', liked ? 'true' : 'false');
            $btn.find('i').removeClass('bi-hand-thumbs-up bi-hand-thumbs-up-fill')
                .addClass(liked ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up');
            $btn.find('.itanoh-like-label').text(liked ? 'Aimé' : 'Comme');
            $('#like_count' + video_id).text(nextCount);
        }

        paint(!wasLiked, Math.max(0, count + (wasLiked ? -1 : 1)));

        $.ajax({
            url: "<?php echo base_url(); ?>/video_like",
            type: 'post',
            data: { video_id: video_id, [csrfName]: csrfHash },
            cache: false,
            success: function (response) {
                var liked = $.trim(String(response)) === '1';
                paint(liked, Math.max(0, count + (liked ? 1 : -1)));
            },
            error: function () {
                paint(wasLiked, count);
            },
            complete: function () {
                $btn.data('liking', 0);
            }
        });
    });
});
</script>

<?php include 'include/footer.php'; ?>
