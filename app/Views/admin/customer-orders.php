<?php include 'include/header.php';?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Product List 
                <h4 class="card-title float-left"><a href="<?php echo base_url() . '/admin/add-product/';?>" class="btn btn-lg btn-gradient-primary">Add Product</a></h4>
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                    </div>
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <div class="table-responsive">
                      <table id="roletable" class="table table-striped border" style="min-width:600px">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Total amount</th>
                                <th>Shipping</th>
                                <th>Transaction ID</th>
                                <th class="text-center">Payment Status</th>
                                <th class="text-center">Shipping Status</th>
                                <!--<th class="text-center">Action</th>
                                <th class="text-center">Delete</th>-->
                            </tr>
                        </thead>
                        <tbody>
                          <?php
                              $i= 1;
                              foreach($order_detail as $val)
                              {
                          ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $val->title;?></td>
                                <td>
                                  <?php
                                  if($val->shipping_cost == '')
                                  {
                                    echo '$' . $val->o_price;
                                  }
                                  else
                                  {
                                    $a = $val->o_price;
                                    $b = $val->shipping_cost;

                                    $add = $a+$b;
                                    echo '$' . $add;
                                  }
                                  ?>
                                </td>
                                <td>
                                <?php
                                  if($val->shipping_cost == 0)
                                  {}
                                  elseif($val->shipping_cost == '')
                                  {}
                                  else
                                  {
                                    echo '$'. $val->shipping_cost;
                                  }
                                ?>
                                </td>
                                <td><?php echo $val->transaction_id;?></td>
                                <td class="text-center">
                                  <?php if($val->p_status == 1) { echo 'Success';} else{echo 'Fail';}?>
                                </td>
                                <td class="text-center">
                                  <input type="hidden" class="o_id" id="o_id<?php echo $val->o_id;?>" value="<?php echo $val->o_id;?>">
                                  <select class="form-control shipping_status" id="<?php echo $val->o_id;?>" name="shipping_status">
                                    <option value="">Select</option>
                                    <option value="Shipped" <?php if($val->shipping_status == 'Shipped'){ echo 'selected="selected"';}?>>Shipped</option>
                                    <option value="Delivered" <?php if($val->shipping_status == 'Delivered'){ echo 'selected="selected"';}?>>Delivered</option>
                                  </select>
                                </td>
                                <!--<td class="text-center"><a href="<?php echo base_url() . '/admin/edit-product/' . $val->p_id;?>"><i class="mdi mdi-border-color text-mian fs-5"></i></a></td>
                                 <td class="text-center"><a href="<?php echo base_url() . '/admin/delete-product/' . $val->p_id;?>" onclick="deleteProduct()" class="del" >Delete</a></td>-->
                            </tr>
                          <?php
                              $i++;
                            }
                          ?> 
                        </tbody>
                    </table>
                    </div>
                  </div>
                </div>
              </div>

            </div>

          </div>

<script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function () {
      $('#roletable').DataTable();
  });
</script>
<script type="text/javascript">
$(document).ready(function(){
  $(".del").click(function(){
    if (!confirm("Do you want to delete")){
      return false;
    }
  });
});


$('.shipping_status').change(function(){
  

  var id = $(this).attr('id');

  var shipping_status = $(this).val();

  //alert(shipping_status);

  var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
  var csrfHash = $('.txt_csrfname').val();
  
  if(shipping_status == '')
  {}
  else
  {
    $.ajax({
            url: "<?php echo base_url(); ?>/admin/shipping-status",
            type: 'post',
            data: {shipping_status:shipping_status,o_id:id,[csrfName]:csrfHash},
            cache: false,
            success: function(response){
              //alert(response);
            },
      });
  }
});
</script>
<?php include 'include/footer.php';?>
</body>
</html>