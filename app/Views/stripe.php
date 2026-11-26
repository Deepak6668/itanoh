<?php include 'include/header.php';?> 
<style type="text/css">
    .hide{
        display: none;
    }
</style>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
    <div class="container">

    

        <?php

        if (session()->get("message")) {
        ?>
            <div class="alert alert-success">
                <?= session()->get("message") ?>
            </div>
        <?php
        }
        ?>

        <div class="col-xxl-8 col-xl-4 col-12 mx-auto">
            <div class="card card1">
                <div class="card-header">
                    <h5 class="mb-0 fs-18">Your card detail</h5>
                </div>
                <div class="card-body">
                    <form role="form" action="<?php echo base_url(); ?>/send-data" method="get" class="require-validation" data-cc-on-file="false" data-stripe-publishable-key="<?= STRIPE_KEY ?>" id="payment11">

                        <input type="hidden" name="total_amount" id="total_amount" value="<?php echo $payment_detail->total_amount;?>">
                        <input type="hidden" name="id" id="id" value="<?php echo $payment_detail->id;?>">

                        <div class="amount-details w-100 row align-items-center mb-3">
                                <!-- <div class="row align-items-center mb-3 required"> -->
                            <div class="col-md-3 col-12 me-3">
                                <label class='control-label'>Name on Card</label>
                            </div>
                                <!-- </div> -->
                            <div class="col-md-8 col-12 text-end">
                                <input class='form-control' size='4' type='text' name="card_name" id="card_name">
                            </div>
                        </div>

                        <div class="row align-items-center mb-3 required">
                            <div class="col-md-3 col-12 me-3">
                                <label class='control-label'>Card Number</label> 
                            </div>
                            <div class="col-md-8 col-12 text-end">
                                <input autocomplete='off' class='form-control card-number' name="card_num"  id="card_num" size='20' type='text'>
                            </div>
                        </div>

                        <div class='form-row row'>
                            <div class='col-xs-12 col-md-4 form-group cvc required'>
                                <label class='control-label'>CVC</label> 
                                <input autocomplete='off' class='form-control card-cvc' name="cvc" id="cvc" placeholder='ex. 311' size='4' type='text'>
                            </div>
                            <div class='col-xs-12 col-md-4 form-group expiration required'>
                                <label class='control-label'>Expiration Month</label> 
                                <input class='form-control card-expiry-month' name="e_mon" id="e_mon" placeholder='MM' size='2' type='text'>
                            </div>
                            <div class='col-xs-12 col-md-4 form-group expiration required'>
                                <label class='control-label'>Expiration Year</label> 
                                <input class='form-control card-expiry-year' name="y_mon" id="y_mon" placeholder='YYYY' size='4' type='text'>
                            </div>
                        </div>

                        <div class='form-row row'>
                            <div class='col-md-12 error form-group hide'>
                                <div class='alert-danger alert'>Please correct the errors and try
                                    again.</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12">
                                <br>
                                <button class="btn btn-primary btn-lg btn-block" type="submit">Pay Now ($<?php echo $payment_detail->total_amount;?>)</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
            

    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script> 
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
            // alert('demo');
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
            // alert(response['id']);
            if (response.error) {
                $('.error')
                    .removeClass('hide')
                    .find('.alert')
                    .text(response.error.message);
            } else {
                /* token contains id, last4, and card type */
                var token = response['id'];

                $form.find('input[type=text]').empty();
                $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
                
                $form.get(0).submit();
                //alert(response['id']);
            }
        }

    });
</script>
<?php include 'include/footer.php';?>

</body>
</html>