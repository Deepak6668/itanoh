<?php
if (!empty($ajax)) {
    echo '<!--itanoh-chats more="' . (int) ($more ?? 0) . '" next="' . (int) ($next ?? 0) . '"-->';
}
$rows = $rows ?? [];
$activeCode = $activeCode ?? '';
foreach ($rows as $val1) {
    $uid = (int) ($val1->user_id ?? 0);
    if ($uid < 1) {
        continue;
    }
    $img = empty($val1->profile_pic)
        ? base_url() . '/assets/images/user.jpg'
        : base_url() . '/' . $val1->profile_pic;
    $hash = md5((string) $uid);
    $unread = (int) ($val1->unread_msg ?? 0);
    $isActive = ($activeCode !== '' && $hash === $activeCode);
    $online = isset($val1->login_status) && $val1->login_status === 'Active';
    $last = $val1->lastmsg ?? '';
    if (is_string($last) && strpos($last, '<') === false) {
        $last = htmlspecialchars($last, ENT_QUOTES, 'UTF-8');
    }
    $name = htmlspecialchars(ucwords(strtolower((string) ($val1->name ?? ''))), ENT_QUOTES, 'UTF-8');
    ?>
    <div class="itanoh-chat-row" id="chats<?php echo $uid; ?>" data-name="<?php echo htmlspecialchars(strtolower((string) ($val1->name ?? '')), ENT_QUOTES, 'UTF-8'); ?>">
        <a href="<?php echo base_url(); ?>/chats/<?php echo $hash; ?>" class="itanoh-chat-link">
            <div class="chat-friend d-flex align-items-center <?php echo $hash; ?><?php echo $isActive ? ' active active-chat' : ''; ?><?php echo $unread > 0 ? ' has-unread' : ''; ?>" id="chat_friend<?php echo $uid; ?>">
                <div class="img1">
                    <img src="<?php echo $img; ?>" class="img-fluid user" alt="">
                    <?php if ($online) { ?><i class="fa-solid fa-circle"></i><?php } ?>
                </div>
                <div class="c-right">
                    <p class="itanoh-chat-name fw-500 mb-0">
                        <?php echo $name; ?>
                        <?php if ($unread > 0) { ?>
                            <span class="itanoh-chat-badge"><?php echo $unread; ?></span>
                        <?php } ?>
                    </p>
                    <p class="itanoh-chat-preview"><?php
                        if ($last === '' || $last === 'No messages yet') {
                            echo 'Aucun message';
                        } else {
                            echo $last;
                        }
                    ?></p>
                </div>
            </div>
        </a>
    </div>
    <?php
}
?>
