<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                 <?php include 'include/verify-reminder.php';?>
                <div class="product-slider">
                    <div class="card card1">
                        <!-- <div class="card-header border-0 pb-1">
                            <h5 class="mb-0 fs-18">Products</h5>
                        </div> -->
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-xl-6 col-xxl-5 col-12">
                                    <div class="">
                                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                        <div class="swiper mySwiper2">
                                            <div class="swiper-wrapper">
                                            <?php
                                                $ex = explode(',',$product_list->pro_img);
                                                foreach($ex as $val)
                                                {
                                                ?>
                                              <div class="swiper-slide">
                                                <img src="<?php echo base_url() .'/'. $val; ?>" />
                                              </div>
                                              <?php
                                                }
                                            ?>
                                              
                                            </div>
                                            <div class="swiper-button-next"></div>
                                            <div class="swiper-button-prev"></div>
                                          </div>

                                          <div thumbsSlider="" class="swiper mySwiper">
                                            <div class="swiper-wrapper">
                                            <?php
                                                $ex = explode(',',$product_list->pro_img);
                                                foreach($ex as $val)
                                                {
                                                ?>
                                              <div class="swiper-slide">
                                                <img src="<?php echo base_url() .'/'. $val; ?>" />
                                              </div>
                                              <?php
                                                }
                                              ?>
                                              
                                              
                                            </div>
                                          </div>
                                    </div>
                                </div>

                                 <div class="col-xl-6 col-xxl-7 col-12 ps-xxl-5">
                                    <h3 class="mb-3"><?php echo ucwords(strtolower($product_list->title));?></h3>
                                    <input type="hidden" name="id" id="id" value="<?php echo $product_list->id;?>">
                                    
                                    <?php
                                        if($product_list->discounted_price != '')
                                        {
                                    ?>                                
                                    <h4 class="mb-3">$<?php echo $product_list->discounted_price;?> 
                                        <del class="fs-6 fw-normal small text-muted">$<?php echo $product_list->price;?></del>
                                        <input type="hidden" name="price" id="price" value="<?php echo $product_list->discounted_price;?>">
                                    </h4>
                                    <?php
                                        }
                                        else
                                        {
                                            ?>
                                            <h4 class="mb-3">$<?php echo $product_list->price;?> 
                                            </h4>
                                            <input type="hidden" name="price" id="price" value="<?php echo $product_list->price;?>">
                                            <?php
                                        }
                                    ?>

                                    <p class="fw-500 mb-1 fs-6" id="qty">Quantity: 1</p>
                                    <div class="qtySelector text-center mb-3">
                                        <a href="javascript:void(0);" onclick="descrement('<?php echo $product_list->id;?>');"><i class="fa fa-minus decreaseQty"></i></a>
                                        <input type="text" class="qtyValue" id="quantity" name="quantity" value="1" min="1" max="10" readonly="" fdprocessedid="221ueu">
                                       <a href="javascript:void(0);" onclick="increment('<?php echo $product_list->id;?>');"><i class="fa fa-plus increaseQty"></i></a>
                                        <input type="submit" id="submit" name="submit" value="submit" style="display:none;">
                                    </div>

                                    <p class="fw-500 mb-1 fs-6">Description:</p>
                                    <p><?php echo $product_list->description;?></p>

                                    <div class="mt-2">
                                        <button type="button" class="btn btn1 mt-2 me-1" id="buynow">Buy now</button>
                                        <button class="btn btn1 mt-2 btn-light" onclick="createAlert('','Cart Updated!','Product added successfully in cart!','success',true,true,'pageMessages','pageMessages1');" id="addtocart">Add to cart</button>

                                    </div>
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
                    <!--<div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Your Pages</h6>
        
                        <div class="pages-box d-flex align-items-center">
                            <div class="me-3">
                                <img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid user" alt="">
                            </div>
                            <div class="w-100">
                                <h6 class="mb-0 fw-normal">Cynthia Cox <span class="float-end text-muted fs-12">11 min</span></h6>
                            </div>
                        </div>
        
                        <div class="pages-box d-flex align-items-center">
                            <div class="me-3">
                                <div class="p-name rounded-circle" style="background: #a461d8;">
                                    HS
                                </div>
                            </div>
                            <div class="w-100">
                                <h6 class="mb-0 fw-normal">Danny Quinn <i class="fa-solid fa-circle float-end"></i></h6>
                            </div>
                        </div>
                    </div>-->

                    <div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Friends</h6>
        
                        <?php
                            include('friend-list.php');
                        ?>

                    </div>

                    <!--<div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Groups</h6>
        
                        <div class="pages-box d-flex align-items-center">
                            <div class="me-3">
                                <div class="p-name rounded-circle" style="background: #ff9ad5;">
                                    WD
                                </div>
                            </div>
                            <div class="w-100">
                                <h6 class="mb-0 fw-normal">Web Designer <span class="float-end text-muted fs-12">3hr</span></h6>
                            </div>
                        </div>
        
                        <div class="pages-box d-flex align-items-center">
                            <div class="me-3">
                                <div class="p-name rounded-circle" style="background: #ff9ad5;">
                                    TI
                                </div>
                            </div>
                            <div class="w-100">
                                <h6 class="mb-0 fw-normal">Topcoder Indonesia <i class="fa-solid fa-circle float-end"></i></h6>
                            </div>
                        </div>

                        <div class="pages-box d-flex align-items-center">
                            <div class="me-3">
                                <div class="p-name rounded-circle" style="background: #ff974a;">
                                    C
                                </div>
                            </div>
                            <div class="w-100">
                                <h6 class="mb-0 fw-normal">Creativemarket YK <i class="fa-solid fa-circle float-end"></i></h6>
                            </div>
                        </div>
                    </div>-->
                </div>

                <div class="search-box2">
                    <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">
                    <i class="fa-solid fa-search icon d-none d-lg-block"></i>
                </div>
            </div>
        </div>
    </div>

   
