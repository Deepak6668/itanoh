<?php include 'include/header.php';?> 
    
    <div class="d-flex">
        <?php include 'include/sidebar.php';?>

        <div class="content w-100">
            <div class="container-fluid p-0 profile-section">
                <?php include 'include/verify-reminder.php';?>
                <div class="d-flex justify-content-between">
                    <div class="w-50 me-2">
                        <h5 class="mb-3"><a href="javascript:void(0);" class="link text-main" id="show_frnd_list">Liste d'amis</a></h5>
                    </div>
                    <div class="w-50 text-end">
                        <h5 class="mb-3"><a href="javascript:void(0);" class="link" id="show_frnd_req">Demande d'ami</a></h5>
                    </div>
                </div>

                <div class="row g-3" id="frnd_list">
                    <?php
                        if(!isset($friend_list))
                        {
                            ?>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="friend-list">
                                    <div class="txt">
                                        <h5 class="fs-6 mb-1">Pas d'ami!</h5>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        if(isset($friend_list))
                        {
                        foreach($friend_list as $frnds1)
                        {
                                
                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12" id="unfrnd<?php echo $frnds1->user_id;?>">
                        <div class="friend-list">
                            <div class="img1">
                                <a href="<?php echo base_url() . '/' . $frnds1->username; ?>">
                                    
                                    <?php
                                        $profile_pic = $frnds1->profile_pic;
                                        if($profile_pic == null)
                                        {
                                            ?>
                                            <img src="<?php echo base_url();?>/assets/images/user.jpg" alt="" class="img-fluid w-100">
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                                <img src="<?php echo base_url() . '/' . $profile_pic;?>" class="img-fluid w-100" alt="">
                                            <?php
                                        }
                                    ?>
                                </a>
                            </div>
                            <div class="txt">
                                <h5 class="fs-6 mb-1"><a href="<?php echo base_url() . '/' . $frnds1->username; ?>"><?php echo $frnds1->name;?></a></h5>
                                <p class="text-muted mb-1"><?php echo $frnds1->username; ?></p>
                                <div>
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <button value="<?php echo $frnds1->user_id;?>" class="btn btn1 mt-2 w-100 unfriend_req">Ne plus être ami</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                            
                        }
                    }
                    ?>
                </div>


                <div class="row g-3" id="frnd_req">
                    <?php

                        if(isset($friend_re) && $friend_re != '')
                        {
                            $frnd = '';
                        foreach($friend_re as $frnds)
                        {
                                $frnd = $frnds->request_status;
                                if($frnd == 0)
                                {
                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12" id="del_frnd<?php echo $frnds->user_id;?>">
                        <div class="friend-list">
                            <div class="img1">
                                <a href="<?php echo base_url() . '/' . $frnds->username; ?>">
                                    
                                    <?php
                                        $profile_pic = $frnds->profile_pic;
                                        if($profile_pic == null)
                                        {
                                            ?>
                                            <img src="<?php echo base_url();?>/assets/images/user.jpg" alt="" class="img-fluid w-100">
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                                <img src="<?php echo base_url() . '/' . $profile_pic;?>" class="img-fluid w-100" alt="">
                                            <?php
                                        }
                                    ?>
                                </a>
                            </div>
                            <div class="txt">
                                <h5 class="fs-6 mb-1"><a href="<?php echo base_url() . '/' . $frnds->username; ?>"><?php echo $frnds->name;?></a></h5>
                                <p class="text-muted mb-1"><?php echo $frnds->username; ?></p>
                                <div>
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <button value="<?php echo $frnds->user_id;?>" class="btn btn1 mt-2 w-100 confirm_req">Confirmer</button>
                                    <!--<a id="delete_req" value="<?php echo $frnds->user_id;?>" class="btn btn1 btn-light mt-2 w-100 delete_req">Delete</a>-->
                                    <button name="delete_req" id="<?php echo $frnds->user_id;?>" value="<?php echo $frnds->user_id;?>" class="btn btn1 btn-light mt-2 w-100 delete_req">Supprimer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                            }
                        }
                    }
                    ?>
                </div>

                <hr class="hr1 my-5">

            
                <h5 class="mb-3">Les gens que vous connaissez peut-être</h5>
                
                <div class="row g-3">
                <?php
                if(!empty($friend_by))
                {
                    foreach($friend_by as $friend_by1)
                    {
                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                        <div class="friend-list">
                            <div class="img1">
                                
                                <a href="<?php echo base_url() . '/' . $friend_by1->username; ?>">
                                    <?php
                                        $profile_pic = $friend_by1->profile_pic;
                                        if($profile_pic == null)
                                        {
                                            ?>
                                            <img src="<?php echo base_url();?>/assets/images/user.jpg" alt="" class="img-fluid w-100">
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                                <img src="<?php echo base_url() . '/' . $profile_pic;?>" class="img-fluid w-100" alt="">
                                            <?php
                                        }
                                    ?>
                                </a>
                            </div>
                            <div class="txt">
                                <h5 class="fs-6 mb-1">
                                    <a href="<?php echo base_url() . '/' . $friend_by1->username; ?>">
                                        <?php echo $friend_by1->name;?>
                                    </a>
                                </h5>
                                <p class="text-muted mb-1"><?php echo $friend_by1->username;?></p>
                                <div>
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                
                                    <button class="btn btn1 mt-2 w-100 req_sent" id="req_sent<?php echo $friend_by1->user_id;?>" value="<?php echo $friend_by1->user_id;?>">Demande envoyée</button>

                                    <button id="delete_req<?php echo $friend_by1->user_id;?>" value="<?php echo $friend_by1->user_id;?>" class="btn btn1 btn-light mt-2 w-100 delete_req1">Supprimer la demande</button>
                                
                                    <button class="btn btn1 mt-2 w-100 add_friend" id="add_friend<?php echo $friend_by1->user_id;?>" value="<?php echo $friend_by1->user_id;?>" style="display: none;">Ajouter un ami</button>
                        
                                    <button id="remove_frnd<?php echo $friend_by1->user_id;?>" value="<?php echo $friend_by1->user_id;?>" class="btn btn1 btn-light mt-2 w-100 remove_frnd" style="display: none;">Retirer</button>
                                        
                                      
                                </div>
                            </div>
                        </div>
                    </div>
                        <?php
                    }
                }
                if(isset($peope_may_know) && $peope_may_know != '')
                {
                    $sts = '';
                    foreach($peope_may_know as $detail2)
                    {
                        foreach($detail2 as $detail1)
                        {
                            ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-12 " id="re_hide<?php echo $detail1->user_id;?>">
                            <div class="friend-list">
                                <div class="img1">
                                    <a href="<?php echo base_url().'/'.$detail1->username; ?>">
                                        <?php
                                        $profile_pic = $detail1->profile_pic;
                                        if($profile_pic == null)
                                        {
                                            ?>
                                        <img src="<?php echo base_url();?>/assets/images/user.jpg" alt="" class="img-fluid w-100">
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                        <img src="<?php echo base_url() . '/' . $profile_pic;?>" class="img-fluid w-100" alt="">
                                            <?php
                                        }
                                        ?>
                                    </a>
                                </div>
                                <div class="txt">
                                    <h5 class="fs-6 mb-1"><a href="<?php echo base_url() . '/' . $detail1->username; ?>"><?php echo $detail1->name;?></a></h5>
                                    <p class="text-muted mb-1"><?php echo $detail1->username;?></p>
                                    <div>
                                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                        <?php
                                            //$sts = $detail1->request_status;
                                            if($sts == null)
                                            {
                                                ?>
                                                <button class="btn btn1 mt-2 w-100 req_sent" id="req_sent<?php echo $detail1->user_id;?>" value="<?php echo $detail1->user_id;?>" style="display: none;">Demande envoyée</button>

                                                <button id="delete_req<?php echo $detail1->user_id;?>" value="<?php echo $detail1->user_id;?>" class="btn btn1 btn-light mt-2 w-100 delete_req1" style="display: none;">Supprimer la demande</button>
                                            
                                                <button class="btn btn1 mt-2 w-100 add_friend" id="add_friend<?php echo $detail1->user_id;?>" value="<?php echo $detail1->user_id;?>">Ajouter un ami</button>
                                    
                                                <button id="remove_frnd<?php echo $detail1->user_id;?>" value="<?php echo $detail1->user_id;?>" class="btn btn1 btn-light mt-2 w-100 remove_frnd">Retirer</button>
                                                <?php
                                            }
                                            else
                                            {
                                                ?>
                                                
                                                <?php
                                            }
                                        ?>
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                        }

                    }
                }
                ?>
                </div>
            </div>
        </div>

        <div class="message-box">
            <div class="scrollbar">
                

                <div class="inner">
                    <h6 class="text-muted fw-500 mb-4 text-uppercase">Friends</h6>
                    <div class="chatslist">
                        <?php
                            include('friend-list.php');
                        ?>                    
                    </div>
                </div>

               
            </div>

            <div class="search-box2">
                <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">
                <i class="fa-solid fa-search icon d-none d-lg-block"></i>
            </div>
        </div>
    </div>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script> -->

<script type="text/javascript">
    $("document").ready(function(){


        //$("#show_add").hide();
        $('.add_friend').click(function(){

            var $this = $(this);
            var friend_id = $(this).val();
            
            var req_sent = '#req_sent'+friend_id;
            var delete_req = '#delete_req'+friend_id;
            var add_friend = '#add_friend'+friend_id;
            var remove_frnd = '#remove_frnd'+friend_id;

                $.ajax({
                    url: "<?php echo base_url(); ?>/add-friend",
                    type: "GET",
                    data: {friend_id:friend_id
                    },
                    cache: false,
                    success: function(result){
                        if(result == 1)
                        {
                            $(req_sent).show();
                            $(delete_req).show();
                            $(add_friend).hide();
                            $(remove_frnd).hide();
                        }
                    }
                });
        });

        $('.confirm_req').click(function(){
            var confirm_id = $(this).val();

            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                    url: "<?php echo base_url(); ?>/request-confirm",
                    type: "GET",
                    data: {confirm_id:confirm_id,[csrfName]: csrfHash
                    },
                    cache: false,
                    success: function(result){
                        $("#del_frnd"+confirm_id).hide();
                    }
            });
        });

        $('.remove_frnd').click(function(){
            var remove_friend = $(this).val();
            var id_n = this.id;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            var friend_id = $(this).val();

            var req_sent = '#req_sent'+friend_id;
            var delete_req = '#delete_req'+friend_id;
            var add_friend = '#add_friend'+friend_id;
            var remove_frnd = '#remove_frnd'+friend_id;
            
            $.ajax({
                url:"<?php echo base_url();?>/remove-friend",
                type: "get",
                data: {remove_friend:friend_id,[csrfName]: csrfHash},
                cache: false,
                success: function(result){
                    $('#re_hide'+friend_id).hide();
                }
                });
            
        });

        $('.delete_req').click(function(){
            var delete_req = $(this).val();
            var id_n = this.id;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            $.ajax({
                url:"<?php echo base_url();?>/delete-request",
                type: "get",
                data: {delete_req:delete_req,[csrfName]: csrfHash},
                cache: false,
                success: function(result){
                    console.log(result);
                   $('#del_frnd'+id_n).hide();
                }
            });
        });
        
        $('.delete_req1').click(function(){

            var delete_req = $(this).val();
            var $this = $(this);

            var friend_id = $(this).val();

            var hide_request = '#de'+friend_id;
            var add_frd = '#add'+friend_id;

            value = $(hide_request).text();



            var req_sent = '#req_sent'+friend_id;
            var delete_req1 = '#delete_req'+friend_id;
            var add_friend = '#add_friend'+friend_id;
            var remove_frnd = '#remove_frnd'+friend_id;

            

            $.ajax({
                url:"<?php echo base_url();?>/delete-request",
                type: "GET",
                data: {delete_req:delete_req},
                cache: false,
                success: function(result){

                    if(result == 1)
                    {
                        $(req_sent).hide();
                        $(delete_req1).hide();
                        $(add_friend).show();
                        $(remove_frnd).show();
                    }
                }
            });
        });
        
    });
</script>
<script type="text/javascript">
    $("document").ready(function(){
        $('#frnd_req').hide();
        $('#show_frnd_req').click(function(){
            $('#show_frnd_list').removeClass('text-main');
            $('#show_frnd_req').addClass('text-main');
            $('#frnd_list').hide();
            $('#frnd_req').show();
        });

        $('#show_frnd_list').click(function(){
            $('#show_frnd_list').addClass('text-main');
            $('#show_frnd_req').removeClass('text-main');
            $('#frnd_req').hide();
            $('#frnd_list').show();
        });

        $('.unfriend_req').click(function(){
        var unfriend_req = $(this).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                    url: "<?php echo base_url(); ?>/unfriend-request",
                    type: "POST",
                    data: {unfriend_req:unfriend_req,[csrfName]: csrfHash
                    },
                    cache: false,
                    success: function(result){
                        $("#unfrnd"+unfriend_req).hide();
                    }
            });
        });
    });
</script>

<?php include 'include/footer.php';?>