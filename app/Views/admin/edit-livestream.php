<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">

                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span>
                
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                <form method="POST" action="<?php base_url();?>/admin/update_add_restream" id="video_upload" class="needs-validation" novalidate="" enctype="multipart/form-data">
                                    
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                    <?= csrf_field() ?>

                     
                      <div class="form-group">
                          <label for="">Title</label>
                          <input type="hidden" id="stream_id" name="stream_id" value="<?php echo $stream_data->id?>">
                          <?php
                          if(isset($stream_data->title) && $stream_data->title != '')
                          {
                          ?>
                          
                          <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $stream_data->title?>">
                          
                          <?php
                          }
                          ?>
                          <label id="title-error" class="error" for="title" style="display: none;">This field is required.</label>
                        </div>


                      <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="Page">Show Page</label>
                                    <br>
                                    <input type="radio" name="ShowPage" class="ShowPage" id="IframeRadio" value="Iframe" checked=""> Iframe
                                    
                                </div>
                            </div>
                            <div class="col-sm-1" style="margin-top:4%;">
                                
                            </div>
                            <div class="col-sm-5">
                                <div class="form-group">
                                    <label for="Page"></label>
                                    <br>
                                    <input type="radio" name="ShowPage" class="ShowPage" id="RecordedFileRadio" value="Recorded File"> Recorded File
                                </div>
                            </div>
                      </div>

                      <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="iframe">Iframe</label>
                                <?php
                                if(isset($stream_data->iframe) && $stream_data->iframe != '')
                                {
                                ?>
                                    <textarea name="iframe" id="iframe" tabindex="10" class="form-control" value="<?php echo $stream_data->iframe;?>"><?php echo $stream_data->iframe;?></textarea>
                                <?php
                                }
                                ?>
                                    <div class="invalid-feedback iframe-error">
                                        Iframe required when recorded file not selected.
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-1" style="margin-top:4%;">
                                <span>OR</span>
                            </div>
                            <div class="col-sm-5">
                                <div class="form-group">
                                    <label for="Video">Recorded File</label>
                                    <input type="file" name="Video" id="Video" class="form-control" tabindex="3" accept="video/mp4,video/x-m4v,video/*"> 
                                    <div class="invalid-feedback file-error">
                                       Recorded file required when iframe not added.
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="progress" id="progressDiv">
                                        <progress id="progressBar" value="0" max="100" style="width:100%; height: 1.2rem;"></progress>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <h3 id="status"></h3>
                                    <p id="uploaded_progress"></p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="start_time">Start Time</label>

                            <?php
                              if(isset($stream_data->start_time) && $stream_data->start_time != '')
                              {
                              ?>
                              <input type="time" name="start_time" id="start_time" placeholder="Enter Time" class="form-control" tabindex="9" required="" value="<?php echo $stream_data->start_time;?>">
                              <?php
                              }
                            ?>
                            
                            <div class="invalid-feedback">
                                Start time is required.
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="Video">Picture</label>

                            <?php
                              if(isset($stream_data->image) && $stream_data->image != '')
                              {
                              ?>
                              
                                <img src="<?php echo base_url() . '/' . $stream_data->image;?>" width="220" height="220">
                              <?php
                              }
                            ?>
                            <input type="file" name="Image" id="Image" class="form-control" tabindex="3" required="" accept="image/*"> 
                            <div class="invalid-feedback">
                                Cover Image File is required.
                            </div>
                        </div>


                      <div class="col-md-12 align-self-end d-flex">
                      
                          <input type="submit" name="edit_video" id="edit_video" value="Save" class="btn btn-lg btn-gradient-primary">
                          
                      </div>
                        

                    </form>
                   
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!-- content-wrapper ends -->
</body>
</html>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>


<script>
  $('#IframeRadio').click(function(){
    $("#iframe").prop('disabled', false);
    $("#Video").prop('disabled', true);
  });

  $('#RecordedFileRadio').click(function(){
    $("#Video").prop('disabled', false);
    $("#iframe").prop('disabled', true);
  });
</script>
<script type="text/javascript">
    $(document).ready(function () {
      //alert('a');
        $('#video_upload').validate({ // initialize the plugin
            rules: {
                title: {
                    required: true,
                },
                'iframe': {
                  required: true,
                },
                description: {
                    required: true,
                }
            }
        });        
    });
</script>