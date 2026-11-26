<div class="row g-3">
    <?php if($row){ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="group-boxs" style="background-color: #eaeaea">
                <div class="img1">
                    <?php if($row->banner_img!=""){ ?>
                        <img src="<?php echo base_url(); ?>/<?php echo $row->banner_img; ?>" class="img-fluid w-100" alt="">
                    <?php }else{ ?>
                        <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                    <?php } ?>
                </div>
                <div class="txt">
                    <h5 class="fs-6 mb-1"><?php echo ucfirst($row->title); ?></h5>
                    <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($row->start_date)); ?> <span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($row->end_date)) ?></p>
                    <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo $row->location; ?></p>
                </div>
            </div>
        </div>
    <?php }else{ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <?php  echo "Event not found."; ?>
        </div>
    <?php } ?>
</div>