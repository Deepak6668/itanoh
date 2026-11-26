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
            </span> All Prayers 
            <h4 class="card-title float-left"><a href="<?php echo base_url() . '/admin/add-audio/';?>" class="btn btn-lg btn-gradient-primary">Add Prayer</a></h4>
          </h3>
        </div>

        <div class="row g-4">
          <?php
          $i= 1;
          if(!empty($audio_list))
          {
            foreach($audio_list as $val)
            { ?>
              <div class="col-md-4 col-sm-6 col-12" id="<?php echo $val->audio_id; ?>">
                <div class="video-box">
                  <div class="img">
                    <?php
                      if(!isset($val->image) || $val->image == '')
                      {
                        ?>
                        <img src="<?php echo base_url().'/audio_file/music-1967480_1280.png';?>" class="img-fluid">
                        <?php
                      }
                      else
                      {
                    ?>
                    <img src="<?php echo base_url().'/'.$val->image;?>" class="img-fluid">
                    <?php
                      }
                    ?>
                    <div class="icons">
                      <div>
                        <a href="<?php echo base_url() . '/' .$val->audio;?>" data-fancybox><i class="mdi mdi-music"></i></a>
                        <a href="<?php echo base_url() . '/admin/audio-detail/' . $val->audio_id;?>"><i class="mdi mdi-lead-pencil"></i></a>
                        <a href="#" onclick="return deleteAudio('<?php echo $val->audio_id; ?>')"><i class="mdi mdi-delete"></i></a>
                      </div>
                    </div>
                  </div>
                  <div class="txt">
                    <h5 class="mb-1"><?php echo ucfirst($val->name); ?></h5>
                    <video controls="" class="d-none vvideo">
                      <source src="<?php echo base_url() . '/' .$val->audio;?>">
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

function deleteAudio(id) {
  swal({
    title: "Are you sure?",
    text: "you want to delete audio?",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  })
  .then((willDelete) => {
    if (willDelete) {
      $.ajax({
          url: "<?php echo base_url(); ?>/admin/delete-audio",
          type: 'get',
          data: {id:id},
          cache: false,
          success: function(response){
            if(response == '1')
            {
              $('#'+id).addClass('d-none');
              swal("Audio has been deleted!", {
                icon: "success",
              });
            }
          },
      });
    } else {
      swal("Event not deleted.");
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
  /*Fancybox.bind("[data-fancybox]", {
    // Your custom options
  })*/
</script>

<?php include 'include/footer.php';?>
</body>
</html>