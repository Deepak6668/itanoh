<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Add Product
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    

                    <?php
                        
                        if(isset($product_detail->id) && $product_detail->id != '')
                        {
                          ?>
                          <form class="pt-3" action="<?php echo base_url(); ?>/admin/edit-product" enctype="multipart/form-data" method="post" class="form form1" id="form-product">
                            <input type="hidden" class="form-control" id="id" name="id" value="<?php echo $product_detail->id?>">
                          <?php
                        }
                        else
                        {
                          ?>
                          <form class="pt-3" action="<?php echo base_url(); ?>/admin/add-product" enctype= multipart/form-data method="post" method="post" class="form form1"  id="form-product">
                            <!--  id="form" -->
                          <?php
                        }
                    ?>

                    <?= csrf_field() ?>
                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="title">Title</label>
                          <?php
                          if(isset($product_detail->title) && $product_detail->title != '')
                          {
                          ?>
                          
                          <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $product_detail->title?>">
                          <?php
                          }
                          else
                          {
                            ?>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Name">
                            <?php
                          }
                          ?>
                          <label id="title-error" class="error" for="title" style="display: none;">This field is required.</label>
                        </div>
                      </div>


                      <?php
                          if(isset($product_detail->pro_img) && $product_detail->pro_img != '')
                          {
                            ?>
                            <div class="col-xl-8 col-md-10">
                              <div class="form-group">
                                <label for="pro_img">Product Image</label>
                                <input type="file" class="form-control" id="pro_img" name="pro_img[]" multiple accept="image/*">
                                <label id="pro_img-error" class="error" for="pro_img" style="display: none;">This field is required.</label>
                              </div>
                            </div>
                            <?php
                          if(isset($product_detail->pro_img) && $product_detail->pro_img!="")
                          {
                            echo '<div class="col-xl-8 col-md-10">';
                            $ex = explode(',',$product_detail->pro_img);
                            foreach($ex as $val)
                            {
                            ?>
                          
                            <div class="imgs">
                              <img src="<?php echo base_url() .'/'. $val;?>" class="img-fluid" style="height: 100px; width: 100px;">
                              <a href="javascript:void(0);" onclick="DeleteImage('<?php echo $val; ?>')"><i class="fa fa-times text-danger"></i></a>
                            </div>
                         
                            <?php
                            }
                            echo '</div>';
                          }
                        }
                        else
                        {
                          ?>
                            <div class="col-xl-8 col-md-10">
                              <div class="form-group">
                                <label for="pro_img">Product Image</label>
                                <input type="file" class="form-control" id="pro_img" name="pro_img[]" multiple accept="image/*">
                                <label id="pro_img-error" class="error" for="pro_img" style="display: none;">This field is required.</label>
                              </div>
                            </div>
                          <?php
                        }
                    ?>

                      

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="cat_id">Category</label>
                          <select class="form-control" name="cat_id" id="cat_id">
                            <option value="">Select Category</option>
                            <?php
                              foreach($category_list as $val)
                              {
                                ?>
                                  <option value="<?php echo $val->id;?>" <?php if(isset($product_detail->cat_id) && ($product_detail->cat_id==$val->id)){ echo "selected"; }?>><?php echo $val->name;?></option>
                                <?php
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <?php
                        if(isset($product_detail->id) && $product_detail->id != '')
                        {
                          ?>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="description">Description</label>
                          <textarea class="form-control" id="description" name="description" placeholder="Description" value="<?php echo $product_detail->description;?>"><?php echo $product_detail->description;?></textarea>
                          <label id="description-error" class="error" for="description" style="display: none;">This field is required.</label>
                        </div>
                      </div>


                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="price">Price</label>
                          <input type="text" class="form-control" name="price" id="price" placeholder="Price" value="<?php echo $product_detail->price;?>">
                        </div>
                      </div>


                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="discounted_price">Discounted Price</label>
                          <input type="text" class="form-control" name="discounted_price" id="discounted_price" placeholder="Discounted Price" value="<?php echo $product_detail->discounted_price;?>">
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="quantity">Quantity</label>
                          <input type="text" class="form-control" name="quantity" id="quantity" placeholder="Quantity" value="<?php echo $product_detail->quantity;?>">
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <?php
                            if(isset($product_detail->status) && $product_detail->status != '')
                            {
                              ?>
                              <select class="form-control" name="status" id="status">
                                  <option value="1" <?php if($product_detail->status == 1){echo 'selected';}?>>Active</option>
                                  <option value="0" <?php if($product_detail->status == 0){echo 'selected';}?>>Inactive</option>
                              </select>
                              <?php
                            }
                            else
                            {}
                        ?>
                        </div>
                      </div>

                      <?php
                        }
                        else
                        {
                          ?>
                            <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="description">Description</label>
                          <textarea class="form-control" id="description" name="description" placeholder="Description"></textarea>
                          <label id="description-error" class="error" for="description" style="display: none;">This field is required.</label>
                        </div>
                      </div>


                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="price">Price</label>
                          <input type="text" class="form-control" name="price" id="price" placeholder="Price">
                        </div>
                      </div>


                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="discounted_price">Discounted Price</label>
                          <input type="text" class="form-control" name="discounted_price" id="discounted_price" placeholder="Discounted Price">
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="quantity">Quantity</label>
                          <input type="text" class="form-control" name="quantity" id="quantity" placeholder="Quantity">
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                            <label for="status">Status</label>
                              <select class="form-control" name="status" id="status">
                                  <option value="1">Active</option>
                                  <option value="0">Inactive</option>
                              </select>
                              
                        </div>
                      </div>
                          <?php
                        }
                      ?>


                      <div class="col-md-12 align-self-end d-flex">

                      <?php
                        if(isset($product_detail->id) && $product_detail->id != '')
                        {
                          ?>
                          
                          <input type="submit" name="edit_product" id="edit_product" value="Update" class="btn btn-lg btn-gradient-primary">
                          <?php
                        }
                        else
                        {
                          ?>
                          <input type="submit" name="submit_product" id="submit_product" value="Save" class="btn btn-lg btn-gradient-primary">
                          <?php
                        }
                    ?>

                      </div>
                    </form>
                    <?php
                      
                    ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!-- content-wrapper ends -->
         

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>

<?php if(isset($product_detail->pro_img) && $product_detail->pro_img!=""){ ?>
<script type="text/javascript">
    $(document).ready(function () {
        $('#form-product').validate({
            rules: {
                title: {
                    required: true,
                },
                price: {
                  required: true,
                },
                quantity: {
                  required: true,
                },
                description: {
                    required: true,
                },
                cat_id:{
                  required:true,
                }
            }
        });
      $('#pro_img').change(function(){

      });
    });
    function DeleteImage(img) {
        var id = $('#id').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/admin/delete-product-img",
            type: 'get',
            data: {id:id,img:img},
            cache: false,
            success: function(response){
              //alert(response);
              if(response == '1')
              {
                $('#'+id).addClass('d-none');
                swal("Image has been deleted!", {
                  icon: "success",
                });
              }

            },
        });
      }
</script>
<?php }else{
  ?>
<script type="text/javascript">
    $(document).ready(function () {
        $('#form-product').validate({
            rules: {
                title: {
                    required: true,
                },
                price: {
                  required: true,
                },
                quantity: {
                  required: true,
                },
                description: {
                    required: true,
                },
                'pro_img[]':{
                  required:true,
                },
                cat_id:{
                  required:true,
                }
            }
        });
      /*$("#pro_img").rules("add", {
        accept: "jpg|jpeg|png|ico|bmp"
      });*/
        
    });
</script>
  <?php } ?>
<?php include 'include/footer.php';?>
</body>
</html>