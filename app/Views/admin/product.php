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
                    <div class="table-responsive">
                      <table id="roletable" class="table table-striped border" style="min-width:600px">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php
                              $i= 1;
                              if(!empty($product_list))
                              {
                              foreach($product_list as $val)
                              {
                          ?>
                            <tr id="<?php echo $val->id;?>" <?php if($val->status == '0'){ echo 'class="table-danger"';}?>>
                                <td><?php echo $i;?></td>
                                <td><?php echo $val->title;?></td>
                                <td><?php echo $val->price;?></td>
                                <td class="text-center">
                                  
                                  <?php if($val->status == 1) { echo 'Active';} else{echo 'Inactive';}?>
                                </td>
                                <td class="text-center"><a href="<?php echo base_url() . '/admin/edit-product/' . $val->id;?>"><i class="mdi mdi-border-color text-mian fs-5"></i></a></td>
                                 <!--<td class="text-center"><a href="<?php echo base_url() . '/admin/delete-product/' . $val->id;?>" onclick="deleteProduct();" class="del">Delete</a></td>-->
                                 <td class="text-center">
                                  <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <select id="<?php echo $val->id;?>" name="productstatus" class="productstatus form-control">
                                      <option value="1" <?php if($val->status == '1'){echo 'selected="selected"';}?>>Active</option>
                                      <option value="0" <?php if($val->status == '0'){echo 'selected="selected"';}?>>Inactive</option>
                                    </select>
                                  <!--<a href="<?php echo base_url() . '/admin/delete-product/' . $val->id;?>" onclick="return deleteProduct()">Delete</a>--></td>
                            </tr>
                          <?php
                              $i++;
                            }
                          }
                          else
                          {
                            ?>
                              <tr>
                                <td class="text-center" colspan="12">No records!</td>
                              </tr>
                            <?php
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
$('#roletable').find('.table-danger').each(function(){
    $(this).removeClass("odd");
  });
});

function deleteProduct() {
  let text = "Are you sure you want to delete product?";
  if (confirm(text) == true) {
    text = "You pressed OK!";
    return true;
  } else {
    text = "You canceled!";
    return false;
  }
}

$(document).ready(function(){
  $('.productstatus').change(function(){
    var productstatus = $(this).val();
    var productid = $(this).attr('id');
    alert(productstatus);
      swal({
        title: "Are you sure change user status?",
        icon: "warning",
        buttons: [
          'No, cancel it!',
          'Yes, I am sure!'
        ],
        dangerMode: true,
      }).then(function(isConfirm) {
        if (isConfirm) {

          var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
          var csrfHash = $('.txt_csrfname').val();

          $.ajax({
                url: "<?php echo base_url(); ?>/admin/delete-product/",
                type: 'get',
                data: {id:productid,status:productstatus,[csrfName]:csrfHash},
                cache: false,
                success: function(response){
                 //alert(response);
                  if(response == 1)
                  {
                    if(productstatus == 0)
                    {
                      $('#'+productid).addClass("table-danger");
                    }
                    else
                    {
                      $('#'+productid).removeClass("table-danger");
                    }
                    swal({
                      title: 'Status changed!',
                      icon: 'success'
                    })
                  }

                },
          });

        }
      });
    
  });
    
});
 
</script>
<?php include 'include/footer.php';?>
</body>
</html>