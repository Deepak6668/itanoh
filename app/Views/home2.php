<?php include 'include/header.php';

error_reporting(0);?>

    <div class="d-flex">

        <?php include 'include/sidebar.php';?> 

        <div class="main-div w-100">

            <div class="container-fluid p-0 overflow-hidden">
                <?php include 'include/verify-reminder.php';?>
                <div class="row">

                    <div class="col-lg-8 col-12 order-lg-1">

                        <div class="card card1 cover-image overflow-hidden">

                            <div class="card-body position-relative p-0">

                                <?php
                                $cover_pic = $detail['cover_pic'];
                                if($cover_pic == null)
                                {
                                ?>
                                <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" alt="" class="img-fluid w-100 img1">

                                <?php
                                }
                                else
                                {
                                ?>
                                <img src="<?php echo base_url() . '/' . $cover_pic;?>" class="img-fluid w-100 img1" alt="">
                                <?php
                                }
                                ?>
                                <h5 class="fs-18 wName">Bienvenue, <?php echo ucwords(strtolower($detail['name']));?></h5>
                                <a href="<?php echo base_url();?>/profile" class="edit">Editer le profil</a>
                                <input type="hidden" value="<?php echo $detail['verify_status'] ?>" id="verify_status">
                            </div>
                        </div>
                        <div class="card card1 community-box d-block d-lg-none">
                            <div class="card-body text-center">
                                <div class="img1">
                                <?php
                                $profile_pic = $detail['profile_pic'];
                                if($detail['profile_pic'] == null)
                                {
                                ?>
                                    <img src="<?php echo base_url(); ?>/assets/images/user.jpg" alt="" class="img-fluid">
                                <?php
                                }
                                else
                                {
                                ?>
                                    <img src="<?php echo base_url() .'/'.$detail['profile_pic']; ?>" id="pro_img" alt="" class="img-fluid">
                                <?php
                                }
                                ?>
                                </div>
                                <h5 class="fs-18 mb-1"><?php echo ucwords(strtolower($detail['name'])); ?></h5>
                                <p class="text-muted"><?php echo $detail['username']; ?></p>
                                <hr class="hr1">
                                <div>
                                    <a href="<?php echo base_url();?>/profile" class="btn btn1 mx-1 mt-2">Mon profil</a>
                                </div>
                            </div>
                        </div>
                        <div class="card card1 d-block d-lg-none">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">À propos du groupe</h6>
                                    </div>
                                    <div class="ms-3">
                                        <div class="dropdown dropdown1">
                                            <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="#">Modifier</a></li>
                                                <li><a class="dropdown-item" href="#">Supprimer</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-12">
                                <div class="card card1">
                                    <div class="card-header">
                                        <h5 class="fs-6 mb-0">Créer un message</h5>
                                    </div>
                                    <div class="card-body position-relative">
                                        <form method="get" id="form11" action="<?php echo base_url(); ?>/add-post" class="form form1" enctype="multipart/form-data">
                                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                            <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                            <input type="hidden" name="type" id="type" value="">
                                            <div class="mb-3 d-flex">
                                                <div class="w-75">
                                                    <label class="fw-500">
                                                        <i class="far fa-image text-main fs-4 align-middle me-2"></i><span class="align-middle text-muted">Ajouter une photo/vidéo</span>
                                                        <input type="file" class="d-none" name="post_img[]" multiple="multiple" id="post_img" accept="video/*,image/*" />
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
                                                    <textarea class="form-control" name="post_content" id="post_content" placeholder="Qu'est-ce qui préoccupe votre esprit, <?php echo ucwords(strtolower($exp[0])); ?>?" style="height: 100px;"></textarea>
                                                </div>
                                            </div>
                                            <div class="text-center mt-3">
                                                <input class="btn btn1 w-100 mt-2" type="submit" name="submit_post" id="submit_post" value="Poste">
                                                <span class="btn btn1 w-100 mt-2" style="display: none;" id="progress_div"><img height="10px" src="<?php echo base_url();?>/assets/images/dots.gif" alt=""></span>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row mx-auto" id="postDiv">
                                    <div id="show_post"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal -->
                    </div>


                    <div class="col-lg-4 col-12">
                        <div class="card card1 community-box d-none d-lg-block">
                            <div class="card-body text-center">
                                <div class="img1">
                                <?php
                                    $profile_pic = $detail['profile_pic'];
                                    if($profile_pic == null)
                                    {
                                        ?>
                                        <img src="<?php echo base_url(); ?>/assets/images/user.jpg" alt="" class="img-fluid">
                                        <?php
                                    }
                                    else
                                    {
                                        ?>
                                        <img src="<?php echo base_url() . '/' . $profile_pic;?>" class="img-fluid" alt="">
                                    <?php
                                    }
                                ?>
                                </div>
                                <h5 class="fs-18 mb-1"><?php echo ucwords(strtolower($detail['name'])); ?></h5>
                                <p class="text-muted"><?php echo $detail['username']; ?></p>
                                <hr class="hr1">
                                <div>
                                    <a href="<?php echo base_url();?>/profile" class="btn btn1 mx-1 mt-2">Mon profil</a>
                                </div>
                            </div>
                        </div>
                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">Groupe suggéré</h6>
                                    </div>
                                    <div class="ms-3">
                                        <a href="#" class="text-uppercase text-nowrap text-main fs-12">Voir tout</a>
                                    </div>
                                </div>

                            </div>
                            <?php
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
                                        <h6 class="mb-1 fw-semibold"><?php echo ucwords($suggestion->group_name); ?></h6>
                                        <p class="mb-0 fs-12 text-muted"><i class="fa-circle fas mx-1 opacity-25 text-muted align-middle" style="font-size: 5px;"></i> <?php echo $suggestion_group_members+1; ?> Nombre total de membres</p>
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
                                    </p>
                                </div>
                            </div>
                        <?php
                            }
                        }
                        ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php
            include('friend-list.php');
        ?> 
                    
    </div>

