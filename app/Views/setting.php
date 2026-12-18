<?php
    $session = \Config\Services::session(); // Needed for Point 5
?>
<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="main-div w-100">
            <div class="container-fluid p-0 profile-section">
                <?php include 'include/verify-reminder.php';?>
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1 cover-image overflow-hidden mb-0">
                            <div class="card-body position-relative p-0">
                                <?php
                                if($detail['cover_pic'] == null)
                                {
                                ?>
                                <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" alt="" class="img-fluid w-100 img1">
                                <?php
                                }
                                else
                                {
                                ?>
                                <img src="<?php echo base_url() .'/'.$detail['cover_pic']; ?>" alt="" class="img-fluid w-100 img1">
                                <?php
                                }
                                ?>
                                <a href="<?php echo base_url();?>/profile" class="edit">Edit Profile</a>
                            </div>
                        </div>

                        <div class="card card1 profile-box">
                            <div class="card-body text-center text-lg-start">
                                <div class="d-flex align-items-end flex-wrap flex-lg-nowrap justify-content-center">
                                    <div class=" me-lg-3">
                                        <div class="img1 mb-3 mb-lg-0">
                                                                                 
                                            <?php
                                                if($detail['profile_pic'] == null)
                                                {
                                            ?>
                                                <img src="<?php echo base_url(); ?>/assets/images/user.jpg" alt="" class="img-fluid">
                                            <?php
                                                }
                                                else
                                                {
                                                    ?>
                                                    <img src="<?php echo base_url() .'/'.$detail['profile_pic']; ?>" id="pro_img1" alt="" class="img-fluid">
                                                    <?php
                                                }
                                            ?>
                                            
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <h5 class="fs-18 mb-1"><?php echo $detail['name']; ?></h5>
                                        <p class="text-muted mb-2"><?php echo $detail['username']; ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="dropdown dropdown1">
                                <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                    <li><a class="dropdown-item" href="profile">Profile</a></li>
                                    <li><a class="dropdown-item" href="change-password">Change Password</a></li>
                                    <li><a class="dropdown-item" href="login">Logout</a></li>
                                </ul>
                            </div>
                        </div>

                        <?php
                        $accountPrivacy = itanoh_normalize_privacy($account_privacy ?? ($detail['account_privacy'] ?? 'public'));
                        $isPrivate = ($accountPrivacy === 'private');
                        ?>
                        <div class="card card1 itanoh-privacy-card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Account privacy</h6>
                            </div>
                            <div class="card-body">
                                <div class="itanoh-privacy-row">
                                    <div class="itanoh-privacy-copy">
                                        <strong id="itanohPrivacyTitle"><?php echo $isPrivate ? 'Private account' : 'Public account'; ?></strong>
                                        <p class="mb-0 text-muted" id="itanohPrivacyHelp">
                                            <?php echo $isPrivate
                                                ? 'Only friends see your posts, find you in search, and open your stories. Stories stay out of non-friends’ home tray.'
                                                : 'Anyone can see your posts and find you in search. Stories appear in friends’ home tray; others can open them from your profile.'; ?>
                                        </p>
                                    </div>
                                    <label class="itanoh-privacy-switch" title="Toggle privacy">
                                        <input type="checkbox" id="itanohPrivacyToggle" <?php echo $isPrivate ? 'checked' : ''; ?>>
                                        <span class="itanoh-privacy-slider"></span>
                                    </label>
                                </div>
                                <p class="itanoh-privacy-status mb-0 mt-2" id="itanohPrivacyStatus" aria-live="polite"></p>
                            </div>
                        </div>

                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">Change Password</h6>
                                    </div>
                                    <div class="w-100">
                                        <h6 class="mb-0" id="msg_txt"><?php //echo $detail1;?></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php
                                if($session->getFlashdata('success'))
                                {
                                    ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <?php echo $session->getFlashdata('success'); ?>
                                    </div>
                                    <?php
                                }
                                ?>
                                <form action="<?php echo base_url(); ?>/setting" method="post" id="form" class="form form1">
                                    
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-3 col-12">
                                            <label for="" class="form-label fs-14 mb-md-0">Old Password</label>
                                        </div>
                                        <div class="col-md-9 col-12">
                                            <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                            <div class="position-relative">
                                                <input type="password" id="old_pass" name="old_pass" class="form-control pe-5" placeholder="Mot de passe">
                                                <i class="fa fa-eye toggle-password" toggle="#old_pass" style="position: absolute; right: 12px; top: 15px; cursor: pointer; z-index: 2;"></i>
                                                <label id="incorrect-error" class="error" for="name" style="display: none;">Please enter correct password.</label>
                                            </div>
                                            <!--<input type="password" class="form-control" name="old_pass" id="old_pass">
                                            <label id="name-error" class="error" for="name" style="display: none;">This field is required.</label>
                                            <label id="incorrect-error" class="error" for="name" style="display: none;">Please enter correct password.</label>-->
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-3 col-12">
                                            <label for="" class="form-label fs-14 mb-md-0">New Password</label>
                                        </div>
                                        <div class="col-md-9 col-12">
                                            <div class="position-relative">
                                                <input type="password" id="password" name="password" class="form-control pe-5">
                                                <i class="fa fa-eye toggle-password" toggle="#password" style="position: absolute; right: 12px; top: 15px; cursor: pointer; z-index: 2;"></i>
                                                <label id="password-error" class="error" for="password" style="display: none;"></label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-3 col-12">
                                            <label for="" class="form-label fs-14 mb-md-0">Retype New Password</label>
                                        </div>
                                        <div class="col-md-9 col-12">
                                            <div class="position-relative">
                                                <input type="password" class="form-control pe-5" name="password_confirm" id="password_confirm">
                                                <i class="fa fa-eye toggle-password" toggle="#password_confirm" style="position: absolute; right: 12px; top: 15px; cursor: pointer; z-index: 2;"></i>
                                                <label id="password-error" class="error" for="password_confirm" style="display: none;"></label>
                                            </div>
                                            
                                        </div>
                                    </div>

                                    <div class="text-center mt-3">
                                        <input class="btn btn1 mt-2" id="submit_button" type="submit" name="submit_password" value="Change Password" disabled="">
                                    </div>

                                </form>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="message-box">
            <div class="scrollbar">
                <div class="inner">
                    <div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Friends</h6>
                        <div class="chatslist">
                            <?php
                                include('friend-list.php');
                            ?>
                        </div>                 

                    </div>
                </div>
            </div>

            <div class="search-box2">
                <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">
                <i class="fa-solid fa-search icon d-none d-lg-block"></i>
            </div>
        </div>
    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script> 

