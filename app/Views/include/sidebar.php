<?php
    $side = isset($page_url) ? $page_url : '';
    $sideHome = ($side === '' || $side === 'home');
    $sideFriends = ($side === 'friends');
    $sideVideos = in_array($side, ['videos', 'video'], true);
    $sidePhotos = ($side === 'photos');
    $sideAudios = ($side === 'audios');
    $sideEvents = ($side === 'events');
    $sideMarket = in_array($side, ['marketplace', 'product', 'cart', 'checkout', 'stripe', 'payment-success', 'thank-you'], true);
    $sideOrders = in_array($side, ['order', 'my-orders'], true);
    $sideGroups = in_array($side, ['group', 'group-info', 'creategroup', 'new-group', 'group-media'], true);
?>
<div class="sidebar">
    <a class="itanoh-user-card" href="<?php echo base_url() . '/profile';?>">
        <?php
            $sidePic = (isset($detail) && is_array($detail) && !empty($detail['profile_pic'])) ? $detail['profile_pic'] : null;
            $sideName = (isset($detail) && is_array($detail) && !empty($detail['name'])) ? $detail['name'] : 'Utilisateur';
        ?>
        <?php if($sidePic == null) { ?>
            <img src="<?php echo base_url(); ?>/assets/images/user.jpg" id="pro_img" class="img-fluid user" alt="">
        <?php } else { ?>
            <img src="<?php echo base_url() .'/'.$sidePic; ?>" id="pro_img" class="img-fluid user" alt="">
        <?php } ?>
        <span>
            <h6 class="mb-1 fw-semibold"><?php echo ucwords(strtolower($sideName)); ?></h6>
            <p class="mb-0">Voir le profil</p>
        </span>
    </a>
    <div class="itanoh-side-scroll">
        <div class="itanoh-side-fold">
            <ul class="nav flex-column nav1">
                <li class="nav-item">
                     <a href="https://oceandegrace.com/evenements" target="_blank" class="nav-link blink_animation" id="upcoming_conference" style="display:none;"><i class="bi bi-calendar"></i> Conférence</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideHome ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/home"><i class="bi bi-house"></i> Actualités</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideFriends ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/friends"><i class="bi bi-people"></i> Amis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideVideos ? ' is-active' : ''; ?>" href="<?php echo base_url() . '/videos'?>"><i class="bi bi-play-btn"></i> Vidéos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sidePhotos ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/photos"><i class="bi bi-image"></i> Photos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideAudios ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/audios"><i class="bi bi-music-note"></i> Prières</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideEvents ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/events"><i class="bi bi-calendar"></i> Événements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideMarket ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/marketplace"><i class="bi bi-shop"></i> Marché</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideOrders ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/order"><i class="bi bi-bag-check"></i> Mes commandes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $sideGroups ? ' is-active' : ''; ?>" href="<?php echo base_url();?>/group"><i class="bi bi-people"></i> Groupes</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="bi bi-file-earmark-text"></i> Conditions</a>
                </li>
            </ul>
            <div class="itanoh-communities">
                <p class="itanoh-comm-title">Vos communautés</p>
                <a class="itanoh-comm" href="<?php echo base_url();?>/group"><img class="itanoh-comm-av" src="<?php echo base_url();?>/assets/images/story-eulog.jpg" alt=""> Communauté ODG</a>
                <a class="itanoh-comm" href="<?php echo base_url();?>/group"><img class="itanoh-comm-av" src="<?php echo base_url();?>/assets/images/story-arvind.jpg" alt=""> Foi et prière</a>
                <a class="itanoh-comm" href="<?php echo base_url();?>/group"><img class="itanoh-comm-av" src="<?php echo base_url();?>/assets/images/story-health.jpg" alt=""> Santé et bien-être</a>
                <a class="itanoh-comm" href="<?php echo base_url();?>/group"><img class="itanoh-comm-av" src="<?php echo base_url();?>/assets/images/story-family.jpg" alt=""> Vie de famille</a>
                <a class="itanoh-comm-more" href="<?php echo base_url();?>/group">Voir plus</a>
            </div>
        </div>
        <a class="itanoh-shop-card" href="<?php echo base_url();?>/marketplace">
            <span class="itanoh-shop-copy">
                <span class="itanoh-shop-kicker" style="line-height: 1.09;">Shop on<br><b>ITANOH</b></span>
                <span class="itanoh-shop-text">Discover products from our community.</span>
            </span>
            <span class="itanoh-shop-btn">Visit Marketplace <i class="bi bi-arrow-right"></i></span>
        </a>
    </div>
</div>
