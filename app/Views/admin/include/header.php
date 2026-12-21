<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin | Itanoh social community</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/vendors/css/vendor.bundle.base.css">
    <!-- Layout styles -->
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/style.css">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/custom.css?v=20261221b">
    <link rel="stylesheet" href="<?php echo base_url();?>/admin-assets/css/responsive.css">
    <!-- End layout styles -->
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>/assets/images/favicon.png">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.2.3/animate.min.css">
<!-- font-icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.css">


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!--sweet alert-->
    <link data-require="sweet-alert@*" data-semver="0.4.2" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <style type="text/css">
      .d-none{
        display: none;
      }
      .not-found{
        background-color: white;
        height: 100px;
      }
      .not-found h5{
        padding:38px;
      }
    </style>
    <!--sweet alert-->
  </head>
<?php $uri = current_url(true); ?>
<?php $seg = $uri->getSegment(2); ?>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row flex-nowrap">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo logo-text" href="<?php echo base_url();?>/admin/home"><img src="<?php echo base_url() . '/assets/images/logo.png';?>" class="img-fluid logo"></a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-stretch">
          
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="nav-profile-img">
                  <img src="<?php echo base_url();?>/admin-assets/images/face1.jpg" alt="image">
                  <span class="availability-status online"></span>
                </div>
                <div class="nav-profile-text">
                  <p class="mb-1 text-black">
                    <?php
                        //print_r($detail);
                    ?>
                  </p>
                </div>
              </a>
              <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
                <a class="dropdown-item" href="<?php echo base_url();?>/admin/profile">
                  <i class="mdi mdi-account me-2"></i> Profile </a>
                <a class="dropdown-item" href="<?php echo base_url();?>/admin/change-password">
                  <i class="mdi mdi-lock me-2"></i> Change Password </a>
                <a class="dropdown-item" href="<?php echo base_url();?>/admin/logout">
                  <i class="mdi mdi-logout me-2"></i> Logout </a>
              </div>
            </li>
            
            <li class="nav-item nav-logout d-none d-lg-block">
              <a class="nav-link" href="<?php echo base_url();?>/admin/logout">
                <i class="mdi mdi-power"></i>
              </a>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="nav-profile-image">
                  <img src="<?php echo base_url();?>/admin-assets/images/face1.jpg" alt="profile">
                  <span class="login-status online"></span>
                  <!--change to offline or busy as needed-->
                </div>
                <div class="nav-profile-text d-flex flex-column">
                  <span class="font-weight-bold mb-2">Admin<?php //echo $profile_detail->name;?></span>
                  <!--<span class="text-secondary text-small">Admin</span>-->
                </div>
                <!-- <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i> -->
              </a>
            </li>
            <li class="nav-item <?php if($seg=='home'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/home';?>">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
              </a>
            </li>
            <li class="nav-item <?php if($seg=='add-notification' || $seg=='notifications'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/add-notification';?>">
                <span class="menu-title">Notification</span>
                <i class="mdi mdi-bell menu-icon"></i>
              </a>
            </li>
            <li class="nav-item <?php if($seg=='category' || $seg=='product'){ echo 'active'; } ?>">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <span class="menu-title">Marketplace</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url() . '/admin/category';?>">Product Category</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url() . '/admin/product';?>">All Product</a></li>
                </ul>
              </div>
            </li>
            <li class="nav-item <?php if($seg=='events'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/events';?>">
                <span class="menu-title">Events</span>
                <i class="mdi mdi-calendar menu-icon"></i>
              </a>
            </li>
            <!--<li class="nav-item">
              <a class="nav-link" href="<?php //echo base_url() . '/admin/category';?>">
                <span class="menu-title">Product Category</span>
                <i class="mdi mdi-playlist-check menu-icon"></i>
              </a>
            </li>-->
            <!--<li class="nav-item">
              <a class="nav-link" href="<?php //echo base_url() . '/admin/product';?>">
                <span class="menu-title">All Product</span>
                <i class="mdi mdi-shopping menu-icon"></i>
              </a>
            </li>-->
            <li class="nav-item <?php if($seg=='shipping'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/shipping';?>">
                <span class="menu-title">Shipping Cost</span>
                <i class="mdi mdi-currency-usd menu-icon"></i>
              </a>
            </li>
            <li class="nav-item <?php if($seg=='customer-order'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/customer-order';?>">
                <span class="menu-title">Orders</span>
                <i class="mdi mdi-cart-outline menu-icon"></i>
              </a>
            </li>
            <li class="nav-item <?php if($seg=='video'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/video';?>">
                <span class="menu-title">Videos</span>
                <i class="mdi mdi-video menu-icon"></i>
              </a>
            </li>
            <li class="nav-item <?php if($seg=='livestreaming'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/livestreaming';?>">
                <span class="menu-title">Live Streaming</span>
                <i class="mdi mdi-video menu-icon"></i>
              </a>
            </li>

            <li class="nav-item <?php if($seg=='user-list'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/user-list';?>">
                <span class="menu-title">Users</span>
                <i class="mdi mdi-account-check menu-icon"></i>
              </a>
            </li>

            <li class="nav-item <?php if($seg=='group-list'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/group-list';?>">
                <span class="menu-title">Group List</span>
                <i class="mdi mdi-account-multiple menu-icon"></i>
              </a>
            </li>
            
            <li class="nav-item <?php if($seg=='audio-list'){ echo 'active'; } ?>">
              <a class="nav-link" href="<?php echo base_url() . '/admin/audio-list';?>">
                <span class="menu-title">Audio List</span>
                <i class="mdi mdi-library-music menu-icon"></i>
              </a>
            </li>
            
            <!--<li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <span class="menu-title">Basic</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-crosshairs-gps menu-icon"></i>
              </a>
              <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="#">Buttons</a></li>
                  <li class="nav-item"> <a class="nav-link" href="#">Typography</a></li>
                </ul>
              </div>
            </li>-->
            
          </ul>
        </nav>
        <!-- partial -->