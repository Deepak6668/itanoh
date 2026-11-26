<?php include 'include/header.php';?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Category List
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                      <div class="col-md-9 mb-3 mb-md-0">
                        <div class="form-group mb-0">
                          
                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                        <?php
                            if(isset($update_category->id) && $update_category->id != '')
                            {
                              ?>
                              <form class="pt-3" action="<?php echo base_url(); ?>/admin/edit-category" method="post" class="form form1" id="form">
                              <?php
                            }
                            else
                            {
                              ?>
                              <form class="pt-3" action="<?php echo base_url(); ?>/admin/add-category" method="post" class="form form1" id="form">
                              <?php
                            }
                        ?>
                        
                        <?= csrf_field() ?>
                        <?php
                          if(isset($update_category->id) && $update_category->id != '')
                          {
                        ?>
                            <div class="col-xl-8 col-md-10">
                              <div class="form-group">
                                <label for="">Name</label>
                                <input type="hidden" class="form-control" id="cat_id" name="cat_id"value="<?php echo $update_category->id;?>">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Name" value="<?php echo $update_category->name;?>">
                                <label id="name-error" class="error" for="name" style="display: none;">This field is required.</label>
                              </div>
                            </div>
                                  <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <div class="col-xl-8 col-md-10">
                                        <div class="form-group">
                                          <label for="">Name</label>
                                          <input type="text" class="form-control" id="name" name="name" placeholder="Name">
                                          <label id="name-error" class="error" for="name" style="display: none;">This field is required.</label>
                                        </div>
                                      </div>
                                      <?php
                                    }
                                  ?>
                          
                        

                            <div class="col-xl-8 col-md-10">
                              <div class="form-group">
                                <?php
                                  if(isset($update_category->status) && $update_category->status != '')
                                  {
                                    ?>
                                    <select class="form-control" name="status" id="status">
                                        <option value="1" <?php if($update_category->status == 1){echo 'selected';}?>>Active</option>
                                        <option value="0" <?php if($update_category->status == 0){echo 'selected';}?>>Inactive</option>
                                    </select>
                                    <?php
                                  }
                                  else
                                  {
                                    ?>
                                      <select class="form-control" name="status" id="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <?php
                                  }
                              ?>
                              </div>
                            </div>
                        

                            <div class="col-md-12 align-self-end d-flex">
                              <?php
                                  if(isset($update_category->id) && $update_category->id != '')
                                  {
                                    ?>
                                    <button class="btn btn-lg btn-gradient-primary">Update</button>
                                    <?php
                                  }
                                  else
                                  {
                                    ?>
                                    <button class="btn btn-lg btn-gradient-primary">Add</button>
                                    
                                    <?php
                                  }
                              ?>
                            </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                      <h4 class="card-title float-left">Category List</h4>
                    </div>
                    <div class="table-responsive">
                      <table id="roletable" class="table table-striped border" style="min-width:600px">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php
                              $i= 1;
                              foreach($product_category as $val)
                              {
                          ?>
                            <tr id="<?php echo $val->id; ?>">
                                <td><?php echo $i;?></td>
                                <td><?php echo $val->name;?></td>
                                <td class="text-center">
                                  <?php if($val->status == 1) { echo 'Active';} else{echo 'Inactive';}?>
                                </td>
                                <td class="text-center"><a href="<?php echo base_url() . '/admin/category/' . $val->id;?>"><i class="mdi mdi-border-color text-mian fs-5"></i> </a></td>
                                <td class="text-center"><a href="javascript:void(0);" onclick="return delete_category('<?php echo $val->id; ?>')" class="btn btn-sm btn-info">Delete</a></td>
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

        </div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>

<script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function () {
      $('#roletable').DataTable();
  });
</script>

<script type="text/javascript">
    $(document).ready(function () {
      //alert('a');
        $('#form').validate({ // initialize the plugin
            rules: {
                name: {
                    required: true,
                },
                /*description: {
                    required: true,
                }*/
            }
        });
        
    });

</script>
<script type="text/javascript">
function delete_category(id) {
  swal({
  title: "Are you sure?",
  text: "you want to delete category?",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
        url: "<?php echo base_url()?>/admin/delete-category",
        type: 'get',
        data: {id:id},
        cache: false,
        success: function(response){
          if(response == '1')
          {
            $('#'+id).addClass('d-none');
            swal("Category has been deleted!", {
              icon: "success",
            });
          }

        },
    });
  } else {
    swal("Category not deleted.");
  }
});
}
</script>
<?php include 'include/footer.php';?>
</body>
</html>