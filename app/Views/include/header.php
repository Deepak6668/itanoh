<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITANOH - Social Community</title>

    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>/assets/images/favicon.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" integrity="sha512-xmGTNt20S0t62wHLmQec2DauG9T+owP9e6VU8GigI0anN7OXLip9i7IwEhelasml2osdxX71XcYm6BQunTQeQg==" crossorigin="anonymous" />
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/assets/css/responsive.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/assets/css/itanoh.css?v=20261221i">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!--messages--->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.2.3/animate.min.css">
    <!--messages--->


    <!-- toaster -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@3.0.3/dist/index.min.js"></script>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"
    />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />
    <style>
    /* Hide the country name in dropdown */
    /* .iti__country-name {
        display: none;
    }*/
    .iti--allow-dropdown{
        width:100%!important;
    }
    .error{
        color: red;
    }
    
    </style>

    <style type="text/css">
        .verfify-button:hover {
            text-decoration: underline;
        }
        #toast-container > .toast-like {
          background-image: url("<?php echo base_url(); ?>/assets/emoji/images/thumbs-up-regular.svg") !important;
          background-size:22px;
        }
        #toast-container > .toast-comment {
          background-image: url("<?php echo base_url(); ?>/assets/emoji/images/comment-regular.svg") !important;
          background-size:22px;
        }
    </style>
    <script>
        window.ITANOH_BASE_URL = <?php echo json_encode(rtrim(base_url(), '/')); ?>;
        var BASE_URL = window.ITANOH_BASE_URL;
    </script>
