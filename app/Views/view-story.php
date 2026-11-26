<?php
if(isset($row) && !empty($row))
{
    
    if(!empty($row->story)){ 
        foreach ($row->story as $story){
            if($story->type=='text'){
            ?> 
            <div class="swiper-slide">
                <div class="story-box p-4 d-flex flex-column justify-content-center text-center h-100 w-100" style="
                    min-height: 450px;
                    background-color: <?= esc($story->bg_color) ?>;
                    font-family: <?= esc($story->font_style) ?>;
                    color: <?= $story->text_color ?>;">
                    <div class="text-story">
                        <h2 style="margin: 0;"><?= esc($story->content) ?></h2>
                    </div>
                    <div class="txt" style="position: absolute; bottom: 15px; left: 15px; right: 15px;">
                        <div class="align-items-center d-flex pe-4">
                            <div class="align-items-center d-flex img me-1 w-100">
                                <div class="me-2">
                                    <img src="<?php echo base_url().'/'.$row->profile_pic; ?>" class="img-fluid" alt="">
                                </div>
                                <div>
                                    <p class="mb-0 text-white"><?php echo ucfirst($row->name); ?></p>
                                </div>
                            </div>
                            <?php if(isset($story->viewer)){ ?>
                            <div>
                                <div class="dropdown dropdown1">
                                    <button class="btn text-white" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="zohvp9">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton" style="min-width: auto;">
                                        <!-- <li class="fs-14"><a class="dropdown-item py-1 px-3" href="#">Edit</a></li> -->
                                        <li class="fs-14"><a class="dropdown-item py-1 px-3" href="javascript:void(0);" onclick="deleteStoryById('<?php echo $story->id; ?>');">Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <?php if(isset($story->viewer)){ ?>
                        <div class="s-bottom">
                            <div class="dropdown dropdown1">
                                <button class="btn text-white fs-14" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="zohvp9">
                                    <i class="fas fa-eye me-1"></i> Views (<?php echo count($story->viewer); ?>)
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end scrollbar" aria-labelledby="dropdownMenuButton" style="min-width: auto;max-height:250px">
                                    <?php
                                    if(isset($story->viewer) && count($story->viewer)>0)
                                    {
                                        foreach($story->viewer as $viewer)
                                        {
                                            ?>
                                    <li class="">
                                        <a class="dropdown-item py-1 px-2" href="#">
                                            <div class="align-items-center d-flex img me-1 w-100">
                                                <div class="me-2">
                                                    <img src="<?php echo base_url().'/'.$viewer->profile_pic; ?>" class="img-fluid" alt="">
                                                </div>
                                                <div>
                                                    <p class="mb-0"><?php echo ucfirst($viewer->name); ?></p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>        
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        ?>
                                    <li class="">
                                        <a class="dropdown-item py-1 px-2" href="#">
                                            <div class="align-items-center d-flex img me-1 w-100">
                                                <p>No views yet</p>
                                            </div>
                                        </a>
                                    </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php 
            }
            elseif($story->type == 'video')
            {
                ?>
            <div class="swiper-slide">
                <div class="story-box">
                    <video class="img-fluid w-100 img1" autoplay muted playsinline>
                        <source src="<?= base_url().'/'.$story->content ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <div class="txt">
                        <div class="align-items-center d-flex pe-4">
                            <div class="align-items-center d-flex img me-1 w-100">
                                <div class="me-2">
                                    <img src="<?php echo base_url().'/'.$row->profile_pic; ?>" class="img-fluid" alt="">
                                </div>
                                <div>
                                    <p class="mb-0 text-white"><?php echo ucfirst($row->name); ?></p>
                                </div>
                            </div>
                            <?php if(isset($story->viewer)){ ?>
                            <div>
                                <div class="dropdown dropdown1">
                                    <button class="btn text-white" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="zohvp9">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton" style="min-width: auto;">
                                        <!-- <li class="fs-14"><a class="dropdown-item py-1 px-3" href="#">Edit</a></li> -->
                                        <li class="fs-14"><a class="dropdown-item py-1 px-3" href="javascript:void(0);" onclick="deleteStoryById('<?php echo $story->id; ?>');">Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <?php if(isset($story->viewer)){ ?>
                        <div class="s-bottom">
                            <div class="dropdown dropdown1">
                                <button class="btn text-white fs-14" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="zohvp9">
                                    <i class="fas fa-eye me-1"></i> Views (<?php echo count($story->viewer); ?>)
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end scrollbar" aria-labelledby="dropdownMenuButton" style="min-width: auto;max-height:250px">
                                    <?php
                                    if(isset($story->viewer) && count($story->viewer)>0)
                                    {
                                        foreach($story->viewer as $viewer)
                                        {
                                            ?>
                                    <li class="">
                                        <a class="dropdown-item py-1 px-2" href="#">
                                            <div class="align-items-center d-flex img me-1 w-100">
                                                <div class="me-2">
                                                    <img src="<?php echo base_url().'/'.$viewer->profile_pic; ?>" class="img-fluid" alt="">
                                                </div>
                                                <div>
                                                    <p class="mb-0"><?php echo ucfirst($viewer->name); ?></p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>        
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        ?>
                                    <li class="">
                                        <a class="dropdown-item py-1 px-2" href="#">
                                            <div class="align-items-center d-flex img me-1 w-100">
                                                <p>No views yet</p>
                                            </div>
                                        </a>
                                    </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
                <?php
            }
            else{
            ?>
            <div class="swiper-slide">
                <div class="story-box">
                    <img src="<?php echo base_url().'/'.$story->content; ?>" class="img-fluid w-100 img1" alt="">
                    <div class="txt">
                        <div class="align-items-center d-flex pe-4">
                            <div class="align-items-center d-flex img me-1 w-100">
                                <div class="me-2">
                                    <img src="<?php echo base_url().'/'.$row->profile_pic; ?>" class="img-fluid" alt="">
                                </div>
                                <div>
                                    <p class="mb-0 text-white"><?php echo ucfirst($row->name); ?></p>
                                </div>
                            </div>
                            <?php if(isset($story->viewer)){ ?>
                            <div>
                                <div class="dropdown dropdown1">
                                    <button class="btn text-white" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="zohvp9">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton" style="min-width: auto;">
                                        <!-- <li class="fs-14"><a class="dropdown-item py-1 px-3" href="#">Edit</a></li> -->
                                        <li class="fs-14"><a class="dropdown-item py-1 px-3" href="javascript:void(0);" onclick="deleteStoryById('<?php echo $story->id; ?>');">Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <?php if(isset($story->viewer)){ ?>
                        <div class="s-bottom">
                            <div class="dropdown dropdown1">
                                <button class="btn text-white fs-14" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="zohvp9">
                                    <i class="fas fa-eye me-1"></i> Views (<?php echo count($story->viewer); ?>)
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end scrollbar" aria-labelledby="dropdownMenuButton" style="min-width: auto;max-height:250px">
                                    <?php
                                    if(isset($story->viewer) && count($story->viewer)>0)
                                    {
                                        foreach($story->viewer as $viewer)
                                        {
                                            ?>
                                    <li class="">
                                        <a class="dropdown-item py-1 px-2" href="#">
                                            <div class="align-items-center d-flex img me-1 w-100">
                                                <div class="me-2">
                                                    <img src="<?php echo base_url().'/'.$viewer->profile_pic; ?>" class="img-fluid" alt="">
                                                </div>
                                                <div>
                                                    <p class="mb-0"><?php echo ucfirst($viewer->name); ?></p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>        
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        ?>
                                    <li class="">
                                        <a class="dropdown-item py-1 px-2" href="#">
                                            <div class="align-items-center d-flex img me-1 w-100">
                                                <p>No views yet</p>
                                            </div>
                                        </a>
                                    </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php 
            } 
        } 
    } 
} ?>