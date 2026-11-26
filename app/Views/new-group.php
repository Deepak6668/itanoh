<?php include 'include/header.php';

error_reporting(0);?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet"/>
<select class="custom-select"  multiple="multiple">
  <option value="a001">Kathmandu</option>
  <option value="a002">Pokhara</option>
  <option value="a003">Lalitpur</option>
</select>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 

        <div class="content w-100">
            <div class="container-fluid p-0">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="w-100 me-2">
                        <h5 class="mb-0"><a href="javascript:void(0);" class="link text-main" id="show_frnd_list">Create group</a></h5>
                    </div>
                   
                </div>

                <div class="row g-3">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                       <div class="pages-box d-flex align-items-center">
                            <div class="me-3">
                                <?php
                                    $cover_pic = $detail['cover_pic'];
                                    if($cover_pic == null)
                                    {
                                        ?>
                                        <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" alt="" class="img-fluid w-100 user">
                                        <?php
                                    }
                                    else
                                    {
                                        ?>
                                            <img src="<?php echo base_url() . '/' . $cover_pic;?>" class="img-fluid w-100 user" alt="">
                                        <?php
                                    }
                                ?>
                            </div>
                            <div class="w-100">
                                <h6 class="mb-0 fw-normal"><?php echo ucwords(strtolower($detail['name']));?>
                                    <span class="float-end text-muted fs-12">Admin</span>
                                </h6>
                            </div>
                        </div>
                        <form class="form form1" action="<?php echo base_url(); ?>/add-group" method="post" enctype="multipart/form-data" >
                            <div class="form-group">
                                <label>Group Name</label>
                                <input type="text" name="group_name" id="group_name" class="form-control">
                            </div>
                            <div>
                                <label>Description</label>
                                <textarea class="form-control" id="description" name="description"></textarea>
                            </div>
                            <div>
                                <label>Cover</label>
                                <input type="file" name="cover" id="cover" class="form-control">
                            </div>
                            <div>
                                <label>Invite Friends</label>
                                <select name="invite[]" id="invite" class="form-control" multiple="">
                                    <option value="">select</option>
                                    <?php
                                    if(isset($friend_list) && $friend_list != '')
                                    {
                                        foreach($friend_list as $friend_val)
                                        { ?>
                                            <option value="<?php echo $friend_val->user_id; ?>">
                                                <?php echo ucwords(strtolower($friend_val->name));?>
                                            </option>
                                        <?php 
                                        } 
                                    }
                                    ?>
                                </select>                            
                            </div>
                            <input type="submit" name="submit" value="Create">
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="message-box">

            <div class="scrollbar">

                <div class="inner">

                    <h6 class="text-muted fw-500 mb-4 text-uppercase">Friends</h6>

                    <?php

                        include('friend-list.php');

                    ?> 

                </div>

            </div>

            <div class="search-box2">

                <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">

                <i class="fa-solid fa-search icon d-none d-lg-block"></i>

            </div>

        </div>
	</div>
<script type="text/javascript">
    $("#invite").select2();
</script>
<?php include 'include/footer.php';?>