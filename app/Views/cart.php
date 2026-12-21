<?php include 'include/header.php';
error_reporting(0);
$isEmpty = ($cart_data == 'Cart is empty' || empty($cart_data));
$tot_price = [];
?>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?>
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <div class="itanoh-checkout-page">
                    <div class="itanoh-checkout-head">
                        <div>
                            <h1>Panier</h1>
                            <p>Vérifiez vos articles avant de passer au paiement.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-xl-8 col-12">
                            <div class="itanoh-checkout-card">
                                <div class="itanoh-checkout-card-head">
                                    <h2>Articles</h2>
                                </div>
                                <div class="itanoh-checkout-card-body">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <div id="emptycart" class="itanoh-empty-cart" style="<?php echo $isEmpty ? '' : 'display:none;'; ?>">
                                        <i class="bi bi-bag"></i>
                                        <h5 class="mb-2">Le panier est vide</h5>
                                        <p class="text-muted mb-3">Ajoutez des produits depuis le marché pour continuer.</p>
                                        <a href="<?php echo base_url(); ?>/marketplace" class="itanoh-checkout-btn" style="max-width:220px;margin:0 auto;">Voir le marché</a>
                                    </div>
                                    <?php if (!$isEmpty) { ?>
                                    <div id="cartTable">
                                        <?php foreach ($cart_data as $val) {
                                            $ex = explode(',', (string) $val->pro_img);
                                            $img = !empty($ex[0]) ? base_url() . '/' . $ex[0] : base_url() . '/assets/images/img1.jpg';
                                            $tot_price[] = $val->total_price;
                                        ?>
                                        <div class="itanoh-cart-item" id="cancel_pro<?php echo $val->product_id;?>">
                                            <a class="itanoh-cart-photo" href="<?php echo base_url() . '/product/' . $val->product_id;?>">
                                                <img src="<?php echo $img; ?>" alt="<?php echo esc($val->title); ?>">
                                            </a>
                                            <div>
                                                <a class="itanoh-cart-title" href="<?php echo base_url() . '/product/' . $val->product_id;?>"><?php echo ucwords(strtolower($val->title));?></a>
                                                <div class="itanoh-cart-price">$<span id="price_val<?php echo $val->product_id;?>"><?php echo number_format((float)$val->price, 2, '.', '');?></span></div>
                                                <div class="itanoh-cart-meta">
                                                    <div class="qtySelector itanoh-qty">
                                                        <button type="button" class="itanoh-qty-btn" onclick="descrement('<?php echo $val->product_id;?>');" aria-label="Moins"><i class="bi bi-dash"></i></button>
                                                        <input type="text" class="qtyValue" id="quantity<?php echo $val->product_id;?>" name="quantity" value="<?php echo $val->quantity;?>" min="1" max="10" readonly="">
                                                        <button type="button" class="itanoh-qty-btn" onclick="increment('<?php echo $val->product_id;?>');" aria-label="Plus"><i class="bi bi-plus"></i></button>
                                                    </div>
                                                    <button type="button" class="itanoh-cart-remove cancel_pro" value="<?php echo $val->product_id;?>" aria-label="Retirer"><i class="fa-solid fa-xmark"></i></button>
                                                </div>
                                            </div>
                                            <div class="itanoh-cart-line-total">
                                                <span class="d-md-none text-muted">Total</span>
                                                <strong>$<span id="price_tot<?php echo $val->product_id;?>"><?php echo number_format((float)$val->total_price, 2, '.', '');?></span></strong>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-12" id="order_detail1" style="<?php echo $isEmpty ? 'display:none;' : ''; ?>">
                            <?php if (!$isEmpty) {
                                $total = array_sum($tot_price);
                            ?>
                            <div class="itanoh-checkout-card">
                                <div class="itanoh-checkout-card-head">
                                    <h2>Récapitulatif</h2>
                                </div>
                                <div class="itanoh-checkout-card-body">
                                    <div class="itanoh-summary-row">
                                        <span>Sous-total</span>
                                        <strong>$<span class="change_price"><?php echo number_format((float)$total, 2, '.', '');?></span></strong>
                                    </div>
                                    <div class="itanoh-summary-row">
                                        <span>Frais d'expédition</span>
                                        <strong>Calculés au paiement</strong>
                                    </div>
                                    <div class="itanoh-summary-total">
                                        <span>Total</span>
                                        <strong>$<span class="change_sum"><?php echo number_format((float)$total, 2, '.', '');?></span></strong>
                                    </div>
                                    <div class="itanoh-checkout-actions">
                                        <a href="<?php echo base_url(); ?>/marketplace" class="itanoh-checkout-btn-light">Continuer</a>
                                        <a href="<?php echo base_url(); ?>/checkout" class="itanoh-checkout-btn">Commander</a>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div id="pageMessages" style="display:none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i> Panier mis à jour !</strong><p>Votre quantité de produit a été mise à jour.</p>
    </div>
</div>
<div id="pageMessages1" style="display:none;">
    <div class="alert animated flipInX alert-danger alert-dismissible"><strong>Oups !</strong><p>Quelque chose s'est mal passé. Veuillez réessayer.</p></div>
</div>

<script type="text/javascript">
$(document).ready(function(){
$('#pageMessages').hide();
$('#pageMessages1').hide();

$('.cancel_pro').click(function () {
    var id = $(this).val();
    var pro_id = '#cancel_pro'+id;
    $('#emptycart').hide();
    var csrfName = $('.txt_csrfname').attr('name');
    var csrfHash = $('.txt_csrfname').val();

    $.ajax({
          url: "<?php echo base_url(); ?>/remove-cart",
          type: 'post',
          data: {id:id,[csrfName]:csrfHash},
          cache: false,
          success: function(response) {
            if ($.trim(response) == '1') {
                $(pro_id).remove();
                var remainingProducts = $('#cartTable .itanoh-cart-item').length;
                if (remainingProducts == 0) {
                    $('#order_detail1').hide();
                    $('#cartTable').hide();
                    $('#emptycart').show();
                } else {
                    $('#order_detail1').show();
                    $('#cartTable').show();
                    $('#emptycart').hide();
                    var sum = cartSubtotal();
                    $('.change_price').text(sum);
                    $('.change_sum').text(sum);
                }
                $('#pageMessages').show();
                $('#addtocart' + id).hide();
                $('#view_cart' + id).show();
                setTimeout(function() { $('#pageMessages').fadeOut('fast'); }, 3000);
            } else {
                $('#pageMessages1').show();
                setTimeout(function() { $('#pageMessages1').fadeOut('fast'); }, 5000);
            }
        },
        error: function() {
            $('#pageMessages1').show();
        }
    });
});
});
</script>

<script type="text/javascript">
    function cartSubtotal()
    {
        var sum = 0;
        $('[id^=price_tot]').each(function(){
            sum += parseFloat($(this).text()) || 0;
        });
        return sum.toFixed(2);
    }
    function increment(id)
    {
        var quantity = (parseInt($('#quantity'+id).val(), 10) || 1) + 1;
        if (quantity > 100) {
            quantity = 100;
        }
        $('#quantity'+id).val(quantity);
        var price = parseFloat($('#price_val'+id).text()) || 0;
        var tot_price = (price * quantity).toFixed(2);
        $('#price_tot'+id).text(tot_price);
        var change_price_sum = cartSubtotal();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
              url: "<?php echo base_url(); ?>/update-cart",
              type: 'post',
              data: {id:id,price:price,tot_price:tot_price,quantity:quantity,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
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
        var quantity = parseInt($('#quantity'+id).val(), 10) || 1;
        if (quantity > 1) {
            quantity -= 1;
        }
        $('#quantity'+id).val(quantity);
        var price = parseFloat($('#price_val'+id).text()) || 0;
        var tot_price = (price * quantity).toFixed(2);
        $('#price_tot'+id).text(tot_price);
        var change_price_sum = cartSubtotal();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
              url: "<?php echo base_url(); ?>/update-cart",
              type: 'post',
              data: {id:id,price:price,tot_price:tot_price,quantity:quantity,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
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
</script>

<?php include 'include/footer.php';?>
