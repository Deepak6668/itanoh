<?php include 'include/header.php';?>

	<div class="main-panel">
      	<div class="content-wrapper">
          	<div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Shipping
              </h3>
          	</div>

    <form method="post" action="<?php echo base_url();?>/admin/add-shippingvalue">
         <div class="row gx-4">
              <div class="col-lg-6 col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                   		
                      <div class="form-group">
                      	<h4 class="card-title" for="">Add Shipping Cost</h4>
                      	<label for="">Item type</label>
                 			<select class="form-control" id="item_type" name="item_type">
                      		<option value="">Select item type</option>
                      		<?php
                      			foreach($product_category as $val)
                      			{
                      		?>
                      		<option value="<?php echo $val->id;?>"><?php echo $val->name;?></option>
                      		<?php
                      			}
                      		?>
                      	</select>
                      </div>
                      <div class="form-group">
                      	<label for="">Items</label>
                 		<select class="form-control" id="product_item" name="product_item">
                      		<option value="">Select All</option>
                      		<option></option>
                      	</select>
                        <input type="hidden" name="product_id" id="product_id">
                      </div>
                  

                      <div class="col-md-12 align-self-end d-flex">

                        <button type="button" class="btn btn-lg btn-gradient-primary" id="select_pro">Select</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-6 col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                      <div class="form-group">
                      	<h4 class="card-title" for="">Rest Of The World</h4>
                      	<label for="">Cost</label>
                 				<input type="text" class="form-control" id="cost" name="cost" placeholder="Cost" value="">
                      </div>
                      <div class="form-group">
                      	<label for="">Or</label>
                      </div>
                      <div class="form-group">
                 				<input type="checkbox" id="free_shipping" name="free_shipping" value="1">Free Shipping
                      </div>
                  

                      <div class="col-md-12 align-self-end d-flex">

                        <button class="btn btn-lg btn-gradient-primary" id="shipping_cost" name="shipping_cost">Submit</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>

         
          <section class="accordian-box mb-4" id="continents_list">
           <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center">
                    <div class="w-50">
                       <p class="mb-0 fs-16">Asia</p> 
                    </div>
                    <div class="w-50 ms-3 d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1">
                               <input class="material-icons selectAll" type="checkbox" id="01">
                                <label class="text-nowrap"> Make same for all </label>
                        </div>
                        
                        
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control sel" id="sel01" placeholder="Cost in CAD" required="" fdprocessedid="38v0ka" disabled="disabled">
                            <input type="hidden" name="cont_id" id="cont_id1" value="3">
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt01" data-toggle="modal" data-target="#Applynow01" disabled="disabled">Apply now</button>

                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="Applynow" class="modal fade">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-body">
                                  	<h4>Voulez-vous confirmer l'opération?</h4>
                                  	<a href="" aria-hidden="true" data-dismiss="modal" class="btn btn-danger" style="text-decoration: none; background-color: red;">NON</a>
                                  	<button type="button" aria-hidden="true" data-dismiss="modal" class="btn btn-success" id="sels" style="text-decoration: none; background-color: green;">
									<b>OUI</b>
									</button>
                                  </div>
                              </div>
                          </div>
	                    </div>
	                   
	                                  
                    </div>
                </div>
                
                <div class="togIcon"></div>
            </div>
            
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
                <?php
                    foreach($country3 as $val)
                    {
                ?>
                <li>
                    <div class="d-flex align-items-center">
                        <div class="w-100">
                              <label><?php echo $val->Name;?></label>
                        </div>
                        <div class="ms-3">
                            
                            <input type="hidden" name="counties[]" value="<?php echo $val->Country_ID;?>">
                            <input type="text" class="form-control customvalue03" id="one<?php echo $val->Country_ID;?>" placeholder="Cost in CAD" name="costs[]" value="" fdprocessedid="qpqs83">
                           
                        </div>
                    </div>
                  </li>
                <?php
                    }
                ?>
                </ul>
            </div>
            
            
            
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center">
                    <div class="w-50">
                        <p class="mb-0 fs-16">Europe</p>
                    </div>
                    <div class="w-50 ms-3 d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1">
                            <input class="material-icons selectAll" type="checkbox" id="02">
                                <label class="text-nowrap">Make same for all</label>
                            
                        </div>
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control sel02" id="sel02" placeholder="Cost in CAD" disabled="disabled" fdprocessedid="mtmnkp">
                            <input type="hidden" name="cont_id" id="cont_id2" value="4">
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt02" data-toggle="modal" data-target="#Applynow02" disabled="disabled">Apply now</button>

                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="Applynow01" class="modal fade">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-body">
                                  	<h4>Voulez-vous confirmer l'opération?</h4>
                                  	<a href="" aria-hidden="true" data-dismiss="modal" class="btn btn-danger" style="text-decoration: none; background-color: red;">NON</a>
                                  	<button type="button" aria-hidden="true" data-dismiss="modal" class="btn btn-success" id="sels01" style="text-decoration: none; background-color: green;">
									<b>OUI</b>
									</button>
                                  </div>
                              </div>
                          </div>
	                    </div>
                        
                    </div>
                </div>
                <div class="togIcon"></div>
            </div>
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
            <?php
                    foreach($country4 as $val)
                    {
                ?>
                <li>
                    <div class="d-flex align-items-center">
                        <div class="w-100">
                            <!--<input class="material-icons Europe" type="checkbox" />-->
                              <label><?php echo $val->Name;?></label>
                            
                        </div>
                        <div class="ms-3">
                        	<input type="hidden" name="counties[]" value="<?php echo $val->Country_ID;?>">
                            <input type="text" class="form-control customvalue04" id="two<?php echo $val->Country_ID;?>" placeholder="Cost in CAD" name="costs[]" value="" fdprocessedid="agznef">
                        </div>
                    </div>
                  </li>
            <?php
                }
            ?>                       
                                   </ul>
            </div>
            
            
            
            
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center">
                    <div class="w-50">
                        <p class="mb-0 fs-16">North America</p>
                    </div>
                    <div class="w-50 ms-3 d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1">
                            <input class="material-icons selectAll" type="checkbox" id="03">
                                <label class="text-nowrap">Make same for all</label>
                            
                        </div>
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control sel02" id="sel03" placeholder="Cost in CAD" disabled="disabled" fdprocessedid="1xvyjb">
                            <input type="hidden" name="cont_id" id="cont_id3" value="5">
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt03" data-toggle="modal" data-target="#Applynow03" disabled="disabled">Apply now</button>

                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="Applynow02" class="modal fade">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-body">
                                  	<h4>Voulez-vous confirmer l'opération?</h4>
                                  	<a href="" aria-hidden="true" data-dismiss="modal" class="btn btn-danger" style="text-decoration: none; background-color: red;">NON</a>
                                  	<button type="button" aria-hidden="true" data-dismiss="modal" class="btn btn-success" id="sels02" style="text-decoration: none; background-color: green;">
									<b>OUI</b>
									</button>
                                  </div>
                              </div>
                          </div>
	                    </div>
                        
                        
                    </div>
                </div>
                <div class="togIcon"></div>
            </div>
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
                <?php
                    foreach($country5 as $val)
                    {
                ?>
                
                    <li>
                    <div class="d-flex align-items-center">
                        <div class="w-100">
                            <!--<input class="material-icons NorthAmerican" type="checkbox" />-->
                              <label><?php echo $val->Name;?></label>
                            
                        </div>
                        <div class="ms-3">
                        <input type="hidden" name="counties[]" value="<?php echo $val->Country_ID;?>">
                        <input type="text" class="form-control customvalue05" id="three<?php echo $val->Country_ID;?>" placeholder="Cost in CAD" name="costs[]" value="" fdprocessedid="hbqd4g">
                        </div>
                    </div>
                  </li>
                  <?php
                    }
                  ?>
                </ul>
            </div>
            
            
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center">
                    <div class="w-50">
                        <p class="mb-0 fs-16">South America</p>
                    </div>
                    <div class="w-50 ms-3 d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1">
                            <input class="material-icons selectAll" type="checkbox" id="04">
                                <label class="text-nowrap">Make same for all</label>
                            
                        </div>
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control" id="sel04" placeholder="Cost in CAD" disabled="disabled" fdprocessedid="s8zq5v">
                            <input type="hidden" name="cont_id" id="cont_id4" value="7">
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt04" data-toggle="modal" data-target="#Applynow04" disabled="disabled">Apply now</button>

                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="Applynow03" class="modal fade">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-body">
                                  	<h4>Voulez-vous confirmer l'opération?</h4>
                                  	<a href="" aria-hidden="true" data-dismiss="modal" class="btn btn-danger" style="text-decoration: none; background-color: red;">NON</a>
                                  	<button type="button" aria-hidden="true" data-dismiss="modal" class="btn btn-success" id="sels03" style="text-decoration: none; background-color: green;">
									<b>OUI</b>
									</button>
                                  </div>
                              </div>
                          </div>
	                    </div>
                        
                        
                    </div>
                </div>
                <div class="togIcon"></div>
            </div>
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
                <?php
                    foreach($country7 as $val)
                    {
                ?>
                                      <li>
                    <div class="d-flex align-items-center">
                        <div class="w-100">
                            <!--<input class="material-icons SouthAmerica" type="checkbox" />-->
                              <label><?php echo $val->Name;?></label>
                            
                        </div>
                        <div class="ms-3">
                        	<input type="hidden" name="counties[]" value="<?php echo $val->Country_ID;?>">
                            <input type="text" class="form-control customvalue07" id="four<?php echo $val->Country_ID;?>" placeholder="Cost in CAD" name="costs[]" value="" fdprocessedid="hs5q0j">
                        </div>
                    </div>
                  </li>
                  <?php
                    }
                  ?>
                                   </ul>
            </div>
            
            
            
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center">
                    <div class="w-50">
                        <p class="mb-0 fs-16">Africa</p>
                    </div>
                    <div class="w-50 ms-3 d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1">
                            <input class="material-icons selectAll" type="checkbox" id="05">
                                <label class="text-nowrap">Make same for all</label>
                            
                        </div>
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control sel04" id="sel05" placeholder="Cost in CAD" disabled="disabled" fdprocessedid="m3fuy">
                            <input type="hidden" name="cont_id" id="cont_id5" value="1">
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt05" data-toggle="modal" data-target="#Applynow05" disabled="disabled">Apply now</button>

                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="Applynow04" class="modal fade">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-body">
                                  	<h4>Voulez-vous confirmer l'opération?</h4>
                                  	<a href="" aria-hidden="true" data-dismiss="modal" class="btn btn-danger" style="text-decoration: none; background-color: red;">NON</a>
                                  	<button type="button" aria-hidden="true" data-dismiss="modal" class="btn btn-success" id="sels04" style="text-decoration: none; background-color: green;">
									<b>OUI</b>
									</button>
                                  </div>
                              </div>
                          </div>
	                    </div>
                        
                    </div>
                </div>
                <div class="togIcon"></div>
            </div>
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
                <?php
                    foreach($country1 as $val)
                    {
                ?>
                                      <li>
                    <div class="d-flex align-items-center">
                        <div class="w-100">
                            <!--<input class="material-icons Africa" type="checkbox" />-->
                              <label><?php echo $val->Name;?></label>
                            
                        </div>
                        <div class="ms-3">
                            <input type="hidden" name="counties[]" value="<?php echo $val->Country_ID;?>">
                            <input type="text" class="form-control customvalue01" id="five<?php echo $val->Country_ID;?>" placeholder="Cost in CAD" name="costs[]" value="" fdprocessedid="7qhg4">
                        </div>
                    </div>
                  </li>
                <?php
                    }
                ?>

                                   </ul>
            </div>
            
            
            
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center">
                    <div class="w-50">
                        <p class="mb-0 fs-16">Australia</p>
                    </div>
                    <div class="w-50 ms-3 d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1">
                            <input class="material-icons selectAll" type="checkbox" id="06">
                                <label class="text-nowrap">Make same for all</label>
                            
                        </div>
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control sel05" id="sel06" placeholder="Cost in CAD" disabled="disabled" fdprocessedid="6wy96">
                            <input type="hidden" name="cont_id" id="cont_id6" value="6">
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt06" data-toggle="modal" data-target="#Applynow06" disabled="disabled">Apply now</button>

                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="Applynow05" class="modal fade">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-body">
                                  	<h4>Voulez-vous confirmer l'opération?</h4>
                                  	<a href="" aria-hidden="true" data-dismiss="modal" class="btn btn-danger" style="text-decoration: none; background-color: red;">NON</a>
                                  	<button type="button" aria-hidden="true" data-dismiss="modal" class="btn btn-success" id="sels05" style="text-decoration: none; background-color: green;">
									<b>OUI</b>
									</button>
                                  </div>
                              </div>
                          </div>
	                    </div>
                        
                    </div>
                </div>
                <div class="togIcon"></div>
            </div>
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
                <?php
                    foreach($country6 as $val)
                    {
                ?>                            
                  <li>
                    <div class="d-flex align-items-center">
                        <div class="w-100">
                            <!--<input class="material-icons Australia" type="checkbox" />-->
                              <label><?php echo $val->Name;?></label>
                            
                        </div>
                        <div class="ms-3">
                           <input type="hidden" name="counties[]" value="<?php echo $val->Country_ID;?>">
                            <input type="text" class="form-control customvalue06" id="six<?php echo $val->Country_ID;?>" placeholder="Cost in CAD" name="costs[]" value="" fdprocessedid="9dufi8">
                        </div>
                    </div>
                  </li>
                  <?php
                    }
                  ?>
                    </ul>
            </div>
            
            <div class="Checkbox-parent Accordion">
                <div class="d-flex align-items-center">
                    <div class="w-50">
                        <p class="mb-0 fs-16">Antarctica</p>
                    </div>
                    <div class="w-50 ms-3 d-flex flex-wrap align-items-center justify-content-end">
                        <div class="d-flex my-1">
                            <input class="material-icons selectAll" type="checkbox" id="07">
                                <label class="text-nowrap">Make same for all</label>
                            
                        </div>
                        <div class="ms-3 my-1">
                            <input type="text" class="form-control selectAll" id="sel07" placeholder="Cost in CAD" disabled="disabled" fdprocessedid="z3inbs">
                            <input type="hidden" name="cont_id" id="cont_id7" value="2">
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm p-2 ms-2 bt07" data-toggle="modal" data-target="#Applynow07" disabled="disabled">Apply now</button>

                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="Applynow06" class="modal fade">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-body">
                                  	<h4>Voulez-vous confirmer l'opération?</h4>
                                  	<a href="" aria-hidden="true" data-dismiss="modal" class="btn btn-danger" style="text-decoration: none; background-color: red;">NON</a>
                                  	<button type="button" aria-hidden="true" data-dismiss="modal" class="btn btn-success" id="sels06" style="text-decoration: none; background-color: green;">
									<b>OUI</b>
									</button>
                                  </div>
                              </div>
                          </div>
	                    </div>
                        
                    </div>
                </div>
                <div class="togIcon"></div>
            </div>
            <div class="Accordion-panel">
                <ul class="Checkbox-child">
                <?php
                /*if(isset($update_value))
                {
                    print_r($update_value);
                }*/
                    
                    foreach($country2 as $val)
                    {
                ?> 
                                      <li>
                    <div class="d-flex align-items-center">

                            <div class="w-100">
                                  <label><?php echo $val->Name;?></label>
                                
                            </div>
                            <div class="ms-3">
                                <input type="hidden" name="counties[]" class="con_id" id="con_id" value="<?php echo $val->Country_ID;?>">
                                <div id="section_data"></div>
                                 <?php
                                    $id = '<div id="data_id"></div>';
                                ?>
                                <input type="text" class="form-control customvalue02" id="seven<?php echo $val->Country_ID;?>" placeholder="Cost in CAD" name="costs[]" value="" fdprocessedid="l6run">
                            </div>
                    </div>
                  </li>
            <?php
                }
            ?>

                                   </ul>
            </div>

            <div class="col-md-12 align-self-end d-flex">
                <input type="submit" name="submit_shipping" id="submit_shipping" value="Update" class="btn btn-lg btn-gradient-primary">
            </div>

        </section>
    </form>



       </div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>

