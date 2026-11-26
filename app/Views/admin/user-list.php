<?php include 'include/header.php';?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> All User 
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                    </div>
                    <div class="table-responsive">
                      <table id="roletable" class="table table-striped border" >
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Profile Pic</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th class="text-center">Phone</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php
                              if(!empty($user_list))
                              {
                                $i= 1;
                              foreach($user_list as $val)
                              {
                          ?>
                            <tr id="tr<?php echo $val->user_id;?>" <?php if($val->login_status == 'Deactive'){ echo 'class="table-danger"';}?>>
                                <td><?php echo $i; ?></td>
                                <td>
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
                                  </td>
                                <td><?php echo $val->name;?></td>
                                <td><?php echo $val->email;?></td>
                                <td class="text-center">
                                  <?php echo $val->phone;?>
                                  
                                </td>
                                <td class="text-center">
                                  <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <select id="<?php echo $val->user_id;?>" name="userstatus" class="form-control userstatus">
                                      <option value="Active" <?php if($val->login_status == 'Active'){echo 'selected="selected"';}?>>Active</option>
                                      <option value="Deactive" <?php if($val->login_status == 'Deactive'){echo 'selected="selected"';}?>>Deactivate</option>
                                    </select>
                                </td>
                               <td>
                                  <a href="<?php echo base_url();?>/admin/user-detail/<?php echo $val->user_id;?>" title="view"><i class="fa fa-eye"></i></a>
                                  <a href="<?php echo base_url();?>/admin/user-post/<?php echo $val->user_id;?>" title="view post"><i class="fa fa-list"></i></a>
                                  <a href="javascript:void('0');" onclick="deleteUser('<?php echo $val->user_id;?>')" title="Delete user"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                          <?php
                              $i++;
                            }
                          }
                          else
                          {
                            ?>
                              <tr>
                                <td class="text-center" colspan="7">No records!</td>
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
  $('.userstatus').change(function(){
    var userstatus = $(this).val();
    var userid = $(this).attr('id');
    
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

          var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
          var csrfHash = $('.txt_csrfname').val();

          $.ajax({
                url: "<?php echo base_url(); ?>/admin/userstatus",
                type: 'post',
                data: {userid:userid,userstatus:userstatus,[csrfName]:csrfHash},
                cache: false,
                success: function(response){
                  //alert(response);
                  if(response == 1)
                  {
                    if(userstatus == 'Active')
                    {
                      $('#tr'+userid).removeClass("table-danger");
                    }
                    else
                    {
                      $('#tr'+userid).addClass("table-danger");
                    }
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
function deleteUser(user_id)
  {
      swal({
        title: "Are you sure delete this user ?",
        icon: "warning",
        buttons: [
          'No, cancel it!',
          'Yes, I am sure!'
        ],
        dangerMode: true,
      }).then(function(isConfirm) {
        if (isConfirm){

          var csrfName = $('.txt_csrfname').attr('name'); 
          var csrfHash = $('.txt_csrfname').val();

          $.ajax({
                url: "<?php echo base_url(); ?>/admin/delete-user",
                type: 'post',
                data: {user_id:user_id,[csrfName]:csrfHash},
                cache: false,
                success: function(response){
                  if(response == 1)
                  {
                    swal({
                      title: 'Status changed!',
                      icon: 'success'
                    });
                    location.reload();
                  }
                },
          });

        }
      });
  }
</script>

<?php include 'include/footer.php';?>
</body>
</html>