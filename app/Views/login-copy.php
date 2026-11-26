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
</head>
<body>
    <div class="login-section d-flex flex-column justify-content-center">
        <div class="container">
            <div class="login-box">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>/assets/images/logo.png" alt="" class="img-fluid logo d-block mx-auto mb-4"></a>
                <div class="card card1">
                    <div class="card-body text-center p-4 p-sm-5">
                        <h4 class="mb-4">Login</h4>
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
                        <form action="<?php echo base_url(); ?>/dologin" method="post" class="form form1" id="form">
                             <?= csrf_field() ?>
                            <div class="mb-3">
                                <input type="text" class="form-control" id="email" name="email" placeholder="Email">
                                <label id="email-error" class="error" for="email" style="display: none;">This field is required.</label>
                            </div>
        
                            <div class="mb-3">
                                <div class="icon-box">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                                    <i class="fas fa-eye icon1 toggle-password"></i>
                                </div>
                                <label id="password-error" class="error" for="password" style="display: none;">This field is required.</label>
                            </div>
                            <div class="mb-3">
                                <input type="checkbox" name="remember" id="remember" checked>
                                <label>Remeber Me</label>
                            <!--</div>-->
                            <!--<div class="mb-3">-->
                                <p class="mb-0 text-end mt-3"><a href="<?php echo base_url(); ?>/forget-password" class="text-main">Forgot Password?</a></p>
                            </div>
        
                            <div class="mt-4 text-center">
                                <input type="submit" name="submit" value="Login" class="btn btn1">
                            </div>

                            <div class="mt-3 text-center">
                                <!-- <a href="<?php //echo base_url(); ?>/loginocean" class="btn btn1" id="loginwithocean">Login with Ocean</a> -->
                                 <a href="javascript:void(0);" class="btn btn1" id="loginocean" data-bs-toggle="modal" data-bs-target="#myModal2">Login with Ocean</a><!-- 
                                <input class="btn btn1 mt-2" id="myBtn2" type="submit" name="submit_bio" value="Edit Bio" data-bs-toggle="modal" data-bs-target="#myModal2"> -->
                                <!--<a href="#" class="btn btn1 disabled">Login with Odg</a>-->
                            </div>
        
                            <div class="mb-0 mt-3"><p class="mb-0">Don't have an account? <a href="<?php echo base_url(); ?>/signup" class="text-main">Sign up</a></p></div>
                        </form>
                        
                    </div>
                </div>
                <div id="myModal2" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="padding: 20px">
                            <div class="modal-header align-items-center">
                                <h5 class="modal-title" id="modalBasicLabel">Login With Oceandegrace</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        
                            <div class="card-body">
                                <form action="<?php echo base_url(); ?>/dologin" method="post" class="form form1" id="form">
                                    <?= csrf_field() ?>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="oemail" name="email" placeholder="Email">
                                        <label id="oemail-error" class="error" for="email" style="display: none;">This field is required.</label>
                                    </div>
                
                                    <div class="mb-3">
                                        <input type="password" name="password" id="opassword" class="form-control" placeholder="Password">
                                        <label id="opassword-error" class="error" for="password" style="display: none;">This field is required.</label>
                                    </div>

                                    <div class="mt-3 text-center">
                                        <a href="javascript:void(0);" class="btn btn1" id="loginwithocean">Login with Ocean</a>
                                        <!-- <a href="#" class="btn btn1 disabled">Login with Odg</a> -->
                                    </div>
                                </form>
                            </div>
                        </div>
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
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                }
            }
        });


        $('#loginwithocean').click(function(){

            var email = $('#oemail').val();
            var password = $('#opassword').val();
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            if(email !="" && password !="")
            {
                $('#oemail-error').hide();
                $('#opassword-error').hide();
                $.ajax({
                    url: "<?php echo base_url(); ?>/loginwithocean",
                    type: "POST",
                    data: {
                        email: email,password:password,[csrfName]: csrfHash
                    },
                    cache: false,
                    success: function(result){
                        // console.log(result);
                        window.location.href= "<?php echo base_url(); ?>/home";
                    }
                });
            }
            else
            {
                $('#oemail-error').show();
                $('#opassword-error').show();
            }
        });
        
    });


    $(document).on('click', '.toggle-password', function() {

        $(this).toggleClass("fa-eye fa-eye-slash");
        
        var input = $("#password");
        input.attr('type') === 'password' ? input.attr('type','text') : input.attr('type','password')
    });
    
</script>
</body>
</html>