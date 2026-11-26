<?php include 'include/header.php';?> 
    <div class="d-flex">
        <div class="sidebar scrollbar">
            <ul class="nav flex-column nav1">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url();?>/home"><i class="fas fa-th-large"></i> All</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url();?>/search/people/<?php echo $keyword; ?>"><i class="fas fa-users"></i> People</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url();?>/search/group/<?php echo $keyword; ?>"><i class="far fa-play-circle"></i> Group</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url();?>/search/marketplace/<?php echo $keyword; ?>"><i class="fas fa-image"></i> Marketplace</a>
                </li>
            </ul>
        </div> 
        <div class="main-div w-100">
            <div class="container-fluid p-0 profile-section">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1 cover-image overflow-hidden mb-0">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="w-100">
                                        <h5 class="mb-0 fs-18">Search Result</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                <?php
                $flag = 0;
                if(!empty($people))
                {
                    foreach($people as $people)
                    {
                $flag = 1;

                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                        <div class="friend-list">
                            <div class="img1">
                                <a href="<?php echo base_url() . '/' . $people->username; ?>">
                                    <?php
                                    $profile_pic = $people->profile_pic;
                                    if($profile_pic == null)
                                    {?>
                                    <img src="<?php echo base_url();?>/assets/images/user.jpg" alt="" class="img-fluid w-100">
                                    <?php }else{ ?>
                                    <img src="<?php echo base_url() . '/' . $profile_pic;?>" class="img-fluid w-100" alt="">
                                    <?php } ?>
                                </a>
                            </div>
                            <div class="txt">
                                <h5 class="fs-6 mb-1">
                                    <a href="<?php echo base_url() . '/' . $people->username; ?>">
                                        <?php echo $people->name;?>
                                    </a>
                                </h5>
                                <p class="text-muted mb-1"><?php echo $people->username;?></p>
                            </div>
                        </div>
                    </div>
                        <?php
                    }
                }?>
                <?php
                if(!empty($group))
                {
                    foreach($group as $mygr)
                    {
                $flag = 1;

                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                        <div class="group-boxs">
                            <div class="img1">
                                <a href="<?php echo base_url(); ?>/group-info/<?php echo $mygr->group_id; ?>">
                                    <?php if($mygr->group_cover!=""){ ?>
                                    <img src="<?php echo base_url(); ?>/<?php echo $mygr->group_cover; ?>" class="img-fluid w-100" alt="">
                                <?php }else{ ?>
                                    <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                <?php } ?>
                                </a>
                            </div>
                            <div class="txt">
                                <h5 class="fs-6 mb-1"><a href="<?php echo base_url(); ?>/group-info/<?php echo $mygr->group_id; ?>"><?php echo ucfirst($mygr->group_name); ?></a></h5>
                                <div>
                                    <a href="<?php echo base_url(); ?>/group-info/<?php echo $mygr->group_id; ?>" class="btn btn1 mt-3 w-100">Visit group</a>
                                </div>
                            </div>
                        </div>
                    </div>
                        <?php
                    }
                }?>
                <?php
                if(isset($product) && !empty($product))
                {
                    foreach($product as $val)
                    {
                $flag = 1;

                        $ex = explode(',',$val->pro_img);
                ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                        <div class="marketplace-box">
                            <div class="img1">
                                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                <a href="<?php echo base_url() . '/product/' . $val->id ; ?>">
                                <?php if($val->pro_img == ''){ ?>
                                    <img src="<?php echo base_url();?>/assets/images/img1.jpg" class="img-fluid img1 w-100">
                                <?php }else{ ?>
                                    <img src="<?php echo base_url() . '/' . $ex[0];?>" class="img-fluid img1 w-100">
                                <?php } ?>
                                </a>
                            </div>
                            <div class="txt">
                                <a href="<?php echo base_url().'/product/'.$val->id ; ?>">
                                <h5 class="fs-6 mb-2"><?php echo ucwords(strtolower($val->title));?></a></h5>
                                <input type="hidden" class="quantity" name="quantity" id="quantity" value="1">
                                <?php if($val->discounted_price != ''){ ?>
                                <h5 class="mb-0">$<?php echo $val->discounted_price;?> 
                                    <del class="fs-6 fw-normal small text-muted">$<?php echo $val->price;?></del>
                                    <input type="hidden" class="price_val" name="price" id="price<?php echo $val->id;?>" value="<?php echo $val->discounted_price;?>">
                                </h5>
                                <?php }else{ ?>
                                <h5 class="mb-0">$<?php echo $val->price;?> 
                                </h5>
                                <input type="hidden" name="price" id="price<?php echo $val->id;?>" value="<?php echo $val->price;?>">
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                }
                if($flag==0)
                {
                    ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <center><h6>Result not found.</h6></center>
                    </div>
                    <?php
                }
                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'include/footer.php';?>