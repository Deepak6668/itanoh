<?php
error_reporting(E_ALL); 

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Origin: ' . base_url());
ini_set('display_errors', 1);
?>
<!DOCTYPE html>

<html>



<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Social</title>

  <!--<link rel="icon" href="images/icon.png">-->



  <link href="<?php echo base_url() . '/admin-assets/css/livestyle.css'?>" rel="stylesheet">



  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>



  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />



  <!-- Swiper's -->

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

  <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

  <!--Emojis--->
    <link rel="stylesheet" href="https://dev-zilla.com/projects/urmila/social/assets/emoji/css/reset.css">
    <link rel="stylesheet" href="https://dev-zilla.com/projects/urmila/social/assets/emoji/css/style.css">
    <script src="https://dev-zilla.com/projects/urmila/social/assets/emoji/js/jquery.emojiarea.js"></script>
  <!--Emojis--->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css" integrity="sha256-BtbhCIbtfeVWGsqxk1vOHEYXS6qcvQvLMZqjtpWUEx8=" crossorigin="anonymous">

<style type="text/css">

    

.modal1 .modal-content {

    background: #111111;

    color: #fff;

}



.modal1 .modal-header {

    border-color: rgb(255 255 255 / 10%);

}



.modal1 button.close {

    background: transparent;

    border: 0;

    color: #fff;

    font-size: 35px;

    margin: 0;

    padding: 0;

    line-height: 1;

}





.modal1 ul {

    padding: 0;

}



.modal1 ul li {

    list-style: none;

    margin-bottom: 20px;

    display: flex;

    align-items: center;

}



.modal1 ul li .cimg {

    margin-right: 15px;

}



.modal1 ul li .cimg img {

    width: 45px;

    min-width: 45px;

    height: 45px;

    border-radius: 50%;

    object-fit: cover;

}

</style>

</head>



