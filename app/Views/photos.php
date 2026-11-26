<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100">
            <div class="container-fluid p-0">
                <?php include 'include/verify-reminder.php';?>
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1">
                            <div class="card-header border-0 pb-1">
                                <h5 class="mb-0 fs-18">Toutes les photos</h5>
                            </div>
                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                            <div class="card-body">
                                <div class="row g-3">
                                    <?php
                                    $i= 1;
                                    $k=0;
                                    foreach($users_imgs as $val)
                                    {
                                        $extension = pathinfo($val,PATHINFO_EXTENSION);
                                        if(file_exists($val) && $val != '' && !empty($val) && $extension != 'mp4')
                                        {
                                            if($type[$k]=='post_img')
                                            {
                                                $post_ids = $post_id[$k];
                                                ?>
                                            <div class="col-xl-4 col-md-4 col-sm-6 col-12">
                                                <div class="photos-box">
                                                    <a href="javascript:void(0);" class="showCommBox" id="showCommBox<?php echo $post_ids; ?>">
                                                        <img src="<?php echo base_url() . '/' . $val ?>" class="img-fluid img1">
                                                    </a>
                                                </div>
                                                <div id="show_comm_box<?php echo $post_ids; ?>"></div>
                                            </div>
                                            
                                                <?php
                                            }
                                            else
                                            {
                                                $post_ids = 0;
                                                ?>
                                        <div class="col-xl-4 col-md-4 col-sm-6 col-12 photoDiv<?php echo $i; ?>">
                                            <div class="photos-box">
                                                <a data-fancybox="photos" data-src="<?php echo base_url() . '/' . $val ?>">
                                                    <img src="<?php echo base_url() . '/' . $val ?>" class="img-fluid img1">
                                                </a>
                                            </div>
                                        </div>
                                                <?php
                                            }
                                          $i++;  }
                                        $k++; }
                                    ?>

                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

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
                <input type="text" class="form-control" placeholder="Recherche" fdprocessedid="7o5ggc">
                <i class="fa-solid fa-search icon d-none d-lg-block"></i>
            </div>
        </div>
    </div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js" integrity="sha512-9UR1ynHntZdqHnwXKTaOm1s6V9fExqejKvg5XMawEMToW4sSw+3jtLrYfZPijvnwnnE8Uol1O9BcAskoxgec+g==" crossorigin="anonymous"></script>

<script type="text/javascript">
$(document).ready(function(){        
  var tagInputEle = $('#tags-input');
  tagInputEle.tagsinput();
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
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
              url: "<?php echo base_url(); ?>/add-comment",
              type: 'post',
              data: {post_commentid:post_commentid,post_comment:post_comment,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                //alert(response);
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
                $('.cmt-scroll').scrollTop($('.cmt-scroll')[0].scrollHeight);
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
        console.log(showCommBoxId);
        var id = parseInt(showCommBoxId.replace("showCommBox", ""), 10);
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/comment_from_ajax",
            type: 'get',
            data: {id:id,[csrfName]:csrfHash},
            cache: false,
            success: function(result){
                console.log(result);
                $('#show_comm_box'+id).html(result);
                $('#commentModal'+id).addClass('show');
                jQuery('#commentModal'+id).modal('show');
                // $('.cmt-scroll').scrollTop($('.cmt-scroll')[0].scrollHeight);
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