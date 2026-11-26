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
        <?php include 'include/sidebar.php';
        
        if(isset($event->banner_img) && $event->banner_img!="")
        {
            $group_img = base_url().'/'.$event->banner_img;
        }
        else
        {
            $group_img = base_url().'/assets/images/img1.jpg';
        }
        ?>
        <div class="main-div w-100">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-lg-8 col-12 order-lg-1">
                        <div class="card card1 cover-image overflow-hidden">
                            <div class="card-body position-relative p-0">
                                <?php 
                                if($group->cover!=""){ ?>
                                    <img src="<?php echo base_url().'/'.$event->banner_img; ?>" alt="" class="img-fluid w-100 img1">
                                <?php
                                }
                                ?>
                            </div>
                        </div>

                        <div class="card card1 community-box d-block d-lg-none">
                            <div class="card-body text-center">
                                <div class="img1">
                                    <img src="<?php echo $group_img; ?>" alt="" class="img-fluid logoimg">
                                </div>
                                <h5 class="fs-18 mb-1"><?php echo $event->title; ?></h5>

                                <hr class="hr1">
                                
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
<!-- modal -->
<div id="editgroup" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header align-items-center">
            <h5 class="modal-title" id="modalBasicLabel">Edit Group Detail</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="card-body">
            <form action="<?php echo base_url(); ?>" method="post" id="form" class="form form1">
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
            </form>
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

    const picker = new EmojiButton();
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

        function show_members(group_id) {
            $.ajax({
                url: '<?php echo base_url(); ?>/get-members-list',
                type: 'get',
                dataType: "html",
                data: {group_id:group_id},
                success: function(response){
                    $('#postDiv').hide();
                    $('#dynamicDiv').html(response);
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

    const picker = new EmojiButton();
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