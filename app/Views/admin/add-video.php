<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"> -->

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
                         <form class="pt-3" action="<?php echo base_url(); ?>/admin/update-video" enctype="multipart/form-data" method="post" class="form form1" id="video-form">
                        <?php
                      }
                      else
                      {
                        ?>
                        <form class="pt-3" action="<?php echo base_url(); ?>/admin/save-video" enctype="multipart/form-data" method="post" class="form form1" id="video-form">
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
                                <!--<video width="320" height="240" controls>
                                <source src="https://vimeo.com/manage/videos/981278660" type="video/mp4">
                                
                              </video>-->
                              <?php
                              if($video->video_id != '')
                              {
                                    $exp = explode(',',$video->video_id);
                                    $count = count($exp);
                                    
                                    for($i=0;$i<$count;$i++)
                                    {
                                  ?>
                                  <iframe src="https://player.vimeo.com/video/<?php echo $exp[$i]?>"
                                            frameborder="0" 
                                            allow="autoplay; fullscreen; picture-in-picture"
                                            title="YouTube video player"
                                            allowfullscreen
                                            style="background: #000;
                                            height: 220px;
                                            width: 100%;
                                            max-width: 350px;">
                                    </iframe>
                                <?php
                                    }
                              }
                              else
                              {
                                  ?>
                                  <video width="320" height="240" controls>
                                    <source src="<?php base_url() . '/' .$video->video_file;?>" type="video/mp4">
                                    
                                  </video>
                                <?php
                              }
                            ?>

                              </p>
                              <label for="">Video</label>
                              
                              <input type="file" class="form-control" id="video_file" name="video_file[]" multiple>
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
                              <input type="file" class="form-control" id="video_file" name="video_file[]" multiple accept="video/mp4,video/x-m4v,video/*">
                              <label id="video_file-error" class="error" for="video_file" style="display: none;">This field is required.</label>


                              <!-- <div id="uploader-container">
                                <button id="uploader" class="btn btn-primary">Select Files</button>
                                <button id="start-upload" class="btn btn-success">Start Upload</button>
                                <div id="filelist">Your browser doesn't support native upload.</div>
                            </div>

                              <div class="progress" id="elementId" style="display: none;">
                                  <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                              </div> -->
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
                      
                          <input type="submit" name="submit_video" id="submit_video" value="Save" class="btn btn-lg btn-gradient-primary">
                          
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
         
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>

<!-- <script type="text/javascript" src="http://code.jquery.com/jquery.min.js"></script> -->
<!--<script type="text/javascript" src="jquery-te-Core.js"></script>-->
<!-- <link type="text/css" rel="stylesheet" href="jquery-te-Style.css" charset="utf-8" /> -->

<script type="text/javascript">
    $(document).ready(function () {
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



<script src="https://cdnjs.cloudflare.com/ajax/libs/plupload/3.1.2/plupload.full.min.js"></script>

<script>
    var uploader = new plupload.Uploader({
        browse_button: 'uploader',
        url: '<?php echo base_url(); ?>/upload_video',
        chunk_size: '1mb', // Chunk size
        filters: {
            max_file_size: '4000mb', // Maximum file size
            mime_types: [
                { title: 'Video files', extensions: 'mp4,avi,mov' }
            ]
        },
        init: {
            PostInit: function () {
                document.getElementById('start-upload').onclick = function () {
                    document.getElementById("elementId").style.display="block"
                    uploader.start();
                    return false;
                };
            },
            FilesAdded: function (up, files) {
                plupload.each(files, function (file) {
                    document.getElementById('filelist').innerHTML += '<div id="' + file.id + '">' + file.name + ' (' + plupload.formatSize(file.size) + ') <b></b></div>';
                });
            },
            UploadProgress: function (up, file) {
                var progressBar = document.getElementById('progress-bar');
                progressBar.style.width = file.percent + '%';
                progressBar.setAttribute('aria-valuenow', file.percent);
                progressBar.innerHTML = file.percent + '%';
            },
            Error: function (up, err) {
                document.getElementById('filelist').innerHTML += "\nError #" + err.code + ": " + err.message;
            }
        }
    });

    uploader.init();
</script>
<?php //include 'include/footer.php';?>
</body>
</html>