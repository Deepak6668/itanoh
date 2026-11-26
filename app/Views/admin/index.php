<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin | Itanoh social community</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/assets-vendors/css/vendor.bundle.base.css">
    <!-- Layout styles -->
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/style.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/custom.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/responsive.css">
    <!-- End layout styles -->
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>/assets/images/favicon.png">
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
          <div class="row flex-grow">
            <div class="col-lg-4 mx-auto">
              <div class="auth-form-light text-left p-4 p-sm-5 text-center">
                <div class="brand-logo logo-text">
                  <img src="<?php echo base_url() . '/assets/images/logo.png';?>" class="img-fluid logo">
                </div>
                <h3>Login</h3>
                <?php

                    if($error = session()->getFlashdata('error'))
                    {
                        ?>
                        <div class="alert alert-danger" role="alert">
                          <?php echo $error; ?>
                        </div>
                        <?php
                    }
                    if($success = session()->getFlashdata('success'))
                    {
                        ?>
                        <div class="alert alert-success" role="alert">
                          <?php echo $success; ?>
                        </div>
                        <?php
                    }
                ?>
                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <form class="pt-3" action="<?php echo base_url(); ?>/admin/logincheck" method="post" class="form form1" id="form">
                  <?= csrf_field() ?>
                  <div class="form-group">
                    <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="Email">
                    <label id="email-error" class="error" for="email" style="display: none;">This field is required.</label>
                  </div>
                  <div class="form-group">
                    <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Password">
                    <label id="password-error" class="error" for="password" style="display: none;">This field is required.</label>
                  </div>
                  <!--<div class="mb-2 d-flex justify-content-between align-items-center">
                    <div class="form-check mt-0">
                      <label class="form-check-label text-muted">
                        <input type="checkbox" class="form-check-input"> Remember me </label>
                    </div>
                  </div>-->
                  <div class="mt-3 text-center">
                    <input type="submit" name="submit" value="SIGN IN" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn" >
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script> 
<script type="text/javascript">
    $(document).ready(function () {

        $('#form').validate({ // initialize the plugin
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                }
            }
        });
        
    });
</script> 
    
</body>
</html>