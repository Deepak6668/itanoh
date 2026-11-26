<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Profile
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <form class="pt-3" action="<?php echo base_url(); ?>/admin/profile" method="post" class="form form1" id="form">
                    <?= csrf_field() ?>
                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Name</label>
                          <input type="text" class="form-control" id="name" name="name" placeholder="Name" value="<?php echo $profile_detail->name;?>">
                          <label id="name-error" class="error" for="name" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Email</label>
                          <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo $profile_detail->email;?>" readonly>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Phone</label>
                          <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone" value="<?php echo $profile_detail->phone;?>">
                          <label id="phone-error" class="error" for="phone" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="">Address</label>
                          <input type="text" class="form-control" name="address" id="address" placeholder="Address" value="<?php echo $profile_detail->address;?>">
                        </div>
                      </div>

                      <div class="col-md-12 align-self-end d-flex">
                        <!--<button class="btn btn-lg btn-gradient-primary">Update</button>-->
                        <input type="submit" name="submit_profile" value="Update" class="btn btn-lg btn-gradient-primary" >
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
    $(document).ready(function () {

        $('#form').validate({ // initialize the plugin
            rules: {
                name: {
                    required: true,
                },
                phone: {
                    required: true,
                }
            }
        });
        
    });
</script>         
<?php include 'include/footer.php';?>