<div id="pageMessages" style="display: none;">

    <div class="alert animated flipInX alert-success alert-dismissible">

        <strong><i class="fa fa-thumbs-up"></i>Message mis à jour !</strong><p id="show_msg">Merci d'avoir soumis le message !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>

    </div>

</div>

<div id="pageMessages1" style="display: none;">

    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong id="show_txt">Quelque chose s'est mal passé</strong><p>Please try again!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>

</div>

<div id="pageMessages3" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Message mis à jour !</strong><p id="show_msg">Merci d'avoir soumis le message !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
</div>

<div id="pageMessages4" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Message supprimé !</strong><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script type="text/javascript">
    $('#pageMessages').hide();
    $('#pageMessages1').hide();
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
        $.ajax({
            url: SITEURL+"/load_more_post?page=" + page,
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
/*onload close*/

$(document).ready(function(){
    $('#post_content').keyup(function()
    {
        var url = $('#post_content').val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val(); // CSRF hash
        $.ajax({
          url: "<?php echo base_url(); ?>/get-metadata",
          type: 'get',
          data: {url:url,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            $('#videoContainer').html(response);
          },
       });
    });

    $("#post_img").on('change',function()
    {
        var is_upload = 0;
        var files = $('#post_img')[0].files;
        var file_size = this.files[0].size;
        $(".filearray").empty();
        var file_type = this.files[0].type;
        console.log(file_type);
        var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg","video/mp4"];
        if (!validImageTypes.includes(file_type))
        {
            $('#type').val('');
            $('#pageMessages1').show();
            setTimeout(function() {
                $('#pageMessages1').fadeOut('fast');
            }, 1000);
        }
        else
        {
            if(file_type == 'video/mp4')
            {
                $('#type').val('video');
                $(".filearray_video").addClass('d-inline-block');
                $(".filearray_video").show();
            }
            else
            {
                $('#type').val('image');
                for(let i=0;i<this.files.length;++i)
                {
                    let filereader = new FileReader();
                    let $img=jQuery.parseHTML("<img src='' id='delete_im"+i+"'  class='preview_imgs'> ");
                    filereader.onload = function(){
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
    $(".edit_img").on('change',function()
    {
        var res = $(this).attr('id');
        var id = res.replace(/\D/g, "");
        var is_upload = 0;
        var files = $('.edit_img')[0].files;
        var file_size = this.files[0].size;

        $("#filearraypost_img"+id).empty();//you can remove this code if you want previous user input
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
            if(file_type != 'video/mp4')
            {
                for(let i=0;i<this.files.length;++i)
                {
                    let filereader = new FileReader();
                    let $img=jQuery.parseHTML("<img src='' id='delete_im1"+i+"' class='preview_imgs'> ");
                    filereader.onload = function(){
                        $img[0].src=this.result;
                    };
                    filereader.readAsDataURL(this.files[i]);
                    $("#filearraypost_img"+id).append($img);
                }
            }
        } 
    });
    $("#form11").on('submit',function(e) 
    {
        
        var verify_status = $('#verify_status').val()
        e.preventDefault();
        if(verify_status==1)
        {
            $('#submit_post').hide();
            $('#progress_div').show();
            var file_size = 0;
            // var fd = new FormData(this);
            var formData = new FormData(this);
            var files = $('#post_img')[0].files;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            var user_id = $('#user_id').val();
            var post_content = $('#post_content').val();
            var url = $('#form11').attr('action');
            var post_img1 =  $('#post_img').val();
            var type = $('#type').val();
        
            if(post_img1 == '')
            {
                var post_img1 = 'image_not_selected';
                $.ajax({
                  url: url,
                  type: 'post',
                  data: {post_content:post_content,post_img1:post_img1,user_id:user_id,[csrfName]:csrfHash,type:type},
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
                if(!validImageTypes.includes(file_type))
                {
    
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
                            // console.log(response);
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
                        // console.log('p');
                        toastr.options.positionClass='toast-bottom-right';
                        toastr.error("", "La taille des fichiers doit être inférieure à 2 Go !",{iconClass:"toast-custom"});
                        $('#show_txt').text('La taille des fichiers doit être inférieure à 2 Go !');
                        $('#post_img').val('');
                        $('.preview_imgs').hide();
                    }
                }
            }
        }
        else
        {
            toastr.options.positionClass='toast-bottom-right';
            toastr.error("", "Veuillez vérifier votre compte.");  
        }
    });
});

function delete_img(id)
{
    $('#delete_im'+id).hide();
    $('#delete_crs'+id).hide();
}

function delete_img1(id)
{
    $('#delete_im1'+id).hide();
    $('#delete_crs1'+id).hide();
}
</script>

<script>
const change = (event) => {
  const link = document.getElementById("post_content");
  link.text = link.text === 'open' ? 'close' : 'open';
  event.preventDefault();
}

$(document).ready(function() {
    $(".posts-box").slice(0, 3).show();
    if ($(".posts-box:hidden").length != 0) {
        $("#load").show();
    }
    $("#load").on("click", function(e) {
        e.preventDefault();
        $(".posts-box:hidden").slice(0, 5).slideDown();
        if ($(".posts-box:hidden").length == 0) {
            $("#load").text("No More Post").fadOut("slow");
        }
    });
    /*edit post*/
    $("body").on("click", ".ed_p_img", function(e){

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
                // alert(response);
                if(response == 1)
                {
                    $('#'+ed_p_img).hide();
                    $('.post-img1 #del_p_img'+ed_id).hide();
                }
                return false;
            },
        });

    });

    $("body").on("click", ".ed_p_img1", function(e){

        var ed_p_img1 = $(this).attr('id');

        var ed_val1 = $(this).val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();

        $.ajax({

              url: "<?php echo base_url(); ?>/delete-img",

              type: 'post',

              data: {ed_val:ed_val1,ed_p_img:ed_p_img1,[csrfName]:csrfHash},

              cache: false,

              success: function(response){
                if(response == 1)
                {
                    $('#del_p_im'+ed_val1).hide();
                }
              },

        });

    });
    $("body").on("click", ".ed_p_img3", function(e){
        var ed_p_img1 = $(this).attr('id');
        var ed_val1 = $(this).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/delete-img",
            type: 'post',
            data: {ed_val:ed_val1,ed_p_img:ed_p_img1,[csrfName]:csrfHash},
            cache: false,
            success: function(response){
            },
        });
    });
    $(".edit_post11").on('submit',function(e) {
        var ed_id = $(this).attr('id');
        e.preventDefault();
        var file_size = 0;
        var formData = new FormData(this);
        var files = $('#post_img'+ed_id)[0].files;
        var csrfName = $('.txt_csrfname').attr('name'); 
        var csrfHash = $('.txt_csrfname').val(); 
        var post_content = $('#post_content'+ed_id).val();
        var url = $("#"+ed_id).attr('action');
        var post_img1 =  $('#post_img'+ed_id).val();
        if(post_img1 == '')
        {
            var post_img1 = 'image_not_selected';
            $.ajax({
              url: url,
              type: 'post',
              data: {post_content:post_content,post_img1:post_img1,ed_id:ed_id,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                $('#myModal'+ed_id).modal('hide');
                $('#div'+ed_id).show();
                $('.txt'+ed_id+' p').hide();
                $('.txt'+ed_id).html(response);
                $("#show_msg").text('post updated successfully...');
                $("#pageMessages").show();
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
                $("#show_txt").text("Ce format de fichier n'est pas pris en charge...");
                $("#pageMessages1").show();

                setTimeout(function() {

                    $('#pageMessages1').fadeOut('fast');

                }, 1000);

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

                            $('#myModal'+ed_id).modal('hide');

                            $('#div'+ed_id).show();

                            $("#div"+ed_id).html(response);

                            const swiper = new Swiper('.editSlider', {

                                // Optional parameters

                                loop: true,

                                pagination: {

                                    el: ".swiper-pagination",

                                    clickable: true,

                                  },

                              });



                            $("#show_msg").text("Message mis à jour avec succès...");

                            $("#pageMessages").show();

                            setTimeout(function() {

                                $('#pageMessages').fadeOut('fast');

                            }, 1000);

                          },

                       });

                       return false;

                    }

                    else

                    {

                        $('#post_img').val('');

                        $('.preview_imgs').hide();

                        $("#show_txt").text("La taille du fichier ne dépasse pas 2 Go...");

                        $("#pageMessages1").show();

                        

                        setTimeout(function() {

                            $('#pageMessages1').fadeOut('fast');

                        }, 1000);
                }

            }

        }
    });
});

</script>
<script>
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
                $('.commentModal ').modal('hide');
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
    $.ajax({
        url: "<?php echo base_url(); ?>/get-group-post-detail",
        type: 'post',
        data: {group_id:id,[csrfName]:csrfHash},
        cache: false,
        // dataType:'html',
        success: function(response){
            $('#myModal').html(response);
            $('#myModal').modal('show');
        },
    });
});

</script>
<?php include 'include/footer.php';?>