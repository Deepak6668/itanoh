<?php
include 'include/header.php';

$event = $event ?? null;
if (empty($event)) {
    echo '<script>window.location.href="' . base_url() . '/events";</script>';
    include 'include/footer.php';
    return;
}

$banner = !empty($event->banner_img)
    ? base_url() . '/' . $event->banner_img
    : base_url() . '/assets/images/img1.jpg';
$start = !empty($event->start_date) ? date('d M Y', strtotime($event->start_date)) : '';
$end = !empty($event->end_date) ? date('d M Y', strtotime($event->end_date)) : '';
$day = !empty($event->start_date) ? date('d', strtotime($event->start_date)) : '';
$month = !empty($event->start_date) ? strtoupper(date('M', strtotime($event->start_date))) : '';
$year = !empty($event->start_date) ? date('Y', strtotime($event->start_date)) : '';
$external = '';
$rawUrl = trim((string) ($event->event_url ?? ''));
if ($rawUrl !== '' && stripos($rawUrl, '/admin/') === false && preg_match('#^https?://#i', $rawUrl)) {
    $external = $rawUrl;
}
?>

<div class="d-flex itanoh-event-detail-page">
    <?php include 'include/sidebar.php'; ?>

    <div class="content w-100">
        <div class="container-fluid p-0 itanoh-event-detail-wrap">
            <?php include 'include/verify-reminder.php'; ?>

            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

            <a href="<?php echo base_url(); ?>/events" class="itanoh-event-back">
                <i class="bi bi-arrow-left"></i> Tous les événements
            </a>

            <article class="itanoh-event-detail-card">
                <div class="itanoh-event-detail-hero">
                    <img src="<?php echo $banner; ?>" alt="">
                    <?php if ($day !== '') { ?>
                        <div class="itanoh-event-detail-chip">
                            <strong><?php echo $day; ?></strong>
                            <span><?php echo $month; ?></span>
                            <em><?php echo $year; ?></em>
                        </div>
                    <?php } ?>
                </div>

                <div class="itanoh-event-detail-body">
                    <h1><?php echo htmlspecialchars(ucfirst($event->title), ENT_QUOTES, 'UTF-8'); ?></h1>

                    <div class="itanoh-event-detail-meta">
                        <?php if ($start !== '') { ?>
                            <div>
                                <i class="bi bi-calendar3"></i>
                                <div>
                                    <strong>Date</strong>
                                    <span><?php echo $start; ?><?php echo ($end && $end !== $start) ? ' – ' . $end : ''; ?></span>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if (!empty($event->location)) { ?>
                            <div>
                                <i class="bi bi-geo-alt"></i>
                                <div>
                                    <strong>Lieu</strong>
                                    <span><?php echo htmlspecialchars($event->location, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </div>
                        <?php } ?>
                    </div>

                    <?php if (!empty($event->description)) { ?>
                        <div class="itanoh-event-detail-desc">
                            <h2>À propos</h2>
                            <p><?php echo nl2br(htmlspecialchars($event->description, ENT_QUOTES, 'UTF-8')); ?></p>
                </div>
                    <?php } ?>

                    <?php
                    $videoEmbed = '';
                    $rawVideo = trim((string) ($event->video ?? ''));
                    if ($rawVideo !== '') {
                        if (preg_match('#player\.vimeo\.com/video/(\d+)#', $rawVideo, $m)
                            || preg_match('#vimeo\.com/(?:video/)?(\d+)#', $rawVideo, $m)) {
                            $videoEmbed = 'https://player.vimeo.com/video/' . $m[1] . '?title=0&byline=0&portrait=0&dnt=1';
                        } elseif (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_-]+)#', $rawVideo, $m)) {
                            $videoEmbed = 'https://www.youtube.com/embed/' . $m[1];
                        } elseif (ctype_digit(preg_replace('/\D/', '', $rawVideo)) && strlen(preg_replace('/\D/', '', $rawVideo)) >= 6
                            && !preg_match('/\.(jpg|jpeg|png|gif|webp|mp4|mov|webm)$/i', $rawVideo)) {
                            $videoEmbed = 'https://player.vimeo.com/video/' . preg_replace('/\D/', '', $rawVideo) . '?title=0&byline=0&portrait=0&dnt=1';
                        }
                    }
                    if ($videoEmbed !== '') {
                        ?>
                        <div class="itanoh-event-detail-media">
                            <h2>Médias</h2>
                            <div class="itanoh-event-detail-video">
                                <iframe src="<?php echo htmlspecialchars($videoEmbed, ENT_QUOTES, 'UTF-8'); ?>" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Event media"></iframe>
                    </div>
                        </div>
                    <?php } ?>

                    <div class="itanoh-event-detail-actions">
                        <?php if ($external !== '') { ?>
                            <a href="<?php echo htmlspecialchars($external, ENT_QUOTES, 'UTF-8'); ?>" class="itanoh-event-btn" target="_blank" rel="noopener">Ouvrir le lien</a>
                        <?php } ?>
                        <button type="button" class="itanoh-event-btn is-light" onclick="shareIcon('<?php echo (int) $event->id; ?>')">
                            <i class="bi bi-share"></i> Partager
                        </button>
                    </div>
                </div>
            </article>
      </div>
    </div>

    <?php include 'friend-list.php'; ?>
</div>

<div id="share_event" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header align-items-center">
                <h5 class="modal-title" id="modalBasicLabel">Écrire un message</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                <form method="get" id="form101" action="<?php echo base_url(); ?>/add-post" class="form form1" enctype="multipart/form-data">
                    <input type="hidden" name="event_id" id="event_id" value="<?php echo (int) $event->id; ?>">
                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                    <div id="event-preview"></div>
                    <div class="mb-3">
                        <?php $exp = explode(' ', $detail['name']); ?>
                        <textarea class="form-control" name="post_content" id="post_content101" placeholder="Qu'est-ce qui préoccupe votre esprit, <?php echo ucwords(strtolower($exp[0])); ?>?" style="height: 100px;"></textarea>
                    </div>
            </form>
        </div>
        <div class="modal-footer">
            <div class="text-center mt-3">
                    <a class="btn btn1 mt-2" href="javascript:void(0);" onclick="shareEvent();">Partager</a>
                </div>
        </div>
      </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