<script type="text/javascript">
    $("document").ready(function(){
        $.validator.addMethod("strongPassword", function(value, element) {
            return this.optional(element) || 
                /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{6,}$/.test(value);
        }, "Le mot de passe doit contenir au moins 6 caractères, y compris une lettre, un chiffre et un symbole.");

        $('#form').validate({ // initialize the plugin
            rules: {
                old_pass: "required",
                password: {
                    required: true,
                    strongPassword:true,
                },
                password_confirm: {
                    required: true,
                    equalTo: "#password"
                }
            }
        });
        
        // Toggle password visibility
        $('.toggle-password').click(function () {
            let input = $($(this).attr('toggle'));
            let type = input.attr('type') === 'password' ? 'text' : 'password';
            input.attr('type', type);
            $(this).toggleClass('fa-eye fa-eye-slash');
        });

        $("#password").prop('disabled', true);
        $("#password_confirm").prop('disabled', true);


        $('#old_pass').keyup(function(){

            var old_pass = $('#old_pass').val();
            var user_id = $('#user_id').val();
            

            var csrfName = '<?= csrf_token() ?>'; // CSRF Token name
            var csrfHash = '<?= csrf_hash() ?>';

            if(old_pass !="")
            {
               
                $.ajax({
                    url: "<?php echo base_url(); ?>/checksetting",
                    type: "POST",
                    data: {
                        old_pass: old_pass,user_id:user_id,[csrfName]: csrfHash
                    },
                    cache: false,
                    success: function(result){
                        // alert(result);
                        if(result == 0)
                        {
                            $('#incorrect-error').show();
                            // alert('Incorrect password!');
                            $('#submit_button').attr('disabled',true);
                            $("#password").prop('disabled', true);
                            $("#password_confirm").prop('disabled', true);
                            $("#password").val('');
                            $("#password_confirm").val('');
                        }
                        else
                        {
                            $('#submit_button').attr('disabled',false);
                            $('#incorrect-error').hide();
                            $("#password").prop('disabled', false);
                            $("#password_confirm").prop('disabled', false);
                        }
                    }
                });
            }
        });
        setTimeout(function() {
            $('#msg_txt').fadeOut('fast');
        }, 30000); // <-- time in milliseconds

        $('#itanohPrivacyToggle').on('change', function () {
            var $tog = $(this);
            var makePrivate = $tog.is(':checked');
            var privacy = makePrivate ? 'private' : 'public';
            var csrfName = $('.txt_csrfname').attr('name') || '<?= csrf_token() ?>';
            var csrfHash = $('.txt_csrfname').val() || '<?= csrf_hash() ?>';
            var data = { privacy: privacy };
            data[csrfName] = csrfHash;
            $('#itanohPrivacyStatus').text('Saving...').removeClass('is-ok is-err');
            $tog.prop('disabled', true);
            $.ajax({
                url: "<?php echo base_url(); ?>/update-account-privacy",
                type: "POST",
                data: data,
                dataType: 'json',
                cache: false
            }).done(function (res) {
                if (res && res.ok) {
                    var priv = res.privacy === 'private';
                    $('#itanohPrivacyTitle').text(priv ? 'Private account' : 'Public account');
                    $('#itanohPrivacyHelp').text(priv
                        ? 'Only friends see your posts, find you in search, and open your stories. Stories stay out of non-friends’ home tray.'
                        : 'Anyone can see your posts and find you in search. Stories appear in friends’ home tray; others can open them from your profile.');
                    $('#itanohPrivacyStatus').text('Saved').addClass('is-ok');
                } else {
                    $tog.prop('checked', !makePrivate);
                    $('#itanohPrivacyStatus').text('Could not save').addClass('is-err');
                }
            }).fail(function () {
                $tog.prop('checked', !makePrivate);
                $('#itanohPrivacyStatus').text('Could not save').addClass('is-err');
            }).always(function () {
                $tog.prop('disabled', false);
                setTimeout(function () { $('#itanohPrivacyStatus').text(''); }, 2500);
            });
        });
    });
</script>
<?php include 'include/footer.php';?>