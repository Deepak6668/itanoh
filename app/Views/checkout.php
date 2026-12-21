<?php include 'include/header.php';?>
<?php
$isEmpty = ($cart_data == 'Cart is empty' || empty($cart_data));
$checkoutTotal = isset($checkout_total) ? (float) $checkout_total : 0;
?>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?>
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <div class="itanoh-checkout-page">
                    <div class="itanoh-checkout-head">
                        <div>
                            <h1>Commande</h1>
                            <p>Vérifiez vos articles et renseignez l'adresse de livraison.</p>
                        </div>
                    </div>

                    <?php if ($isEmpty) { ?>
                        <div class="itanoh-checkout-card">
                            <div class="itanoh-checkout-card-body">
                                <div class="itanoh-empty-cart">
                                    <i class="bi bi-bag"></i>
                                    <h5 class="mb-2">Le panier est vide</h5>
                                    <p class="text-muted mb-3">Ajoutez des produits avant de passer commande.</p>
                                    <a href="<?php echo base_url(); ?>/marketplace" class="itanoh-checkout-btn" style="max-width:220px;margin:0 auto;">Voir le marché</a>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                    <div class="row g-3">
                        <div class="col-xl-8 col-12">
                            <div class="itanoh-checkout-card">
                                <div class="itanoh-checkout-card-head">
                                    <h2>Articles</h2>
                                </div>
                                <div class="itanoh-checkout-card-body">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <?php foreach ($cart_data as $val) {
                                        $ex = explode(',', (string) $val->pro_img);
                                        $img = !empty($ex[0]) ? base_url() . '/' . $ex[0] : base_url() . '/assets/images/img1.jpg';
                                    ?>
                                    <div class="itanoh-cart-item" id="cancel_pro<?php echo $val->product_id;?>">
                                        <a class="itanoh-cart-photo" href="<?php echo base_url() . '/product/' . $val->product_id;?>">
                                            <img src="<?php echo $img; ?>" alt="<?php echo esc($val->title); ?>">
                                        </a>
                                        <div>
                                            <a class="itanoh-cart-title" href="<?php echo base_url() . '/product/' . $val->product_id;?>"><?php echo ucwords(strtolower($val->title));?></a>
                                            <div class="itanoh-cart-price">$<span id="price_val<?php echo $val->product_id;?>"><?php echo number_format((float)$val->price, 2, '.', '');?></span></div>
                                            <div class="itanoh-cart-meta">
                                                <span class="text-muted">Quantité</span>
                                                <span class="itanoh-checkout-qty"><?php echo (int) $val->quantity; ?></span>
                                            </div>
                                        </div>
                                        <div class="itanoh-cart-line-total">
                                            <span class="d-md-none text-muted">Total</span>
                                            <strong>$<span id="price_tot<?php echo $val->product_id;?>"><?php echo number_format((float)$val->total_price, 2, '.', '');?></span></strong>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>

                            <div class="itanoh-checkout-card">
                                <div class="itanoh-checkout-card-head">
                                    <h2>Informations de livraison</h2>
                                </div>
                                <div class="itanoh-checkout-card-body">
                                    <form method="post" id="order-form" class="form form1 itanoh-checkout-form">
                                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                        <div class="row">
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <input type="text" name="first_name" id="first_name" class="form-control" placeholder="Prénom">
                                                    <label id="first_name-error" class="error" for="first_name" style="display: none;">Ce champ est obligatoire.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Nom">
                                                    <label id="last_name-error" class="error" for="last_name" style="display: none;">Ce champ est obligatoire.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <input type="email" name="email" id="email" class="form-control" placeholder="E-mail">
                                                    <label id="email-error" class="error" for="email" style="display: none;">Ce champ est obligatoire.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <input type="number" name="phone" id="phone" class="form-control" placeholder="Téléphone">
                                                    <label id="phone-error" class="error" for="phone" style="display: none;">Ce champ est obligatoire.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <input type="text" name="address" id="address" class="form-control" placeholder="Adresse">
                                                    <label id="address-error" class="error" for="address" style="display: none;">Ce champ est obligatoire.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <input type="text" name="postal_code" id="postal_code" class="form-control" placeholder="Code postal">
                                                    <label id="postal_code-error" class="error" for="postal_code" style="display: none;">Ce champ est obligatoire.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <select class="form-select" name="country" id="country" aria-label="Pays">
                                                        <option value="0">Sélectionner le pays</option>
                                                        <?php foreach ($country_list as $list) { ?>
                                                            <option value="<?php echo $list->Country_ID;?>"><?php echo esc($list->Name);?></option>
                                                        <?php } ?>
                                                    </select>
                                                    <label id="country-error" class="error" for="country" style="display: none;">Ce champ est obligatoire.</label>
                                                    <input type="hidden" name="tot_am" id="tot_am">
                                                    <input type="hidden" name="shipping_cost" id="shipping_cost" value="0">
                                                    <input type="hidden" id="subtotal_amount" value="<?php echo $checkoutTotal; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <select class="form-select" name="state" id="state" aria-label="Région">
                                                        <option value="0">Sélectionner la région</option>
                                                    </select>
                                                    <label id="state-error" class="error" for="state" style="display: none;">Ce champ est obligatoire.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="mb-3">
                                                    <select class="form-select" name="city" id="city" aria-label="Ville">
                                                        <option value="0">Sélectionner la ville</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="itanoh-checkout-actions">
                                                    <a href="<?php echo base_url(); ?>/cart" class="itanoh-checkout-btn-light">Retour au panier</a>
                                                    <button type="submit" name="submit" id="order_btn" class="itanoh-checkout-btn">Continuer</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-12">
                            <div class="itanoh-checkout-card">
                                <div class="itanoh-checkout-card-head">
                                    <h2>Récapitulatif</h2>
                                </div>
                                <div class="itanoh-checkout-card-body">
                                    <div class="itanoh-summary-row">
                                        <span>Sous-total</span>
                                        <strong>$<?php echo number_format($checkoutTotal, 2, '.', '');?></strong>
                                    </div>
                                    <div class="itanoh-summary-row">
                                        <span>Frais d'expédition</span>
                                        <strong><span id="charges_amount">--</span></strong>
                                    </div>
                                    <div class="itanoh-summary-total">
                                        <span>Total</span>
                                        <strong>$<span id="tot_amount"><?php echo number_format($checkoutTotal, 2, '.', '');?></span></strong>
                                    </div>
                                    <div id="token_response"></div>
                                    <a class="btn btn1 disable" disabled id="order_payment" style="display: none;" href="<?php echo base_url();?>/stripe">Paiement</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>

<script type="text/javascript">
$(document).ready(function () {
        $("#country").change(function(){
            var id = $("#country").val();
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/get-state",
                type: "post",
                data: {id:id,[csrfName]: csrfHash},
                cache: false,
                success: function(result){
                   var res = (typeof result === 'string') ? JSON.parse(result) : result;
                   var shipping = parseFloat(res.amount || 0);
                   var subtotal = parseFloat($('#subtotal_amount').val() || 0);
                   if (res.subtotal) {
                    subtotal = parseFloat(res.subtotal);
                    $('#subtotal_amount').val(subtotal);
                   }
                   if(shipping == 0)
                   {
                    $('#charges_amount').text('Free');
                    $('#shipping_cost').val(0);
                   }
                   else
                   {
                    $('#charges_amount').text('$'+shipping.toFixed(2));
                    $('#shipping_cost').val(shipping);
                   }
                   $('#tot_amount').text((subtotal + shipping).toFixed(2));
                   $("#state").html(res.html);
                   $("#city").html('<option value="0">Sélectionner la ville</option>');
                }
            });
        });

        $("#state").change(function(){
            var id = $("#state").val();
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/get-city",
                type: "post",
                data: {id:id,[csrfName]: csrfHash},
                cache: false,
                success: function(result){
                   $("#city").html(result);
                }
            });
        });

        $('#first_name').click(function(){ $('#first_name-error').hide(); });
        $('#last_name').click(function(){ $('#last_name-error').hide(); });
        $('#email').click(function(){ $('#email-error').hide(); });
        $('#phone').click(function(){ $('#phone-error').hide(); });
        $('#address').click(function(){ $('#address-error').hide(); });
        $('#postal_code').click(function(){ $('#postal_code-error').hide(); });
        $('#country').click(function(){ $('#country-error').hide(); });
        $('#state').click(function(){ $('#state-error').hide(); });

        $("#order-form").on('submit',function(e) {
            e.preventDefault();
            var first_name = $('#first_name').val();
            var last_name = $('#last_name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var address = $('#address').val();
            var postal_code = $('#postal_code').val();
            var country = $('#country').val();
            var amount = $('#tot_amount').text();
            $('#tot_am').val(amount);

            if(first_name == "") { $('#first_name-error').show(); }
            if(last_name == "") { $('#last_name-error').show(); }
            if(email == "") { $('#email-error').show(); }
            if(phone == "") { $('#phone-error').show(); }
            if(address == "") { $('#address-error').show(); }
            if(postal_code == "") { $('#postal_code-error').show(); }
            if(country == "" || country == "0") { $('#country-error').show(); }

            if(first_name == "" || last_name == "" || email == "" || phone == "" || address == "" || postal_code == "" || country == "" || country == "0")
            {
                return false;
            }

            $.ajax({
              url: "<?php echo base_url(); ?>/save-order",
              type: 'post',
              data: $(this).serialize(),
              cache: false,
              success: function(response){
                var res = response;
                if (typeof response === 'string') {
                    try { res = JSON.parse(response); } catch (e) { res = {ok:0}; }
                }
                if (res && (res.ok == 1 || res == 1)) {
                    window.location.href = "<?php echo base_url(); ?>/stripe";
                } else {
                    alert((res && res.message) ? res.message : 'La commande n\'a pas pu être enregistrée. Veuillez réessayer.');
                }
              },
              error: function(){
                alert('La commande n\'a pas pu être enregistrée. Veuillez réessayer.');
              }
            });
        });
    });
</script>

<?php include 'include/footer.php';?>
