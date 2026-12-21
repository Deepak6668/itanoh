<?php echo '<!--itanoh more="'.(int) ($story_more ?? 0).'" next="'.(int) ($story_next ?? 0).'"-->'; ?>
<?php if (!empty($story_first)) { ?>
<div class="swiper-slide">
    <div class="story-box first">
        <a href="<?php echo base_url();?>/create-story">
            <?php
            if($detail['profile_pic'] == null)
            {
            ?>
            <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid w-100 img2" alt="">
            <?php
            }
            else
            {
                ?>
            <img src="<?php echo base_url() .'/'.$detail['profile_pic']; ?>" class="img-fluid w-100 img2" alt="">
                <?php
            }
            ?>
            <div class="text-center txt2">
                <span class="icon">
                    <i class="bi bi-plus-lg"></i>
                </span>
                <div class="name text-center">
                    <p class="fw-500 mb-0 text-black">Create Story</p>
                </div>
            </div>
        </a>
    </div>
    <span class="itanoh-story-label">Your Story</span>
</div>
<?php } ?>
<?php
if(!empty($story_first) && isset($result->story) && !empty($result->story))
{
?>
<div class="swiper-slide">
    <a href="javascript:void(0)" onclick="storyDetail('<?php echo $result->story[0]->user_id; ?>');">
        <div class="story-box">
            <?php if($result->story[0]->type=='text'){ ?>
                <div class="story-box p-4 d-flex flex-column justify-content-center text-center h-100 w-100" style="
                        min-height: 450px;
                        background-color: <?= esc($result->story[0]->bg_color) ?>;
                        font-family: <?= esc($result->story[0]->font_style) ?>;
                        color: <?= $result->story[0]->color ?>;">
                        <div class="text-story">
                            <h2 style="margin: 0;"><?= esc($result->story[0]->content) ?></h2>
                        </div>
                        <div class="txt" style="position: absolute; bottom: 15px; left: 15px; right: 15px;">
                            <div class="align-items-center d-flex pe-4">
                                <div class="align-items-center d-flex img me-1 w-100">
                                    <div class="me-2">
                                        <?php
                                        if($result->profile_pic == null)
                                        {
                                        ?>
                                        <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid" alt="">
                                        <?php
                                        }
                                        else
                                        {
                                            ?>
                                        <img src="<?php echo base_url() .'/'.$result->profile_pic; ?>" class="img-fluid" alt="">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    <div class="name">
                                        <p class="fs-6 mb-0 text-white"><?php echo ucfirst($result->name); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php }
            elseif($result->story[0]->type=='video')
            { ?>
            <img src="<?php echo base_url().'/'.$result->story[0]->thumbnail; ?>" class="img-fluid w-100 img1" alt="">
            <div class="txt">
                <div class="img">
                    <?php
                    if($detail['profile_pic'] == null)
                    {
                    ?>
                    <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid" alt="">
                    <?php
                    }
                    else
                    {
                        ?>
                    <img src="<?php echo base_url() .'/'.$detail['profile_pic']; ?>" class="img-fluid" alt="">
                        <?php
                    }
                    ?>
                </div>
                <div class="name">
                    <p class="fs-6 mb-0 text-white"><?php echo ucwords(strtolower($detail['name'])); ?></p>
                </div>
            </div>  
            <?php }else{ ?>
            <img src="<?php echo base_url().'/'.$result->story[0]->content; ?>" class="img-fluid w-100 img1" alt="">
            <div class="txt">
                <div class="img">
                    <?php
                    if($detail['profile_pic'] == null)
                    {
                    ?>
                    <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid" alt="">
                    <?php
                    }
                    else
                    {
                        ?>
                    <img src="<?php echo base_url() .'/'.$detail['profile_pic']; ?>" class="img-fluid" alt="">
                        <?php
                    }
                    ?>
                </div>
                <div class="name">
                    <p class="fs-6 mb-0 text-white"><?php echo ucwords(strtolower($detail['name'])); ?></p>
                </div>
            </div>
            <?php } ?>
        </div>
    </a>
    <span class="itanoh-story-label"><?php echo htmlspecialchars(ucwords(strtolower($detail['name'])), ENT_QUOTES, 'UTF-8'); ?></span>
</div>
<?php
}
if(!empty($friend_list))
{
    foreach($friend_list as $fr)
    {
        if(!empty($fr->story)){
        ?>
        <div class="swiper-slide">
            <a href="javascript:void(0)" onclick="storyDetail('<?php echo $fr->story[0]->user_id; ?>');">
                <div class="story-box">
                <?php if($fr->story[0]->type=='text'){ ?>
                    <div class="swiper-slide">
                        <div class="story-box p-4 d-flex flex-column justify-content-center text-center h-100 w-100" style="
                            min-height: 450px;
                            background-color: <?= esc($fr->story[0]->bg_color) ?>;
                            font-family: <?= esc($fr->story[0]->font_style) ?>;
                            color: <?= $fr->story[0]->text_color ?>;">
                            <div class="text-story">
                                <h2 style="margin: 0;"><?= esc($fr->story[0]->content) ?></h2>
                            </div>
                            <div class="txt" style="position: absolute; bottom: 15px; left: 15px; right: 15px;">
                                <div class="align-items-center d-flex pe-4">
                                    <div class="align-items-center d-flex img me-1 w-100">
                                        <div class="img">
                                            <?php
                                            if($fr->profile_pic == null)
                                            {
                                            ?>
                                            <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid" alt="">
                                            <?php
                                            }
                                            else
                                            {
                                                ?>
                                            <img src="<?php echo base_url() .'/'.$fr->profile_pic; ?>" class="img-fluid" alt="">
                                                <?php
                                            }
                                            ?>
                                        </div>
                                        <div class="name">
                                            <p class="fs-6 mb-0 text-white"><?php echo ucfirst($fr->name); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }else{ ?>
                <img src="<?php echo base_url().'/'.$fr->story[0]->content; ?>" class="img-fluid w-100 img1" alt="">
                <div class="txt">
                    <div class="img">
                        <?php
                        if($fr->profile_pic == null)
                        {
                        ?>
                        <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid" alt="">
                        <?php
                        }
                        else
                        {
                            ?>
                        <img src="<?php echo base_url() .'/'.$fr->profile_pic; ?>" class="img-fluid" alt="">
                            <?php
                        }
                        ?>
                    </div>
                    <div class="name">
                        <p class="fs-6 mb-0 text-white"><?php echo ucfirst($fr->name); ?></p>
                    </div>
                </div>
                <?php } ?>
               
            </div>
            </a>
            <span class="itanoh-story-label"><?php echo htmlspecialchars(ucwords(strtolower($fr->name)), ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <?php
        }
    }
}
if (!empty($story_first)) {
$staticStories = [
    ['Eulog Ekissi', 'assets/images/story-eulog.jpg'],
    ['Arvind K.', 'assets/images/story-arvind.jpg'],
    ['Grace M.', 'assets/images/story-grace.jpg'],
    ['Health Tips', 'assets/images/story-health.jpg'],
    ['Family Life', 'assets/images/story-family.jpg'],
];
foreach ($staticStories as $staticStory) {
?>
<!-- <div class="swiper-slide itanoh-static-story">
    <div class="story-box">
        <img src="<?php //ho base_url().'/'.$staticStory[1]; ?>" class="img-fluid w-100 img1" alt="<?php echo $staticStory[0]; ?>">
    </div>
    <span class="itanoh-story-label"><?php//cho $staticStory[0]; ?></span>
</div> -->
<?php }
} ?>