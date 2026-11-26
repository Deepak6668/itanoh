<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <?php include 'include/verify-reminder.php';?>
                <h5 class="mb-3"><?php echo ucfirst($video->title);?></h5>
                <div class="row g-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="videos-list posts-box video-page d-block">  
                            <video muted loop controls="" style="width: 100%;max-height: 550px;background: #000;" <?php if($video->img!=""){ ?>poster="<?php echo base_url().'/'.$video->img; ?>"<?php } ?>>
                                <?php if(isset($video->videoUrl)){ ?>
                                <source src="<?php echo $video->videoUrl; ?>" type="video/mp4">
                                <?php }else{ ?>
                                <source src="<?php echo base_url().'/'.$video->video_file; ?>" type="video/mp4">
                                <?php } ?>
                                Your browser does not support the video tag.
                            </video>
                            <div class="txt">
                                <h5 class="fs-6 mb-1"><a href="#"><?php echo ucwords(strtolower($video->title));?></a></h5>
                                <p class="text-muted mb-0">
                                    <?php echo $video->description; ?>
                                </p>
                                <?php
                                if(isset($video->video_id) && $video->video_id != '')
                                {
                                ?>
                                <input type="hidden" name="video_id" id="video_id" value="<?php echo $video->id;?>">
                                <?php
                                }
                                ?>
                                <input type="hidden" name="video_id" id="video_id" value="<?php echo $video->id;?>">
                            </div>
                            <div class="post-body">
                                <div class="d-flex">
                                    <div class="me-3 w-50">
                                        <p class="mb-0 text-muted">
                                            <?php
                                                if(isset($video->user_id) && $video->user_id != '')
                                                {
                                                $u_id = $video->user_id;
                                                $logged_id = $detail['user_id'];
                                                $arr1 = array();
                                                if(isset($like_data))
                                                {
                                                    foreach($like_data as $val)
                                                    {
                                                        array_push($arr1, $val->user_id);
                                                    }
                                                }
                                                if($video->val == 1)
                                                {
                                            ?>
                                                <button class="bg-transparent link like_clic <?php if(in_array($logged_id,$arr1)){echo "text-main";}?>" id="video_like" value="1">
                                            <?php
                                                }
                                            }
                                            else
                                            {?>
                                                <button class="bg-transparent link like_clic" id="video_like" value="1">
                                            <?php
                                            }
                                            ?>
                                            <i class="fas fa-thumbs-up me-1"></i> Comme (<?php echo "<span id='like_count'>".$like_val->like_val."</span>";?>)
                                        </button>
                                        <i class="fas fa-eye me-1"></i> Voir  (<?php echo $viewCount; ?>)
                                        </p>
                                      
                                    </div>

                                    <div class="w-50 text-end">

                                        <p class="mb-0 text-muted"><a href="javascript:void(0);" class="link" onclick="shareVideo('<?php echo $video->id; ?>')"><i class="fas fa-share me-1"></i> Partager</a></p>

                                    </div>

                                </div>

                            </div>

                            <div id="cmnt"></div>

                            <div class="post-body">

                            <div class="d-flex mt-3">

                                <div class="img1 me-2">

                                    <a href="javascript:void(0);">

                                    <?php

                                        if($detail['user_id'])

                                        {

                                            if($detail['profile_pic']!="")

                                            {

                                                $img =  base_url().'/'.$detail['profile_pic'];

                                            }

                                            else

                                            {

                                                $img =  base_url().'/assets/images/user.jpg'; 

                                            }

                                            ?>

                                            <img src="<?php echo $img; ?>" alt="" class="img-fluid">

                                            <?php

                                        }

                                        else

                                        {

                                            ?>

                                               <img src="<?php echo base_url();?>/assets/images/user.jpg" alt="" class="img-fluid"> 

                                            <?php

                                        }

                                    ?>

                                    </a>

                                </div>

                                <div class="w-50 form form1">

                                    



                                <div data-emojiarea data-type="unicode" data-global-picker="false" class="position-relative">

                                    <input class="form-control post_comment" name="post_comment" id="post_comment" placeholder="Écrire un commentaire...">

                                    <div class="emoji-button comment-emoji">&#x1f604;</div>

                                </div>



                                    <p class="text-muted fs-12 mb-0 mt-1 ms-3">Appuyez sur Entrée pour publier.</p>

                                </div>

                            </div>

                                   

                        </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <div class="d-block d-lg-none">

            <div class="message-box">

                <div class="scrollbar">



                    <div class="inner">

                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>

        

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

    </div>

