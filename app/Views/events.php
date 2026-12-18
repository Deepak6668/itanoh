<?php
include 'include/header.php';

function itanohEventExternalUrl($url)
{
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }
    if (stripos($url, '/admin/') !== false) {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        return '';
    }
    return $url;
}
?>

<div class="d-flex itanoh-events-page">
    <?php include 'include/sidebar.php'; ?>

    <div class="content w-100">
        <div class="container-fluid p-0 itanoh-events-wrap">
            <?php include 'include/verify-reminder.php'; ?>

            <div class="itanoh-events-head">
                <h1>Événements</h1>
                <p>Découvrez les prochains événements de la communauté</p>
            </div>

            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

            <div class="row g-3" id="itanohEventsList">
                <?php if (!empty($result)) { ?>
                    <?php foreach ($result as $event) {
                        $detailUrl = base_url() . '/event/' . (int) $event->id;
                        $banner = !empty($event->banner_img)
                            ? base_url() . '/' . $event->banner_img
                            : base_url() . '/assets/images/img1.jpg';
                        $start = !empty($event->start_date) ? date('d M Y', strtotime($event->start_date)) : '';
                        $end = !empty($event->end_date) ? date('d M Y', strtotime($event->end_date)) : '';
                        $day = !empty($event->start_date) ? date('d', strtotime($event->start_date)) : '';
                        $month = !empty($event->start_date) ? date('M', strtotime($event->start_date)) : '';
                        ?>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                            <article class="itanoh-event-card">
                                <a class="itanoh-event-cover" href="<?php echo $detailUrl; ?>">
                                    <img src="<?php echo $banner; ?>" alt="">
                                    <?php if ($day !== '') { ?>
                                        <span class="itanoh-event-datechip">
                                            <strong><?php echo $day; ?></strong>
                                            <em><?php echo $month; ?></em>
                                        </span>
                                    <?php } ?>
                                </a>
                                <div class="itanoh-event-body">
                                    <h2><a href="<?php echo $detailUrl; ?>"><?php echo htmlspecialchars(ucfirst($event->title), ENT_QUOTES, 'UTF-8'); ?></a></h2>
                                    <p class="itanoh-event-meta">
                                        <span><i class="bi bi-calendar3"></i> <?php echo $start; ?><?php echo ($end && $end !== $start) ? ' – ' . $end : ''; ?></span>
                                        <?php if (!empty($event->location)) { ?>
                                            <span><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event->location, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php } ?>
                                    </p>
                                    <div class="itanoh-event-actions">
                                        <a href="<?php echo $detailUrl; ?>" class="itanoh-event-btn">Voir les détails</a>
                                        <button type="button" class="itanoh-event-share" onclick="shareIcon('<?php echo (int) $event->id; ?>')" aria-label="Partager">
                                            <i class="bi bi-share"></i>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="col-12">
                        <div class="itanoh-events-empty">Événement introuvable.</div>
                    </div>
                <?php } ?>
            </div>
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
                    <input type="hidden" name="event_id" id="event_id">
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
