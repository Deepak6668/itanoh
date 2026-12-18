<?php include 'include/header.php';
error_reporting(0);
?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <div class="row g-3">
                    <div class="col-xxl-9 col-xl-8 col-12">
                        <div class="card card1">
                            <div class="card-header">
                                <h5 class="mb-0 fs-18">Chariot</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <div id="emptycart" class="text-center py-4" style="display:none;">
                                        <h5 class="text-muted">Le panier est vide!</h5>
                                    </div>
                                    <?php
                                    if($cart_data == 'Cart is empty')
                                    {
                                        echo "Le panier est vide!";
                                    }
                                    else
                                    {
                                    ?>
                                    <table id="cartTable" class="table table-borderless table-01" style="min-width: 680px;">
                                        <thead>
                                            <tr>
                                                <th scope="col">Produit</th>
                                                <th scope="col" class="text-center">Prix</th>
                                                <th scope="col" class="text-center">Quantité</th>
                                                <th scope="col" class="text-center">Total</th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                                $tot_price = array();
                                                foreach($cart_data as $val)
                                                {
                                            ?>
                                            
                                            <tr id="cancel_pro<?php echo $val->product_id;?>">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="<?php echo base_url() . '/product/' .$val->product_id;?>"><div class="me-3">

                                                            <?php
                                                                $ex = explode(',',$val->pro_img);
                                                                ?>
                                                                <img src="<?php echo base_url() . '/' . $ex[0]; ?>" alt="img" class="img-fluid product-img">
                                                              <?php
                                                            ?>
                                                            

                                                        </div>
                                                        </a>
                                                        <div class="w-100">
                                                            <p class="mb-0 fw-500 text-black"><?php echo ucwords(strtolower($val->title));?></p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">$<span id="price_val<?php echo $val->product_id;?>"><?php echo $val->price;?></span></td>
                                                <td>
                                                    <div class="qtySelector text-center mx-auto">
                                                        <a href="javascript:void(0);" onclick="descrement('<?php echo $val->product_id;?>');"><i class="fa fa-minus decreaseQty"></i></a>
                                                        <input type="text" class="qtyValue" id="quantity<?php echo $val->product_id;?>" name="quantity" value="<?php echo $val->quantity;?>" min="1" max="10" readonly="" fdprocessedid="221ueu">
                                                        <a href="javascript:void(0);" onclick="increment('<?php echo $val->product_id;?>');"><i class="fa fa-plus increaseQty"></i></a>
                                                        <input type="submit" id="submit" name="submit" value="submit" style="display:none;">
                                                    </div>
                                                </td>
                                                <td class="text-center">$<span id="price_tot<?php echo $val->product_id;?>"><?php echo $val->total_price;?></span></td>
                                                <td class="text-center">
                                                    <button type="button" class="text-danger border-0 bg-transparent cancel_pro" value="<?php echo $val->product_id;?>"><i class="fa-solid fa-xmark"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                                $tot_price[] = $val->total_price;
                                                }
                                            
                                            ?>
                                                
                                        </tbody>
                                    </table>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-xl-4 col-12" id="order_detail1">
                        <?php
                        if($cart_data=='Cart is empty')
                        {
                        
                        }else{
                        ?>
                        <div class="card card1" >
                            <div class="card-header">
                                <h5 class="mb-0 fs-18">Détail du paiement</h5>
                            </div>
                            <div class="card-body">
                                <div class="amount-details w-100">
                                    <div class="d-flex mb-2">
                                        <div class="w-50 me-3">
                                            <p class="mb-0">Sous-total :</p>
                                        </div>
                                        <div class="w-50 text-end">
                                            <p class="mb-0 text-black fw-500">
                                                <?php
                                                    $total = array_sum($tot_price);
                                                ?>
                                                $<span class="change_price"><?php echo $total;?></span>
                                                  
                                            </p>
                                        </div>
                                    </div>

                                    <div class="d-flex mb-2">
                                        <div class="w-50 me-3">
                                            <p class="mb-0">Frais d'expédition:</p>
                                        </div>
                                        <div class="w-50 text-end">
                                            <p class="mb-0 text-black fw-500">--</p>
                                        </div>
                                    </div>

                                    <hr class="opacity-25">

                                    <div class="d-flex mb-2">
                                        <div class="w-50 me-3">
                                            <h5 class="mb-0 fs-18">Totale:</h5>
                                        </div>
                                        <div class="w-50 text-end">
                                            <h5 class="mb-0 text-black">
                                                $<span class="change_sum"><?php echo $total;?></span>
                                            </h5>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-center mt-4">
                                        <a href="<?php echo base_url(); ?>/marketplace" class="btn btn1 btn-light w-50 me-2"><i class="fa-solid fa-left-long me-2 small"></i> Achats</a>

                                        <a href="<?php echo base_url(); ?>/checkout" class="btn btn1 w-50">Vérifier <i class="fa-solid fa-right-long ms-2 small"></i></a> 

                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                           
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-block d-lg-none">
            <div class="message-box">
                <div class="scrollbar">
                   

                    <div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>
        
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
<div id="pageMessages" style="display:none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Panier mis à jour!</strong><p>Votre quantité de produit mise à jour !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
    </div>
<div id="pageMessages1" style="display:none;">
    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong>Quelque chose s'est mal passé</strong><p>Veuillez réessayer!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>
</div>
    

<script type="text/javascript">
$(document).ready(function(){ 

$('#pageMessages').hide();
$('#pageMessages1').hide();

$('.cancel_pro').click(function () {
    var id = $(this).val();

    var pro_id = '#cancel_pro'+id;
    $('#emptycart').hide();

    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();

    $.ajax({
          url: "<?php echo base_url(); ?>/remove-cart",
          type: 'post',
          data: {id:id,[csrfName]:csrfHash},
          cache: false,
          success: function(response) {

            if ($.trim(response) == '1') {

                // Remove selected product row
                $(pro_id).remove();

                // Count remaining products
                var remainingProducts = $('#cartTable tbody tr').length;

                if (remainingProducts == 0) {

                    // Hide payment details
                    $('#order_detail1').hide();

                    // Hide cart table
                    $('#cartTable').hide();

                    // Show empty cart message
                    $('#emptycart')
                        .text('Le panier est vide!')
                        .show();

                } else {

                    // Cart still has products
                    $('#order_detail1').show();
                    $('#cartTable').show();
                    $('#emptycart').hide();

                }

                // Success message
                $('#pageMessages').show();

                $('#addtocart' + id).hide();
                $('#view_cart' + id).show();

                setTimeout(function() {
                    $('#pageMessages').fadeOut('fast');
                }, 3000);

            } else {

                $('#pageMessages1').show();

                setTimeout(function() {
                    $('#pageMessages1').fadeOut('fast');
                }, 5000);

            }
        },

        error: function() {
            $('#pageMessages1').show();
        }
    });

    //alert(pro_id);
});


setTimeout(function() {
        $('#pageMessages').fadeOut('fast');
    }, 10000);
setTimeout(function() {
    $('#pageMessages1').fadeOut('fast');
}, 10000);

});
</script>

<script type="text/javascript">
    function increment(id)
    {
        var quantity = $('#quantity'+id).val();
        var price = $('#price_val'+id).text();
        var price_tot = $('#price_tot'+id).text();
        var change_price = $('.change_price').text();

        //alert(change_price);
        
        var tot_price = parseInt(price_tot)+parseInt(price);
        $('#price_tot'+id).text(tot_price);

        change_price_sum = parseInt(change_price)+parseInt(price);

        // $('.change_price').text(change_price_sum);
        // $('.change_sum').text(change_price_sum);

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
              url: "<?php echo base_url(); ?>/update-cart",
              type: 'post',
              data: {id:id,price:price,tot_price:tot_price,quantity:quantity,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
              //alert(response);
              if(response == 1)
              {
                $('.change_price').text(change_price_sum);
                $('.change_sum').text(change_price_sum);
                $('#pageMessages').show();
              }
              else
              {
                $('#pageMessages1').show();
              }
                return false;
              },
        });
        

    }
    function descrement(id)
    {
        var quantity = $('#quantity'+id).val();
        var price = $('#price_val'+id).text();
        var price_tot = $('#price_tot'+id).text();
        var change_price = $('.change_price').text();
        
        if(price == price_tot)
        {
            //$('#order_detail1').
            $('#pageMessages1').show();
        }
        else
        {
            var tot_price = parseInt(price_tot)-parseInt(price);
            $('#price_tot'+id).text(tot_price);

            change_price_sum = parseInt(change_price)-parseInt(price);

            // $('.change_price').text(change_price_sum);
            // $('.change_sum').text(change_price_sum);

            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            $.ajax({
                  url: "<?php echo base_url(); ?>/update-cart",
                  type: 'post',
                  data: {id:id,price:price,tot_price:tot_price,quantity:quantity,[csrfName]:csrfHash},
                  cache: false,
                  success: function(response){
                    //alert(response);
                    if(response == 1)
                    {
                        $('.change_price').text(change_price_sum);
                        $('.change_sum').text(change_price_sum);
                        $('#pageMessages').show();
                    }
                    else
                    {
                        $('#pageMessages1').show();
                    }
                    return false;
                  },
            });
        }

    }
</script>

<?php include 'include/footer.php';?>