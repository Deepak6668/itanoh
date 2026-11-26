<?php include 'include/header.php';?>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">

<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">

        <span class="page-title-icon bg-gradient-primary text-white me-2">
          <i class="mdi mdi-account"></i>
        </span>
        Update Event
                
      </h3>
    </div>

    <div class="row gx-4">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div class="row gx-3">
            
              <form class="pt-3" action="<?php echo base_url(); ?>/admin/update-event" enctype="multipart/form-data" method="post" class="form form1" id="video-form">
              <?= csrf_field() ?>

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
                    <label for="">Start Date</label>
                    
                    <input type="text" class="form-control" id="start_date" name="start_date" value="<?php echo date('d-m-Y',strtotime($video->start_date)); ?>">
                    <label id="start_date-error" class="error" for="start_date" style="display: none;">This field is required.</label>
                  </div>
                </div>
                <div class="col-xl-8 col-md-10">
                  <div class="form-group">
                    <label for="">End Date</label>
                    
                    <input type="text" class="form-control" id="end_date" name="end_date" value="<?php echo date('d-m-Y',strtotime($video->end_date)); ?>">
                    <label id="end_date-error" class="error" for="end_date" style="display: none;">This field is required.</label>
                  </div>
                </div>

                <div class="col-xl-8 col-md-10">
                  <div class="form-group">
                    <p><img src="<?php echo base_url() . '/' .$video->banner_img;?>" width="40%" height="40%"></p>
                    <label for="">Image</label>
                    
                    <input type="file" class="form-control" id="img" name="img">
                    <label id="img-error" class="error" for="img" style="display: none;">This field is required.</label>
                  </div>
                </div>
              
                <div class="col-xl-8 col-md-10">
                  <div class="form-group">
                    <label for="">Event URL</label>
                    <input type="text" class="form-control" id="event_url" name="event_url" value="<?php echo $video->event_url;?>">
                    <label id="event_url-error" class="error" for="event_url" style="display: none;">This field is required.</label>
                  </div>
                </div>

              <div class="col-xl-8 col-md-10">
                <div class="form-group">
                  <label for="">Location</label>
                  <input type="text" class="form-control" id="location" name="location" value="<?php echo $video->location;?>">
                  <label id="location-error" class="error" for="location" style="display: none;">This field is required.</label>
                </div>
              </div>

              <div class="col-md-12 align-self-end d-flex">
              
                  <input type="submit" name="edit_video" id="edit_video" value="Update" class="btn btn-lg btn-gradient-primary">
                  
              </div>
                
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
<!--<script type="text/javascript" src="jquery-te-Core.js"></script>-->
<link type="text/css" rel="stylesheet" href="jquery-te-Style.css" charset="utf-8" />
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script type="text/javascript">
  $(function(){
    $("#start_date").datepicker({
        dateFormat: "dd-mm-yy"
    });
    $("#end_date").datepicker({
        dateFormat: "dd-mm-yy"
    });
});
</script>
<script type="text/javascript">
    $(document).ready(function () {
      //alert('a');
        $('#video-form').validate({ // initialize the plugin
            rules: {
                title: {
                    required: true,
                },
                start_date:{
                  required:true,
                },
                end_date:{
                  required:true,
                },
                event_url: {
                    required: true,
                },
                location:{
                  required:true,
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