<?php include 'include/header.php';

error_reporting(0);?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet"/>
    <div class="d-flex">

        <?php include 'include/sidebar.php';?> 

        <div class="main-div w-100">

            <div class="container-fluid p-0">

                <div class="row">

                    <div class="col-12">
                        <div class="card card1">

                            <div class="card-header">

                                <h5 class="fs-6 mb-0">Create group</h5>

                            </div>

                            <div class="card-body position-relative">
                                <form class="form form1" id="form" method="post" action="<?php echo base_url(); ?>/add-group" enctype="multipart/form-data">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <div class="mb-3">
                                        <label for="" class="form-label fs-14">Group Name</label>
                                        <input type="text" name="group_name" class="form-control" name="">
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label fs-14">Description</label>
                                        <textarea class="form-control" name="description" style="height: 100px;"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label fs-14">Profile Picture</label>
                                        <input type="file" class="form-control" name="cover" style="height: 37px;" accept="image/*">
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label fs-14">Invite Friends</label>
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
                                    <div class="mb-3">
                                        <label for="" class="form-label fs-14"> Group Type</label>
                                        <br>
                                        <input type="radio" name="group_type" value="public" id="public" checked=""> <label for="public" class="form-label fs-14"> Public group (Anyone can see group posts)</label>
                                        <br>
                                        <input type="radio" name="group_type" value="private" id="private"> <label for="private" class="form-label fs-14"> Private group (Only members can see group posts)</label>
                                    </div>
                                    <div class="mb-3">
                                        
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label fs-14">Who can post </label>
                                        <select name="post" id="post" class="form-control">
                                            <option value="admin">Admin Only</option>
                                            <option value="both" selected="">Admin And Members</option>
                                        </select> 
                                    </div>
                                    <div class="text-center mt-3">
                                        <input class="btn btn1 mt-2" id="submit_button" type="submit" name="" value="Create group">
                                    </div>
                                </form>
                                
                            </div>

                        </div>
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





<div id="pageMessages" style="display: none;">

    <div class="alert animated flipInX alert-success alert-dismissible">

        <strong><i class="fa fa-thumbs-up"></i>Post Updated!</strong><p id="show_msg">Thank you for submitting post!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>

    </div>

</div>

<div id="pageMessages1" style="display: none;">

    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Opps!</h4><strong id="show_txt">Something went wrong</strong><p>Please try again!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>

</div>
<script type="text/javascript">
    $("#invite").select2();
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script> 
<script type="text/javascript">
    $(document).ready(function () {
        $('#form').validate({ // initialize the plugin
            rules: {
                group_name: {
                    required: true,
                }
            }
        });
    });
</script>
<?php include 'include/footer.php';?>