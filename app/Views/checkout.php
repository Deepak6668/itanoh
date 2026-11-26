<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <?php
                    if($cart_data=='Cart is empty')
                    {
                        echo $cart_data;
                    }
                    else
                    {

                            /*foreach($cart_data as $val)
                            {
                                if($val == 'Cart is empty')
                                {
                                    echo $val;
                                }
                                elseif($cart_data != 'Cart is empty')
                                {*/
                        ?>
                <div class="row g-3">
                    
                    <div class="col-xxl-9 col-xl-8 col-12">


                        <div class="card card1">
                            <div class="card-header">
                                <h5 class="mb-0 fs-18">Product Detail</h5>
                            </div>
                             <div class="card-body">
                                <div class="table-responsive">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    
                                    <table class="table table-borderless table-01" style="min-width: 680px;">
                                        <thead>
                                            <tr>
                                                <th scope="col">Product</th>
                                                <th scope="col" class="text-center">Price</th>
                                                <th scope="col" class="text-center">Quantity</th>
                                                <th scope="col" class="text-center">Subtotal</th>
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
                                                                //foreach($ex as $val1)
                                                                //{
                                                                ?>
                                                                <img src="<?php echo base_url() . '/' . $ex[0]; ?>" alt="img" class="img-fluid product-img">
                                                              <?php
                                                                //}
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
                                                        <!--<a href="javascript:void(0);" onclick="descrement('<?php echo $val->product_id;?>');"><i class="fa fa-minus decreaseQty"></i></a>-->
                                                        <?php echo $val->quantity;?>
                                                        <!--<a href="javascript:void(0);" onclick="increment('<?php echo $val->product_id;?>');"><i class="fa fa-plus increaseQty"></i></a>-->
                                                       
                                                    </div>
                                                </td>
                                                <td class="text-center">$<span id="price_tot<?php echo $val->product_id;?>"><?php echo $val->total_price;?></span></td>
                                                <td class="text-center">
                                                    <!--<button type="button" class="text-danger border-0 bg-transparent cancel_pro" value="<?php echo $val->product_id;?>"><i class="fa-solid fa-xmark"></i></button>-->
                                                </td>
                                            </tr>
                                            <?php
                                                $tot_price[] = $val->total_price;
                                                }
                                            //}
                                            ?>
                                                
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>

                        <div class="card card1">

                            <div class="card-header">
                                <h5 class="mb-0 fs-18">Information</h5>
                            </div>
                            <div class="card-body">
                                
                                <form method="post"  id="order-form" class="form form1">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name">
                                                <label id="first_name-error" class="error" for="first_name" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name">
                                                <label id="last_name-error" class="error" for="last_name" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <input type="email" name="email" id="email" class="form-control" placeholder="Email">
                                                <label id="email-error" class="error" for="email" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <input type="number" name="phone" id="phone" class="form-control" placeholder="Phone">
                                                <label id="phone-error" class="error" for="phone" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <input type="text" name="address" id="address" class="form-control" placeholder="Address">
                                                <label id="address-error" class="error" for="address" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <input type="text" name="postal_code" id="postal_code" class="form-control" placeholder="Postal Code">
                                                <label id="postal_code-error" class="error" for="postal_code" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>


                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <select class="form-select" name="country" id="country" aria-label="Default select">
                                                    <option value="0">Select Country</option>
                                                    <?php
                                                        foreach($country_list as $list)
                                                        {
                                                    ?>
                                                        <option value="<?php echo $list->Country_ID;?>"><?php echo $list->Name;?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                                <label id="country-error" class="error" for="country" style="display: none;">This field is required.</label>
                                                <input type="hidden" name="tot_am" id="tot_am">
                                                <input type="hidden" name="shipping_cost" id="shipping_cost">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <select class="form-select" name="state" id="state" aria-label="Default select">
                                                    <option value="0">Select State</option>
                                                </select>
                                                <label id="state-error" class="error" for="state" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="mb-3">
                                                <select class="form-select" name="city" id="city" aria-label="Default select">
                                                    <option value="0">Select City</option>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-12">
                                            <div class="text-center mt-3">
                                                <input type="submit" name="submit" id="order_btn" value="Continue" class="btn btn1">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-xl-4 col-12">
                        <div class="card card1">
                            <div class="card-header">
                                <h5 class="mb-0 fs-18">Payment Detail</h5>
                            </div>
                            <div class="card-body">
                                <div class="amount-details w-100">
                                    <div class="d-flex mb-2">
                                        <div class="w-50 me-3">
                                            <p class="mb-0">Sub Total:</p>
                                        </div>
                                        <div class="w-50 text-end">
                                            <p class="mb-0 text-black fw-500">$<?php echo $checkout_total;?></p>
                                        </div>
                                    </div>

                                    <div class="d-flex mb-2">
                                        <div class="w-50 me-3">
                                            <p class="mb-0">Shipping charges:</p>
                                        </div>
                                        <div class="w-50 text-end">
                                            <p class="mb-0 text-black fw-500"><span id="charges_amount">--</span></p>
                                        </div>
                                    </div>

                                    <hr class="opacity-25">

                                    <div class="d-flex mb-2">
                                        <div class="w-50 me-3">
                                            <h5 class="mb-0 fs-18">Total:</h5>
                                        </div>
                                        <div class="w-50 text-end">
                                            <h5 class="mb-0 text-black">$<span id="tot_amount"><?php echo $checkout_total;?></span></h5>
                                            
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-center mt-4">
                                        <div id="token_response"></div>

                                        <a class="btn btn1 w-50 disable" disabled id="order_payment" style="display: none;" href="<?php echo base_url();?>/stripe">Payment</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    //}
                }
                ?>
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script> 

