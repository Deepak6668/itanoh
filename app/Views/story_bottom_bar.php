<?php
/** @var object $story */
/** @var object $row */
$isOwner = isset($story->viewer);
$viewCount = $isOwner ? count($story->viewer) : null;
$storyId = (int) ($story->id ?? 0);
$ownerId = (int) ($row->user_id ?? $story->user_id ?? 0);
$ownerName = htmlspecialchars(ucfirst((string) ($row->name ?? '')), ENT_QUOTES, 'UTF-8');
?>
<div class="itanoh-story-footer" data-story-id="<?php echo $storyId; ?>" data-owner-id="<?php echo $ownerId; ?>" data-is-owner="<?php echo $isOwner ? '1' : '0'; ?>">
    <?php if ($isOwner) { ?>
        <div class="itanoh-story-footer-top itanoh-story-footer-owner">
            <div class="dropdown dropdown1 itanoh-story-views">
                <button class="btn itanoh-story-views-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Activity">
                    <i class="fas fa-eye"></i>
                    <span><?php echo (int) $viewCount; ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-start scrollbar itanoh-story-views-menu">
                    <li><div class="dropdown-item itanoh-story-views-title">Story activity</div></li>
                    <?php if (!empty($story->viewer)) {
                        foreach ($story->viewer as $viewer) {
                            $vPic = !empty($viewer->profile_pic)
                                ? base_url().'/'.ltrim((string) $viewer->profile_pic, '/')
                                : base_url().'/assets/images/user.jpg';
                            $react = trim((string) ($viewer->reaction_emoji ?? ''));
                            ?>
                            <li>
                                <div class="dropdown-item itanoh-story-viewer-item">
                                    <img src="<?php echo htmlspecialchars($vPic, ENT_QUOTES, 'UTF-8'); ?>" alt="">
                                    <span class="itanoh-story-viewer-name"><?php echo htmlspecialchars(ucfirst((string) $viewer->name), ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php if ($react !== '') { ?>
                                        <span class="itanoh-story-viewer-react" title="Reaction"><?php echo $react; ?></span>
                                    <?php } else { ?>
                                        <span class="itanoh-story-viewer-seen">Seen</span>
                                    <?php } ?>
                                </div>
                            </li>
                        <?php }
                    } else { ?>
                        <li><div class="dropdown-item">No views yet</div></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="itanoh-story-owner-actions">
                <button type="button" class="itanoh-story-comments-btn" title="Comments" aria-label="Comments" data-story-id="<?php echo $storyId; ?>" data-can-post="1">
                    <i class="bi bi-chat"></i>
                </button>
                <button type="button" class="itanoh-story-share-btn" title="Send to friends" aria-label="Send to friends" data-owner-id="<?php echo $ownerId; ?>" data-story-id="<?php echo $storyId; ?>">
                    <i class="bi bi-send"></i>
                </button>
            </div>
        </div>
    <?php } else { ?>
        <div class="itanoh-story-footer-reply">
            <div class="itanoh-story-reply-wrap">
                <input type="text" class="itanoh-story-reply-input" placeholder="Reply to <?php echo $ownerName; ?>..." autocomplete="off" maxlength="500">
                <button type="button" class="itanoh-story-send-btn" title="Send to chat" aria-label="Send to chat">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
            <?php echo view('story_react_bar', [
                'storyId' => $storyId,
                'mine' => $story->my_reaction ?? '',
            ]); ?>
            <button type="button" class="itanoh-story-comments-btn" title="Comments" aria-label="Comments" data-story-id="<?php echo $storyId; ?>" data-can-post="1">
                <i class="bi bi-chat"></i>
            </button>
        </div>
    <?php } ?>
</div>
