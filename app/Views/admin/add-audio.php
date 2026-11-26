<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">

                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span>
                <?php
                      if(isset($audio) && !empty($audio))
                      {
                        ?>
                          Update Prayers
                        <?php
                      }
                      else
                      {
                        ?>
                        Add Prayers
                        <?php
                      }
                ?>
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    
                    <?php
                      if(isset($audio) && !empty($audio))
                      {
                        ?>
                         <form class="pt-3" action="<?php echo base_url(); ?>/admin/update-audio" enctype="multipart/form-data" method="post" class="form form1" id="audio-form">
                        <?php
                      }
                      else
                      {
                        ?>
                        <form class="pt-3" action="<?php echo base_url(); ?>/admin/save-audio" enctype="multipart/form-data" method="post" class="form form1" id="audio-form">
                        <?php
                      }
                    ?>
                          
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                    <?= csrf_field() ?>

                     <?php
                      if(isset($audio) && !empty($audio))
                      {

                        ?>
                         <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Title</label>
                          
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $audio->name;?>" placeholder="Name">
                            <input type="hidden" id="id" name="id" value="<?php echo $audio->audio_id;?>">
                          <label id="title-error" class="error" for="title" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                            <div class="form-group">
                              <p>
                                <!-- <img src="<?php echo base_url() . '/' .$audio->image;?>" width="40%" height="40%"> -->
                                <?php
                                    if(!isset($val->image) || $val->image == '')
                                    {
                                      ?>
                                      <img src="<?php echo base_url().'/audio_file/music-1967480_1280.png';?>" width="20%" height="20%">
                                      <?php
                                    }
                                    else
                                    {
                                  ?>
                                  <img src="<?php echo base_url().'/'.$val->image;?>" width="40%" height="40%">
                                  <?php
                                    }
                                  ?>    
                              </p>
                              <label for="">Image</label>
                              
                              <input type="file" class="form-control" id="img" name="img">
                              <label id="img-error" class="error" for="img" style="display: none;">This field is required.</label>
                            </div>
                          </div>

                          <div class="col-xl-8 col-md-10">
                            <div class="form-group">
                              <p>
                                <video width="320" height="240" controls>
                                <source src="<?php echo base_url() . '/' .$audio->audio;?>" type="video/mp4">
                              </video>
                              </p>
                              <label for="">Prayer</label>
                              
                              <input type="file" class="form-control" id="audio_file" name="audio_file" multiple>
                              <label id="audio_file-error" class="error" for="audio_file" style="display: none;">This field is required.</label>
                            </div>
                          </div>
                      
                        <div class="col-xl-8 col-md-10">
                      </div>

                      <div class="col-md-12 align-self-end d-flex">
                      
                          <input type="submit" name="edit_audio" id="edit_audio" value="Update" class="btn btn-lg btn-gradient-primary" accept="audio/*">
                          
                      </div>
                        <?php
                      }
                      else
                      {
                        ?>
                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Title</label>
                          
                            <input type="text" class="form-control" id="title" name="title" placeholder="Name">
                            
                          <label id="title-error" class="error" for="title" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                          <div class="form-group">
                            <label for="">Image</label>
                            
                            <input type="file" class="form-control" id="img" name="img">
                          </div>
                        </div>

                      <div class="col-xl-8 col-md-10">
                          <div class="form-group">
                            <label for="">Prayer</label>
                            
                            <input type="file" class="form-control" id="audio_file" name="audio_file" accept="audio/*">
                            <label id="audio_file-error" class="error" for="audio_file" style="display: none;">This field is required.</label>
                          </div>
                        </div>
                      
                        <div class="col-xl-8 col-md-10">
                        
                      </div>

                      <div class="col-md-12 align-self-end d-flex">
                      
                          <input type="submit" name="submit_audio" id="submit_audio" value="Save" class="btn btn-lg btn-gradient-primary">
                          
                      </div>
                    <?php
                      }
                    ?>
                    </form>
                   
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!-- content-wrapper ends -->
         

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>

<script type="text/javascript" src="http://code.jquery.com/jquery.min.js"></script>
<link type="text/css" rel="stylesheet" href="jquery-te-Style.css" charset="utf-8" />

<script type="text/javascript">
    $(document).ready(function () {
      //alert('a');
        $('#audio-form').validate({ // initialize the plugin
            rules: {
                title: {
                    required: true,
                },
                'audio_file': {
                  required: true,
                },
            }
        });
        
    });
</script>
</body>
</html>