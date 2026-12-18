<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <?php include 'include/verify-reminder.php';?>
                <div class="">
                    
<div class="row g-3 marketplace-picks">

    <?php
    if (!empty($product_list))
    {
        foreach ($product_list as $val)
        {
            $ex = explode(',', $val->pro_img);

            $productImage = !empty($val->pro_img)
                ? base_url() . '/' . $ex[0]
                : base_url() . '/assets/images/img1.jpg';

            if (!empty($val->discounted_price) && $val->discounted_price > 0)
            {
                $finalPrice = $val->discounted_price;
                $hasDiscount = true;
            }
            else
            {
                $finalPrice = $val->price;
                $hasDiscount = false;
            }
    ?>

        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6">

            <div class="itanoh-pick">

                <input type="hidden"
                       class="txt_csrfname"
                       name="<?= csrf_token() ?>"
                       value="<?= csrf_hash() ?>">

                <a href="<?= base_url() . '/product/' . $val->id; ?>"
                   class="itanoh-pick-link">

                    <span class="itanoh-pick-photo">
                        <img src="<?= $productImage; ?>"
                             alt="<?= esc($val->title); ?>">
                    </span>

                    <strong>
                        <?= ucwords(strtolower(esc($val->title))); ?>
                    </strong>

                </a>

                <input type="hidden"
                       class="quantity"
                       id="quantity<?= $val->id; ?>"
                       value="1">

                <input type="hidden"
                       id="price<?= $val->id; ?>"
                       value="<?= esc($finalPrice); ?>">

                <div class="itanoh-pick-price">

                    <b>$<?= number_format((float)$finalPrice, 2); ?></b>

                    <?php if ($hasDiscount) { ?>
                        <del>$<?= number_format((float)$val->price, 2); ?></del>
                    <?php } ?>

                </div>

                <span class="itanoh-pick-meta">

                    <em>
                        <i class="bi bi-star-fill"></i> 4.8 (245)
                    </em>

                    <button type="button"
                            class="itanoh-pick-cart addtocart"
                            id="addtocart<?= $val->id; ?>"
                            value="<?= $val->id; ?>"
                            title="Add to Cart">

                        <i class="bi bi-cart"></i>

                    </button>

                    <a href="<?= base_url(); ?>/cart"
                       class="itanoh-pick-cart view_cart"
                       id="view_cart<?= $val->id; ?>"
                       style="display:none;">

                        <i class="bi bi-check-circle"></i>

                    </a>

                </span>

            </div>

        </div>

    <?php
        }
    }
    else
    {
    ?>
        <div class="col-12">
            <p>Produit non disponible.</p>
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
                    <input type="text" class="form-control" placeholder="Recherche" fdprocessedid="7o5ggc">
                    <i class="fa-solid fa-search icon d-none d-lg-block"></i>
                </div>
            </div>
        </div>
    </div>
<div id="pageMessages">
</div>
<div id="pageMessages1" style="display:none;">
    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong>Quelque chose s'est mal passé</strong><p>Veuillez ajouter à nouveau !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>
</div>
<script type="text/javascript">

$(document).ready(function () {

    // Hide messages initially
    $('#pageMessages').hide();
    $('#pageMessages1').hide();

    // Add to Cart Click Event
    $(document).on('click', '.addtocart', function (e) {

        e.preventDefault();

        var val = $(this).val();

        // Get product price and quantity
        var price = $('#price' + val).val();
        var quantity = $('#quantity' + val).val();

        // Get CSRF Token
        var csrfName = $('.txt_csrfname').first().attr('name');
        var csrfHash = $('.txt_csrfname').first().val();

        var button = $(this);

        // Prevent multiple clicks
        if (button.prop('disabled')) {
            return false;
        }

        button.prop('disabled', true);

        $.ajax({

            url: "<?php echo base_url(); ?>/cart",

            type: 'POST',

            data: {
                id: val,
                price: price,
                quantity: quantity,
                [csrfName]: csrfHash
            },

            cache: false,

            success: function (response) {

                // Success Response
                if ($.trim(response) == '1') {

                    $('#pageMessages1').hide();

                    $('#pageMessages').html(
                        '<div class="alert alert-success alert-dismissible">' +
                            '<strong>Succès!</strong> Produit ajouté au panier avec succès.' +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                        '</div>'
                    ).show();

                    // Hide Add to Cart button
                    $('#addtocart' + val).hide();

                    // Show View Cart button
                    $('#view_cart' + val).css('display', 'inline-flex');

                }
                else {

                    $('#pageMessages').hide();

                    $('#pageMessages1').show();

                    button.prop('disabled', false);

                }

            },

            error: function (xhr, status, error) {

                console.log('Cart Error:', error);
                console.log('Response:', xhr.responseText);

                $('#pageMessages').hide();

                $('#pageMessages1').show();

                button.prop('disabled', false);

            }

        });

        return false;

    });

});

</script>



<?php include 'include/footer.php';?>