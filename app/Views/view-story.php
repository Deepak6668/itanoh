<?php
if (isset($row) && !empty($row) && !empty($row->story)) {
    foreach ($row->story as $story) {
        $isOwner = isset($story->viewer);
        $safeName = htmlspecialchars(ucfirst((string) $row->name), ENT_QUOTES, 'UTF-8');
        $safePic = htmlspecialchars((string) $row->profile_pic, ENT_QUOTES, 'UTF-8');
        $picUrl = ($safePic === '' || $safePic === 'null')
            ? base_url() . '/assets/images/user.jpg'
            : base_url() . '/' . ltrim($safePic, '/');
        $header = '
            <div class="itanoh-story-header">
                <div class="itanoh-story-user">
                    <img src="' . htmlspecialchars($picUrl, ENT_QUOTES, 'UTF-8') . '" alt="" class="itanoh-story-avatar">
                    <p>' . $safeName . '</p>';
        if ($isOwner) {
            $header .= '
                    <div class="dropdown dropdown1 itanoh-story-menu">
                        <button class="btn itanoh-story-menu-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Options">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-start" style="min-width:auto;">
                            <li class="fs-14"><a class="dropdown-item py-1 px-3" href="javascript:void(0);" onclick="deleteStoryById(\'' . (int) $story->id . '\');">Delete</a></li>
                        </ul>
                    </div>';
        }
        $header .= '
                </div>
            </div>';
        $footer = view('story_bottom_bar', ['story' => $story, 'row' => $row]);

        if ($story->type == 'text') {
            ?>
            <div class="swiper-slide">
                <div class="story-box itanoh-story-slide p-4 d-flex flex-column justify-content-center text-center h-100 w-100" style="
                    min-height: 450px;
                    background-color: <?= esc($story->bg_color) ?>;
                    font-family: <?= esc($story->font_style) ?>;
                    color: <?= $story->text_color ?>;">
                    <div class="text-story">
                        <h2 style="margin: 0;"><?= esc($story->content) ?></h2>
                    </div>
                    <div class="txt itanoh-story-overlay">
                        <?= $header ?>
                        <?= $footer ?>
                    </div>
                </div>
            </div>
            <?php
        } elseif ($story->type == 'video') {
            ?>
            <div class="swiper-slide">
                <div class="story-box itanoh-story-slide">
                    <video class="img-fluid w-100 img1" autoplay muted playsinline>
                        <source src="<?= base_url() . '/' . $story->content ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <div class="txt itanoh-story-overlay">
                        <?= $header ?>
                        <?= $footer ?>
                    </div>
                </div>
            </div>
            <?php
        } else {
            ?>
            <div class="swiper-slide">
                <div class="story-box itanoh-story-slide">
                    <img src="<?php echo base_url() . '/' . $story->content; ?>" class="img-fluid w-100 img1" alt="">
                    <div class="txt itanoh-story-overlay">
                        <?= $header ?>
                        <?= $footer ?>
                    </div>
                </div>
            </div>
            <?php
        }
    }
}
?>
