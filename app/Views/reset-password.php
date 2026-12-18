<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Community</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/assets/css/responsive.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
        integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style type="text/css">
        .error{
            color: red;
        }
    </style>
</head>
<body>
    <div class="login-section d-flex flex-column justify-content-center">
        <div class="container">
            <div class="login-box">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>/assets/images/logo.png" alt="" class="img-fluid logo d-block mx-auto mb-4"></a>
                <div class="card card1">
                    <div class="card-body text-center p-4 p-sm-5">
                        <h4 class="mb-4">Réinitialiser le mot de passe</h4>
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
                        <form action="<?php echo base_url(); ?>/reset-password" method="post" class="form form1" id="form">
                             <?= csrf_field() ?>
                            <div class="mb-3">
                                <input type="password" class="form-control" id="password" name="password" placeholder="New Password">
                                <label id="password-error" class="error" for="password" style="display: none;">This field is required.</label>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password">
                                <label id="password-error" class="error" for="confirm_password" style="display: none;">This field is required.</label>
                            </div>
        
                            <div class="mt-4 text-center">
                                <input type="submit" name="submit" value="Reset Password" class="btn btn1">
                            </div>
                            
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script> 
<script type="text/javascript">
    $(document).ready(function () {

        $('#form').validate({ // initialize the plugin
            rules: {
                password: {
                    required: true,
                },
                confirm_password: {
                    required: true,
                    equalTo:'#password'
                }
            }
        });

        /*$('#loginwithocean').click(function(){

            var email = $('#email').val();
            var password = $('#password').val();
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            if(email !="" && password !="")
            {
                $('#email-error').hide();
                $('#password-error').hide();
                $.ajax({
                    url: "<?php echo base_url(); ?>/loginwithocean",
                    type: "POST",
                    data: {
                        email: email,password:password,[csrfName]: csrfHash 
                    },
                    cache: false,
                    success: function(result){
                        window.location.href= "<?php echo base_url(); ?>/home";
                    }
                });
            }
            else
            {
                $('#email-error').show();
                $('#password-error').show();
            }
        });*/
        
    });
</script>
</body>
</html> 