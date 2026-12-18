<?php
$storyId = (int) ($storyId ?? 0);
$mine = (string) ($mine ?? '');
$heart = '❤️';
$isLoved = ($mine === $heart);
?>
<div class="itanoh-story-reacts" data-story-id="<?php echo $storyId; ?>" data-mine="<?php echo htmlspecialchars($isLoved ? $heart : '', ENT_QUOTES, 'UTF-8'); ?>">
    <button type="button" class="itanoh-story-heart-btn<?php echo $isLoved ? ' is-active' : ''; ?>" data-emoji="<?php echo $heart; ?>" title="Like" aria-label="Like">
        <i class="bi bi-heart<?php echo $isLoved ? '-fill' : ''; ?>"></i>
    </button>
</div>
