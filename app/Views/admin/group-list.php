<?php include 'include/header.php';?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Groups 
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                    </div>
                    <div class="table-responsive">
                      <table id="roletable" class="table table-striped border" style="min-width:600px">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Group name</th>
                                <th>Created by</th>
                                <th class="text-center">Date of creation</th>
                                <th>Action</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php
                              $i= 1;
                              if(!empty($group_list))
                              {
                              foreach($group_list as $val)
                              {
                          ?>
                            <tr <?php if($val->groupstatus == 'Deactive'){ echo 'class="table-danger"';}?>>
                                <td><?php echo $val->g_id;?></td>
                                <!--<td>
                                  <?php
                                    if($val->profile_pic == '')
                                    {
                                      ?>
                                        <img src="<?php echo base_url();?>/assets/images/user.jpg" width="80">
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <img src="<?php echo base_url() . '/' .$val->profile_pic;?>" width="80">
                                      <?php
                                    }
                                  ?>
                                  </td>-->
                                <td><?php echo $val->group_name;?></td>
                                <td><?php echo $val->name;?></td>
                                <!--<td class="text-center">
                                  <?php

                                    $string = strip_tags($val->group_description);
                                    if (strlen($string) > 50) {

                                        $stringCut = substr($string, 0, 50);
                                        $endPoint = strrpos($stringCut, ' ');

                                       
                                        $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
                                        $string .= '...';
                                    }
                                    echo $string;
                                  ?>
                                </td>-->
                                <td class="align-middle text-center"><?php echo date('Y-m-d',strtotime($val->created_at));?></td>
                                <td class="text-center">
                                  <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                                    <select id="<?php echo $val->group_id;?>" name="groupstatus" class="form-control groupstatus">
                                      <option value="Active" <?php if($val->groupstatus == 'Active'){echo 'selected="selected"';}?>>Active</option>
                                      <option value="Deactive" <?php if($val->groupstatus == 'Deactive'){echo 'selected="selected"';}?>>Deactivate</option>
                                    </select>
                                </td>
                                <td><a href="<?php echo base_url() . '/admin/group-detail/' . $val->group_id;?>" class="btn btn-sm btn-info">Group Detail</a></td>
                                
                            </tr>
                          <?php
                              $i++;
                            }
                          }
                          else
                          {
                            ?>
                              <tr>
                                <td class="text-center" colspan="12">No records!</td>
                              </tr>
                            <?php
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

<script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function () {
      $('#roletable').DataTable();
  });
</script>



<script type="text/javascript">
$(document).ready(function(){
    
 //$('.groupstatus').change(function(){
  
  $('.groupstatus').on('change',function () {
      console.log('a');
    var groupstatus = $(this).val();
    var groupid = $(this).attr('id');
    //alert(groupstatus);

    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();

      swal({
        title: "Are you sure change user status?",
        icon: "warning",
        buttons: [
          'No, cancel it!',
          'Yes, I am sure!'
        ],
        dangerMode: true,
      }).then(function(isConfirm) {
        if (isConfirm) {
        
          $.ajax({
                url: "<?php echo base_url(); ?>/admin/groupstatus",
                type: 'post',
                data: {groupid:groupid,groupstatus:groupstatus,[csrfName]:csrfHash},
                cache: false,
                success: function(response){
                  //alert(response);
                  if(response == 1)
                  {
                    swal({
                      title: 'Status changed!',
                      icon: 'success'
                    })
                  }

                },
          });

        }
      });
    
  });

  $('#roletable').find('.table-danger').each(function(){
    $(this).removeClass("odd");
  });

});

</script>


<?php include 'include/footer.php';?>
</body>
</html>