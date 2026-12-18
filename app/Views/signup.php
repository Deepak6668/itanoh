<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Community</title>
    
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>/assets/images/favicon.png">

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
        /* Make Select2 look like Bootstrap form-control */
        /*.select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
            color: #495057;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
            right: 10px;
        }
*/
    </style>
    <style>
        /* Hide the country name in dropdown */
        .iti__country-name {
            display: none;
        }
    
        /* Optional: Reduce dropdown width if needed */
        /*.iti__country-list {
            min-width: 120px;
        }*/
        .iti--allow-dropdown{
    	    width:100%!important;
    	}
    </style>
    <!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body>
    <div class="login-section d-flex flex-column justify-content-center">
        <div class="container">
            <div class="login-box" style="max-width: 1024px;">
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>/assets/images/logo.png" alt="" class="img-fluid logo d-block mx-auto mb-4"></a>
                        <div class="card card1">
                            <?php if (session()->get('errors')): ?>
                                <div class="alert alert-danger">
                                    <ul>
                                        <?php foreach (session('errors') as $error): ?>
                                            <li><?= esc($error) ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            <?php endif ?>

                            <div class="card-body p-4 p-sm-5">
                                <h4 class="mb-4 text-center">S'inscrire</h4>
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
                                <form action="<?php echo base_url(); ?>/dosignup" method="post" class="form form1" id="form">
                                     <?= csrf_field() ?>
                                    <div class="mb-3">
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Nom" value="<?php if(isset($data['name'])) {echo $data['name'];} ?>">
                                    </div>
        
                                    <div class="mb-3">
                                        <input type="text" name="email" class="form-control" placeholder="E-mail" value="<?php if(isset($data['email'])) {echo $data['email'];} ?>">
                                    </div>
                                    <input type="hidden" name="username" id="username" class="form-control" value="<?php if(isset($data['username'])) {echo $data['username'];} ?>">
                                   <div class="mb-3">
                                       <label class="form-label mb-1 me-3">Gender</label>
                                        <label class="me-1">
                                            <input type="radio" class="gender" name="gender" value="Male" checked>
                                            Male
                                        </label>

                                        <label class="me-1">
                                            <input type="radio" class="gender" name="gender" value="Female">
                                            Female
                                        </label>

                                        <label class="me-1">
                                            <input type="radio" class="gender" name="gender" value="Other">
                                            Other
                                        </label>
                                    </div>
        
                                    <div class="mb-3">
                                        <input type="tel" class="form-control" id="number" name="phone_number" placeholder="Téléphone" value="<?php if(isset($data['number'])) {echo $data['number'];} ?>">
                                        <input type="hidden" name="phone_code" id="phone_code" value="+33">
                                        <label id="number-error" class="error" for="number"></label>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <select name="country" id="country" class="form-control select2-field">
                                            <option value="">Select Country</option>
                                            <?php
                                            if(isset($result))
                                            {
                                                foreach($result as $country)
                                                {
                                                    ?>
                                            <option value="<?php echo $country->Country_ID;?>"><?php echo $country->Name; ?></option>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                        <label id="country-error" class="error" for="country"></label>
                                    </div>
                                    
                
                                    <div class="mb-3 position-relative">
                                        <input type="password" id="password" name="password" class="form-control pe-5" placeholder="Mot de passe">
                                        <i class="fa fa-eye toggle-password" toggle="#password" style="position: absolute; right: 12px; top: 15px; cursor: pointer; z-index: 2;"></i>

                                    </div>
        
                                    <div class="mb-3 position-relative">
                                        <input type="password" id="confirm_password" name="confirm_password" class="form-control pe-5" placeholder="Confirmez le mot de passe">
                                        <i class="fa fa-eye toggle-password" toggle="#confirm_password" style="position: absolute; right: 12px; top: 15px; cursor: pointer; z-index: 2;"></i>

                                    </div>
                
                                    <div class="mt-4 text-center">
                                        <input type="submit" name="signup" id="signupSubmitBtn" value="S'inscrire" class="btn btn1 w-100">
                                        <p class="text-muted fs-12 mb-0 mt-2 itanoh-auth-wait" id="signupWaitMsg" style="display:none;">Veuillez patienter… création du compte et envoi de l'e-mail.</p>
                                    </div>
        
                                    <div class="mt-2 text-center">
                                        <!-- <a href="javascript:void(0);" class="btn btn1" id="loginwithocean">Signup with Ocean</a> -->
                                        <a href="javascript:void(0);" class="btn btn1 w-100" id="loginocean" data-bs-toggle="modal" data-bs-target="#myModal2">Connectez-vous avec Océan</a>
                                        <!--<a href="#" class="btn btn1 disabled">Signup with Odg</a>-->
                                    </div>
                
                                    <p class="mb-0 mt-3 text-center">Vous avez déjà un compte? <a href="<?php echo base_url(); ?>/login" class="text-main">Se connecter</a></p>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 align-self-center ms-auto text-lg-end mt-4 mt-lg-0">
                        <img src="<?php echo base_url(); ?>/assets/images/login-img.png" class="img-fluid user" alt="" style="width: 100%;">
                    </div>
                </div>
                
                <div id="myModal2" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered"><!-- modal-lg -->
                        <div class="modal-content" style="padding: 20px">
                            <div class="modal-header align-items-center">
                                <h5 class="modal-title" id="modalBasicLabel">Connectez-vous avec Oceandegrace</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        
                            <div class="card-body">
                                <form action="<?php echo base_url(); ?>/dologin" method="post" class="form form1" id="form1">
                                    <?= csrf_field() ?>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="oemail" name="email" placeholder="E-mail">
                                        <label id="oemail-error" class="error" for="email" style="display: none;">Ce champ est obligatoire.</label>
                                    </div>
                
                                    <div class="mb-3">
                                        <input type="password" name="password" id="opassword" class="form-control" placeholder="Mot de passe">
                                        <label id="opassword-error" class="error" for="password" style="display: none;">Ce champ est obligatoire.</label>
                                    </div>

                                    <div class="mt-3 text-center">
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
        
        // Custom method for strong password
        $.validator.addMethod("strongPassword", function(value, element) {
            return this.optional(element) || 
                /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{6,}$/.test(value);
        }, "Le mot de passe doit contenir au moins 6 caractères, y compris une lettre, un chiffre et un symbole.");

        $('#form').validate({ 
            rules: {
                name:'required',
                country:'required',
                gender:'required',
                email: {
                    required: true,
                    email: true
                },
                phone_number:{
                    required:true,
                    digits:true,
                },
                password: {
                    required: true,
                    strongPassword:true,
                },
                confirm_password:{
                    required:true,
                    equalTo:'#password',
                }
            },
            messages:
            {
                name:'Ce champ est obligatoire.',
                country:{
                    required:'Ce champ est obligatoire.',
                },
                email:{
                    required:'Ce champ est obligatoire.',
                    email:"S'il vous plaît, mettez une adresse email valide.",
                },
                phone_number:{
                    required:'Ce champ est obligatoire.',
                    digits:"Merci de n'entrer que des chiffres.",
                },
                password:{
                    required:'Ce champ est obligatoire.', 
                    strongPassword: "Le mot de passe doit contenir au moins 6 caractères, une lettre, un chiffre et un symbole.",
                },
                confirm_password:{
                    required:'Ce champ est obligatoire.',
                    equalTo:"Entrez à nouveau la même valeur s'il vous plait."
                }
            }
        });
        
        var input = document.querySelector("#number");
        var iti = window.intlTelInput(input, {
            separateDialCode: true,
            initialCountry:"fr",
            preferredCountries: ["fr","us", "co", "in", "de", "zw"],
            formatOnDisplay: false,
            nationalMode: false,
            autoPlaceholder: "off",
        });

        $('.select2-field').select2({
            placeholder: "Sélectionnez un pays",
            allowClear: true,
            width: '100%'
        });

        // Toggle password visibility
        $('.toggle-password').click(function () {
            let input = $($(this).attr('toggle'));
            let type = input.attr('type') === 'password' ? 'text' : 'password';
            input.attr('type', type);
            $(this).toggleClass('fa-eye fa-eye-slash');
        });

        
        $('#name').change(function(){
            var nameVal = $(this).val();
            nametoL = nameVal.toLowerCase();
            nameNos = nametoL.replace(' ','.');
            nameNoss = nameNos.replace(' ','.');
            $('#username').val(nameNoss);
        });

        /*$('#signupwithocean').click(function(){

            var signup = 'signup';
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            
            $.ajax({
                url: "<?php echo base_url(); ?>/signupwithocean",
                type: "POST",
                data: {
                    signup: signup,[csrfName]: csrfHash 
                },
                cache: false,
                success: function(result){
                    console.log(result);
                    
                }
            });
            
        });*/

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
        
        // On form submit, populate the hidden phone_code + wait state
        $('#form').submit(function () {
            if (!$(this).valid()) {
                return false;
            }
            if (iti.isValidNumber()) {
                const dialCode = iti.getSelectedCountryData().dialCode;
                $('#phone_code').val("+" + dialCode); // store +33 etc.
                $('#number').val(iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL));
                
                let rawNumber = $('#number').val().replace(/\D/g, '');
                $('#number').val(rawNumber);
                var $btn = $('#signupSubmitBtn');
                $btn.prop('disabled', true).val('Veuillez patienter…');
                $('#signupWaitMsg').show();
                return true; // allow form to submit
            } else {
                const errorCode = iti.getValidationError();
                const errorMap = {
                    0: "Numéro valide.",
                    1: "Numéro invalide.",
                    2: "Indicatif pays invalide.",
                    3: "Trop court.",
                    4: "Trop long.",
                    5: "Numéro invalide."
                };
                const msg = errorMap[errorCode] || "Numéro invalide.";
                $('#number-error').text(msg);
                $('#number-error').show();
                return false;
            }
            
        });

    });
</script>
</body>
</html>