<?php include 'include/header.php';?>
<?php
$payAmount = (!empty($payment_detail) && isset($payment_detail->total_amount)) ? $payment_detail->total_amount : '0.00';
$payId = (!empty($payment_detail) && isset($payment_detail->id)) ? (int) $payment_detail->id : 0;
$orderItems = !empty($order_items) ? $order_items : [];
?>
<div class="d-flex">
    <?php include 'include/sidebar.php';?>
    <div class="content w-100 marketplace-section">
        <div class="container-fluid p-0">
            <div class="itanoh-checkout-page">
                <div class="itanoh-pay-wrap">
                    <div class="itanoh-checkout-head">
                        <div>
                            <h1>Paiement</h1>
                            <p>Saisissez les informations de votre carte pour confirmer la commande.</p>
                        </div>
                    </div>

                    <?php if (session()->get("message")) { ?>
                        <div class="alert <?php echo (stripos((string)session()->get('message'), 'success') !== false || stripos((string)session()->get('message'), 'done') !== false) ? 'alert-success' : 'alert-danger'; ?>">
                            <?= esc(session()->get("message")) ?>
                        </div>
                    <?php } ?>

                    <div class="itanoh-checkout-card">
                        <div class="itanoh-checkout-card-head">
                            <h2>Carte bancaire</h2>
                        </div>
                        <div class="itanoh-checkout-card-body">
                            <div class="itanoh-pay-amount">
                                <span>Montant à payer</span>
                                <strong>$<?php echo esc($payAmount); ?></strong>
                            </div>

                            <?php if (!empty($orderItems)) { ?>
                                <div class="mb-3">
                                    <?php foreach ($orderItems as $item) { ?>
                                        <div class="itanoh-summary-row">
                                            <span><?php echo esc($item->title); ?> × <?php echo (int) $item->quantity; ?></span>
                                            <strong>$<?php echo number_format(((float)$item->price) * max(1, (int)$item->quantity), 2); ?></strong>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>

                            <form role="form"
                                action="<?php echo base_url(); ?>/send-data"
                                method="post"
                                class="require-validation"
                                data-cc-on-file="false"
                                data-stripe-publishable-key="<?= esc(env('STRIPE_KEY')) ?>"
                                id="payment11">

                                <?= csrf_field() ?>
                                <input type="hidden" name="total_amount" id="total_amount" value="<?php echo esc($payAmount); ?>">
                                <input type="hidden" name="id" id="id" value="<?php echo $payId; ?>">

                                <div class="itanoh-pay-field">
                                    <label>Nom sur la carte</label>
                                    <input class="form-control" size="4" type="text" name="card_name" id="card_name" placeholder="Nom complet">
                                </div>

                                <div class="itanoh-pay-field required">
                                    <label>Numéro de carte</label>
                                    <input autocomplete="off" class="form-control card-number" name="card_num" id="card_num" size="20" type="text" placeholder="1234 5678 9012 3456">
                                </div>

                                <div class="row">
                                    <div class="col-md-4 col-12 itanoh-pay-field required">
                                        <label>CVC</label>
                                        <input autocomplete="off" class="form-control card-cvc" name="cvc" id="cvc" placeholder="123" size="4" type="text">
                                    </div>
                                    <div class="col-md-4 col-6 itanoh-pay-field required">
                                        <label>Mois</label>
                                        <input class="form-control card-expiry-month" name="e_mon" id="e_mon" placeholder="MM" size="2" type="text">
                                    </div>
                                    <div class="col-md-4 col-6 itanoh-pay-field required">
                                        <label>Année</label>
                                        <input class="form-control card-expiry-year" name="y_mon" id="y_mon" placeholder="YYYY" size="4" type="text">
                                    </div>
                                </div>

                                <div class="form-row row">
                                    <div class="col-md-12 error form-group" style="display:none;">
                                        <div class="alert-danger alert">
                                            Veuillez corriger les erreurs et réessayer.
                                        </div>
                                    </div>
                                </div>

                                <div class="itanoh-pay-secure">
                                    <i class="fa-solid fa-lock"></i>
                                    <span>Vos informations de paiement sont traitées de façon sécurisée.</span>
                                </div>

                                <button class="itanoh-checkout-btn w-100" type="submit">
                                    <i class="fa-solid fa-lock me-1"></i>
                                    Payer $<?php echo esc($payAmount); ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script type="text/javascript">
    $(function() {
        var $form = $(".require-validation");

        $('form.require-validation').bind('submit', function(e) {
            var $form = $(".require-validation"),
                inputSelector = ['input[type=text]'].join(', '),
                $inputs = $form.find('.required').find(inputSelector),
                $errorMessage = $form.find('div.error'),
                valid = true;

            $errorMessage.hide();
            $('.has-error').removeClass('has-error');

            $inputs.each(function(i, el) {
                var $input = $(el);
                if ($input.val() === '') {
                    $input.parent().addClass('has-error');
                    $errorMessage.show();
                    e.preventDefault();
                    valid = false;
                }
            });

            if (!$form.data('cc-on-file')) {
                e.preventDefault();
                if (!valid) {
                    return;
                }
                showPayProcessing();
                Stripe.setPublishableKey($form.data('stripe-publishable-key'));
                Stripe.createToken({
                    number: $('.card-number').val(),
                    cvc: $('.card-cvc').val(),
                    exp_month: $('.card-expiry-month').val(),
                    exp_year: $('.card-expiry-year').val()
                }, stripeResponseHandler);
            }
        });

        function showPayProcessing() {
            $('#payProcessing').addClass('is-open').attr('aria-hidden', 'false');
            $form.find('button[type=submit]').prop('disabled', true);
        }

        function hidePayProcessing() {
            $('#payProcessing').removeClass('is-open').attr('aria-hidden', 'true');
            $form.find('button[type=submit]').prop('disabled', false);
        }

        function stripeResponseHandler(status, response) {
            if (response.error) {
                hidePayProcessing();
                $('.error')
                    .show()
                    .find('.alert')
                    .text(response.error.message);
            } else {
                var token = response['id'];
                $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
                $form.get(0).submit();
            }
        }
    });
</script>

<div class="itanoh-pay-processing" id="payProcessing" aria-live="polite" aria-hidden="true">
    <div class="itanoh-pay-processing-card">
        <img src="<?php echo base_url(); ?>/assets/images/logo.png" alt="ITANOH">
        <div class="itanoh-pay-spinner"></div>
        <h2>Paiement en cours</h2>
        <p>Veuillez patienter, votre paiement est en cours de traitement.</p>
    </div>
</div>

<?php include 'include/footer.php';?>
