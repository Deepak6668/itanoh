<?php include 'include/header.php';
error_reporting(0);
$loginId = session()->id; 
?>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100">
            <div class="container-fluid p-0">
                <?php include 'include/verify-reminder.php';?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="w-100 me-2">
                        <h5 class="mb-0">Événements</h5>
                    </div>
                </div>
                <div class="tab-content border-0 p-0" id="nav-tabContent">
                    <div class="tab-pane fade active show" id="nav-g1" role="tabpanel" aria-labelledby="nav-g1-tab">
                        <div class="row g-3">
                        <?php if($result){ ?>
                            <?php foreach($result as $event){ 
                               ?>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="group-boxs">
                                        <div class="img1">
                                            <a href="<?php echo $event->event_url; ?>" target="_blank"> 
                                                <?php if($event->banner_img!=""){ ?>
                                                <img src="<?php echo base_url(); ?>/<?php echo $event->banner_img; ?>" class="img-fluid w-100" alt="">
                                            <?php }else{ ?>
                                                <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                            <?php } ?>
                                            </a>
                                        </div>
                                        <div class="txt">
                                            <h5 class="fs-6 mb-1"><a href="<?php echo $event->event_url; ?>"><?php echo ucfirst($event->title); ?></a></h5>

                                            <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($event->start_date)); ?> <span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($event->end_date)) ?></p>
                                            <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo $event->location; ?></p>
                                            <p>
                                                <i class="fa fa-share" onclick="shareIcon('<?php echo $event->id; ?>')"></i>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php }else{ ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <?php  echo "Événement introuvable."; ?>
                            </div>
                            <?php
                        } ?>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>

        <div class="message-box">

            <div class="scrollbar">

                <div class="inner">

                    <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>
                        <div class="chatslist">
                            <?php include('friend-list.php'); ?>
                        </div>
                </div>

            </div>

            <div class="search-box2">

                <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">

                <i class="fa-solid fa-search icon d-none d-lg-block"></i>

            </div>

        </div>
	</div>


    <!-- share to feed -->
<div id="share_event" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <!--aria-hidden="true"-->
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header align-items-center">
                <h5 class="modal-title" id="modalBasicLabel">Écrire un message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="get" id="form101" action="<?php echo base_url(); ?>/add-post" class="form form1" enctype="multipart/form-data">
                    <input type="hidden" name="event_id" id="event_id" >
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                    <div id="event-preview"></div>
                    <div class="mb-3">
                        <?php $exp = explode(' ',$detail['name']);?>
                            <textarea class="form-control" name="post_content" id="post_content101" placeholder="Qu'est-ce qui préoccupe votre esprit, <?php echo ucwords(strtolower($exp[0]));?>?" style="height: 100px;"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="text-center mt-3">
                    <a class="btn btn1 mt-2" href="javascript:void(0);" onclick="shareEvent();">Partager</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php';?>