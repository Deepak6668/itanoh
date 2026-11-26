<?php include 'include/header.php';?> 
    <div class="d-flex">
        <div class="d-block d-lg-none">
            <?php include 'include/sidebar.php';?> 
        </div>
        <div class="content w-100 live-section ms-0">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-xl-9 col-lg-8 col-12 mb-4 mb-lg-0">
                        
                        <?php
                            if(empty($stream_id) && $stream_id == '')
                            {
                        ?>
    
                        <div id="remote" class="streaming-box deactiveStream" style="background-image: url(<?php echo base_url() . '/assets/images/img1.jpg';?>); background-size: cover;">

                            <div class="overlay"></div>
                            <a href="javaacript:void(0);" class="icon-full"><i class="fas fa-expand"></i></a>
                            
                            <a class="live" href="javascript:void(0);"><i class="fas fa-circle"></i> En direct</a>

                            <div class="w-100 h-100 d-flex flex-column justify-content-center text-center text-white">
                                <h5 class="offline mb-0">Currently Offline</h5>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                        <?php
                            //echo $stream_id->iframe; die;

                            if(!empty($stream_id->iframe) && $stream_id->iframe != '')
                            {
                        ?>
                            <?php echo $stream_id->iframe;?>
                        <?php 
                        }
                        else if(!empty($stream_id->file) && $stream_id->file != '')
                        {
                            ?>
                                 <video width="998" height="462" controls>
                                  <source src="<?php echo $stream_id->file;?>" type="video/mp4">
                                Your browser does not support the video tag.
                                </video> 
                            <?php
                        }
                       ?>
                        <div class="mt-3">
                         <input type="hidden" value="<?php if(isset($like_data->likes)) { echo $like_data->likes;}?>" id="likecounts">  
                            <h5 class=""><?php
                                if(isset($stream_id) && $stream_id != '')
                                {
                                    echo $stream_id->title;
                                } ?></h5>

                            <div class="row align-iteml-center">
                                <div class="col-md-4 col-12 mb-3">
                                    <p class="mb-0">
                                        <span>0 subscribers</span>
                                        <span class="ms-3 view"><span id="viewers">0</span> Vues </span>
                                        <a href="javascript:void(0)" id="likeheart" onclick="streamLike();" class="link ms-3"><i class="fa fa-heart <?php if(isset($like_data->likes) && $like_data->likes == 1) echo "text-danger";?>" id="btnLike" aria-hidden="true"></i></a>
                                        
                                        <span id="likecount">
                                        <?php 
                                        if(isset($count_like))
                                        {
                                            echo $count_like;
                                        }
                                        ?>
                                        </span>

                                    </p>
                                </div>
                                <div class="col-md-8 col-12">
                                    <div class="text-right d-flex flex-wrap align-iteml-center justify-content-end">
                                        <div class="share-box mb-3">
                                            <div class="">
                                                  <a href="javascript:void(0);" class="btn login-btn btn-end text-14" style="color:white;background: radial-gradient(#71c1e1, #7dbad1, #3a7f87) !important;">Subscriber<!--Abonnée-->!</a>
                                            </div>
                                            <div class="ms-3">
                                                <a href="https://odg.tv/donation"><img src="<?php echo base_url();?>/assets/images/donation.png" class="img-fluid" style="width: 100px;"></a>
                                            </div>
                                        </div>
                                        <div class="share-box mb-3 ms-3">
                                            <div class="me-2">
                                                <p class="mb-0">Partager sur : </p>
                                            </div>
                                            <div>
                                                 
                                                <a href="#" target="_blank" class="link"><i class="fab fa-facebook-f"></i></a>

                                                <a href="#" target="_blank" class="link" style="background: #55ACEE;"><i class="fab fa-twitter"></i></a>

                                                <a href="#" class="link" style="background: #2ed424;" target="_blank"><i class="fab fa-whatsapp"></i></a>

                                                <a href="#" class="link" style="background: #007bb5;" target="_blank"><i class="fab fa-linkedin-in"></i></a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                       </div>
                       
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-12">
                        <div class="comments-box">
                            <div class="comments-head">
                                <?php
                                    if(isset($count_result) && $count_result != '')
                                    {
                                ?>
                                <h5 class="mb-0 fs-18"><span id="cmnt-count"><?php echo $count_result;?></span> commentaires</h5>
                                <?php
                                    }
                                    else
                                    {
                                        ?>
                                    <h5 class="mb-0 fs-18"><span id="cmnt-count">0</span> commentaires</h5>
                                        <?php
                                    }
                                ?>
                            </div>
                            <div class="comments-body scrollbar" id="cmnt">
                                <?php
                                    //print_r($comments); die;
                                    if(isset($comments) && $comments != '')
                                    {
                                        foreach($comments as $val)
                                        {
                                ?>
                                    <div class="box d-flex mb-3">
                                    <div class="me-3">
                                        <?php
                                            if(!isset($val->profile_pic) && $val->profile_pic == '')
                                            {
                                                ?>

                                                <img src="<?php echo base_url()?>/assets/images/user.jpg" class="img-fluid rounded-circle user-img">
                                                <?php
                                            }
                                            else
                                            {
                                                ?>

                                                <img src="<?php echo base_url() . '/' .$val->profile_pic;?>" class="img-fluid rounded-circle user-img">
                                                <?php
                                            }
                                        ?>
                                    </div>
                                    <div>
                                        <p class="fw-500 mb-0 text-black"><?php echo $val->name;?></p>
                                        <p class="mb-0">
                                            <?php
                                                echo $val->stream_comment;
                                            ?>
                                           
                                        </p>
                                    </div>
                                </div>
                                 
                                <?php
                                       }
                                       ?>
                                       <input type="hidden" id="<?php echo $val->video_comment_id;?>" value="<?php echo $val->video_comment_id;?>">
                                       <?php
                                }
                                ?>
                                
                                <!--<div id="video_com"></div>-->
                            </div>

                            <div class="comments-foot">

                                <div class="form form1 form-cmt">
                                    <div data-emojiarea="" data-type="unicode" data-global-picker="false" class="position-relative">
                                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                        <input class="form-control video_comment" name="video_comment" id="video_comment" placeholder="Poster un commentaire......" fdprocessedid="px5gnr">

                                        <div class="emoji-button comment-emoji">ðŸ˜„</div>
                                        <!--<button id="send_video_comment" class="btn" type="button" style="" fdprocessedid="5yslgx"><i class="fa fa-paper-plane"></i></button>-->
                                        <?php
                                            if(isset($stream_id) && $stream_id != '')
                                            {
                                                ?>
                                                <button onclick="send_comment(<?php echo $stream_id->id;?>)" id="send_comment" class="btn" type="button" style=""><i class="fa fa-paper-plane"></i></button>
                                                <?php
                                            }
                                            else
                                            {
                                                ?>
                                                    <button onclick="send_comment()" id="send_comment" class="btn" type="button" style=""><i class="fa fa-paper-plane"></i></button>
                                                <?php
                                            }
                                        ?>
                                        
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
<div id="pageMessages">
</div>
<div id="pageMessages1" style="display: none;">
    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong>Quelque chose s'est mal passé
</strong><p>Veuillez ajouter à nouveau !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    $('#pageMessages').hide();
    $('#pageMessages1').hide();

    var c = $('.comments-body');
    c.scrollTop(c.prop("scrollHeight"));

    /*$('#send_video_comment').click(function(){
        var video_comment = $('#video_comment').val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
              url: "<?php echo base_url(); ?>/video-comment",
              type: 'post',
              data: {video_comment:video_comment,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                  // alert(response);
                  $('#video_comment').val('');
                  $('#video_com').html(response);
                  var c = $('.comments-body');
                  c.scrollTop(c.prop("scrollHeight"));
              },
        });
    });*/


});

