
<?php include 'include/header.php';?>

<style type="text/css">
    
.hide {
    display: none;
}

.payment-page {
    padding: 25px 20px;
    padding-top: 45px;
    min-height: 80vh;
}

.payment-wrapper {
    max-width: 620px;
    margin: 45px auto 40px;
}

.payment-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    box-shadow: none;
}

.payment-header {
    padding: 18px 22px;
    background: #fff;
    border-bottom: 1px solid #eee;
}

.payment-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.payment-icon {
    width: 40px;
    height: 40px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eaf2ff;
    color: #0d6efd;
    font-size: 19px;
}

.payment-header h5 {
    font-size: 18px;
    font-weight: 600;
    color: #212529;
    margin: 0;
}

.payment-header p {
    font-size: 13px;
    color: #777;
    margin: 4px 0 0;
}

.payment-body {
    padding: 22px;
}

.payment-field {
    margin-bottom: 18px;
}

.payment-label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: #343a40;
    margin-bottom: 7px;
}

.payment-input {
    height: 43px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    padding: 9px 12px;
    font-size: 14px;
    box-shadow: none !important;
}

.payment-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.10) !important;
}

.payment-divider {
    border-top: 1px solid #eee;
    margin: 18px 0;
}

.payment-security {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    color: #777;
    margin-bottom: 16px;
}

.payment-security i {
    color: #0d6efd;
}

.payment-btn {
    width: 100%;
    height: 45px;
    border: 1px solid #0d6efd;
    border-radius: 6px;
    background: #0d6efd;
    color: #fff;
    font-size: 15px;
    font-weight: 500;
    transition: 0.2s;
}

.payment-btn:hover {
    background: #0b5ed7;
    border-color: #0b5ed7;
    color: #fff;
}

@media(max-width: 576px) {
    .payment-page {
        padding: 20px 12px;
        padding-top: 30px;
    }

    .payment-wrapper {
        margin-top: 15px;
    }

    .payment-header,
    .payment-body {
        padding: 17px;
    }
}

</style>


<div class="d-flex">
    <?php include 'include/sidebar.php';?>

    <div class="container-fluid payment-page">

        <?php
        if (session()->get("message")) {
        ?>
            <div class="alert alert-success mx-auto" style="max-width:620px;">
                <?= session()->get("message") ?>
            </div>
        <?php
        }
        ?>

        <div class="payment-wrapper">

            <div class="card payment-card">

                <div class="payment-header">
                    <div class="payment-heading">
                        <div class="payment-icon">
                            <i class="fa-solid fa-credit-card"></i>
                        </div>

                        <div>
                            <h5>Your card detail</h5>
                            <p>Enter your card information to complete payment.</p>
                        </div>
                    </div>
                </div>

                <div class="payment-body">

                    <form role="form"
                        action="<?php echo base_url(); ?>/send-data"
                        method="get"
                        class="require-validation"
                        data-cc-on-file="false"
                        data-stripe-publishable-key="<?= esc(env('STRIPE_KEY')) ?>"
                        id="payment11">

                        <input type="hidden" name="total_amount" id="total_amount" value="<?php echo $payment_detail->total_amount;?>">

                        <input type="hidden" name="id" id="id" value="<?php echo $payment_detail->id;?>">

                        <div class="payment-field">
                            <label class="payment-label">Name on Card</label>
                            <input class="form-control payment-input"
                                size="4" type="text"
                                name="card_name" id="card_name"
                                placeholder="Enter name on card">
                        </div>

                        <div class="payment-field required">
                            <label class="payment-label">Card Number</label>
                            <input autocomplete="off"
                                class="form-control payment-input card-number"
                                name="card_num" id="card_num"
                                size="20" type="text"
                                placeholder="Card number">
                        </div>

                        <div class="row">

                            <div class="col-md-4 col-12 payment-field required">
                                <label class="payment-label">CVC</label>
                                <input autocomplete="off"
                                    class="form-control payment-input card-cvc"
                                    name="cvc" id="cvc"
                                    placeholder="123" size="4" type="text">
                            </div>

                            <div class="col-md-4 col-6 payment-field required">
                                <label class="payment-label">Expiration Month</label>
                                <input class="form-control payment-input card-expiry-month"
                                    name="e_mon" id="e_mon"
                                    placeholder="MM" size="2" type="text">
                            </div>

                            <div class="col-md-4 col-6 payment-field required">
                                <label class="payment-label">Expiration Year</label>
                                <input class="form-control payment-input card-expiry-year"
                                    name="y_mon" id="y_mon"
                                    placeholder="YYYY" size="4" type="text">
                            </div>

                        </div>

                        <div class="form-row row">
                            <div class="col-md-12 error form-group hide">
                                <div class="alert-danger alert">
                                    Please correct the errors and try again.
                                </div>
                            </div>
                        </div>

                        <div class="payment-divider"></div>

                        <div class="payment-security">
                            <i class="fa-solid fa-lock"></i>
                            <span>Your payment information is securely processed.</span>
                        </div>

                        <button class="btn payment-btn" type="submit">
                            <i class="fa-solid fa-lock me-1"></i>
                            Pay Now ($<?php echo $payment_detail->total_amount;?>)
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {

        /*$('#payment11').validate({
            rules: {
                card_name: {
                    required: true,
                },
                card_num: {
                    required: true,
                }
            }
        });*/

    });
</script>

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

            $errorMessage.addClass('hide');

            $('.has-error').removeClass('has-error');

            $inputs.each(function(i, el) {

                var $input = $(el);

                if ($input.val() === '') {
                    $input.parent().addClass('has-error');
                    $errorMessage.removeClass('hide');
                    e.preventDefault();
                }

            });

            if (!$form.data('cc-on-file')) {

                e.preventDefault();

                Stripe.setPublishableKey($form.data('stripe-publishable-key'));

                Stripe.createToken({
                    number: $('.card-number').val(),
                    cvc: $('.card-cvc').val(),
                    exp_month: $('.card-expiry-month').val(),
                    exp_year: $('.card-expiry-year').val()
                }, stripeResponseHandler);

            }

        });

        function stripeResponseHandler(status, response) {

            if (response.error) {

                $('.error')
                    .removeClass('hide')
                    .find('.alert')
                    .text(response.error.message);

            } else {

                var token = response['id'];

                $form.find('input[type=text]').empty();

                $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");

                $form.get(0).submit();

            }

        }

    });
</script>

<?php include 'include/footer.php';?>

</body>
</html>
