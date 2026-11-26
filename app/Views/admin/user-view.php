<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> User Detail
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    

                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Profile Pic</label>
                          <br />
                            <?php
                                if(isset($user_list->profile_pic) && $user_list->profile_pic != '')
                                {
                                  ?>
                                    <img src="<?php echo base_url() . '/' .$user_list->profile_pic;?>" width="80">
                                  <?php
                                }
                                else
                                {
                                  ?>
                                    <img src="<?php echo base_url();?>/assets/images/user.jpg" width="80">
                                    
                                  <?php
                                }
                              ?>
                        </div>
                      </div>
                    
                    <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Cover Pic</label>
                          <br />
                            <?php
                                if(isset($user_list->cover_pic) && $user_list->cover_pic 
                                  != '')
                                {
                                  ?>
                                  <img src="<?php echo base_url() . '/' .$user_list->cover_pic;?>" height="80" width="150">

                                  <?php
                                }
                                else
                                {
                                  ?>
                                    <img src="<?php echo base_url();?>/assets/images/user.jpg" width="80">

                                  <?php
                                }
                              ?>
                        </div>
                      </div>

                      <?php
                        if(isset($user_list->name))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Name</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $user_list->name;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->email))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo $user_list->email;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->phone))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Phone</label>
                            <input type="phone" class="form-control" id="phone" name="phone" placeholder="phone" value="<?php echo $user_list->phone;?>" readonly>
                        </div>
                      </div>

                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->username))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Username</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="username" value="<?php echo $user_list->username;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->place_lives))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Place lives</label>
                            <input type="text" class="form-control" id="live" name="live" placeholder="live" value="<?php echo $user_list->place_lives;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->current_place))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Current place</label>
                            <input type="text" class="form-control" id="place" name="place" placeholder="place" value="<?php echo $user_list->current_place;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->m_status))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Marital status</label>
                            <input type="text" class="form-control" id="status" name="status" placeholder="status" value="<?php echo $user_list->m_status;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->work_edu))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Work education</label>
                            <input type="text" class="form-control" id="edu" name="edu" placeholder="edu" value="<?php echo $user_list->work_edu;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->address))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Address</label>
                            <input type="text" class="form-control" id="address" name="address" placeholder="address" value="<?php echo $user_list->address;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->hobbies))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Hobbies</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $user_list->hobbies;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>


                      <?php
                        if(isset($user_list->last_logi))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Last logi</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $user_list->last_logi;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->added_date))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Register Date</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $user_list->added_date;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($user_list->status))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Status</label>

                          <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                          <div class="form-group">
                              <select id="<?php echo $user_list->user_id;?>" name="userstatus" class="userstatus form-control">
                                <option value="Active" <?php if($user_list->login_status == 'Active'){echo 'selected="selected"';}?>>Active</option>
                                <option value="Deactive" <?php if($user_list->login_status == 'Deactive'){echo 'selected="selected"';}?>>Deactivate</option>
                              </select>
                          </div>
                          
                        </div>
                      </div>
                      <?php
                        }
                      ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!-- content-wrapper ends -->
         

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>



<?php include 'include/footer.php';?>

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


});

</script>
</body>
</html>