</head>
<body id="body-section">
    <?php
    $lastSegment = service('uri')->getSegment(service('uri')->getTotalSegments());
    $page = $lastSegment;
    ?>
    <button id="playaudio" style="display:none" onclick="playaudiobuttonclick();">playaudio</button>
    <?php $sound_url = base_url()."/assets/notification.mp3"; ?>
    <audio id="chatAudio"><source src="<?php echo $sound_url; ?>" type="audio/ogg"><source src="<?php echo $sound_url; ?>" type="audio/mpeg"></audio>
    <?php 
    $request = \Config\Services::request();
    $uri = $request->uri;
     $page_url = $uri->getSegment(1); ?>
    <?php
        $profileSrc = (isset($detail['profile_pic']) && $detail['profile_pic'] != null)
            ? base_url() . '/' . $detail['profile_pic']
            : base_url() . '/assets/images/user.jpg';
        $navPage = isset($page_url) ? $page_url : '';
        $homeActive = ($navPage === '' || $navPage === 'home');
        $groupActive = in_array($navPage, ['group', 'group-info', 'creategroup', 'new-group', 'group-media'], true);
        $marketActive = in_array($navPage, ['marketplace', 'product', 'cart', 'checkout', 'order', 'stripe', 'payment-success', 'thank-you'], true);
        $videoActive = in_array($navPage, ['videos', 'video'], true);
    ?>
    <header class="header-section itanoh-topbar">
        <div class="itanoh-topbar-inner">
            <a href="<?php echo base_url();?>/home" class="itanoh-brand">
                <img src="<?php echo base_url(); ?>/assets/images/logo.png" alt="ITANOH" class="img-fluid logo">
            </a>

            <nav class="itanoh-main-nav" aria-label="Principal">
                <a href="<?php echo base_url();?>/home" class="itanoh-nav-link<?php echo $homeActive ? ' is-active' : ''; ?>"><i class="bi bi-house"></i><span>Accueil</span></a>
                <a href="<?php echo base_url();?>/group" class="itanoh-nav-link<?php echo $groupActive ? ' is-active' : ''; ?>"><i class="bi bi-people"></i><span>Groupes</span></a>
                <a href="<?php echo base_url();?>/marketplace" class="itanoh-nav-link<?php echo $marketActive ? ' is-active' : ''; ?>"><i class="bi bi-shop"></i><span>Marché</span></a>
                <a href="<?php echo base_url();?>/videos" class="itanoh-nav-link<?php echo $videoActive ? ' is-active' : ''; ?>"><i class="bi bi-play-btn"></i><span>Vidéos</span></a>
            </nav>

            <div class="search-box itanoh-search">
                <i class="bi bi-search icon" id="searchIcon"></i>
                <input type="text" id="srch_frnd" name="srch_frnd" class="form-control srch_frnd" placeholder="Rechercher ITANOH..." onkeyup="searchBytext(this.value)">
                <i class="bi bi-x-lg itanoh-search-close d-none" id="closeIcon"></i>
                <div id="show_data" class="scrollbar" style="display: none"></div>
            </div>

            <div class="header-right itanoh-tools">
                <button type="button" class="itanoh-icon-btn itanoh-search-toggle" aria-label="Rechercher" onclick="document.querySelector('.itanoh-search').classList.toggle('is-open')">
                    <i class="bi bi-search"></i>
                </button>
                <div class="position-relative">
                    <a id="user_notifi" class="links itanoh-icon-btn" aria-label="Notifications"><i class="bi bi-bell"></i>
                        <?php
                        $read_msg = '';
                        if($read_msg == 1)
                        {
                            ?>
                                <i class="fa-solid fa-circle live_msg"></i>
                            <?php
                        }
                        ?>
                    </a>
                    <div id="notifi_content" class="scrollbar" style="display: none"></div>
                </div>
                <a href="javascript:void(0);" class="links itanoh-icon-btn msg-toggle itanoh-msg-mobile" aria-label="Messages"><i class="bi bi-chat"></i>
                    <i class="fa-solid fa-circle newmsgnptificationbar" style="display:none;"></i>
                </a>
                <a href="<?php echo base_url() . '/chats';?>" class="links itanoh-icon-btn msg-toggle itanoh-msg-desktop" aria-label="Messages"><i class="bi bi-chat"></i>
                    <i class="fa-solid fa-circle newmsgnptificationbar" style="display:none;"></i>
                </a>
                <div class="links itanoh-profile">
                    <div class="dropdown dropdown1">
                        <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?php echo $profileSrc; ?>" id="pro_img2" class="img-fluid user" alt="">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                          <li><a class="dropdown-item" href="<?php echo base_url(); ?>/profile">Profil</a></li>
                          <li><a class="dropdown-item" href="<?php echo base_url(); ?>/friends">Amis</a></li>
                          <li><a class="dropdown-item" href="<?php echo base_url(); ?>/cart">Panier</a></li>
                          <li><a class="dropdown-item" href="<?php echo base_url(); ?>/order">Mes commandes</a></li>
                          <li><a class="dropdown-item" href="<?php echo base_url(); ?>/setting">Paramètre</a></li>
                          <li><a class="dropdown-item" href="<?php echo base_url(); ?>/logout">Se déconnecter</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <nav class="itanoh-bottom-nav" aria-label="Mobile">
        <a href="<?php echo base_url();?>/home" class="itanoh-bottom-link<?php echo $homeActive ? ' is-active' : ''; ?>"><i class="bi bi-house"></i><span>Accueil</span></a>
        <button type="button" class="itanoh-bottom-link bar-toggle"><i class="bi bi-compass"></i><span>Explorer</span></button>
        <a href="<?php echo base_url();?>/create-story" class="itanoh-bottom-plus" aria-label="Créer"><i class="bi bi-plus-lg"></i></a>
        <a href="<?php echo base_url();?>/marketplace" class="itanoh-bottom-link<?php echo $marketActive ? ' is-active' : ''; ?>"><i class="bi bi-shop"></i><span>Marché</span></a>
        <a href="<?php echo base_url();?>/profile" class="itanoh-bottom-link"><i class="bi bi-person"></i><span>Profil</span></a>
    </nav>
   