<?php include 'include/header.php';?>
<style type="text/css">
    .trigger-pop1{
    text-align: center;
    padding: 7px 13px;
    background: #3e3e3e;
    color: #fff;
    font-size: 15px;
    outline: none;
    border: none;
    border-radius: 5px;
}

.modal-pop1 {
    position: fixed;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    opacity: 0;
    visibility: hidden;
    transform: scale(1.1);
    transition: visibility 0s linear 0.25s, opacity 0.25s 0s, transform 0.25s;
}
.modal-content-pop1 {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 1rem 1.5rem;
    width: 50rem;
    border-radius: 0.5rem;
}
.close-button-pop1 {
    float: right;
    width: 1.5rem;
    line-height: 1.5rem;
    text-align: center;
    cursor: pointer;
    border-radius: 0.25rem;
    background-color: lightgray;
}
.close-button-pop1:hover {
    background-color: darkgray;
}
.show-modal-pop1 {
    opacity: 1;
    visibility: visible;
    transform: scale(1.0);
    transition: visibility 0s linear 0s, opacity 0.25s 0s, transform 0.25s;
}

  </style>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> All Events 
                <h4 class="card-title float-left"><a href="<?php echo base_url() . '/admin/add-event/';?>" class="btn btn-lg btn-gradient-primary">Add Event</a></h4>
              </h3>
            </div>

            <div class="row g-4">
              <?php 
              if(!empty($result))
              {
              foreach($result as $val)
              {?>
              <div class="col-md-4 col-sm-6 col-12" id="<?php echo $val->id; ?>">
                <div class="video-box">
                  <div class="img">
                    <img src="<?php echo base_url() . '/' .$val->banner_img;?>" class="img-fluid">
                    <div class="icons">
                      <div>
                        <a href="<?php echo base_url() . '/admin/edit-event/' . $val->id;?>"><i class="mdi mdi-lead-pencil"></i></a>
                        <a href="javascript:void(0);" onclick="return deleteVideo('<?php echo $val->id; ?>')"><i class="mdi mdi-delete"></i></a>
                        <!-- <?php echo base_url() . '/admin/delete-event/' . $val->id;?> -->
                      </div>
                    </div>
                  </div>
                  <div class="txt">
                    <h5 class="mb-1"><?php echo ucfirst($val->title); ?></h5>
                    <p class="mb-0 text-muted">
                      Start Date : <span style="text-align: left;"><?php echo date('d-m-Y',strtotime($val->start_date));?></span>
                    </p>
                    <p class="mb-0 text-muted">End Date : <span style="text-align: right;"><?php echo date('d-m-Y',strtotime($val->end_date)); ?></span></p>
                    <p class="mb-0 text-muted"><?php echo $val->location;?></p>
                  </div>
                </div>
              </div>
            <?php } }else{
              ?>
              <div class="col-md-12 col-sm-12 col-12">
                <div class="not-found"><center><h5>Record not found.</h5></center>
                </div>
              </div>
              <?php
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
  text: "you want to delete event?",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
        url: "<?php echo base_url(); ?>/admin/delete-event",
        type: 'get',
        data: {id:id},
        cache: false,
        success: function(response){
          //alert(response);
          if(response == '1')
          {
            $('#'+id).addClass('d-none');
            swal("Event has been deleted!", {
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
</script>
<?php include 'include/footer.php';?>
</body>
</html>