<!-- share to feed -->

<div id="share_video" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

      <div class="modal-content">

        <div class="modal-header align-items-center">

            <h5 class="modal-title" id="modalBasicLabel">Écrire un message</h5>

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        <div class="modal-body">

            <form method="get" id="form101" action="<?php echo base_url(); ?>/add-post" class="form form1" enctype="multipart/form-data">

                <input type="hidden" name="video_id" id="video_id" >

                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">

                <div id="video-preview"></div>

                <div class="mb-3">

                    <?php $exp = explode(' ',$detail['name']);?>

                    <div data-emojiarea data-type="unicode" data-global-picker="false" class="position-relative">

                        <div class="emoji-button d-flex align-items-center fw-500 text-muted create-post-emoji">

                            <i class="far fa-smile me-1 text-main"></i>  Emoji's

                        </div>

                        <textarea class="form-control" name="post_content" id="post_content101" placeholder="Qu'est-ce qui préoccupe votre esprit, <?php echo ucwords(strtolower($exp[0]));?>?" style="height: 100px;"></textarea>

                    </div>

                </div>

            </form>

        </div>

        <div class="modal-footer">

            <div class="text-center mt-3">

                <a class="btn btn1 mt-2" href="javascript:void(0);" onclick="shareVideos();">Partager</a>

            </div>

        </div>

      </div>

    </div>

</div>



<script type="text/javascript">
    $('#video_like').click(function(){
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        var video_like = $(this).val();
        var video_id = $('#video_id').val();
        $.ajax({
          url: "<?php echo base_url();?>/video_like",
          type: 'post',
          data: {val:video_like,video_id:video_id,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            if(response == 1)
            {
                var like_val = $('#like_count').text();
                var val = parseInt(like_val)+parseInt(video_like);
                $('#like_count').text(val);
                $('#video_like').addClass('text-main');
            }
            else
            {
                var like_val = $('#like_count').text();
                if(like_val != 1 || like_val != 0)
                {
                    var val = like_val-1;
                    $('#like_count').text(val);
                    $('#video_like').removeClass('text-main');
                }
            }
          },
       });
    });

    $('.post_comment').keyup(function(e){
        if(e.keyCode == 13)
        {
            var post_comment = $(this).val();
            if(post_comment!="")
            {
                var video_id = $('#video_id').val();
                var csrfName = $('.txt_csrfname').attr('name');
                var csrfHash = $('.txt_csrfname').val();
                $.ajax({
                    url: "<?php echo base_url(); ?>/add-videocomment",
                    type: 'post',
                    data:{video_id:video_id,post_comment:post_comment,[csrfName]:csrfHash},
                    cache: false,
                    success: function(response){
                        $('#post_comment').val('');
                    },
                });
            }
        }
    });
</script>

<?php

    if(isset($video->id) && $video->id != '')

    {

?>

<script type="text/javascript">

$(document).ready(function() {

    setInterval(function(){

        var ca_id = "<?php echo $video->id;?>";

        var divid = $('.comment-text').children().last().attr('id');

        var divid = $('.comme').children().last().attr('id');
        // console.log(divid);

        if(divid!=undefined)

        {

            div = divid;

        }else{

            div = 0;

        }
        console.log(div);
        // console.log(ca_id);
        
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();

        $.ajax({

            url: '<?php echo base_url();?>/get_videopage_comment',

            type:'POST',

            data:{video_id:ca_id,comment_id:div,[csrfName]:csrfHash},

            success:function(response){
                // console.log(response);
                if(response !="")

                {

                    $('#cmnt').append(response);

                    $('#cmnt').scrollTop($('#cmnt')[0].scrollHeight);

                }

            },error: function (data) {

              // console.log(data);

            }

        })

    }, 1000);

});

</script>

<?php

    }

?>

<?php include 'include/footer.php';?>