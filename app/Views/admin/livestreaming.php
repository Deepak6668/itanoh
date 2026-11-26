<?php include 'include/header.php';?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Live Streaming
                <h4 class="card-title float-left">
                  
                  <div class="form-check form-switch form-switch1 mt-0">
                    <?php
                      if(isset($live_view->live_status_button) && $live_view->live_status_button == 0)
                      {
                    ?>
                      <input class="form-check-input" type="checkbox" id="formSwitchCheckDefault" value="0" checked>
                      <label class="form-check-label" for="formSwitchCheckDefault">Live Status on Website</label>
                    <?php
                      }
                      else
                      {
                      ?>
                        <input class="form-check-input" type="checkbox" id="formSwitchCheckDefault" value="1">
                      <label class="form-check-label" for="formSwitchCheckDefault">Live Status on Website</label> 
                      <?php
                      }
                    ?>
                  </div>
                  <div>
                    <a class="btn btn-primary" href="<?php echo base_url() . '/admin/add-streaming/';?>">Add Restream</a>
                  </div>
                </h4>
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">

                    <div class="table-responsive">
                      <table id="roletable" class="table table-striped border" style="min-width:600px">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Stream Platform</th>
                                <th>Live Status</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">Comment Count</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php
                              $i= 1;
                              //print_r($live_status); die;
                              if(isset($live_status) && !empty($live_status))
                              {
                              foreach($live_status as $val)
                              {
                          ?>
                            <tr id="<?php echo $val->id;?>">
                                <td><?php echo $i;?></td>
                                <td><?php 
                                    if(isset($val->title))
                                      {
                                        echo $val->title;
                                      }?>
                                </td>
                                <td><?php 
                                    if(isset($val->live_type))
                                      {
                                        echo $val->live_type;
                                      }?>
                                </td>
                                <td>
                                  <?php
                                    //echo $val->live_status;
                                    if($val->live_status == 'Live')
                                    {
                                      ?>

                                        <span class='text-danger'><?php echo $val->live_status;?></span>
                                        <a href="<?php base_url();?>/admin/restream-live/<?php echo $val->id;?>" class='text-danger'><ul>(View)</ul></a>
                                      <?php
                                    }
                                    else
                                    {
                                      if(isset($val->id))
                                      {
                                      ?>
                                        <a href="javascript:void(0);" onclick="golive('<?php echo $val->id;?>','restream');" id="golive<?php echo $val->id;?>" class="btn btn-info btn-sm golive"><?php echo $val->live_status;?></a>
                                      <?php
                                      }
                                    }
                                  ?>
                                  
                               
                                </td>
                                <td>
                                  <?php
                                    if(isset($val->id))
                                    {
                                  ?>
                                  <a href="<?php echo base_url() . '/admin/edit-livestream/' . $val->id;?>"><i class="mdi mdi-border-color text-mian fs-5"></i></a>
                                  <a onclick="return deleteProduct(<?php echo $val->id;?>)" class="del" ><i class="mdi mdi-delete text-mian fs-5"></i></a>
                                  <?php
                                    }
                                  ?>
                                </td>
                                <td class="text-center">
                                  <?php
                                    //echo $val->id;
                                    echo @$val->count_comment;
                                  ?>
                                </td>
                                
                       
                            </tr>
                          <?php
                              $i++;
                            }
                          }
                        ?> 
                        </tbody>
                    </table>

                    </div>
                    
                  </div>
                  
                </div>
              </div>

            </div>

          </div>


<?php include 'include/footer.php';?>
<script>
  $('#live_status_button').change(function(){

      var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
      var csrfHash = $('.txt_csrfname').val();

      if ($('#live_status_button').is(":checked"))
      {
        var go_live_status = 1;
        
        $.ajax({
            url: '<?php echo base_url(); ?>/admin/go_live_status',
            method: 'get',
            data: { go_live_status: go_live_status,[csrfName]:csrfHash},
            success: function(result) {
                // alert(result);
            }
        });
      }
      else
      {
        var go_live_status = 0;
        $.ajax({
            url: '<?php echo base_url(); ?>/admin/go_live_status',
            method: 'get',
            data: { go_live_status: go_live_status,[csrfName]:csrfHash},
            success: function(result) {
                // alert(result);
            }
        });
      }
      
      

        
  });
</script>
<script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>
<script>
  /*$(document).ready(function () {
      $('#roletable').DataTable();
  });
</script>
<script type="text/javascript">
/*$(document).ready(function(){
  $(".del").click(function(){
    if (!confirm("Do you want to delete")){
      return false;
    }
  });
});*/


function deleteProduct(id) {
  /*let text = "Are you sure you want to delete product?";
  if (confirm(text) == true) {
    text = "You pressed OK!";
    return true;
  } else {
    text = "You canceled!";
    return false;
  }*/

  //alert(id);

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
          url: "<?php echo base_url(); ?>/admin/delete-livestream",
          type: 'get',
          data: {id:id},
          cache: false,
          success: function(response){
             //alert(response);
            if(response == '1')
            {
              $('#'+id).addClass('d-none');
              swal("Stream has been deleted!", {
                icon: "success",
              });
            }
          },
      });
    } else {
      swal("Stream not deleted.");
    }
  });
}



function golive(id)
{
    $.ajax({
          type: 'get',
          data: {id:id},
          url: '<?php echo base_url().'/admin/go-live'; ?>',
          cache: false,
          success: function(response){
            //alert(response);
            if(response == 0)
            {
                $('.golive').text('Go Live');
                $('#golive'+id).text('Live');
                location.reload();

            }
          }
      });
}

$('#formSwitchCheckDefault').change(function(){
  var value = $(this).val();
  if ($('#formSwitchCheckDefault').is(":checked"))
  {
  
    //alert('a');
    var val = 0;
    $.ajax({
          type: 'get',
          data: {val:val},
          url: '<?php echo base_url().'/admin/go-live-view'; ?>',
          cache: false,
          success: function(response){
            //alert(response);
          }
      });
  }
  else
  {
    //alert('b');
    var val = 1;
    $.ajax({
          type: 'get',
          data: {val:val},
          url: '<?php echo base_url().'/admin/go-live-view'; ?>',
          cache: false,
          success: function(response){
            //alert(response);
          }
      });
  }
  
});
</script>

</body>
</html>