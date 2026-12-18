<?php
$postId = (int) ($post_id ?? 0);
$likeCount = (int) ($like_count ?? 0);
$myReact = trim((string) ($my_react ?? ''));
$liked = ($liked ?? 'no') === 'yes' || $myReact !== '';
$reactTop = is_array($react_top ?? null) ? $react_top : [];
$commentCount = (int) ($comment_count ?? 0);

$reactMeta = [
    'like'  => ['icon' => 'bi-hand-thumbs-up-fill', 'class' => 'itanoh-r-like',  'label' => 'Like',  'emoji' => '👍'],
    'love'  => ['icon' => 'bi-heart-fill',          'class' => 'itanoh-r-love',  'label' => 'Love',  'emoji' => '❤️'],
    'haha'  => ['icon' => 'bi-emoji-laughing-fill', 'class' => 'itanoh-r-haha',  'label' => 'Haha',  'emoji' => '😆'],
    'wow'   => ['icon' => 'bi-emoji-surprise-fill','class' => 'itanoh-r-wow',   'label' => 'Wow',   'emoji' => '😮'],
    'sad'   => ['icon' => 'bi-emoji-frown-fill',   'class' => 'itanoh-r-sad',   'label' => 'Sad',   'emoji' => '😢'],
    'angry' => ['icon' => 'bi-emoji-angry-fill',   'class' => 'itanoh-r-angry', 'label' => 'Angry', 'emoji' => '😡'],
];
if ($myReact === '' && $liked) {
    $myReact = 'like';
}
$btnMeta = $reactMeta[$myReact] ?? ['icon' => 'bi-hand-thumbs-up', 'class' => '', 'label' => 'Like', 'emoji' => '👍'];
$btnIcon = $myReact !== '' ? $btnMeta['icon'] : 'bi-hand-thumbs-up';
$btnClass = $myReact !== '' ? ' text-main itanoh-reacted itanoh-reacted-'.$myReact : '';
?>
<div class="itanoh-post-foot" data-post-id="<?php echo $postId; ?>" data-mine="<?php echo htmlspecialchars($myReact, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="itanoh-post-stats">
        <button type="button" class="itanoh-reacts itanoh-reacts-open<?php echo $likeCount < 1 ? ' is-empty' : ''; ?>" data-post-id="<?php echo $postId; ?>" aria-label="Voir les réactions">
            <span class="itanoh-react-icons" id="react_icons<?php echo $postId; ?>">
                <?php
                if (empty($reactTop) && $likeCount > 0) {
                    $reactTop = ['like'];
                }
                foreach ($reactTop as $rk) {
                    if (!isset($reactMeta[$rk])) {
                        continue;
                    }
                    $m = $reactMeta[$rk];
                    echo '<i class="bi '.$m['icon'].' '.$m['class'].'" data-react="'.htmlspecialchars($rk, ENT_QUOTES, 'UTF-8').'"></i>';
                }
                ?>
            </span>
            <span id="text_black<?php echo $postId; ?>"><?php echo $likeCount; ?></span>
        </button>
        <button type="button" class="itanoh-stat-comments showCommBox" id="showCommBox<?php echo $postId; ?>count">
            <span id="text_comment<?php echo $postId; ?>"><?php echo $commentCount; ?></span> Comments
        </button>
    </div>
    <div class="itanoh-post-actions">
        <div class="itanoh-like-wrap">
            <button class="itanoh-action like_clic<?php echo $btnClass; ?>" id="like_id<?php echo $postId; ?>" value="<?php echo $postId; ?>" type="group" data-react="<?php echo htmlspecialchars($myReact !== '' ? $myReact : 'like', ENT_QUOTES, 'UTF-8'); ?>">
                <i class="bi <?php echo $btnIcon; ?>"></i>
                <span class="itanoh-like-label"><?php echo htmlspecialchars($btnMeta['label'], ENT_QUOTES, 'UTF-8'); ?></span>
            </button>
            <div class="itanoh-react-picker" role="menu" aria-label="Réactions">
                <?php foreach ($reactMeta as $key => $m) { ?>
                    <button type="button" class="itanoh-react-opt<?php echo ($myReact === $key) ? ' is-active' : ''; ?>" data-react="<?php echo $key; ?>" data-post-id="<?php echo $postId; ?>" title="<?php echo htmlspecialchars($m['label'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $m['emoji']; ?></button>
                <?php } ?>
            </div>
        </div>
        <button type="button" class="itanoh-action showCommBox" id="showCommBox<?php echo $postId; ?>">
            <i class="bi bi-chat"></i> Comment
        </button>
        <button type="button" class="itanoh-action">
            <i class="bi bi-send"></i> Share
        </button>
    </div>
    <div id="show_comm_box<?php echo $postId; ?>"></div>
    <div id="show_comm<?php echo $postId; ?>" class="d-none"></div>
</div>
