<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITANOH - Social Community</title>
    
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>/assets/images/favicon.png">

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
            <div class="login-box" style="max-width: 1024px">
                <div class="row">
                    <div class="col-lg-5 col-12">
                        <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>/assets/images/logo.png" alt="" class="img-fluid logo d-block mx-auto mb-4"></a>
                                <div class="card card1 mb-0">
                                    <div class="card-body p-4 p-sm-5">
                                        <div class="row gy-4">
                                            <div class="col-lg-12 col-12">
                                                <h4 class="mb-4">Se connecter</h4>
                                                    <?php
                                                    $encrypter = \Config\Services::encrypter();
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
                                                            <input type="text" autofocus class="form-control" id="email" name="email" placeholder="E-mail"  <?php if(isset($_COOKIE['auth_id']) && $_COOKIE['auth_id']!=""){ ?> value="<?php echo $encrypter->decrypt($_COOKIE['auth_id']); ?>" <?php }?>>
                                                            <label id="email-error" class="error" for="email" style="display: none;">Ce champ est obligatoire.</label>
                                                        </div>
                                    
                                                        <div class="mb-3">
                                                            <div class="icon-box">
                                                                <input type="password" name="password" id="password" class="form-control" placeholder="Mot de passe" <?php if(isset($_COOKIE['auth_pass']) && $_COOKIE['auth_pass']!=""){ ?> value="<?php echo $encrypter->decrypt($_COOKIE['auth_pass']); ?>" <?php }?>>
                                                                <i class="fas fa-eye icon1 toggle-password"></i>
                                                            </div>
                                                            <label id="password-error" class="error" for="password" style="display: none;">Ce champ est obligatoire.</label>
                                                        </div>
                                                        <div class="mb-3 d-flex justify-content-between">
                                                            <div class="me-2">
                                                                <input type="checkbox" name="remember" id="remember" checked>
                                                                <label>Souviens-toi de moi</label>
                                                            </div>
                                                            <div class="">
                                                                <p class="mb-0 text-end"><a href="<?php echo base_url(); ?>/forget-password" class="text-main">Mot de passe oublié?</a></p>
                                                            </div>
                                                        </div>
                                    
                                                        <div class="mt-4 text-center">
                                                            <input type="submit" name="submit" id="loginSubmitBtn" value="Se connecter" class="btn btn1 w-100">
                                                            <p class="text-muted fs-12 mb-0 mt-2 itanoh-auth-wait" id="loginWaitMsg" style="display:none;">Veuillez patienter… connexion en cours.</p>
                                                        </div>
                            
                                                        <div class="mt-2 text-center">
                                                            <!-- <a href="<?php //echo base_url(); ?>/loginocean" class="btn btn1" id="loginwithocean">Login with Ocean</a> -->
                                                             <a href="javascript:void(0);" class="btn btn1 w-100" id="loginocean" data-bs-toggle="modal" data-bs-target="#myModal2">Connectez-vous avec Océan</a><!-- 
                                                            <input class="btn btn1 mt-2" id="myBtn2" type="submit" name="submit_bio" value="Edit Bio" data-bs-toggle="modal" data-bs-target="#myModal2"> -->
                                                            <!--<a href="#" class="btn btn1 disabled">Login with Odg</a>-->
                                                        </div>
                                    
                                                        <div class="mb-0 mt-3 text-center"><p class="mb-0">Vous n'avez pas de compte ? <a href="<?php echo base_url(); ?>/signup" class="text-main">S'inscrire</a></p></div>
                                                    </form>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                    </div>
                    <div class="col-lg-6 col-12 align-self-center ms-auto text-lg-end mt-4 mt-lg-0">
                        <img src="<?php echo base_url(); ?>/assets/images/login-img.png" class="img-fluid user" alt="" style="width: 100%;">
                    </div>
                </div>
                
                    <div id="myModal2" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="padding: 20px">
                                <div class="modal-header align-items-center">
                                    <h5 class="modal-title" id="modalBasicLabel">Connectez-vous avec Oceandegrace</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                            
                                <div class="card-body">
                                    <form action="<?php echo base_url(); ?>/dologin" method="post" class="form form1" id="form">
                                        <?= csrf_field() ?>
                                        <div class="mb-3">
                                            <input type="text" class="form-control" id="oemail" name="email" placeholder="E-mail">
                                            <label id="oemail-error" class="error" for="email" style="display: none;">Ce champ est obligatoire.</label>
                                        </div>
                    
                                        <div class="mb-3">
                                            <input type="password" name="password" id="opassword" class="form-control" placeholder="Mot de passe">
                                            <label id="opassword-error" class="error" for="password" style="display: none;">Ce champ est obligatoire.</label>
                                        </div>
    
                                        <div class="mt-2 text-center">
                                            <a href="javascript:void(0);" class="btn btn1" id="loginwithocean">Connectez-vous avec Océan</a>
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
            },
            submitHandler: function(form) {
                var $btn = $('#loginSubmitBtn');
                $btn.prop('disabled', true).val('Veuillez patienter…');
                $('#loginWaitMsg').show();
                form.submit();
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
                var $obtn = $('#loginwithocean');
                $obtn.addClass('disabled').css('pointer-events','none').text('Veuillez patienter…');
                $.ajax({
                    url: "<?php echo base_url(); ?>/loginwithocean",
                    type: "POST",
                    data: {
                        email: email,password:password,[csrfName]: csrfHash
                    },
                    cache: false,
                    success: function(result){
                        window.location.href= "<?php echo base_url(); ?>/home";
                    },
                    error: function(){
                        $obtn.removeClass('disabled').css('pointer-events','').text('Connectez-vous avec Océan');
                        alert("Connexion échouée. Réessayez.");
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