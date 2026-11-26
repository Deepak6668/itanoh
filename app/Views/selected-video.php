<div class="row g-3">
    <?php if($row){ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="group-boxs" style="background-color: #eaeaea">
                <div class="img1">
                    <?php if($row->img!=""){ ?>
                        <img src="<?php echo base_url(); ?>/<?php echo $row->img; ?>" class="img-fluid w-100" alt="">
                    <?php }else{ ?>
                        <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                    <?php } ?>
                </div>
                <div class="txt">
                    <h5 class="fs-6 mb-1"><?php echo ucfirst($row->title); ?></h5>
                </div>
            </div>
        </div>
    <?php }else{ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <?php  echo "Video not found."; ?>
        </div>
    <?php } ?>
</div>