<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">

                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span>
                <?php
                      if(isset($video) && !empty($video))
                      {
                        ?>
                          Update Video
                        <?php
                      }
                      else
                      {
                        ?>
                        Add Video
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
                      if(isset($video) && !empty($video))
                      {
                        ?>
                         <form class="pt-3" action="<?php echo base_url(); ?>/admin/vimeo-video" enctype="multipart/form-data" method="post" class="form form1" id="video-form2">
                        <?php
                      }
                      else
                      {
                        ?>
                        <form class="pt-3" action="<?php echo base_url(); ?>/admin/vimeo-video" enctype="multipart/form-data" method="post" class="form form1" id="video-form2">
                        <?php
                      }
                    ?>
                          
                    
                    
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                    <?= csrf_field() ?>

                     <?php
                      if(isset($video) && !empty($video))
                      {

                        ?>
                         <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Title</label>
                          
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $video->title;?>" placeholder="Name">
                            <input type="hidden" id="id" name="id" value="<?php echo $video->id;?>">
                          <label id="title-error" class="error" for="title" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                            <div class="form-group">
                              <p><img src="<?php echo base_url() . '/' .$video->img;?>" width="40%" height="40%"></p>
                              <label for="">Image</label>
                              
                              <input type="file" class="form-control" id="img" name="img">
                              <label id="img-error" class="error" for="img" style="display: none;">This field is required.</label>
                            </div>
                          </div>

                          <div class="col-xl-8 col-md-10">
                            <div class="form-group">
                              <p>
                                <video width="320" height="240" controls>
                                <source src="<?php echo base_url() . '/' .$video->video_file;?>" type="video/mp4">
                              </video>
                              </p>
                              <label for="">Video</label>
                              <input type="file" class="form-control" id="video_file" name="video" multiple>
                              <label id="video_file-error" class="error" for="video_file" style="display: none;">This field is required.</label>
                            </div>
                          </div>
                      
                        <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Description</label>
                          <textarea class="form-control" id="description" name="description" value="<?php echo $video->description;?>" placeholder="Description"><?php echo $video->description;?></textarea>
                          <label id="description-error" class="error" for="description" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-md-12 align-self-end d-flex">
                      
                          <input type="submit" name="edit_video" id="edit_video" value="Update" class="btn btn-lg btn-gradient-primary">
                          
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
                              <label id="img-error" class="error" for="img" style="display: none;">This field is required.</label>
                            </div>
                          </div>

                          <div class="col-xl-8 col-md-10">
                            <div class="form-group">
                              <label for="">Video</label>
                              <input type="file" class="form-control" id="video_file" name="video" multiple accept="video/mp4,video/x-m4v,video/*">
                              <label id="video_file-error" class="error" for="video_file" style="display: none;">This field is required.</label>
                            </div>
                          </div>
                      
                        <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Description</label>
                          <textarea class="form-control" id="description" name="description" placeholder="Description"></textarea>
                          <label id="description-error" class="error" for="description" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-md-12 align-self-end d-flex">
                      
                          <input type="submit" name="submit"  value="Save" class="btn btn-lg btn-gradient-primary">
                          <!--id="submit_video"-->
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

<script type="text/javascript" src="https://code.jquery.com/jquery.min.js"></script>
<!--<script type="text/javascript" src="jquery-te-Core.js"></script>-->
<link type="text/css" rel="stylesheet" href="jquery-te-Style.css" charset="utf-8" />

<script type="text/javascript">
    $(document).ready(function () {
      //alert('a');
        $('#video-form').validate({ // initialize the plugin
            rules: {
                title: {
                    required: true,
                },
                'video_file[]': {
                  required: true,
                },
                description: {
                    required: true,
                }
            }
        });
      $("#pro_img").rules("add", {
        accept: "jpg|jpeg|png|ico|bmp"
      });
        
    });
</script>
<?php //include 'include/footer.php';?>
</body>
</html>