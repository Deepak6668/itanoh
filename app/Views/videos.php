<?php include 'include/header.php';?> 

    <div class="d-flex">

        <?php include 'include/sidebar.php';?> 



        <div class="content w-100 marketplace-section">

            <div class="container-fluid p-0">
                <?php include 'include/verify-reminder.php';?>
                <h5 class="mb-3">Vidéos</h5>

                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                <div class="row g-3">

                    <?php
                    foreach($like_data as $val)
                    {
                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                        <div class="videos-list">
                            <div class="img">
                                <a href="<?php echo base_url() . '/video/' . $val->v_id;?>" data-id="<?php echo $val->Video_ID; ?>">
                                    <img src="<?php echo base_url() . '/' . $val->img;?>" class="img-fluid w-100 img1" alt="">
                                    <video muted loop>
                                        <source src="<?php echo base_url() . '/' . $val->video_file;?>" type="video/mp4">
                                    </video>
                                </a>
                            </div>
                            <div class="txt">
                                <h5 class="fs-6 mb-1"><a href="<?php echo base_url() . '/video/' . $val->v_id;?>"><?php echo ucfirst($val->title); ?></a></h5>
                                <p class="text-muted mb-0">
                                    <?php if(strlen($val->description) > 50){ echo $str = substr($val->description, 0, 45) . '...'; }else{ echo $val->description; } ?>
                                </p>
                                <div class="post-body">
                                    <div class="d-flex">
                                        <div class="me-3 w-50">
                                            <p class="mb-0 text-muted">
                                            <?php
                                            $arr1 = array();
                                            $logged_id = $detail['user_id'];
                                            if($val->video_id == $val->v_id && $val->like_val == 1 && $val->user_id == $logged_id)
                                            {
                                                array_push($arr1,$val->v_id);
                                            }
                                            ?>
                                            <button class="bg-transparent link like_clic <?php if(in_array($val->v_id,$arr1)) { echo "text-main";}?>" id="video_like<?php echo $val->v_id;?>" value="1">
                                                <i class="fas fa-thumbs-up me-1"></i> Comme (<span id="like_count<?php echo $val->v_id;?>"><?php if(isset($val->count_sum)&& $val->count_sum!=""){ echo $val->count_sum;}else{ echo 0; }?></span>)
                                            </button>                                            
                                            </p>

                                        </div>
                                        <div class="w-50 text-end">
                                            <p class="mb-0 text-muted"><a href="javascript:void(0);" class="link" onclick="shareVideo('<?php echo $val->v_id; ?>')"><i class="fas fa-share me-1"></i> Partager</a></p>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>

                    <?php

                        }

                    ?>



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

                    <!-- <div data-emojiarea data-type="unicode" data-global-picker="false" class="position-relative">

                        <div class="emoji-button d-flex align-items-center fw-500 text-muted create-post-emoji">

                            <i class="far fa-smile me-1 text-main"></i>  Emoji's

                        </div>
 -->
                        <textarea class="form-control" name="post_content" id="post_content101" placeholder="Qu'est-ce qui préoccupe votre esprit, <?php echo ucwords(strtolower($exp[0]));?>?" style="height: 100px;"></textarea>

                   <!--  </div> -->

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

   /* $(".videos-list").mouseover(function() {

        $(this).find('video').get(0).play();

    })



    $(".videos-list").mouseleave(function() {

        $(this).find('video').get(0).pause();

        $(this).find('video').get(0).load();

    })*/
    
    $(document).ready(function () {
        $(".videos-list .img a").hover(
            function () {
                var videoId = $(this).data("id");
                var videoTag = $(this).find("video");
                var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
                var csrfHash = $('.txt_csrfname').val();
                $.ajax({
                    url: "<?php echo base_url(); ?>/get-vimeo-video", // Backend endpoint to return the video URL
                    type: "POST",
                    data: { video_id: videoId,[csrfName]:csrfHash },
                    success: function (response) {
                        if (response!="") {
                            videoTag.find("source").attr("src", response); 
                            videoTag[0].load(); 
                            videoTag.show(); 
                            videoTag[0].play(); 
                        }
                        else
                        {
                            videoTag.show();
                            videoTag[0].play();
                        }
                    },
                    error: function () {
                        console.log("Error fetching video file.");
                    }
                });
            },
            function () {
                var videoTag = $(this).find("video");
                videoTag[0].pause(); // Pause the video
                videoTag.hide(); // Hide the video
            }
        );
    });




    $('.like_clic').click(function(){



        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();



        var like_val = $(this).val();

        var like_id = $(this).attr('id');

        

        var video_id = like_id.replace(/\D/g, "");



        //alert(like_id);



        $.ajax({

          url: "<?php echo base_url();?>/video_like",

          type: 'post',

          data: {video_id:video_id,[csrfName]:csrfHash},

          cache: false,

          success: function(response){

            if(response == 1)

            {

                var like_val = $('#like_count'+video_id).text();

                if(like_val >= 0)

                {

                    var val = parseInt(like_val)+parseInt(response);

                    $('#like_count'+video_id).text(val);

                    $('#video_like'+video_id).addClass('text-main');

                }

            }

            else if(response == 0)

            {

                var like_val = $('#like_count'+video_id).text();

                var val = like_val-1;

                $('#like_count'+video_id).text(val);

                $('#video_like'+video_id).removeClass('text-main');

            }

          },

       });

    });

</script>

<?php include 'include/footer.php';?>