$('#cmnt').scrollTop($('#cmnt')[0].scrollHeight);
    function send_comment(stream)
      {
        //alert(stream);
        var video_comment = $('#video_comment').val();
        var count = $('#cmnt-count').text();
        var tc = parseInt(count)+1;

        //alert(count);
        if(video_comment != "" && stream != "")
        {
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
              url: "<?php echo base_url(); ?>/livestream-comment",
              type: "POST",
              data: {
                  stream: stream,video_comment:video_comment,[csrfName]:csrfHash
                },
              cache: false,
              success: function(result){
                console.log(result);
               $('#video_comment').val('');
               $('#cmnt-count').text(tc);
               $('#cmnt').append(result);
               $('#cmnt').scrollTop($('#cmnt')[0].scrollHeight);
              }
            });
        }
    }

   

</script>

<?php
if(isset($stream_id) && $stream_id != '')
{
?>
<script type="text/javascript">
 /*========get viewer=====*/

      

      /*setInterval(function(){

        var stream_id = "<?php echo $stream_id->id; ?>";

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({

            url: '<?php echo base_url();?>/get_streaming_view',

            type:'POST',

            data:{stream_id:stream_id,[csrfName]:csrfHash},

            success:function(response){
                //alert(response);
                if(response !="")

                {

                  $('#viewers').text(response);

                }

            },error: function (data) {

              //console.log(data);

            }

        })

    }, 5000);*/


/*===============stream like==========*/

    
     function streamLike()
    {
        var likecount = $('#likecounts').val();
        //var likecount = 1;
        //alert(likecount);
        var stream_id = "<?php echo $stream_id->id; ?>";
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: '<?php echo base_url();?>/like_streaming',
            method: 'post',
            data: { stream_id: stream_id,likecount: likecount,[csrfName]:csrfHash},
            success: function(result) {
                //alert(result);
                if(result != 0)
                {
                    if(likecount == 1)
                    {
                        $('#likeheart').html('<i class="fa fa-heart text-danger"></i>');
                    }
                    else
                    {
                        $('#likeheart').html('<i class="fa fa-heart"></i>');
                    }   
                   $('#likecount').text(likecount); 
                }
                else
                {
                    $('#likeheart').html('<i class="fa fa-heart"></i>');
                    $('#likecount').text(result);
                }
            }
        });  
    }

/*=====fetch new comment=====*/

      setInterval(function(){
        var ca_id = "<?php echo $stream_id->id; ?>";
        var divid = $('#cmnt').children().last().attr('id');
        //alert(divid);
        if(divid!=undefined)
        {
            div = divid;
        }else{
            div = 0;
        }

        if(ca_id!="")
        {
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: '<?php echo base_url();?>/get_streaming_comment',
            type:'get',
            data:{stream_id:ca_id,comment_id:div,[csrfName]:csrfHash},
            success:function(response){

                //console.log(response);
                //alert(response);

                if(response !="")
                {
                    $('#video_comment').val('');
                    $('#cmnt').append(response);

                    var count = $('#cmnt-count').text();

                    var tc = parseInt(count)+1;

                    $('#cmnt-count').text(tc);

                    $('#cmnt').scrollTop($('#cmnt')[0].scrollHeight);
                }

            },error: function (data) {

              // console.log(data);

            }

        })
    }
    }, 3000);
</script>
<?php
}
?>

<?php include 'include/footer.php';?>