<?php
$rows = isset($friend_list) ? $friend_list : [];
if (!empty($ajax)) {
    $moreFlag = !empty($more) ? 1 : 0;
    $nextPage = isset($next) ? (int) $next : 0;
    echo '<!--itanoh-sidebar more="' . $moreFlag . '" next="' . $nextPage . '"-->';
}
if (empty($rows)) {
    return;
}
foreach ($rows as $friend_val) {
    $displayName = ucwords(strtolower($friend_val->name ?? ''));
    $dataName = htmlspecialchars(strtolower($friend_val->name ?? ''), ENT_QUOTES, 'UTF-8');
    $friendStatus = isset($friend_val->status) ? (int) $friend_val->status : 0;
?>
<div class="pages-box d-flex align-items-center itanoh-amies-row"
     data-name="<?php echo $dataName; ?>"
     id="chats<?php echo (int) $friend_val->user_id; ?>">
    <div class="itanoh-amies-avatar">
        <?php if (empty($friend_val->profile_pic)) { ?>
            <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid user" alt="">
        <?php } else { ?>
            <img src="<?php echo base_url() . '/' . $friend_val->profile_pic; ?>" class="img-fluid user" alt="">
        <?php } ?>
        <?php if ($friendStatus === 1) { ?>
            <span class="itanoh-amies-online" aria-hidden="true"></span>
        <?php } ?>
    </div>
    <div class="itanoh-amies-meta">
        <a href="<?php echo base_url(); ?>/chats/<?php echo md5($friend_val->user_id); ?>">
            <h6 class="mb-0 fw-normal"><?php echo $displayName; ?></h6>
            <span class="itanoh-amies-time text-muted fs-12">
            <?php
            if ($friendStatus === 1) {
                echo '<i class="fa-solid fa-circle"></i> En ligne';
            } else {
                $before = 0;
                $SECOND = 1;
                $MINUTE = 60 * $SECOND;
                $HOUR = 60 * $MINUTE;
                $DAY = 24 * $HOUR;
                $MONTH = 30 * $DAY;
                if (!empty($friend_val->last_logi)) {
                    $before = time() - (int) $friend_val->last_logi;
                }
                if ($before <= 0) {
                    echo 'not yet';
                } elseif ($before < 1 * $MINUTE) {
                    echo ($before < 5) ? 'just now' : $before . ' sec';
                } elseif ($before <= 2 * $MINUTE) {
                    echo '1 min';
                } elseif ($before < 45 * $MINUTE) {
                    echo floor($before / 60) . ' min';
                } elseif ($before < 90 * $MINUTE) {
                    echo '1 hour';
                } elseif ($before < 24 * $HOUR) {
                    echo floor($before / 60 / 60) . ' hour ago';
                } elseif ($before < 48 * $HOUR) {
                    echo '1 day';
                } elseif ($before < 30 * $DAY) {
                    echo floor($before / 60 / 60 / 24) . ' day ago';
                } elseif ($before < 12 * $MONTH) {
                    $months = floor($before / 60 / 60 / 24 / 30);
                    echo $months <= 1 ? '1 month' : $months . ' month ago';
                } else {
                    $years = floor($before / 60 / 60 / 24 / 30 / 12);
                    echo $years <= 1 ? '1 year ago' : $years . ' years ago';
                }
            }
            ?>
            </span>
        </a>
    </div>
</div>
<?php
}
?>
