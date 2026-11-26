<?php 
    include 'include/header.php';
    error_reporting(0);
?>

    <div class="d-flex">

        <?php include 'include/sidebar.php';?> 

        <div class="content w-100">

            <div class="container-fluid p-0 overflow-hidden">
                
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1">
                            <div class="card-body py-5">
                                <h4 class="mb-0 text-center mb-4 mb-sm-5">Create Your Story</h4>
                                <div class="create-story d-flex justify-content-center">
                                    <form method="get" id="form11" action="<?php echo base_url(); ?>/submit-story" class="m-1" enctype="multipart/form-data">
                                        <div class="m-1 st-box">
                                            <label class="fw-500 text-center story-label">
                                                <i class="align-middle fa-image far text-main"></i>
                                                <span class="align-middle d-block">Create a Photo Story</span>
                                                <input type="file" class="d-none" name="story_img" id="story_img" accept="image/*" />
                                                <input type="hidden" name="image_selected" id="image_selected" value="image_selected">
                                                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                                <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                                <input type="hidden" value="<?php echo $detail['verify_status'] ?>" id="verify_status">
                                                <input type="hidden" name="type" id="type" value="">
                                                <input class="btn btn1 w-100 mt-2 d-none" type="submit" name="submit_post" id="submit_story" value="Poste">
                                            </label>
                                        </div>
                                    </form>
                                    <div class="m-1 st-box">
                                        <label class="fw-500 text-center story-label">
                                            <i class="align-middle fa-video fas text-main"></i>
                                            <span class="align-middle d-block">Create a Video Story</span>
                                            <input type="file" class="d-none" name="post_img[]" accept="video/*,image/*">
                                            <input type="hidden" name="image_selected" id="image_selected" value="image_selected">
                                        </label>
                                    </div>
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

    $(document).ready(function(){
        $("#story_img").on('change',function()
        {
            var is_upload = 0;
            var files = $('#story_img')[0].files;
            var file_size = this.files[0].size;
            $(".filearray").empty();
            var file_type = this.files[0].type;
            console.log(file_type);
            var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg"];
            if(!validImageTypes.includes(file_type))
            {
                $('#type').val('');
                $('#pageMessages1').show();
                setTimeout(function() {
                    $('#pageMessages1').fadeOut('fast');
                }, 1000);
            }
            else
            {
                $('#type').val('image');
                for(let i=0;i<this.files.length;++i)
                {
                    let filereader = new FileReader();
                    let $img=jQuery.parseHTML("<img src='' id='delete_im"+i+"'  class='preview_imgs'>");
                    filereader.onload = function(){
                        var str1 = this.result;
                        $("#preview_video").hide();
                        $img[0].src=this.result;
                    };
                    filereader.readAsDataURL(this.files[i]);
                    $(".filearray").append($img);
                }
                $('#submit_story').click();
            }
        });
        $("#form11").on('submit',function(e) 
        { 
            var verify_status = $('#verify_status').val();
            e.preventDefault();
            if(verify_status==1)
            {
                $('#submit_post').hide();
                $('#progress_div').show();
                var file_size = 0;
                var formData = new FormData(this);
                var files = $('#story_img')[0].files;
                var csrfName = $('.txt_csrfname').attr('name'); 
                var csrfHash = $('.txt_csrfname').val();
                var user_id = $('#user_id').val();
                var url = $('#form11').attr('action');
                var post_img1 =  $('#story_img').val();
                var type = $('#type').val();
            
                if(post_img1 == '')
                {
                    var post_img1 = 'image_not_selected';
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.error("", "Image non sélectionnée.");
                }
                else
                {     
                    var file_type = files[0].type;
                    var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg","video/mp4"];
                    if(!validImageTypes.includes(file_type))
                    {
                        toastr.options.positionClass='toast-bottom-right';
                        toastr.error("", "Format invalide.");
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
                              	toastr.options.positionClass='toast-bottom-right';
                				toastr.success("", "histoire mise à jour avec succès.");  
                               	window.location.href = "<?php echo base_url(); ?>/home";
                              },
                           });
                           return false;
                        }
                        else
                        {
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

</script>
<?php include 'include/footer.php';?>