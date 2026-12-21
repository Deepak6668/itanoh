<?php include 'include/header.php';?>

	<div class="main-panel">
      	<div class="content-wrapper shipping-page">
          	<div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-truck-delivery"></i>
                </span> Shipping Cost
              </h3>
          	</div>

            <div id="shippingAlert" class="alert d-none" role="alert"></div>

    <form method="post" action="<?php echo base_url();?>/admin/add-shippingvalue" id="shippingForm">
         <div class="row gx-4">
              <div class="col-lg-6 col-12 grid-margin stretch-card">
                <div class="card shipping-card">
                  <div class="card-body">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <h4 class="card-title">Add Shipping Cost</h4>
                    <p class="text-muted mb-3">Choose a category, then load country-wise shipping costs.</p>
                    <div class="form-group">
                      <label for="item_type">Item type</label>
                      <select class="form-control" id="item_type" name="item_type">
                        <option value="">Select item type</option>
                        <?php
                          foreach($product_category as $val)
                          {
                        ?>
                        <option value="<?php echo $val->id;?>"><?php echo esc($val->name);?></option>
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="product_item">Items</label>
                      <select class="form-control" id="product_item" name="product_item">
                        <option value="">Select All</option>
                      </select>
                      <input type="hidden" name="product_id" id="product_id" value="">
                    </div>
                    <button type="button" class="btn btn-lg btn-gradient-primary" id="select_pro">Select</button>
                  </div>
                </div>
              </div>

              <div class="col-lg-6 col-12 grid-margin stretch-card">
                <div class="card shipping-card">
                  <div class="card-body">
                    <h4 class="card-title">Rest Of The World</h4>
                    <p class="text-muted mb-3">This cost is used when a country does not have its own shipping rate.</p>
                    <div class="form-group">
                      <label for="cost">Cost</label>
                      <input type="text" class="form-control" id="cost" name="cost" placeholder="Cost" value="<?php echo !empty($rest_world) ? esc($rest_world->amount) : ''; ?>">
                    </div>
                    <div class="form-group shipping-free-row">
                      <input type="checkbox" id="free_shipping" name="free_shipping" value="1" <?php echo (!empty($rest_world) && (string)$rest_world->free_shipping === '1') ? 'checked' : ''; ?>>
                      <label for="free_shipping" class="mb-0">Free Shipping</label>
                    </div>
                    <button type="button" class="btn btn-lg btn-gradient-primary" id="shipping_cost" name="shipping_cost">Submit</button>
                  </div>
                </div>
              </div>
          </div>

          <section class="accordian-box mb-4" id="continents_list">
           <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <div class="card shipping-card">
              <div class="card-body">
                <h4 class="card-title mb-1">Country shipping costs</h4>
                <p class="text-muted mb-3">Open a continent, set a cost, then click Apply now or Update.</p>
            <?php
              $shippingContinents = [
                ['name' => 'Asia', 'continent_id' => 3, 'countries' => $country3, 'input_prefix' => 'one', 'sel_id' => '01', 'cost_class' => 'customvalue03'],
                ['name' => 'Europe', 'continent_id' => 4, 'countries' => $country4, 'input_prefix' => 'two', 'sel_id' => '02', 'cost_class' => 'customvalue04'],
                ['name' => 'North America', 'continent_id' => 5, 'countries' => $country5, 'input_prefix' => 'three', 'sel_id' => '03', 'cost_class' => 'customvalue05'],
                ['name' => 'South America', 'continent_id' => 7, 'countries' => $country7, 'input_prefix' => 'four', 'sel_id' => '04', 'cost_class' => 'customvalue07'],
                ['name' => 'Africa', 'continent_id' => 1, 'countries' => $country1, 'input_prefix' => 'five', 'sel_id' => '05', 'cost_class' => 'customvalue01'],
                ['name' => 'Australia', 'continent_id' => 6, 'countries' => $country6, 'input_prefix' => 'six', 'sel_id' => '06', 'cost_class' => 'customvalue06'],
                ['name' => 'Antarctica', 'continent_id' => 2, 'countries' => $country2, 'input_prefix' => 'seven', 'sel_id' => '07', 'cost_class' => 'customvalue02'],
              ];
              $continentIndex = 1;
              foreach ($shippingContinents as $continent) {
            ?>
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center flex-wrap shipping-continent-head">
                    <div class="shipping-continent-name">
                       <p class="mb-0 fs-16"><?php echo esc($continent['name']); ?></p>
                    </div>
                    <div class="shipping-continent-actions d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1 align-items-center">
                               <input class="material-icons selectAll" type="checkbox" id="<?php echo $continent['sel_id']; ?>">
                                <label class="text-nowrap mb-0">Make same for all</label>
                        </div>
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control sel" id="sel<?php echo $continent['sel_id']; ?>" placeholder="Cost in CAD" disabled="disabled">
                            <input type="hidden" name="cont_id" id="cont_id<?php echo $continentIndex; ?>" value="<?php echo (int) $continent['continent_id']; ?>">
                        </div>
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt<?php echo $continent['sel_id']; ?>" disabled="disabled">Apply now</button>
                    </div>
                </div>
                <div class="togIcon"></div>
            </div>
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
                <?php
                    foreach($continent['countries'] as $val)
                    {
                ?>
                <li>
                    <div class="d-flex align-items-center shipping-country-row">
                        <div class="w-100">
                              <label><?php echo esc($val->Name);?></label>
                        </div>
                        <div class="ms-3">
                            <input type="hidden" name="counties[]" value="<?php echo $val->Country_ID;?>">
                            <input type="text" class="form-control <?php echo $continent['cost_class']; ?>" id="<?php echo $continent['input_prefix'] . $val->Country_ID; ?>" placeholder="Cost in CAD" name="costs[]" value="">
                        </div>
                    </div>
                  </li>
                <?php
                    }
                ?>
                </ul>
            </div>
            <?php
                $continentIndex++;
              }
            ?>

            <div class="shipping-update-row">
                <input type="submit" name="submit_shipping" id="submit_shipping" value="Update" class="btn btn-lg btn-gradient-primary">
            </div>
              </div>
            </div>
        </section>
    </form>

       </div>

<script>
$(document).ready(function(){

    function csrfPair() {
        return {
            name: $('.txt_csrfname').first().attr('name'),
            hash: $('.txt_csrfname').first().val()
        };
    }

    function showShippingMessage(message, isSuccess) {
        var alertBox = $('#shippingAlert');
        alertBox.removeClass('d-none alert-success alert-danger')
            .addClass(isSuccess ? 'alert-success' : 'alert-danger')
            .text(message);
        swal(message, {
            icon: isSuccess ? "success" : "error",
        });
        $('html, body').animate({ scrollTop: 0 }, 200);
    }

    function fillCountryCosts(result, prefixes) {
        try {
            var res = (typeof result === 'string') ? JSON.parse(result) : result;
            if (!res || !res.id) {
                return false;
            }
            $.each(res.id, function(i, item) {
                $.each(prefixes, function(_, prefix) {
                    $('#' + prefix + item).val(res.cost[i]);
                });
            });
            return true;
        } catch (e) {
            return false;
        }
    }

    function loadShippingCosts() {
        var csrf = csrfPair();
        $.ajax({
            url: "<?php echo base_url(); ?>/admin/get-shipping",
            type: "post",
            data: {product_id:$('#product_id').val(), item_type:$('#item_type').val(), [csrf.name]: csrf.hash},
            cache: false,
            success: function(result){
              fillCountryCosts(result, ['one','two','three','four','five','six','seven']);
            }
        });
    }

    $('#shipping_cost').click(function(){
        var cost = $('#cost').val();
        var free_shipping = $('#free_shipping').is(":checked") ? '1' : '0';
        if (free_shipping !== '1' && (cost === '' || isNaN(cost) || Number(cost) < 0)) {
            showShippingMessage('Please enter a valid shipping cost.', false);
            return;
        }

        var csrf = csrfPair();
        $.ajax({
            url: "<?php echo base_url(); ?>/admin/rest-world",
            type: "post",
            data: {cost:cost, free_shipping:free_shipping, [csrf.name]: csrf.hash},
            cache: false,
            success: function(result){
              if ($.trim(result) == '1') {
                showShippingMessage('Shipping cost saved successfully.', true);
              } else {
                showShippingMessage('Shipping cost could not be saved.', false);
              }
            },
            error: function(){
              showShippingMessage('Shipping cost could not be saved.', false);
            }
        });
    });

    $('#continents_list').hide();
	$('#item_type').change(function(){
		var item_type = $(this).val();
		var csrf = csrfPair();
		$('#product_id').val('');
		$.ajax({
	        url: "<?php echo base_url(); ?>/admin/get-product",
	        type: "get",
	        data: {id:item_type,[csrf.name]: csrf.hash},
	        cache: false,
	        success: function(result){
	       	   $('#product_item').html(result);
	        }
		});
	});

    $('#product_item').change(function(){
        $('#product_id').val($(this).val());
    });

    $('#select_pro').click(function(){
        if (!$('#item_type').val()) {
            showShippingMessage('Please select an item type.', false);
            return;
        }
        $('#continents_list').show();
        loadShippingCosts();
    });

    $('.togIcon').click(function(){
        loadShippingCosts();
    });

    $('.selectAll').click(function(){
        var selectAllID = $(this).attr('id');
        if ($(this).is(':checked')) {
            $('#sel'+selectAllID).removeAttr('disabled');
            $('.bt'+selectAllID).removeAttr('disabled');
        } else {
            $('#sel'+selectAllID).attr('disabled', 'disabled').val('');
            $('.bt'+selectAllID).attr('disabled', 'disabled');
        }
    });

    function applyContinentCost(buttonClass, costSelector, continentSelector, prefix) {
        $(buttonClass).click(function() {
            var val = $(costSelector).val();
            if (val === '' || isNaN(val) || Number(val) < 0) {
                showShippingMessage('Please enter a valid shipping cost.', false);
                return;
            }
            var csrf = csrfPair();
            $.ajax({
                url: "<?php echo base_url(); ?>/admin/add-shipping",
                type: "post",
                data: {id:$(continentSelector).val(), val:val, cat:$('#item_type').val(), pro:$('#product_id').val(), [csrf.name]: csrf.hash},
                cache: false,
                success: function(result){
                    if (fillCountryCosts(result, [prefix])) {
                        showShippingMessage('Shipping cost saved successfully.', true);
                    } else {
                        showShippingMessage('Shipping cost could not be saved.', false);
                    }
                },
                error: function(){
                    showShippingMessage('Shipping cost could not be saved.', false);
                }
            });
        });
    }

    applyContinentCost('.bt01', '#sel01', '#cont_id1', 'one');
    applyContinentCost('.bt02', '#sel02', '#cont_id2', 'two');
    applyContinentCost('.bt03', '#sel03', '#cont_id3', 'three');
    applyContinentCost('.bt04', '#sel04', '#cont_id4', 'four');
    applyContinentCost('.bt05', '#sel05', '#cont_id5', 'five');
    applyContinentCost('.bt06', '#sel06', '#cont_id6', 'six');
    applyContinentCost('.bt07', '#sel07', '#cont_id7', 'seven');

    $('#shippingForm').on('submit', function(){
        if ($('#continents_list').is(':hidden') || !$('#item_type').val()) {
            showShippingMessage('Please select an item type before updating shipping costs.', false);
            return false;
        }
    });
});
</script>

<script>
    $(".Accordion .togIcon").click(function(){
      $(this).parents('.Accordion').toggleClass('Accordion-active');
      $(this).parents('.Accordion').next( ".Accordion-panel" ).toggleClass('show-panel');
    });
</script>

<?php include 'include/footer.php';?>
</body>
</html>
