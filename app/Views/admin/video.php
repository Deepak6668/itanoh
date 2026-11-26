<?php include 'include/header.php';?>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"
/>
    <!-- partial -->
    <div class="main-panel">
      <div class="content-wrapper">
        <div class="page-header">
          <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
              <i class="mdi mdi-account"></i>
            </span> All Video 
            <h4 class="card-title float-left"><a href="<?php echo base_url() . '/admin/add-video/';?>" class="btn btn-lg btn-gradient-primary">Add Video</a></h4>
          </h3>
        </div>

        <div class="row g-4">
          <?php
          $i= 1;
          if(!empty($video))
          {
            foreach($video as $val)
            { ?>
              <div class="col-md-4 col-sm-6 col-12" id="<?php echo $val->id; ?>">
                <div class="video-box">
                  <div class="img">
                    <img src="<?php echo base_url().'/'.$val->img;?>" class="img-fluid">
                    <div class="icons">
                      <div>
                        <a href="<?php echo base_url() . '/' .$val->video_file;?>" data-fancybox><i class="mdi mdi-eye"></i></a>
                        <a href="<?php echo base_url() . '/admin/edit-video/' . $val->id;?>"><i class="mdi mdi-lead-pencil"></i></a>
                        <a href="#" onclick="return deleteVideo('<?php echo $val->id; ?>')"><i class="mdi mdi-delete"></i></a>
                      </div>
                    </div>
                  </div>
                  <div class="txt">
                    <h5 class="mb-1"><?php echo ucfirst($val->title); ?></h5>
                    <video controls="" class="d-none vvideo">
                      <source src="<?php echo base_url() . '/' .$val->video_file;?>">
                    </video>
                    <p class="mb-0 text-muted duration"></p>
                  </div>
                </div>
              </div>
            <?php 
            } 
          } ?>
        </div>
      </div>
          
<script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function () {
      $('#roletable').DataTable();
  });
</script>
<script type="text/javascript">

function deleteVideo(id) {
  swal({
    title: "Are you sure?",
    text: "you want to delete video?",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  })
  .then((willDelete) => {
    if (willDelete) {
      $.ajax({
          url: "<?php echo base_url(); ?>/admin/delete-video",
          type: 'get',
          data: {id:id},
          cache: false,
          success: function(response){
            // alert(response);
            if(response == '1')
            {
              $('#'+id).addClass('d-none');
              swal("Video has been deleted!", {
                icon: "success",
              });
            }
          },
      });
    } else {
      swal("Video not deleted.");
    }
  });
}
  var videos = $('.vvideo');
  videos.each(function () {
      $(this).on('loadedmetadata', function(e) {
          var total = e.target.duration.toFixed(0);
          var minutes = Math.floor(total / 60);
          var seconds = total % 60;
          $(this).siblings('.duration').text(minutes+':'+seconds+'');
      });
  });
</script>


<script type="text/javascript">
  Fancybox.bind("[data-fancybox]", {
    // Your custom options
  })
</script>

<?php include 'include/footer.php';?>
</body>
</html>