<div id="pageMessages">
</div>
<div id="pageMessages1">
    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Opps!</h4><strong>Something went wrong</strong><p>Please add again!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>
</div>
<script type="text/javascript">

    $("document").ready(function(){


    
    });
    function increment()
    {
        var quantity = $('#quantity').val();
        $('#qty').text('Quantity: ' + quantity);
    }
    function descrement()
    {
        var quantity = $('#quantity').val();
        $('#qty').text('Quantity: ' + quantity);
    }
</script>

<script type="text/javascript">
$(document).ready(function(){        
 
  $('#pageMessages').hide();
  $('#pageMessages1').hide();
  $('#addtocart').click(function(){
    
    var id = $('#id').val();
    var price = $('#price').val();
    var quantity = $('#quantity').val();

    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();

    $.ajax({
          url: "<?php echo base_url(); ?>/cart",
          type: 'post',
          data: {id:id,price:price,quantity:quantity,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            //alert(response);
            if($.trim(response) == 1)
            {
                $('#pageMessages').show();
                $('#addtocart').html('<a href="<?php echo base_url() . '/cart' ;?>" id="view_cart">View cart</a>');
                $('#msg').text('Product added to cart!');
            }
            else
            {
                $('#pageMessages1').show();
                $('#msg').text('Product not added to cart, Please try again!');
            }
            return false;
          },
    });

  });

  $('#buynow').click(function(){
    var id = $('#id').val();
    var price = $('#price').val();
    var quantity = $('#quantity').val();
    var csrfName = $('.txt_csrfname').attr('name');
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
          url: "<?php echo base_url(); ?>/cart",
          type: 'post',
          data: {id:id,price:price,quantity:quantity,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            if($.trim(response) == 1)
            {
                window.location.href = "<?php echo base_url(); ?>/checkout";
            }
            else
            {
                $('#pageMessages1').show();
            }
          }
    });
  });


});
</script>


<?php include 'include/footer.php';?>