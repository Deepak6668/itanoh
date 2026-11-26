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
                                <h5 class="mb-0 fs-18">Prières gratuites à télécharger</h5>
                            </div>
                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                            <div class="card-body">
                                <div class="row g-3">
                                    <?php
                                    
                                    foreach($audio_list as $val)
                                    {
                                        
                                        $extension = pathinfo($val->audio,PATHINFO_EXTENSION);
                                        
                                        if($val->audio != '' && !empty($val->audio) && $extension == 'mp3')
                                        {
                                                ?>
                                            
                                            <div class="col-xl-4 col-md-4 col-sm-6 col-12">
                                                <div class="audio-box">
                                                    <?php
                                                        if(!isset($val->image) || $val->image == '')
                                                        {
                                                            ?>
                                                                <img src="<?php echo base_url() . '/audio_file/music-1967480_1280.png';?>" class="img-fluid img1">
                                                            <?php
                                                        }
                                                        else
                                                        {
                                                    ?>
                                                    <img src="<?php echo base_url() . '/' . $val->image ?>" class="img-fluid img1">
                                                    <?php
                                                        }
                                                    ?>
                                                    <div class="txt">
                                                        <div class="d-flex">
                                                           <div class="w-100 me-2">
                                                                <h5 class="fs-18 fw-500 mb-1">
                                                                    <!-- <input type="hidden" name="audio_id" id="audio_id" value="<?php //echo $val->audio_id;?>"> -->
                                                                    <a href="#"><?php echo ucfirst($val->name);?></a>
                                                                </h5>
                                                           </div>
                                                           <div class="d-flex">

                                                                 <audio class="audioPlayer" id="audioPlayer<?php echo $val->audio_id;?>" src="<?php echo base_url() . '/' . $val->audio;?>" controls style="display: none;"></audio> 

                                                                <div id="playButton<?php echo $val->audio_id;?>" class="playButton">
                                                                    <a href="javascript:void(0);" id="<?php echo $val->audio_id;?>" class="sound icons"><i id="play<?php echo $val->audio_id;?>" class="fa fa-play"  aria-hidden="true"></i> 
                                                                    </a>
                                                                </div>
                                                               <a href="<?php echo base_url() . '/' . $val->audio ?>" download="" onclick="audio_download(<?php echo $val->audio_id;?>);" class="ms-2 icons"><i class="fa fa-download" aria-hidden="true"></i> </a>
                                                           </div>
                                                       </div>
                                                       <p class="mb-0"><span id="countData<?php echo $val->audio_id;?>"><?php echo $val->download_count;?></span> Téléchargements</p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                                <?php
                                            //}
                                        }
                                    }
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
                <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">
                <i class="fa-solid fa-search icon d-none d-lg-block"></i>
            </div>
        </div>
    </div>



<script>
function audio_download(id)
{
    var audio_id = id;
    var csrfName = $('.txt_csrfname').attr('name');
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
        url: "<?php echo base_url(); ?>/audio-download",
        type: 'get',
        data:{audio_id:audio_id,[csrfName]:csrfHash},
        cache: false,
        success: function(response){
            $('#countData'+audio_id).text(response);
        },
    });
}
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    $(".sound").click(function() {
        var audio_id = $(this).attr('id');
        var audio = $("#audioPlayer"+audio_id)[0];

        //alert(audio_id);

        var PlayedSound = $(".audioPlayer")[0];

        $(".audioPlayer").each(function(){
            if (!this.paused) {
                //alert('a');
                this.pause();
                //$(".fa-pause").removeClass("fa-pause").addClass("fa-play");
            }
        });
        
        if($(".fa").hasClass("fa-pause"))
        {
            //alert('a');
            audio.pause();
            $(".fa-pause").removeClass("fa-pause").addClass("fa-play");
        }
        else if (audio.paused) 
        {
            audio.play(); // Play the audio
            $("#playButton"+audio_id+" i").removeClass("fa-play").addClass("fa-pause"); // Change icon to pause
        } 
        else 
        {
            audio.pause(); // Pause the audio
            $("#playButton"+audio_id+" i").removeClass("fa-pause").addClass("fa-play"); // Change icon to play
        }
    });
});
</script>
<?php include 'include/footer.php';?>