<script>
$(document).ready(function(){

    $('#shipping_cost').click(function(){
        
        var cost = $('#cost').val();

        if($('#free_shipping').is(":checked"))
        {
            var free_shipping = $('#free_shipping').val();
        }
        else
        {
            var free_shipping = '0';
        }
        
        
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/rest-world",
            type: "post",
            data: {cost:cost,free_shipping:free_shipping,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
              //alert(result);
              //$('#product_item').html(result);
            }
        });
    });

    $('#continents_list').hide();
	$('#item_type').change(function(){
		var item_type = $(this).val();

		var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
		var csrfHash = $('.txt_csrfname').val();

		$.ajax({
	        url: "<?php echo base_url(); ?>/admin/get-product",
	        type: "get",
	        data: {id:item_type,[csrfName]: csrfHash
	        },
	        cache: false,
	        success: function(result){
	       	   $('#product_item').html(result);
	        }
		});
	});

    $('#product_item').change(function(){
        var product_id =  $('#product_id').val($(this).val());
        //alert(product_id);
    });

    $('#select_pro').click(function(){
        $('#continents_list').show();
    });

    

    $('.togIcon').click(function(){
        //var cost = $('#cost').val();
        var item_type = $('#item_type').val();
        var product_id = $('#product_id').val();

        //$('#continents_list').show();

        //alert(product_id);
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/get-shipping",
            type: "post",
            data: {product_id:product_id,item_type:item_type,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
              
              var res = JSON.parse(result);
            
              $.each(res.id, function(i, item) {
                $('#one'+item).val(res.cost[i]);
                $('#two'+item).val(res.cost[i]);
                $('#three'+item).val(res.cost[i]);
                $('#four'+item).val(res.cost[i]);
                $('#five'+item).val(res.cost[i]);
                $('#six'+item).val(res.cost[i]);
                $('#seven'+item).val(res.cost[i]);
              });

            }
        });

    });

    $('.selectAll').click(function(){
        var selectAllID = $(this).attr('id');
        $('#sel'+selectAllID).removeAttr('disabled');
        $('.bt'+selectAllID).removeAttr('disabled');
    });
	
	$('.bt01').click(function() {
        var val = $('#sel01').val();
        var cat = $('#item_type').val();
        var pro = $('#product_id').val();
        var id = $('#cont_id1').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/add-shipping",
            type: "post",
            data: {id:id,val:val,cat:cat,pro:pro,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
                var res = JSON.parse(result);
                  $.each(res.id, function(i, item) {
                    $('#one'+item).val(res.cost[i]);
                });
            }
        });
    });

    $('.bt02').click(function() {
        var val = $('#sel02').val();
        var cat = $('#item_type').val();
        var pro = $('#product_id').val();
        var id = $('#cont_id2').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/add-shipping",
            type: "post",
            data: {id:id,val:val,cat:cat,pro:pro,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
               var res = JSON.parse(result);
                  $.each(res.id, function(i, item) {
                    $('#two'+item).val(res.cost[i]);
                });
            }
        })
    });

    $('.bt03').click(function() {
        var val = $('#sel03').val();
        var cat = $('#item_type').val();
        var pro = $('#product_id').val();
        var id = $('#cont_id3').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/add-shipping",
            type: "post",
            data: {id:id,val:val,cat:cat,pro:pro,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
               var res = JSON.parse(result);
                  $.each(res.id, function(i, item) {
                    $('#three'+item).val(res.cost[i]);
                });
            }
        })
    });

    $('.bt04').click(function() {
        var val = $('#sel04').val();
        var cat = $('#item_type').val();
        var pro = $('#product_id').val();
        var id = $('#cont_id4').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/add-shipping",
            type: "post",
            data: {id:id,val:val,cat:cat,pro:pro,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
                var res = JSON.parse(result);
                  $.each(res.id, function(i, item) {
                    $('#four'+item).val(res.cost[i]);
                });
            }
        })
    });

    $('.bt05').click(function() {
        var val = $('#sel05').val();
        var cat = $('#item_type').val();
        var pro = $('#product_id').val();
        var id = $('#cont_id5').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/add-shipping",
            type: "post",
            data: {id:id,val:val,cat:cat,pro:pro,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
                var res = JSON.parse(result);
                  $.each(res.id, function(i, item) {
                    $('#five'+item).val(res.cost[i]);
                });
            }
        })
    });
    $('.bt06').click(function() {
        var val = $('#sel06').val();
        var cat = $('#item_type').val();
        var pro = $('#product_id').val();
        var id = $('#cont_id6').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/add-shipping",
            type: "post",
            data: {id:id,val:val,cat:cat,pro:pro,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
                var res = JSON.parse(result);
                  $.each(res.id, function(i, item) {
                    $('#six'+item).val(res.cost[i]);
                });
            }
        })
    });
    $('.bt07').click(function() {
        var val = $('#sel07').val();
        var cat = $('#item_type').val();
        var pro = $('#product_id').val();
        var id = $('#cont_id7').val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        $.ajax({
            url: "<?php echo base_url(); ?>/admin/add-shipping",
            type: "post",
            data: {id:id,val:val,cat:cat,pro:pro,[csrfName]: csrfHash
            },
            cache: false,
            success: function(result){
                var res = JSON.parse(result);
                  $.each(res.id, function(i, item) {
                    $('#seven'+item).val(res.cost[i]);
                });
            }
        });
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