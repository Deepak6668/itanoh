<?php include 'include/header.php';
error_reporting(0);?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <?php
        $loginId = session()->id;
        if(empty($profile_data))
        {
        ?>
        <div class="content w-100">
            <div class="container-fluid p-0 profile-section">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1 cover-image overflow-hidden mb-0">
                            <div class="card-body position-relative p-0">
                                <div class="card card1 profile-box">
                                    <div class="card-body text-center text-lg-start">
                                        <div class="row">
                                            <h5 class="fs-18 mb-1">Oops! le profil ne peut pas être visible...</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        }
        else
        {
            $i=1;
        foreach($profile_data as $pdata)
        {
            if($i==1)
            {
        ?>
        <div class="content w-100">
            <div class="container-fluid p-0 profile-section">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1 cover-image overflow-hidden mb-0">
                            <div class="card-body position-relative p-0">
                            <?php if($pdata->cover_pic == null){
                            ?>
                            <img src="<?php echo base_url();?>/assets/images/img1.jpg" alt="" class="img-fluid w-100 img1">
                            <?php }else{ ?>
                            <img src="<?php echo base_url() . '/' . $pdata->cover_pic;?>" alt="" class="img-fluid w-100 img1">   
                            <?php } ?>
                            </div>
                        </div>

                        <div class="card card1 profile-box">
                            <div class="card-body text-center text-lg-start">
                                <div class="row">
                                    <div class="col-lg-8 d-flex align-items-end flex-wrap flex-lg-nowrap justify-content-center">
                                        <div class=" me-lg-3">
                                            <?php
                                            $canStory = !empty($profile_can_view_story) && !empty($profile_has_story);
                                            $storyUid = (int) ($profile_story_user_id ?? $pdata->user_id);
                                            $picSrc = ($pdata->profile_pic == null)
                                                ? base_url().'/assets/images/user.jpg'
                                                : base_url().'/'.$pdata->profile_pic;
                                            if ($canStory) {
                                            ?>
                                            <button type="button" class="itanoh-profile-story img1 mb-3 mb-lg-0 has-story" onclick="storyDetail('<?php echo $storyUid; ?>');" title="Voir la story" aria-label="Voir la story">
                                                <span class="itanoh-profile-story-ring"></span>
                                                <img src="<?php echo $picSrc; ?>" alt="" class="img-fluid">
                                            </button>
                                            <?php } else { ?>
                                            <div class="img1 mb-3 mb-lg-0">
                                                <img src="<?php echo $picSrc; ?>" alt="" class="img-fluid">
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <div class="w-100 protxt">
                                            <h5 class="fs-18 mb-1"><?php echo ucwords(strtolower($pdata->name));?></h5>
                                            <p class="text-muted mb-2"><?php echo $pdata->username;?></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 text-lg-end">
                                        <div class="w-100">
                                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                            <?php
                                            $request = $pdata->request_status;
                                            $reqst_id  = $pdata->request_to;
                                            $u_id = $pdata->user_id;
                                            if($loginId !=$u_id)
                                            {
                                            if($request == null)
                                            {
                                                ?>
                                            <button id="add_friend" class="btn btn1 mt-2 w-100" value="<?php echo $pdata->user_id;?>">Ajouter un ami</button>
                                            <?php
                                            }
                                            elseif($request == 0)
                                            {
                                                if($reqst_id == $u_id)
                                                { ?>
                                            <button class="btn btn1 mt-2 w-100" disabled>Demande envoyée</button>
                                                <?php } else { ?>
                                            <button id="confirm_req" value="<?php echo $pdata->user_id;?>" class="btn btn1 mt-2 w-100">Confirmer</button>
                                                <?php } 
                                                }elseif($request == 1){ ?>
                                            <button id="add_friend" class="btn btn1 mt-2 w-100" value="<?php echo $pdata->user_id;?>" style="display: none;">Ajouter un ami</button>
                                            <a href="<?php echo base_url(); ?>/chats/<?php echo $pdata->code; ?>"  class="btn btn1 mt-2 w-100">Message</a>
                                                <?php }
                                                } ?>
                                        </div>
                                        <?php
                                        if(($pdata->request_status != 1) && ($pdata->request_status != 0))
                                        {
                                        ?>
                                        <a href="#" class="btn btn1 mt-2">Ajouter un ami</a>
                                        <a href="#" class="btn btn1 btn-light mt-2">Message</a>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <?php
                                if($request == 1){
                                ?>
                                <!--<button id="unfriend_req" value="<?php //echo $pdata->user_id;?>" class="btn btn1 mt-2 w-100" style="margin-bottom:4px;">Unfriend</button> -->
                                <!--<br>-->
                                <?php
                                }
                                ?>
                                <div class="card card1 card-rounded">
                                    <?php
                                    if($pdata->bio != null)
                                    {
                                    ?>
                                    <div class="card-header">
                                        <h5 class="mb-0 fs-6">Biographie</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex mb-3">
                                            <div class="w-100">
                                                <p class="mb-0"><?php echo $pdata->bio; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                    <div class="card-header">
                                        <h5 class="mb-0 fs-6">Introduction</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex mb-3">
                                            <div class="me-2">
                                                <p class="mb-0 text-muted"><i class="fas fa-home"></i>  </p>
                                            </div>
                                            <div class="w-100">
                                                <p class="mb-0"><span>Ville natale:</span> <?php if($pdata->place_lives!=""){ echo $pdata->place_lives; }else{ echo "NA"; } ?></p>
                                            </div>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <div class="me-2">
                                                <p class="mb-0 text-muted"><i class="fas fa-map-marker-alt"></i>  </p>
                                            </div>
                                            <div class="w-100">
                                                <p class="mb-0"><span>Localisation actuelle:</span> <?php if($pdata->current_place!=""){ echo $pdata->current_place; }else{ echo "NA"; }?></p>
                                            </div>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <div class="me-2">
                                                <p class="mb-0 text-muted"><i class="fas fa-heart"></i>  </p>
                                            </div>
                                            <div class="w-100">
                                                <p class="mb-0"><span>État civil:</span> <?php if($pdata->m_status!=""){ echo $pdata->m_status; }else{ echo "NA"; }?></p>
                                            </div>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <div class="me-2">
                                                <p class="mb-0 text-muted"><i class="fas fa-briefcase"></i> </p>
                                            </div>
                                            <div class="w-100">
                                                <p class="mb-0"><span>Travaille à:</span> <?php if($pdata->work_edu!=""){ echo $pdata->work_edu; }else{ echo "NA"; } ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php
                                    if($pdata->hobbies != null)
                                    {
                                    ?>
                                    <div class="card-header">
                                        <h5 class="mb-0 fs-6">Loisirs</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex mb-3">
                                            <div class="w-100">
                                                <p class="mb-0">
                                                <?php
                                                $a = str_replace(',', ', ', $pdata->hobbies);
                                                echo ucwords(strtolower($a));
                                                ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <input type="hidden" name="profile_id" id="profile_id" value="<?php echo $pdata->user_id;?>">
                            <div class="col-md-8 mx-auto">
                                <div class="card card1 card-rounded">
                                    <div class="card-header border-0">
                                        <div class="d-flex align-items-center">
                                            <div class="w-100">
                                                <h5 class="mb-0 fs-6">Des postes</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mx-auto posts-box" id="postDiv" style="display: block;">
                                    <div id="show_post"></div>
                                </div>

                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <?php
            }
            $i++;
        }
        }
        ?>
        <div class="message-box">
            <div class="scrollbar">
                
                <div class="inner">
                    <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>
    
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
<script type="text/javascript">
    /*onload*/

    var SITEURL = "<?php echo base_url(); ?>";
    var page = 0;
    var isDataLoading = true;
    var isLoading = false;
    $(window).scroll(function () {
        if($(window).scrollTop()+$(window).height()>=$(document).height()-500) 
        {
            if (isLoading == false) 
            {
                isLoading = true;
                if (isDataLoading) {
                    load_more(page);
                    page++;
                }
            }
        }
    });
    function load_more(page) {
        var profile_id = $('#profile_id').val();
        $.ajax({
            url: SITEURL+"/load_more_profile_post?page=" + page,
            type: "GET",
            data:{profile_id:profile_id},
            dataType: "html",
        }).done(function (data) {
            // console.log(data);
            isLoading = false;
            if (data.length == 0) {
                isDataLoading = false;
                $('#loader').hide();
                return;
            }
            $('#loader').hide();
            $('#postDiv').append(data).show('slow');

            const swiper = new Swiper('.swiper-post', {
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
/*onload close*/
$("document").ready(function(){
    $('#add_friend').click(function(){
        var friend_id = $(this).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

            $.ajax({
                url: "<?php echo base_url(); ?>/add-friend",
                type: "GET",
                data: {friend_id:friend_id,[csrfName]: csrfHash
                },
                cache: false,
                success: function(result){
                    if(result == 1)
                    {
                        $('#add_friend').text('Request Sent');
                        $('#add_friend').prop("disabled",true);
                    }
                }
            });
    });

    $('#confirm_req').click(function(){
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
                    window.location.href= "<?php echo base_url(); ?>/friends";
                }
        });
    });

    $('#unfriend_req').click(function(){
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
                $('#add_friend').show();
                $('#unfriend_req').hide();
            }
        });
    });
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
function like_from_ajax(id)
{
    var like_id = id;
    var like_val = $('#text_like'+id).text();
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
        url: "<?php echo base_url(); ?>/add-like",
        type: "POST",
        data: {like_val:id,[csrfName]:csrfHash},
        cache: false,
        success: function(result){
            if(result == 1)
            {
                if(like_val == 0)
                {
                    countval1 = 1;
                    $('#text_like'+id).text(countval1);
                    $('#text_black'+id).text(countval1);
                }
                else
                {
                    countval1 = parseInt(like_val)+1;
                    $('#text_like'+id).text(countval1);
                    $('#text_black'+id).text(countval1);
                }
                $('.like_ajax').addClass('text-main');
                $('#like_id'+id).addClass('text-main');
            }
            if(result == 0)
            {
                if(like_val != 0)
                {
                    countval1 = parseInt(like_val)-1;
                    $('#text_like'+id).text(countval1);
                    $('#text_black'+id).text(countval1);
                }
                $('.like_ajax').removeClass('text-main');
                $('#like_id'+id).removeClass('text-main');
            }
        }
    });
}
function post_comment_aj(id)
{
    post_commentid = id;
    var id = $('.post_commen').attr('id');
    var post_comment = $('#'+id).val(); 
    if(post_commentid == 'undefined')
    {}
    else
    {
        if(post_comment!="")
        {
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/add-comment",
                type: 'post',
                data: {post_commentid:post_commentid,post_comment:post_comment,[csrfName]:csrfHash},
                cache: false,
                success: function(response){
                    $('#show_comm1'+post_commentid).before(response);
                    var count_comm = $('#text_commen'+post_commentid).text();
                    count_comm1 = parseInt(count_comm)+parseInt(1);
                    $('#text_commen'+post_commentid).text(count_comm1);
                    $('.post_commen').val('');
                    var c = $('.post-body');
                    c.scrollTop(c.prop("scrollHeight"));
                },
            });
        }
    }
}

function post_comment_by_button(id)
{
    var post_comment = $('#'+id).val();
    var post_commentid = id;
    var csrfName = $('.txt_csrfname').attr('name'); 
    var csrfHash = $('.txt_csrfname').val();
    if(post_comment!="")
    {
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
}

$("body").on("keyup", ".post_comment", function(e){
    if(e.keyCode == 13)
    {
        var post_comment = $(this).val();
        var post_commentid = $(this).attr('id');
        var id = post_commentid.split('post_commen')[0];
        post_comment_by_button(id);
    }
});

function storyDetail(id) {
    if (!id) { return; }
    $.ajax({
        url: "<?php echo base_url(); ?>/storyDetail",
        type: 'get',
        data: { id: id },
        cache: false,
        dataType: 'html',
        beforeSend: function () {
            $('#storyLoader').fadeIn();
        },
        success: function (response) {
            $('#StorySlider2').html(response);
            $('#storyModal').modal('show');
        },
        complete: function () {
            $('#storyLoader').fadeOut();
        }
    });
}

</script>

<div id="storyModal" class="modal fade modal1 modal-story" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mx-auto" style="width: 300px;">
        <div class="modal-content">
            <div class="card-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="swiper-div">
                    <div class="swiper swiperStory2">
                        <div class="itanoh-story-progress" id="itanohStoryProgress" aria-hidden="true"></div>
                        <div class="swiper-wrapper" id="StorySlider2"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="storyLoader" class="text-center" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.35);z-index:2000;align-items:center;justify-content:center;">
    <div class="spinner-border text-light" role="status" style="margin-top:40vh;"></div>
</div>

<?php include 'include/footer.php';?>