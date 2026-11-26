<?php include 'include/header.php';
error_reporting(0);?>
<style type="text/css">
#complete{
    display:none;
}
#complete1{
    display:none;
}
</style>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <?php
        $loginId = session()->id;

        $admin = false;
        if($loginId == $group->group_admin)
        {
            $admin = true;
        } 
        if(isset($group->group_cover) && $group->group_cover!="")
        {
            $group_img = base_url().'/'.$group->group_cover;
        }
        else
        {
            $group_img = base_url().'/assets/images/img1.jpg';
        }
        ?>
        <div class="main-div w-100">
            <div class="container-fluid p-0">
                <?php include 'include/verify-reminder.php';?>
                <div class="row">
                    <div class="col-lg-8 col-12 order-lg-1">
                        <div class="card card1 cover-image overflow-hidden">
                            <div class="card-body position-relative p-0">
                                <?php 
                                if($group->cover!=""){ ?>
                                    <img src="<?php echo base_url().'/'.$group->cover; ?>" alt="" class="img-fluid w-100 img1 coverimg<?php echo $group->group_id; ?>">
                                <?php
                                }
                                else
                                {
                                    ?>
                                    <div style="height: 200px;object-fit: cover;background-color: grey;" id="coverdiv"></div>
                                    <img src="#" alt="" id="hcimg" class="img-fluid w-100 img1 coverimg<?php echo $group->group_id; ?>" style="display:none;">
                                <?php
                                }
                                if($admin)
                                {
                                ?>
                                <input type="hidden" id="group_id" value="<?php echo $group->group_id; ?>">
                                <input type="file" name="coverPic" id="coverPic" accept="image/*" style="display: none;">
                                <a href="javascript:void(0);" title="Edit" class="edit" onclick="cverpic('<?php echo $group->group_id; ?>');">Edit Cover Photo</a>
                            <?php } ?>
                            </div>
                        </div>

                        <div class="card card1 community-box d-block d-lg-none">
                            <div class="card-body text-center">
                                <div class="img1">
                                    <img src="<?php echo $group_img; ?>" alt="" class="img-fluid logoimg">
                                </div>
                                <h5 class="fs-18 mb-1"><?php echo $group->group_name; ?></h5>
                                <hr class="hr1">
                                <div>
                                    <?php
                                    
                                    if($group->group_admin!=$loginId)
                                    {
                                    ?>
                                    <?php if($invited=='yes'){  ?>
                                    <a href="javascript:void(0);" class="btn btn1 mx-1 mt-2">Invited</a>
                                    <?php }elseif($invited=='Join'){ ?>
                                    <a href="javascript:void(0);" onclick="joingroup('<?php echo $group->group_id; ?>')" class="btn btn1 mx-1 mt-2 currentgroupuser">Join</a>
                                    <?php }else{
                                        ?>
                                    <a href="javascript:void(0);" class="btn btn1 mx-1 mt-2"><?php echo $invited; ?></a>
                                    <?php if($invited=='joined'){ ?>
                                    <a href="javascript:void(0);" onclick="leavegroup('<?php echo $group->group_id; ?>','<?php echo $loginId;?>')" class="btn btn1 btn-light mx-1 mt-2">Leave</a>
                                        <?php
                                        }
                                    } ?>
                                    
                                    <?php }
                                    else
                                    {
                                        echo '<a href="#" class="btn btn1 btn-light mx-1 mt-2">Members</a>';
                                        
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="card card1 d-block d-lg-none">
                            <div class="card-body">
                                <h6 class="mb-3">Group Created by</h6>
                                <div class="pages-box d-flex align-items-center mb-0">
                                    <div class="me-3">
                                        <a href="<?php echo base_url(); ?>/<?php echo $group->username; ?>" target="_blank">
                                       <?php
                                        if($group->profile_pic == null)
                                        {
                                        ?>
                                           <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid user" alt="">
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <img src="<?php echo base_url() .'/'.$group->profile_pic; ?>" id="pro_img" alt="" class="img-fluid user">
                                        <?php
                                        }
                                    ?>
                                        </a>
                                    </div>
                                    <div class="w-100">
                                        <a href="<?php echo base_url(); ?>/<?php echo $group->username; ?>" target="_blank">
                                        <h6 class="mb-1 fw-semibold"><?php echo ucfirst($group->name); ?></h6>
                                        <p class="mb-0 fs-12 text-muted">
                                            <?php $created_at = $group->created_at; $date = date("d M",strtotime($created_at)); $time = date("H.i a",strtotime($created_at)); echo $date.' at '.$time; ?>
                                        </p>
                                        </a>
                                    </div>
                                    <!-- <div class="ms-3">
                                        <a href="#" class="btn btn-light btn1 py-2 text-nowrap" style="min-width: auto;"><i class="fa-plus fas me-1"></i> Add</a>
                                    </div> -->
                                </div>
                            </div>
                        </div>

                        <div class="card card1 d-block d-lg-none">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">About Group</h6>
                                    </div>
                                    <div class="ms-3">
                                        <?php
                                        if($admin)
                                        {
                                        ?>
                                        <div class="dropdown dropdown1">
                                            <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="javascript:void(0);" onclick="editgroup('<?php echo $group->group_id; ?>');">Edit</a></li>
                                            </ul>
                                        </div>
                                    <?php } ?>
                                    </div>
                                </div>

                            </div>
                            
                        </div>

                        <div class="card card1 d-block d-lg-none">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">About Group</h6>
                                    </div>
                                    <div class="ms-3">
                                        <?php
                                        if($admin)
                                        {
                                        ?>
                                        <div class="dropdown dropdown1">
                                            <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="javascript:void(0);" onclick="editgroup('<?php echo $group->group_id; ?>');">Edit</a></li>
                                            </ul>
                                        </div>
                                    <?php } ?>
                                    </div>
                                </div>

                            </div>
                            <div class="card-body">
                                <?php 
                                    $descr = $group->group_description;
                                    $strlen = strlen($descr);
                                    if($strlen > 50)
                                    {
                                        $small_desc = substr($descr, 0, 50); 
                                        $full_desc = substr($descr, 50, $strlen);
                                    ?>
                                    <p class="groupdesc">
                                        <span id="teaser"><?php echo $small_desc; ?></span><span id="complete"><?php echo $full_desc;?></span>
                                        <a href="javascript:void(0);" class="text-uppercase text-nowrap text-main fs-12" id="readmore" onclick="showhide();">more...</a>
                                    </p>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <p class="groupdesc"><?php echo $descr;?></p>
                                    <?php
                                    }
                                ?>
                                    
                                <h6 class="text-muted">Group Type</h6>
                                <p class="mb-0"><?php echo $group->group_type; ?></p>
                            </div>
                        </div>
                        <?php if($invited=='yes'){  ?>
                        <div class="row">
                            <div class="col-lg-12 col-12">
                                <div class="card card1">
                                    <div class="card-header">
                                        <div class="pages-box d-flex read_msg" >
                                            <div class="me-2">
                                                <img src="<?php if($group->profile_pic!=""){ echo base_url().'/'.$group->profile_pic; }else{ echo base_url().'/assets/images/img1.jpg'; } ?>" class="img-fluid user" alt="">
                                            </div>
                                            <div class="w-100">
                                                <h6 class="mb-0"><?php echo ucfirst($group->name); ?><span> invited you to join this group </span> <!-- <?php echo $group->group_name; ?> --></h6> 
                                                <div>
                                                    <a href="javascript:void(0);" id="accept" class="btn btn1 mx-1 mt-2" onclick="accept('<?php echo $group->group_id; ?>')">Accept</a>
                                                    <a href="javascript:void(0);" style="display: none;" id="accepted" class="btn btn1 mx-1 mt-2">Accepted</a>
                                                    <a href="javascript:void(0);" id="reject" onclick="reject('<?php echo $group->group_id; ?>')" class="btn btn1 btn-light mx-1 mt-2 reject">Reject</a>
                                                    <a href="javascript:void(0);" style="display: none" id="rejected" class="btn btn1 btn-light mx-1 mt-2">Rejected</a>
                                                </div>
                                            </div>
                                         </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                         <?php } ?>
                        <div class="row" id="dynamicDiv">
                            <?php
                            if($admin || $invited=='joined'){
                                if($group->can_post=='both' || $admin)
                                {
                            ?>
                            <div class="col-lg-12 col-12">
                                <div class="card card1">
                                    <div class="card-header">
                                        <h5 class="fs-6 mb-0">Create post</h5>
                                    </div>
                                    <div class="card-body position-relative">

                                        <form method="get" id="form11" action="<?php echo base_url(); ?>/add-post" class="form form1" enctype="multipart/form-data">
                                            <input type="hidden" name="group_id" id="group_id" value="<?php echo $group->group_id; ?>">

                                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                                            <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">



                                            <div class="mb-3 d-flex">

                                                <div class="w-75">

                                                    <label class="fw-500">

                                                        <i class="far fa-image text-main fs-4 align-middle me-2"></i><span class="align-middle text-muted">Add Photo/Video</span>

                                                        <input type="file" class="d-none" name="post_img[]" multiple="multiple"  id="post_img"/>

                                                        <input type="hidden" name="image_selected" id="image_selected" value="image_selected">

                                                    </label>

                                                </div>

                                            </div>



                                            <div class="filearray d-inline-block position-relative"> 

                                            </div>

                                            <div class="filearray_video position-relative" style="display:none;">

                                                <img src="<?php echo base_url() . '/assets/images/video-x-generic.svg';?>" alt="preview" id="preview_video">

                                            </div>

                                            <div class="mb-3">
                                                <?php $exp = explode(' ',$detail['name']);?>

                                                

                                                <div data-emojiarea data-type="unicode" data-global-picker="false" class="">

                                                    <div class="emoji-button d-flex align-items-center fw-500 text-muted create-post-emoji">
                                                        <i class="far fa-smile me-1 text-main"></i>  Emoji's

                                                    </div>

                                                    
                                                    <div id="videoContainer"></div>

                                                    <textarea class="form-control" name="post_content" id="post_content" placeholder="What's on your mind, <?php echo ucwords(strtolower($exp[0]));?>?" style="height: 100px;"></textarea>

                                                </div>

                                            </div>

                                            <div class="text-center mt-3">
                                                <input class="btn btn1 w-100 mt-2" type="submit" name="submit_post" id="submit_post" value="Post">

                                                <span class="btn btn1 w-100 mt-2" style="display: none;" id="progress_div"><img height="10px" src="<?php echo base_url();?>/assets/images/dots.gif" alt=""></span>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                            <div class="col-lg-12 col-12">
                                <div class="card card1">
                                    <div class="card-header border-0 pb-0">
                                        <div class="d-flex align-items-center">
                                            <div class="w-100">
                                                <h6 class="mb-0">Member’s <i class="fa-circle fas mx-1 opacity-25 text-muted align-middle" style="font-size: 5px;"></i> <?php if(isset($group_members)){ echo count($group_members)+1; }?></h6>
                                            </div>
                                            <div class="ms-3">
                                                <a href="javascript:void(0);" class="text-uppercase text-nowrap text-main fs-12" onclick="show_members('<?php echo $group->group_id; ?>')">See All</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pb-0">
                                        <div class="d-flex flex-wrap members-box">
                                            <div class="members">
                                                <a href="<?php echo base_url().'/'.$group->username; ?>" target="_blank">
                                                    <img src="<?php if($group->profile_pic!=""){ echo base_url().'/'.$group->profile_pic; }else{ echo base_url().'/assets/images/img1.jpg'; } ?>" class="img-fluid user" alt="">
                                                </a>
                                            </div>
                                            <?php if(isset($group_members) && !empty($group_members))
                                            { 
                                                foreach($group_members as $member)
                                                {   ?>
                                                <div class="members">
                                                    <a href="<?php echo base_url().'/'.$member->username; ?>" target="_blank">
                                                        <img src="<?php if($member->profile_pic!=""){ echo base_url().'/'.$member->profile_pic; }else{ echo base_url().'/assets/images/img1.jpg'; } ?>" class="img-fluid user" alt="">
                                                    </a>
                                                </div>
                                            <?php } }?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        </div>
                        <?php
                        if(($group->group_type=='private' && $invited=='joined')|| $group->group_type=='public'||$admin){
                        ?>
                        <div class="row" id="postDiv">
                            <div id="show_post"></div>
                        </div>
                    <?php }elseif(($group->group_type=='private') && (!$admin) && ($invited!='joined')){
                        ?>
                        <div class="row">
                            <div><h6>You have to join this group first to view posts.</h6></div>
                        </div>
                        <?php
                        } ?>
                    </div>

                    <div class="col-lg-4 col-12">
                        <div class="card card1 community-box d-none d-lg-block">
                            <div class="card-body text-center">
                                <div class="img1">
                                    <img src="<?php echo $group_img; ?>" alt="" class="img-fluid logoimg">
                                </div>
                                <h5 class="fs-18 mb-1"><?php echo ucfirst($group->group_name); ?></h5>
                                <hr class="hr1">
                                 <div class="d-flex flex-wrap justify-content-around text-center py-2">
                                    <div class="mx-1 my-2">
                                        <h6 class="mb-1 fw-semibold"><?php echo $post_count; ?></h6>
                                        <p class="mb-0 fs-12 text-muted">Posts</p>
                                    </div>
                                    <div class="mx-1 my-2">
                                        <h6 class="mb-1 fw-semibold"><?php echo $member_count+1; ?></h6>
                                        <p class="mb-0 fs-12 text-muted">Members</p>
                                    </div>
                                    <div class="mx-1 my-2">
                                        <h6 class="mb-1 fw-semibold"><?php echo $media_count; ?></h6>
                                        <p class="mb-0 fs-12 text-muted">Media</p>
                                    </div>
                                </div>
                                <hr class="hr1">
                                <div>
                                    <?php
                                    if($group->group_admin!=$loginId)
                                    {
                                        if($invited=='yes'){  ?>
                                    <a href="javascript:void(0);" class="btn btn1 mx-1 mt-2">Invited</a>
                                    <?php }elseif($invited=='Join'){ ?>
                                    <a href="javascript:void(0);" onclick="joingroup('<?php echo $group->group_id; ?>')" class="btn btn1 mx-1 mt-2 currentgroupuser">Join</a>
                                    <?php }else{
                                        ?>
                                    <a href="javascript:void(0);" class="btn btn1 mx-1 mt-2"><?php echo $invited; ?></a>
                                    <a href="javascript:void(0);" class="btn btn1 mx-1 mt-2" onclick="show_members('<?php echo $group->group_id; ?>')">Members</a>
                                    <?php if($invited=='joined'){ ?>
                                    <a href="javascript:void(0);" onclick="leavegroup('<?php echo $group->group_id; ?>','<?php echo $loginId;?>')" class="btn btn1 btn-light mx-1 mt-2">Leave</a>
                                        <?php
                                        }
                                    } 
                                    ?>
                                    
                                    <?php
                                    }else{
                                        ?>
                                    <a href="javascript:void(0);" class="btn btn1 mx-1 mt-2" onclick="show_members('<?php echo $group->group_id; ?>')">Members</a>
                                        <?php
                                    }?>
                                    <!-- <a href="#" class="btn btn1 btn-light mx-1 mt-2">Send Message</a> -->
                                </div>
                            </div>
                        </div>

                        <div class="card card1 d-none d-lg-block">
                            <div class="card-body">
                                <h6 class="mb-3">Group Created by</h6>
                                <div class="pages-box d-flex align-items-center mb-0">
                                    <div class="me-3">
                                        <a href="<?php echo base_url(); ?>/<?php echo $group->username; ?>">
                                    <?php
                                        if($group->profile_pic == null)
                                        {
                                    ?>
                                           <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid user" alt="">
                                    <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <img src="<?php echo base_url() .'/'.$group->profile_pic; ?>" id="pro_img" alt="" class="img-fluid user">
                                    <?php
                                        }
                                    ?>
                                        </a>
                                    </div>
                                    <div class="w-100">
                                        <a href="<?php echo base_url(); ?>/<?php echo $group->username; ?>">
                                            <h6 class="mb-1 fw-semibold"><?php echo ucfirst($group->name); ?></h6>
                                            <p class="mb-0 fs-12 text-muted"><?php $created_at = $group->created_at; $date = date("d M",strtotime($created_at)); $time = date("H.i a",strtotime($created_at)); echo $date.' at '.$time; ?></p>
                                        </a>
                                    </div>
                                    <!-- <div class="ms-3">
                                        <a href="javascript:void(0);" id="add_friend<?php echo $group->admin_id; ?>" class="btn btn-light btn1 py-2 text-nowrap" style="min-width: auto;"><i class="fa-plus fas me-1"></i> Add</a>
                                    </div> -->
                                </div>
                            </div>
                        </div>

                        <div class="card card1 d-none d-lg-block">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">About Group</h6>
                                    </div>
                                    <div class="ms-3">
                                        <?php if($admin){ ?>
                                        <div class="dropdown dropdown1">
                                            <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="javascript:void(0);" onclick="editgroup('<?php echo $group->group_id; ?>');">Edit</a></li>
                                            </ul>
                                        </div>
                                    <?php } ?>
                                    </div>
                                </div>

                            </div>
                            <div class="card-body">
                                <?php 
                                    $descr = $group->group_description;
                                    $strlen = strlen($descr);
                                    if($strlen > 50)
                                    {
                                        $small_desc = substr($descr, 0, 50); 
                                        $full_desc = substr($descr, 50, $strlen);
                                    ?>
                                    <p class="groupdesc">
                                        <span id="teaser1"><?php echo $small_desc; ?></span><span id="complete1"><?php echo $full_desc;?></span>
                                        <a href="javascript:void(0);" class="text-uppercase text-nowrap text-main fs-12" id="readmore1" onclick="showhide1();">more...</a>
                                    </p>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <p class="groupdesc"><?php echo $descr; ?></p>
                                    <?php
                                    }
                                ?>
                            </div>
                        </div>
                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">Nearby Event</h6>
                                    </div>
                                    <div class="ms-3">
                                        <a href="<?php echo base_url(); ?>/events" class="text-uppercase text-nowrap text-main fs-12">See All</a>
                                    </div>
                                </div>
                            </div>
                            <?php
                            if(!empty($event))
                            {
                                foreach($event as $e)
                                {
                                    ?>
                                    <div class="card-body">
                                        <div class="pages-box d-flex align-items-center">
                                            <div class="me-3">
                                                <a href="<?php echo $e->event_url; ?>" target="_blank">
                                                    <img src="<?php if($e->banner_img==""){ echo base_url().'/assets/images/img1.jpg'; }else{ echo base_url().'/'.$e->banner_img; }?>" class="img-fluid user" alt="">
                                                </a>
                                            </div>
                                            <div class="w-100">
                                                <a href="<?php echo $e->event_url; ?>" target="_blank">
                                                    <h6 class="mb-1 fw-semibold"><?php echo $e->title; ?></h6>
                                                    <p class="mb-0 fs-12 text-muted"><i class="fa-circle fas mx-1 opacity-25 text-muted align-middle" style="font-size: 5px;"></i> <?php echo date('d-m-Y',strtotime($e->start_date)); ?></p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                        <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="card card1">
                            <?php if($admin){ ?>
                            <div class="card-body">
                                <h6 class="text-muted"><a href="javascript:void(0);" onclick="group_setting('<?php echo $group->group_id; ?>');">Group Setting</a></h6>
                            </div>
                            <?php } ?>
                        </div>
                        <!--<div class="card card1">
                            <div class="card-body d-flex flex-wrap justify-content-around text-center py-2">
                                <div class="mx-1 my-2">
                                    <h6 class="mb-1 fw-semibold"><?php echo $post_count; ?></h6>
                                    <p class="mb-0 fs-12 text-muted">Posts</p>
                                </div>
                                <div class="mx-1 my-2">
                                    <h6 class="mb-1 fw-semibold"><?php echo $member_count+1; ?></h6>
                                    <p class="mb-0 fs-12 text-muted">Members</p>
                                </div>
                                <div class="mx-1 my-2">
                                    <h6 class="mb-1 fw-semibold"><?php echo $media_count; ?></h6>
                                    <p class="mb-0 fs-12 text-muted">Media</p>
                                </div>
                            </div>
                        </div>-->
                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">Suggested Group</h6>
                                    </div>
                                    <div class="ms-3">
                                        <a href="<?php echo base_url(); ?>/group" class="text-uppercase text-nowrap text-main fs-12">See All</a>
                                    </div>
                                </div>

                            </div>
                            
                            <?php
                                //print_r($suggestions);
                                if(!empty($suggestions))
                                {
                                    foreach($suggestions as $suggestion)
                                    {
                                        ?>
                                        <div class="card-body">
                                            <div class="pages-box d-flex align-items-center">
                                                <div class="me-3">
                                                    <a href="<?php echo base_url(); ?>/group-info/<?php echo $suggestion->group_id; ?>">
                                                        <img src="<?php if($suggestion->group_cover==""){ echo base_url().'/assets/images/img1.jpg'; }else{ echo base_url().'/'.$suggestion->group_cover; }?>" class="img-fluid user" alt="">
                                                    </a>
                                                </div>
                                                <div class="w-100">
                                                    <a href="<?php echo base_url(); ?>/group-info/<?php echo $suggestion->group_id; ?>">
                                                    <h6 class="mb-1 fw-semibold"><?php echo $suggestion->group_name; ?></h6>
                                                    <p class="mb-0 fs-12 text-muted"><i class="fa-circle fas mx-1 opacity-25 text-muted align-middle" style="font-size: 5px;"></i> <?php echo $suggestion_group_members+1; ?> Total Members</p>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="suggested-box">
                                                <a href="<?php echo base_url(); ?>/group-info/<?php echo $suggestion->group_id; ?>">
                                                    <img src="<?php if($suggestion->group_cover==""){ echo base_url().'/assets/images/img1.jpg'; }else{ echo base_url().'/'.$suggestion->group_cover; }?>" class="img-fluid w-100 mb-3" alt="">
                                                </a>
                                                <p class="text-center">
                                                    <?php
                                                        if($suggestion->status == '2')
                                                        {
                                                            ?>
                                                                Requested
                                                            <?php
                                                        }
                                                        else
                                                        {
                                                            ?>
                                                                <a href="javascript:void(0);" onclick="joingroup('<?php echo $suggestion->group_id; ?>')" class="groupuser" id="groupuser<?php echo $suggestion->group_id; ?>"><i class="fa-plus fas me-1 text-muted"></i> Join Group</a>
                                                            <?php
                                                        }
                                                    ?>
                                                    <!--<a href="javascript:void(0);" onclick="joingroup('<?php echo $suggestion->group_id; ?>')" class=""><i class="fa-plus fas me-1 text-muted"></i> Join Group</a>-->
                                                </p>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                            ?>
                            
                        </div>
                        <div class="card card1">
                            <div class="card-header border-0 pb-0">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">Media</h6>
                                    </div>
                                    <div class="ms-3">
                                        <a href="<?php echo base_url(); ?>/group-media/<?php echo $group->group_id; ?>" class="text-uppercase text-nowrap text-main fs-12">See All</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="gallery" id="gallery">
                                    <?php
                                    if(!empty($posts))
                                    {
                                        $i=0;
                                        $j=0;
                                        foreach($posts as $pimg)
                                        {
                                            $image_name = $pimg->post_img;
                                            $arr = explode(',',$image_name);
                                            $count = count($arr);
                                            if($count==1)
                                            {
                                                $supported_format=array('gif','jpg','jpeg','png');
                                                $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
                                                if (in_array($ext, $supported_format))
                                                { $j++; }
                                                if($j<=6 && $image_name!="" && in_array($ext, $supported_format)){
                                                    if($j==1)
                                                    {
                                                        $html = '';
                                                       $html .= '<div class="gallery__item gallery__item--hor">';
                                                    }
                                                    if($j == 2 || $j == 3 || $j==5 || $j==6){
                                                        $html = '';
                                                        $html .='<div class="gallery__item">';
                                                    }
                                                    if($j == 4)
                                                    {
                                                        $html = '';
                                                        $html .= '<div class="gallery__item gallery__item--vert">';
                                                    }

                                                    if (in_array($ext, $supported_format))
                                                    {
                                                        $html.= '<img src="'.base_url().'/'.$image_name .'" alt="'.$image_name.'" class="img-fluid w-100"/>';
                                                         
                                                    }
                                                    
                                                    $html .= '</div>';
                                                    echo $html;
                                                }
                                            }
                                            else
                                            {
                                                for($k=0;$k<$count;$k++)
                                                {
                                                   $supported_format=array('gif','jpg','jpeg','png');
                                                    $ext = strtolower(pathinfo($arr[$k], PATHINFO_EXTENSION));
                                                    if (in_array($ext, $supported_format))
                                                    { $j++; }
                                                if($j<=6 && $arr[$k]!="" && in_array($ext, $supported_format)){
                                                    if($j==1)
                                                    {
                                                        $html = '';
                                                       $html .= '<div class="gallery__item gallery__item--hor">';
                                                    }
                                                    if($j == 2 || $j == 3 || $j==5 || $j==6){
                                                        $html = '';
                                                        $html .='<div class="gallery__item">';
                                                    }
                                                    if($j == 4)
                                                    {
                                                        $html = '';
                                                        $html .= '<div class="gallery__item gallery__item--vert">';
                                                    }

                                                    if (in_array($ext, $supported_format))
                                                    {
                                                        $html.= '<img src="'.base_url().'/'.$arr[$k] .'" alt="'.$arr[$k].'" class="img-fluid w-100"/>';
                                                         
                                                    }
                                                    $html .= '</div>';
                                                    echo $html;
                                                } 
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        

        <?php

            include('friend-list.php');

        ?> 

    </div>
<!-- modal -->
<div id="editgroup" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header align-items-center">
            <h5 class="modal-title" id="modalBasicLabel">Edit Group Detail</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">
            <div class="form form1">
                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="row mb-3">
                    <div class="col-md-3 col-12">
                        <label for="" class="form-label fs-14 mb-md-0">Description</label>
                    </div>
                    <div class="col-md-9 col-12">
                        <textarea class="form-control" name="description" id="description" style="height: 100px;width: 50%"></textarea>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3 col-12">
                        <label for="" class="form-label fs-14 mb-md-0">Logo Image</label>
                    </div>
                    <div class="col-md-9 col-12">
                        <div class="img1">
                            <img src="#" id="logoimg" class="img-fluid img1 user" width="50%">
                            <br>
                        </div>
                       <input type="file" name="logo" id="logo">
                    </div>
                </div>
                <div class="text-center mt-3">
                    <a class="btn btn1 mt-2" id="updateDetail" onclick="updateDetail();">Update</a>
                    <button class="btn btn1 btn-light mx-1 mt-2" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                </div>
            </div>
        </div>
      </div>
    </div>
</div>

<!-- group setting -->
<div id="group_setting" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header align-items-center">
            <h5 class="modal-title" id="modalBasicLabel">Group Setting</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form action="<?php echo base_url(); ?>" method="post" id="form" class="form form1">
                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <input type="hidden" name="group_id" id="group_id" value="<?php echo $group->group_id; ?>">
                <div class="row mb-3">
                    <div class="col-md-3 col-12">
                        <label for="" class="form-label fs-14 mb-md-0">Group Type</label>
                    </div>
                    <div class="col-md-9 col-12">
                        <select name="group_type" id="group_type" class="form-control">
                            <option value="public" <?php if($group->group_type=='public'){ echo "selected"; }?>>Public</option>
                            <option value="private" <?php if($group->group_type=='private'){ echo "selected"; }?>>Private</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3 col-12">
                        <label for="" class="form-label fs-14 mb-md-0">Who can post</label>
                    </div>
                    <div class="col-md-9 col-12">
                        <select name="can_post" id="can_post" class="form-control">
                            <option value="admin" <?php if($group->can_post=='admin'){ echo "selected"; }?>>Admin</option>
                            <option value="both" <?php if($group->can_post=='both'){ echo "selected"; }?>>Admin And Members</option>
                        </select>
                    </div>
                </div>
                
            </form>
        </div>
        <div class="modal-footer">
            <div class="text-center mt-3">
                <a class="btn btn1 mt-2" id="updateDetail" onclick="updateGroupSetting();">Update</a>
                <button class="btn btn1 btn-light mx-1 mt-2" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
        </div>
      </div>
    </div>
</div>

<div id="pageMessages" style="display: none;">

    <div class="alert animated flipInX alert-success alert-dismissible">

        <strong><i class="fa fa-thumbs-up"></i>Post Updated!</strong><p id="show_msg">Thank you for submitting post!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>

    </div>

</div>
<div id="pageMessages1" style="display: none;">

    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Opps!</h4><strong id="show_txt">Something went wrong</strong><p>Please try again!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>

</div>
<div id="pageMessages3" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Post Updated!</strong><p id="show_msg">Thank you for submitting post!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
</div>

<div id="groupUpdated" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Group setting updated!</strong><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
</div>

<div id="pageMessages4" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Post Deleted!</strong><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
</div>

<!-- edit post modal -->
<div id="myModal" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

</div>
<script type="text/javascript">
/*emoji*/

    const button = document.querySelector('.emoji-button');

    const picker = new EmojiButton({position:"auto"});
    picker.on('emoji', emoji => {
        document.querySelector('#post_content').value += emoji;
      });
    button.addEventListener('click', () => {
      picker.togglePicker(button);
    });

/*emoji*/
</script>
<script type="text/javascript">
//alert('a');
    $('#post_content').keyup(function(){
        
        var url = $('#post_content').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val(); // CSRF hash
        $.ajax({
              url: "<?php echo base_url(); ?>/get-metadata",
              type: 'get',
              data: {url:url,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                //alert(response);
                $('#videoContainer').html(response);
              },
           });
        
    });
    
        function showhide() {
            var text = $("#readmore").text();
            if(text == "more...")
            {
                $('#readmore').text("less...").siblings("#complete").show();
            }
            else
            {
                $('#readmore').text("more...").siblings("#complete").hide();
            }
        }
        function showhide1() {
            var text = $("#readmore1").text();
            if(text == "more...")
            {
                $('#readmore1').text("less...").siblings("#complete1").show();
            }
            else
            {
                $('#readmore1').text("more...").siblings("#complete1").hide();
            }
        }

        function editgroup(group_id){
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            $.ajax({
                url: "<?php echo base_url(); ?>/get-group-detail",
                type: "POST",
                dataType: 'json',
                data:{group_id:group_id,[csrfName]:csrfHash},
            }).done(function (res) {
                $('#description').html(res.description);
                if(res.logo=="")
                {
                    $('#logoimg').hide();
                }
                else
                {
                    $('#logoimg').attr('src',res.logo);
                }
                $('.groupdesc').text(res.description)
                $('#editgroup').modal('show');
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
                console.log('No response');
            });
        }
        function updateDetail() 
        {
            var description = $('#description').val();
            var files = $('#logo')[0].files;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            var group_id = $('#group_id').val();
            var fd = new FormData();
            fd.append([csrfName],csrfHash);
            fd.append('group_id',group_id);
            if(files.length > 0)
            {
                fd.append('file',files[0]);
            }
            fd.append('description',description);
            $.ajax({
                url: '<?php echo base_url(); ?>/update-group-detail',
                type: 'post',
                data: fd,
                dataType:'json',
                contentType: false,
                processData: false,
                success: function(response){
                    // alert(response.description);
                    $('.groupdesc').text(response.description)
                    $('#description').text(response.description);
                    if(response.logo!='')
                    {
                       $('.logoimg').attr('src',response.logo); 
                    }
                    $('#editgroup').modal('hide');
                },
            });
        }

         var html = $('#dynamicDiv').html();
        function show_members(group_id) {
            $.ajax({
                url: '<?php echo base_url(); ?>/get-members-list',
                type: 'get',
                dataType: "html",
                data: {group_id:group_id},
                success: function(response){
                    // $('#postDiv').hide();
                    $('#postDiv').toggle();
                    // $('#dynamicDiv').toggle();
                    
                    if($('#postDiv:visible').length == 0)
                    {
                        $('#dynamicDiv').html(response);
                    }
                    else
                    {
                        $('#dynamicDiv').html(html);
                    }
                },
            });
        }
        function cverpic(group_id) {
            $('#coverPic').click();
        }

        $("#coverPic").change(function() {
            //alert('a!');
            var fd = new FormData();
            var files = $('#coverPic')[0].files;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            //
            var group_id = $('#group_id').val();
            //alert(fd);
            fd.append([csrfName],csrfHash);
            if(files.length > 0 )
            {
               fd.append('file',files[0]);
               fd.append('group_id',group_id);
               $.ajax({
                  url: '<?php echo base_url(); ?>/update-group-cover',
                  type: 'post',
                  data: fd,
                  contentType: false,
                  processData: false,
                  success: function(response){
                    //alert(response);
                     if(response != 0){
                        $("#coverdiv").hide();

                        // $("#coverimg"+group_id).hide();
                        // $("#cover_img1").show();
                        $(".coverimg"+group_id).attr("src",response); 
                        $('#hcimg').attr("src",response);
                        $('#hcimg').show();
                        //$(".preview img").show(); 
                     }
                  },
               });
            }
            else
            {
               alert("Please select a file.");
            }
        });
    
        function reject(id) {
            // alert(id);
            $.ajax({
                url: "<?php echo base_url(); ?>/reject-invitation",
                type: "GET",
                data:{group_id:id},
            }).done(function (data) {

                location.reload();
                // $('#reject').hide();
                // $('#accept').hide();
                // $('#rejected').show();
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
                console.log('No response');
            });
        }
        function accept(id) {
            $.ajax({
                url: "<?php echo base_url(); ?>/accept-invitation",
                type: "GET",
                data:{group_id:id},
            }).done(function (data) {
                location.reload();
                // $('#accept').hide();
                // $('#reject').hide();
                // $('#accepted').show();
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
                console.log('No response');
            });
        }
        
        function reject_group_request(id,userId) {
            // alert(id);
            $.ajax({
                url: "<?php echo base_url(); ?>/reject-group-request",
                type: "GET",
                data:{group_id:id,user_id:userId},
            }).done(function (data) {
                 show_members(id);
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
                console.log('No response');
            });
        }

        function leavegroup(id,userId) {
             alert(id+userId);

            $.ajax({
                url: "<?php echo base_url(); ?>/leave-group",
                type: 'get',
                data:{group_id:id,user_id:userId},
                cache: false,
                success: function(result){
                    alert(result);                 
                },
            });
        }

        function accept_group_request(id,userId) {
            $.ajax({
                url: "<?php echo base_url(); ?>/accept-group-request",
                type: "GET",
                data:{group_id:id,user_id:userId},
            }).done(function (data) {
                show_members(id);
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
                console.log('No response');
            });
        }

        /*====upload post img===*/

        $("#post_img").on('change',function(){
            var is_upload = 0;
            var files = $('#post_img')[0].files;
            var file_size = this.files[0].size;
            $(".filearray").empty();//you can remove this code if you want previous user input
            var file_type = this.files[0].type;
            var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg","video/mp4"];
            if (!validImageTypes.includes(file_type))
            {
                $('#pageMessages1').show();
                setTimeout(function() {
                    $('#pageMessages1').fadeOut('fast');
                }, 1000);
            }
            else
            {
                if(file_type == 'video/mp4')
                {
                   $(".filearray_video").addClass('d-inline-block');
                   $(".filearray_video").show();
                }
                else
                {
                    for(let i=0;i<this.files.length;++i)
                    {
                        let filereader = new FileReader();
                        let $img=jQuery.parseHTML("<img src='' id='delete_im"+i+"'  class='preview_imgs'> ");
                        filereader.onload = function()
                        {
                            var str1 = this.result;
                            var str2 = 'video/mp4';
                            if(str1.indexOf(str2) != -1)
                            {
                                $(".filearray_video").addClass('d-inline-block');
                                $(".filearray_video").show();
                                $("#preview_video").show();
                                $("#preview_video").css("display","block");
                            }
                            else
                            {
                                $("#preview_video").hide();
                                $img[0].src=this.result;
                            }
                        };
                        filereader.readAsDataURL(this.files[i]);
                        $(".filearray").append($img);
                    }
                }
            }
        });

        /*=========upload post=====*/
         $("#form11").on('submit',function(e) {
            $('#submit_post').hide();
            $('#progress_div').show();
            e.preventDefault();
            var file_size = 0;
            var formData = new FormData(this);
            var files = $('#post_img')[0].files;
            var group_id = $('#group_id').val();
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            var user_id = $('#user_id').val();
            var post_content = $('#post_content').val();
            var url = $('#form11').attr('action');
            var post_img1 =  $('#post_img').val();
            if(post_img1 == '')
            {
                var post_img1 = 'image_not_selected';
                $.ajax({
                  url: url,
                  type: 'post',
                  data: {post_content:post_content,post_img1:post_img1,user_id:user_id,group_id:group_id,[csrfName]:csrfHash},
                  cache: false,
                  success: function(response){
                    $('#videoContainer').hide();
                    $('#post_content').val('');
                    $("#show_post").show();
                    $("#show_post").after(response);
                    $('.text-muted p:empty').hide();
                    $('#submit_post').show();
                    $('#progress_div').hide();
                    $(".filearray_video").removeClass('d-inline-block');
                    $('.filearray_video').hide();
                    $('#pageMessages').show();
                    setTimeout(function() {
                        $('#pageMessages').fadeOut('fast');
                    }, 1000);
                  },
               });
               return false;
            }
            else
            {     
                var file_type = files[0].type;
                var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg","video/mp4"];
                if (!validImageTypes.includes(file_type))
                {
                    //alert('a');
                    /*$('#pageMessages1').show();
                    setTimeout(function() {
                        $('#pageMessages1').fadeOut('fast');
                    }, 1000);*/
                }
                else
                {
                    var file_size = files[0].size;
                    if(file_size <= 2147483648)
                    {
                        $.ajax({
                          url: url,
                          type: 'post',
                          data: formData,
                          contentType: false,
                          processData: false,
                          cache: false,
                          success: function(response){
                            //alert(response);
                            $('#videoContainer').hide();
                            $("#show_post").show();
                            $("#show_post").after(response);
                            $('.text-muted p:empty').remove();
                            const swiper = new Swiper('.worksSlider', {
                                // Optional parameters
                                loop: true,
                                pagination: {
                                    el: ".swiper-pagination",
                                    clickable: true,
                                  },
                              });
                            $('#post_content').val('');
                            $('#post_img').val('');
                            $('.filearray .preview_imgs').hide();
                            $(".filearray_video").removeClass('d-inline-block');
                            $('.filearray_video').hide();
                            $('#submit_post').show();
                            $('#progress_div').hide();
                            $('#pageMessages').show();
                            setTimeout(function() {
                                $('#pageMessages').fadeOut('fast');
                            }, 1000);
                            
                            
                            if ($('.post-img img').hasClass('loader-img')) {
                                //console.log('Class "myClass" exists.');
                                
                                setInterval(function() {
                                    location.reload();
                                }, 30000)
                            } else {
                                //console.log('Class "myClass" does not exist.');
                            }
                          },
                       });
                       return false;
                    }
                    else
                    {
                        $('#show_txt').text('Size of files should be less than 2 GB!');
                        $('#post_img').val('');
                        $('.preview_imgs').hide();
                    }
                }
            }
        });
</script>
<?php
if(($group->group_type=='private' && $invited=='joined')|| $group->group_type=='public' || $admin){
?>
<script>

    var SITEURL = "<?php echo base_url(); ?>";
    var group_id = "<?php echo $group->group_id; ?>"
    var page = 0;
    var isDataLoading = true;
    var isLoading = false;
    $( document ).ready(function() {
        if (isLoading == false) {
            isLoading = true;
            if (isDataLoading) {
                load_more(page,group_id);
                page++;
            }
        }
    });
    $(window).scroll(function () {
        if ($(window).scrollTop() + $(window).height() >= $(document).height() - 500) {
            if (isLoading == false) {
                isLoading = true;
                if (isDataLoading) {
                    load_more(page,group_id);
                    page++;
                }
            }
        }
    });
    function load_more(page,group_id) {
        $.ajax({
            url: SITEURL+"/load_more_group_post?page=" + page+"&group_id="+group_id,
            type: "GET",
            dataType: "html",
        }).done(function (data) {
            isLoading = false;
            if (data.length == 0) {
                isDataLoading = false;
                $('#loader').hide();
                return;
            }
            $('#loader').hide();
            $('#postDiv').append(data).show('slow');
            
            const swiper = new Swiper('.swiper-post', {
                // Optional parameters
                loop: true,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }
</script>
<?php } ?>
<script type="text/javascript">
/*Emoji daynamic on posts*/
function emojiFunction(id)
{
    /*emoji*/

    const button = document.querySelector('.emoji-icon'+id);

    const picker = new EmojiButton({position:"auto"});
    picker.on('emoji', emoji => {
        document.querySelector('.posts_comms'+id).value += emoji;
      });
    button.addEventListener('click', () => {
      picker.togglePicker(button);
    });

    //$('.post_comment').text()
    /*emoji*/
}
/*Emoji daynamic on posts*/

    function post_comment_aj(id)
    {
        post_commentid = id;
        var id = $('.post_commen').attr('id');
        var post_comment = $('#'+id).val(); 
        if(post_commentid == 'undefined')
        {}
        else
        {
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({

                  url: "<?php echo base_url(); ?>/add-comment",

                  type: 'post',

                  data: {post_commentid:post_commentid,post_comment:post_comment,[csrfName]:csrfHash},

                  cache: false,

                  success: function(response){
                    //alert('b');
                    $('#show_comm1'+post_commentid).before(response);
                    
                    var count_comm = $('#text_commen'+post_commentid).text();

                    //alert(count_comm);

                    count_comm1 = parseInt(count_comm)+parseInt(1);

                    //$('#text_comment'+post_commentid).text(count_comm1);
                    $('#text_commen'+post_commentid).text(count_comm1)
                    $('#'+id).val('');
                    $('.post_comment').val('');

                  },

            });
        }
    }
    $("body").on("keyup", ".post_comment", function(e){
        if(e.keyCode == 13)
        {
            var post_comment = $(this).val();
            var post_commentid = $(this).attr('id');
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                  url: "<?php echo base_url(); ?>/add-comment",
                  type: 'post',
                  data: {post_commentid:post_commentid,post_comment:post_comment,[csrfName]:csrfHash},
                  cache: false,
                  success: function(response){
                    $('#show_comm'+post_commentid).before(response);
                    $('.post_comment').val('');
                  },
            });


        }

    });

    $("body").on("click", ".showCommBox", function(event){
        var showCommBoxId = $(this).attr('id');
        var id = parseInt(showCommBoxId.replace("showCommBox", ""), 10);
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/comment_from_ajax",
            type: 'get',
            data: {id:id,[csrfName]:csrfHash},
            cache: false,
            success: function(result){
                $('#show_comm_box'+id).html(result);
                $('#commentModal'+id).addClass('show');
                jQuery('#commentModal'+id).modal('show');
                    
            },
        });
    });
    $("body").on("click", ".delete_post", function(event){
        var id = $(this).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
              url: "<?php echo base_url(); ?>/delte-post",
              type: 'post',
              data: {id:id,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                if(response != 0)
                {
                   $('#div'+response).hide();
                   $('#pageMessages4').show();
                    setTimeout(function() {
                        $('#pageMessages4').fadeOut('fast');
                    }, 1000);
                }
              },
        });

    });
    
    $("body").on("click", ".editPost", function(event){
        var id = $(this).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        // $('#myModal').modal('show');
        $.ajax({
            url: "<?php echo base_url(); ?>/get-group-post-detail",
            type: 'post',
            data: {group_id:id,[csrfName]:csrfHash},
            cache: false,
            dataType:'html',
            success: function(response){
                // console.log(response);
                $('#myModal').html(response);
                const swiper = new Swiper('.editSlider', {
                    // Optional parameters
                    loop: true,
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                      },
                  });

                $('#myModal').modal('show');
            },
        });
    });

    $("body").on("click", ".ed_p_img", function(event){
        var ed_p_img = $(this).attr('id');
        var ed_val = $(this).val();
        $(this).parents('.post-img').fadeOut();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
              url: "<?php echo base_url(); ?>/delete-img",
              type: 'post',
              data: {ed_val:ed_val,ed_p_img:ed_p_img,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                if(response == 1)
                {
                    $('#'+ed_p_img).hide();
                    $('.post-img1 #del_p_img'+ed_id).hide();
                }
                return false;
              },
        });
    });
    
</script>
<?php include 'include/footer.php';?>