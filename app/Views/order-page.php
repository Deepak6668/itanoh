<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <div class="row g-3">
                    <div class="col-xxl-9 col-xl-8 col-12">

                        <div class="card card1">
                            <div class="card-header">
                                <h5 class="mb-0 fs-18">Order Detail</h5>
                                
                            </div>
                            <?php
                                //print_r($order_detail);
                                //foreach($order_detail as $val)
                            ?>
                             <div class="card-body">
                                <div class="table-responsive">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <table class="table table-borderless table-01" style="min-width: 680px;">
                                        <thead>
                                            <tr>
                                                <th scope="col">Product</th>
                                                <th scope="col" class="text-center">Price</th>
                                                <th scope="col" class="text-center">Quantity</th>
                                                <th scope="col" class="text-center">Total</th>
                                                <th scope="col">Payment Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                                
                                                foreach($order_detail as $val)
                                                {
                                            ?>
                                            
                                            <tr id="cancel_pro<?php echo $val->p_id;?>">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="<?php echo base_url() . '/product/' .$val->p_id;?>"><div class="me-3">

                                                            <?php
                                                                $ex = explode(',',$val->pro_img);
                                                            ?>
                                                                <img src="<?php echo base_url() . '/' . $ex[0]; ?>" alt="img" class="img-fluid product-img">
                                                              

                                                        </div>
                                                        </a>
                                                        <div class="w-100">
                                                            <p class="mb-0 fw-500 text-black"><?php echo ucwords(strtolower($val->title));?></p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">$<span id="price_val<?php echo $val->p_id;?>"><?php echo $val->o_price;?></span></td>
                                                <td>
                                                    <div class="qtySelector text-center mx-auto">
                                                       
                                                        <?php echo $val->qty;?>
                                                        
                                                       
                                                    </div>
                                                </td>
                                                <td class="text-center">$<span id="price_tot<?php echo $val->p_id;?>"><?php echo $val->o_price*$val->qty;?></span></td>
                                                <td class="text-center">
                                                    <?php
                                                        if($val->p_status == '1')
                                                        {
                                                            echo "Success";
                                                        }
                                                        elseif($val->p_status == '0')
                                                        {
                                                            echo "Fail";
                                                        }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                                
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                       
                    </div>

                    
                </div>
            </div>
        </div>

        <div class="d-block d-lg-none">
            <div class="message-box">
                <div class="scrollbar">
                   

                    <div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Friends</h6>
        
                        <?php
                            include('friend-list.php');
                        ?>

                    </div>

                    
                </div>

                <div class="search-box2">
                    <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">
                    <i class="fa-solid fa-search icon d-none d-lg-block"></i>
                </div>
            </div>
        </div>
    </div>

<?php include 'include/footer.php';?>


