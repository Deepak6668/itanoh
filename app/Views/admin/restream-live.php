<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin | Itanoh social community</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/vendors/css/vendor.bundle.base.css">
    <!-- Layout styles -->
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/style.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/custom.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/responsive.css">
    
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/livestyle.css">
    
    <!-- End layout styles -->
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>/assets/images/favicon.png">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.2.3/animate.min.css">
    <!-- font-icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.css">


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!--sweet alert-->
    <link data-require="sweet-alert@*" data-semver="0.4.2" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <style type="text/css">
      .d-none{
        display: none;
      }
      .not-found{
        background-color: white;
        height: 100px;
      }
      .not-found h5{
        padding:38px;
      }
    </style>
    <!--sweet alert-->
</head>
<body>
    <div>
        <div class="liveEvents-header">

           <div class="container-fluid position-relative">

               <img src="<?php echo base_url();?>/assets/images/logo.png" alt="" class="img-fluid d-block mx-auto logo">
               <a href="<?php echo base_url();?>/admin/home" class="btn btn-danger back-button" id="back_button">Stop &amp; Back to Admin</a>
           </div>

        </div>
        
        <section class="liveEvents-section">

            <div class="container-fluid h-100">

                <div class="row h-100">

                    <div class="col-12 col-lg-8 col-xl-9 h-100 order-lg-1 mb-4 mb-lg-0">

                        <div class="video-box">
                            <div id="local" class="d-flex p-1 justify-content-center rounded local shadow-lg ">
                                <?php

                                if(empty($stream_id) && $stream_id == '')
                                {
                                ?>
                                    <iframe src="https://player.restream.io/?token=b34c357215134bc38f535bd6fa88ec71&amp;vwrs=1" allow="autoplay" allowfullscreen="" frameborder="0" style="width:100%;height:100%;"></iframe>
                                <?php
                                }
                                ?>

                                <?php
                                    //print_r($stream_id); die;
                                    if(isset($stream_id->iframe) && !empty($stream_id->iframe))
                                    {
                                ?>
                                    <?php echo $stream_id->iframe;?>
                                <?php 
                                }
                                else if(isset($stream_id->file))
                                {
                                    ?>
                                         <video width="998" height="462" controls>
                                          <source src="<?php echo base_url() . '/' . $stream_id->file;?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                        </video> 
                                    <?php
                                }
                                
                               ?>
                            </div>
                                                    <div id="remote" class="d-flex p-1 justify-content-center rounded remote shaow-lg ">
                               
                                
                            </div>

                            <!-- <div class="d-flex controlBtn justify-content-center">

                                <div class="controlSection" onclick="viewerList();">

                                    <i class="fa fa-eye me-3" aria-hidden="true"></i><span id="viewerCount">84</span>

                                </div>


                            </div> -->

                        </div>

                    </div>

                    <div class="col-12 col-lg-4 col-xl-3 h-100">

                        <div class="comment-box">

                            <div class="comment-top">

                                <h5 class="mb-0">

                                    <span id="cmnt-count">0</span> Comments

                                </h5>

                            </div>

                            <div class="comment-body scrollbar" id="cmnt">
                                <?php
                                    if(!empty($stream_comment) && isset($stream_comment))
                                    {
                                        //echo count($stream_comment); die;
                                        foreach($stream_comment as $val)
                                        {
                                            if(isset($user_id) && $val->user_id == $user_id)
                                            {
                                            ?>
                                                <div class="resmsg">
                                                    <div class="msg-box">
                                                        <p class="mb-0"><?php echo $val->stream_comment;?></p>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            else
                                            {
                                                ?>
                                                <div class="sendmsg">
                                                    <div class="msg-box">
                                                    <p class="mb-0"><?php echo $val->stream_comment;?></p>
                                                </div>
                                            </div>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                                
                                
                                
                                
                            </div>

                            <div class="comment-bottom" id="comment-form">

                                <!-- style="display: none;" -->

                                <div class="input-box">

                                    <input class="form-control video_comment" name="video_comment" id="video_comment" placeholder="Écrire un commentaire..." fdprocessedid="px5gnr">

                                    <?php
                                    //echo $stream_id->id;
                                        if(isset($stream_id->id))
                                        {
                                    ?>
                                    <input type="hidden" name="stream_id" id="stream_id" value="<?php echo $stream_id->id;?>">
                                    <?php 
                                        }
                                    ?>
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                                    <!-- <input type="text" id="comment" class="form-control" placeholder="Entrer votre Message..."> --> 

                                    <?php
                                        if(isset($stream_id->id))
                                        {
                                    ?>
                                    <button type="button" onclick="send_comment(<?php echo $stream_id->id;?>);" id="send_comment" class="btn btn-send" fdprocessedid="4o50d"><i class="fa fa-paper-plane"></i></button>
                                    <?php 
                                        }
                                    ?>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>
    </div>
        
</body>
</html>


<script type="text/javascript">
function send_comment()
{
var stream = $('#stream_id').val();
//alert(stream);
// var stream = 8;

var comment = $('#video_comment').val();

var count = $('#cmnt-count').text();

var tc = parseInt(count)+1;


if(comment != "" && stream != "")
{
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();

    $.ajax({
          url: "<?php echo base_url(); ?>/admin/stream-comment",
          type: 'post',
          data: {video_comment:comment,stream_id:stream,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
              //alert(response);
              $('#video_comment').val('');
              $('#cmnt').html(response);
              var c = $('.comments-body');
              c.scrollTop(c.prop("scrollHeight"));
          },
    });
}
}
</script>