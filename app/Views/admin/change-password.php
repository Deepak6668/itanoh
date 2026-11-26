<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-lock"></i>
                </span> Change Password
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <form class="pt-3" method="post" class="form form1" id="form">
                    <?= csrf_field() ?>
                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Current Password</label>
                          <input type="password" class="form-control" name="current_password" id="current_password" placeholder="Current Password">
                          <label id="current_password-error" class="error" for="password" style="display: none;">Password not matched.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">New Password</label>
                          <input type="password" class="form-control" name="password" id="password" placeholder="New Password" disabled>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Confirm New Password</label>
                          <input type="password" class="form-control" name="password_confirm" id="password_confirm" placeholder="Confirm Password" disabled>
                          <label id="password_confirm-error" class="error" for="password" style="display: none;">Password does not matched.</label>
                        </div>
                      </div>

                      <div class="col-md-12 align-self-end d-flex">
                        <input type="submit" name="submit_password" id="submit_password" value="Update" class="btn btn-lg btn-gradient-primary" disabled>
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
<script type="text/javascript">


  $('#current_password').keyup(function(){
        var current_password = $(this).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
                url: "<?php echo base_url(); ?>/admin/match-password",
                type: "post",
                data: {current_password:current_password,[csrfName]: csrfHash
                },
                cache: false,
                success: function(result){
                  //alert(result);
                  if(result == 1)
                  {
                    $('#password').removeAttr('disabled');
                    $('#password_confirm').removeAttr('disabled');
                    //$('#submit_password').removeAttr('disabled');
                    $('#current_password-error').hide();
                  }
                  else  
                  {
                    $('#current_password-error').show();
                    //$('#current_password').val('');
                    return false;
                  }
                }
        });
    });

  $('#password_confirm').keyup(function(){
    var password = $('#password').val();
    var password_confirm = $('#password_confirm').val();

    if(password == password_confirm)
    {
      $('#submit_password').removeAttr('disabled');
      $('#password_confirm-error').hide();
      $.ajax({
                url: "<?php echo base_url(); ?>/admin/change-password",
                type: "post",
                data: {password_confirm:password_confirm,[csrfName]: csrfHash
                },
                cache: false,
                success: function(result){
                  alert(result);
                }
        });
    }
    else
    {
      $('#submit_password').prop('disabled',true);
      $('#password_confirm-error').show();
      return false;
    }
  });

</script> 
<?php include 'include/footer.php';?>