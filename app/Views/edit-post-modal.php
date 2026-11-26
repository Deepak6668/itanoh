<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
        <div class="modal-header align-items-center">
            <h5 class="modal-title" id="modalBasicLabel">Edit Post</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form method="post" id="<?php echo $postV->p_id; ?>" action="<?php echo base_url(); ?>/edit-group-post" class="form form1 edit_post11 posteditform" enctype="multipart/form-data">
                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
               <!-- <div class="row mb-3 align-items-center">-->
                <div class="col-lg-12">
                    <div class="posts-box" style="display: block;">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <div class="img1">
                                    <a href="<?php echo base_url().'/'.$postV->u_username; ?>">
                                    <?php
                                    if($postV->u_profile == null)
                                    {
                                    ?>
                                        <img src="<?php echo base_url();?>/assets/images/user.jpg" alt="" class="img-fluid"> 
                                        <?php
                                    }
                                    else
                                    {
                                    ?>
                                        <img src="<?php echo base_url() . '/' . $postV->u_profile;?>" alt="" class="img-fluid">
                                    <?php
                                    }
                                    ?>
                                    </a>
                                </div>
                            </div>
                            <div class="w-100">
                                <a href="<?php echo base_url() . '/' . $postV->u_username;?>"><h5 class="mb-1 fs-6"><?php echo ucwords(strtolower($postV->u_name));?></h5></a>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-12 col-12">
                            <input type="hidden" class="form-control" name="ed_p_id" id="ed_p_id" value="<?php echo $postV->p_id; ?>">
                        <div class="row">
                            <?php
                                $ex = explode(',',$postV->p_img);
                                $coun = count($ex);
                
                                $extension = strrchr($ex[0], '.');
                            
                                if($postV->p_img == null)
                                {}
                                elseif($coun == 1 && $extension != '.mp4')
                                {
                                    ?>
                                <div class="col-md-6 col-12">
                                <div class="post-img" id="del_p_im<?php echo $postV->p_id;?>">
                                    <button class="ed_p_img3" type="button" value="<?php echo $postV->p_id;?>" id="<?php echo $ex[0];?>">X</button>
                                    <img src="<?php echo base_url() . '/' . $ex[0];?>" alt="" class="img-fluid w-100">
                                </div>
                                </div>
                                    <?php
                                }
                                elseif($coun > 1)
                                {
                                    for($i=0;$i<$coun;$i++)
                                    {
                                        $extension = strrchr($ex[$i], '.');
                                        if($extension == '.png' || $extension == '.jpg' || $extension == '.gif' || $extension == '.jpeg')
                                        {
                                            ?>
                                        <div class="col-md-6 col-12">
                                            <div class="post-img">
                                            <button class="ed_p_img3" type="button" value="<?php echo $postV->p_id;?>" id="<?php echo $ex[$i];?>">X</button>
                                            <img src="<?php echo base_url() . '/' . $ex[$i];?>" id="del_p_img<?php echo $postV->p_id;?>" alt="" class="img-fluid w-100">
                                        </div>
                                        </div>
                                            <?php
                                        }
                                    }
                                }
                                ?>
                                </div>
                            <div class="row">
                                <?php
                                for($i=0;$i<$coun;$i++)
                                {
                                    $extension = strrchr($ex[$i], '.');
                                    if($extension == '.mp4')
                                    {  
                                    ?>
                                    <div class="col-md-6 col-12">
                                        <div class="post-img">
                                            <button class="ed_p_img3" type="button" value="<?php echo $postV->p_id; ?>" id="<?php echo $ex[$i]; ?>">X</button>
                                            <video controls class="w-100">
                                              <source src="<?php echo base_url().'/'.$ex[$i]; ?>" type="video/mp4">
                                            </video>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                }
                                ?>
                            </div>
                            <div class="mt-3">
                                <label class="fw-500 d-block mb-3">
                                    <input type="hidden" name="image_selected" id="image_selected" value="image_selected">
                                    <i class="far fa-image text-main fs-4 align-middle me-2"></i><span class="align-middle text-muted">Add Photo/Video</span>
                                    <input type="file" class="d-none edit_img" name="post_img[]" multiple="multiple" id="post_img<?php echo $postV->p_id;?>"/>
                                </label>
                                <div id="filearraypost_img<?php echo $postV->p_id;?>" class="filearraypost_img d-inline-block position-relative">  
                                </div>
                            </div>
                            <textarea class="form-control" name="post_content" id="post_content<?php echo $postV->p_id;?>" placeholder="What's on your mind, <?php echo ucwords(strtolower($ex[0])); ?>?" value="<?php echo $postV->p_content; ?>" style="height: 100px;"><?php echo strip_tags($postV->p_content); ?></textarea>
                            <button class="btn btn1 w-100 mt-3 edit_post" type="submit" value="<?php echo $postV->p_id;?>" fdprocessedid="9jgt53">Save</button>
                        </div>
                    <!--</div>                                        -->
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>