<script type="text/javascript">
    
$(document).ready(function () {


        $("#country").change(function(){
            
            var id = $("#country").val();
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/get-state",
                type: "post",
                data: {id:id,[csrfName]: csrfHash
                },
                cache: false,
                success: function(result){
                    
                   var res = JSON.parse(result);
                   //alert(res.amount);
                   if(res.amount == 0)
                   {
                    $('#charges_amount').text('--');
                    $('#shipping_cost').val(res.amount);
                   }
                   else
                   {
                    $('#charges_amount').text('$'+res.amount);
                    $('#shipping_cost').val(res.amount);
                   }
                   
                   var val =  $('#tot_amount').text();

                   var tot = parseInt(val)+parseInt(res.amount);


                   $('#tot_amount').text(tot);
                   $("#state").html(res.html);
                }
            });
            
        });


        $("#state").change(function(){

            var id = $("#state").val();
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            $.ajax({
                url: "<?php echo base_url(); ?>/get-city",
                type: "post",
                data: {id:id,[csrfName]: csrfHash
                },
                cache: false,
                success: function(result){
                   $("#city").html(result);
                }
            });
        });



        var first_name = $('#first_name').val();
        var last_name = $('#last_name').val();
        var email = $('#email').val();
        var phone = $('#phone').val();
        var address = $('#address').val();
        var postal_code = $('#postal_code').val();

        $('#first_name').click(function(){
            //$('#first_name').css('border-color','#ced4da');
            $('#first_name-error').hide();
        });
        $('#last_name').click(function(){
            //$('#last_name').css('border-color','#ced4da');
            $('#last_name-error').hide();
        });
        $('#email').click(function(){
            //$('#email').css('border-color','#ced4da');
            $('#email-error').hide();
        });
        $('#phone').click(function(){
            //$('#phone').css('border-color','#ced4da');
            $('#phone-error').hide();
        });
        $('#address').click(function(){
            //$('#address').css('border-color','#ced4da');
            $('#address-error').hide();
        });
        $('#postal_code').click(function(){
            //$('#postal_code').css('border-color','#ced4da');
            $('#postal_code-error').hide();
        });
        $('#country').click(function(){
            //$('#country').css('border-color','#ced4da');
            
                $('#country-error').hide();
        
        });
        $('#state').click(function(){
            //$('#state').css('border-color','#ced4da');
            
                $('#state-error').hide();
        });


        $("#order-form").on('submit',function(e) {
            e.preventDefault();
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            var first_name = $('#first_name').val();
            var last_name = $('#last_name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var address = $('#address').val();
            var postal_code = $('#postal_code').val();
            var amount = $('#tot_amount').text();
            $('#tot_am').val(amount);

            if(first_name == "")
            {
                $('#first_name-error').show();
                //$('#first_name').css('border-color','red');
            }
            if(last_name == "")
            {
                $('#last_name-error').show();
                //$('#last_name').css('border-color','red');
            }
            if(email == "")
            {
                $('#email-error').show();
                //$('#email').css('border-color','red');
            }
            if(phone == "")
            {
                $('#phone-error').show();
                //$('#phone').css('border-color','red');
            }
            if(address == "")
            {
                $('#address-error').show();
                //$('#address').css('border-color','red');
            }
            if(postal_code == "")
            {
                $('#postal_code-error').show();
                //$('#postal_code').css('border-color','red');
            }
            
            if(!$("#country").is(':empty')){
                
                //$('#country').css('border-color','red');
                
            }
            if(!$("#state").is(':empty')){
                
                
            }

            
            
            if(first_name == "" || last_name == "" || email == "" || phone == "" || address == "" || postal_code == "")
            {   
                return false;
            }
            else
            {
                
                $('#order_payment').removeClass('disable');
                $.ajax({
                  url: "<?php echo base_url(); ?>/save-order",
                  type: 'post',
                  data: $(this).serialize(),
                  cache: false,
                  success: function(response){
                    $('#order_payment').show();
                    $('#order_btn').hide();
                    
                  },
                });
            }
            

        });

    });
</script>

<?php include 'include/footer.php';?>



<!--<script src="https://checkout.stripe.com/checkout.js"></script>
<script type="text/javascript">
function pay(amount) {
//alert(amount);
var handler = StripeCheckout.configure({
key: 'pk_test_5f6jfFP2ZV5U9TXQYG0vtqFJ00eFVWNoRX', // your publisher key id
locale: 'auto',
token: function (token) {
// You can access the token ID with `token.id`.
// Get the token ID to your server-side code for use.
    //$('#token_response').html(JSON.stringify(token));

    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    
    $.ajax({
        url:"<?php echo base_url(); ?>/stripe/payment",
        method: 'post',
        data: { tokenId: token.id, amount: amount, [csrfName]:csrfHash},
        dataType: "json",
        success: function( response ) {
            alert(response);
            console.log(token.id);
            $('#token_response').append( '<br />' + JSON.stringify(token.id));
        }
    });
}
});
handler.open({
name: 'Demo Site',
description: '2 widgets',
amount: amount * 100
});
}
</script>-->