<body>

    <div class="">

        <div class="liveEvents-header">

           <div class="container-fluid">
               <img alt="image" src="<?php echo base_url() . '/assets/images/logo.png';?>" class="img-fluid d-block mx-auto logo">

           </div>

        </div>

        

        <section class="liveEvents-section">

            <div class="container-fluid h-100">

                <div class="row h-100">

                    <div class="col-12 col-lg-8 col-xl-9 h-100 order-lg-1 mb-4 mb-lg-0">

                        <div class="video-box">

                            <div id="local" class="d-flex p-1 justify-content-center rounded local shadow-lg ">

                            </div>

                            <div id="remote" class="d-flex p-1 justify-content-center

                                    rounded remote shaow-lg ">

                            </div>

                            <div class="d-flex controlBtn justify-content-center">

                                <div class="controlSection" onclick="viewerList();">

                                    <i class="fa fa-eye me-3" aria-hidden="true"></i><span id="viewerCount">0</span>

                                </div>

                                <div class="controlSection">

                                    <i class="fa fa-video-camera me-3" id="btnCam" aria-hidden="true"></i>

                                    <i class="fa fa-arrow-down small" onclick="showCam()" aria-hidden="true"></i>

    

                                    <div id="camList" onchange="changeCamera()"></div>

    

                                </div>

                                <div class="controlSection">

                                    <i class="fa fa-microphone me-3" id="btnMic" aria-hidden="true"></i>

                                    <i class="fa fa-arrow-down small" onclick="showMic()" aria-hidden="true"></i>

                                    <div id="micList" onchange="changeMic()"></div>

                                </div>

                                <div class="controlSection">

                                    <i class="fa fas fa-phone" id="btnPhone" aria-hidden="true"></i>

                                </div>

                                <div class="controlSection">

                                    <i class="fa fas fa-expand" id="" aria-hidden="true"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-12 col-lg-4 col-xl-3 h-100">

                        <div class="comment-box">

                            <div class="comment-top">

                                <h5 class="mb-0 text-white">

                                    <span id="cmnt-count">0</span> Comments

                                </h5>

                            </div>

                            <div class="comment-body scrollbar"  id="cmnt">

                            </div>

                            <div class="comment-bottom" id="comment-form" >

                                <!-- style="display: none;" -->

                                <div class="input-box">

                                    <input type="hidden" name="stream_id" id="stream_id">
                                    
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                                    <input type="text" id="comment" class="form-control" placeholder="Entrer votre Message..." data-emojiable="true">

                                    <button type="button" onclick="send_comment();" id="send_comment" class="btn btn-send"><i class="fa fa-paper-plane"></i></button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

    <!-- basic modal -->

    <div class="modal fade modal1" id="viewr-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"

        aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="custom_content_area"></div>

                <div class="modal-header">

                    <h5 class="modal-title" id="exampleModalLabel">Viewers</h5>

                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>

                <div class="modal-body" id="viewerlist">

                </div>


            </div>

        </div>

    </div>

    <script type="text/javascript">

      $('#cmnt').scrollTop($('#cmnt')[0].scrollHeight);

      var base_url = "<?php echo base_url();?>";

      

       /*========get viewer=====*/

      

      setInterval(function(){

        var ca_id = $('#stream_id').val();

          // var ca_id = 6;

        if(ca_id !="")

        {

            $.ajax({

                url: base_url+'admin/get_streaming_view',

                type:'get',

                data:{id:ca_id},

                success:function(response){

                    if(response !="")

                    {

                      $('#viewerCount').text(response);

                    }

                },error: function (data) {

                

                }

            })

        }

    }, 2000);

      

      

      function send_comment()
      {
        var stream = $('#stream_id').val();
        alert('a');
        // var stream = 8;

        var comment = $('#comment').val();

        var count = $('#cmnt-count').text();

        var tc = parseInt(count)+1;

      
        if(comment != "" && stream!="")
        {
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            $.ajax({
                  url: "<?php echo base_url(); ?>/video-comment",
                  type: 'post',
                  data: {video_comment:video_comment,[csrfName]:csrfHash},
                  cache: false,
                  success: function(response){
                      $('#video_comment').val('');
                      $('#video_com').html(response);
                      var c = $('.comments-body');
                      c.scrollTop(c.prop("scrollHeight"));
                  },
            });
        }
      }

      /*====viewer list=======*/



    function viewerList()
    {

        var ca_id = $('#stream_id').val();
        // var ca_id = 6;
        if(ca_id!=""){

            $.ajax({

                url: base_url + 'admin/get_viewer_list',

                method: 'GET',

                data: { id: ca_id },

                success: function(result) {

                    $('#viewerlist').html(result);

                    $('#viewr-modal').modal('show');

                }

            });

        }

    }



     



      /*=====fetch new comment=====*/

      setInterval(function(){

        var ca_id = $('#stream_id').val();

        // var ca_id=8;

        var divid = $('#cmnt').children().last().attr('id');

        if(divid!=undefined)

        {

            div = divid;

        }else{

            div = 0;

        }
        if(ca_id!="")
        {
            $.ajax({

            url: base_url+'admin/get_streaming_comment',

            type:'GET',

            data:{id:ca_id,div:div},

            success:function(response){

                // alert(response);

                if(response !="")

                {

                    $('#cmnt').append(response);

                    var count = $('#cmnt-count').text();

                    var tc = parseInt(count)+1;

                    $('#cmnt-count').text(tc);

                    $('#cmnt').scrollTop($('#cmnt')[0].scrollHeight);

                }

            },error: function (data) {

                  console.log(data);

                }

            })
        }
        

    }, 3000);

  </script>

    <script src="<?php echo base_url() . '/assets/js/AgoraRTC_N-4.2.1.js';?>"></script>

    <script src="<?php echo base_url() . '/assets/js/script.js';?>"></script>

     

    <!-- emoji -->



  <!--<script src="{{asset('assets/backend/js/emoji-picker/lib/js/config.js')}}"></script>

  <script src="{{asset('assets/backend/js/emoji-picker/lib/js/util.js')}}"></script>

  <script src="{{asset('assets/backend/js/emoji-picker/lib/js/jquery.emojiarea.js')}}"></script>

  <script src="{{asset('assets/backend/js/emoji-picker/lib/js/emoji-picker.js')}}"></script>

  <script>

      $(function() {

        // Initializes and creates emoji set from sprite sheet

        window.emojiPicker = new EmojiPicker({

          emojiable_selector: '[data-emojiable=true]',

          assetsPath: "{{asset('assets/backend/js/emoji-picker/lib/img/')}}",

          popupButtonClasses: 'fa fa-smile-o'

        });

        window.emojiPicker.discover();

      });



      $(document).keypress(function(event){

    

        var keycode = (event.keyCode ? event.keyCode : event.which);

        if(keycode == '13'){

           $('#send_comment').click();  

        }

        

    });

  </script>-->

 

</body>



</html>