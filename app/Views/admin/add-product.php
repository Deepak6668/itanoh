<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <?php
              $isEdit = isset($product_detail->id) && $product_detail->id != '';
              $productImages = [];
              if ($isEdit && !empty($product_detail->pro_img)) {
                foreach (explode(',', $product_detail->pro_img) as $imgPath) {
                  $imgPath = trim($imgPath);
                  if ($imgPath !== '') {
                    $productImages[] = $imgPath;
                  }
                }
              }
            ?>
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-<?php echo $isEdit ? 'pencil' : 'plus'; ?>"></i>
                </span> <?php echo $isEdit ? 'Edit Product' : 'Add Product'; ?>
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">

                    <?php if ($isEdit) { ?>
                      <form class="pt-3" action="<?php echo base_url(); ?>/admin/edit-product" enctype="multipart/form-data" method="post" id="form-product">
                        <input type="hidden" class="form-control" id="id" name="id" value="<?php echo $product_detail->id?>">
                    <?php } else { ?>
                      <form class="pt-3" action="<?php echo base_url(); ?>/admin/add-product" enctype="multipart/form-data" method="post" id="form-product">
                    <?php } ?>

                    <?= csrf_field() ?>
                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="title">Title</label>
                          <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $isEdit ? esc($product_detail->title) : ''; ?>">
                          <label id="title-error" class="error" for="title" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="pro_img">Product Image</label>
                          <input type="file" class="form-control" id="pro_img" name="pro_img[]" multiple accept="image/*">
                          <label id="pro_img-error" class="error" for="pro_img" style="display: none;">This field is required.</label>
                          <?php if ($isEdit) { ?>
                            <small class="text-muted d-block mt-1">Upload extra images if you want to add more. Existing images stay unless you remove them.</small>
                          <?php } ?>
                        </div>
                      </div>

                      <?php if ($isEdit) { ?>
                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label>Current Images</label>
                          <div id="product-image-gallery" class="product-image-gallery">
                            <?php if (empty($productImages)) { ?>
                              <p class="text-muted mb-0" id="no-product-images">No product images uploaded.</p>
                            <?php } else {
                              foreach ($productImages as $val) {
                                $imageFile = FCPATH . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $val);
                                $imageSrc = base_url() . '/' . ltrim($val, '/');
                            ?>
                            <div class="product-img-card" data-img="<?php echo esc($val); ?>">
                              <?php if (is_file($imageFile)) { ?>
                                <img src="<?php echo esc($imageSrc); ?>" alt="Product image">
                              <?php } else { ?>
                                <div class="product-img-missing">Image missing</div>
                              <?php } ?>
                              <button type="button" class="product-img-remove" onclick="DeleteImage('<?php echo esc($val, 'js'); ?>', this)" title="Remove image">
                                <i class="fa fa-times"></i>
                              </button>
                            </div>
                            <?php
                              }
                            } ?>
                          </div>
                          <small class="text-muted">Click the X on an image to remove it.</small>
                        </div>
                      </div>
                      <?php } ?>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="cat_id">Category</label>
                          <select class="form-control" name="cat_id" id="cat_id">
                            <option value="">Select Category</option>
                            <?php
                              foreach($category_list as $val)
                              {
                                ?>
                                  <option value="<?php echo $val->id;?>" <?php if($isEdit && ($product_detail->cat_id==$val->id)){ echo "selected"; }?>><?php echo esc($val->name);?></option>
                                <?php
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="description">Description</label>
                          <textarea class="form-control" id="description" name="description" placeholder="Description"><?php echo $isEdit ? esc($product_detail->description) : ''; ?></textarea>
                          <label id="description-error" class="error" for="description" style="display: none;">This field is required.</label>
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="price">Price</label>
                          <input type="text" class="form-control" name="price" id="price" placeholder="Price" value="<?php echo $isEdit ? esc($product_detail->price) : ''; ?>">
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="discounted_price">Discounted Price</label>
                          <input type="text" class="form-control" name="discounted_price" id="discounted_price" placeholder="Discounted Price" value="<?php echo $isEdit ? esc($product_detail->discounted_price) : ''; ?>">
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="quantity">Quantity</label>
                          <input type="text" class="form-control" name="quantity" id="quantity" placeholder="Quantity" value="<?php echo $isEdit ? esc($product_detail->quantity) : ''; ?>">
                        </div>
                      </div>

                      <div class="col-xl-8 col-md-10">
                        <div class="form-group">
                          <label for="status">Status</label>
                          <select class="form-control" name="status" id="status">
                              <option value="1" <?php if(!$isEdit || $product_detail->status == 1){echo 'selected';}?>>Active</option>
                              <option value="0" <?php if($isEdit && $product_detail->status == 0){echo 'selected';}?>>Inactive</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-md-12 align-self-end d-flex">
                      <?php if ($isEdit) { ?>
                          <input type="submit" name="edit_product" id="edit_product" value="Update" class="btn btn-lg btn-gradient-primary">
                      <?php } else { ?>
                          <input type="submit" name="submit_product" id="submit_product" value="Save" class="btn btn-lg btn-gradient-primary">
                      <?php } ?>
                      </div>
                    </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>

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
                <?php if (!$isEdit) { ?>
                'pro_img[]':{
                  required:true,
                },
                <?php } ?>
                cat_id:{
                  required:true,
                }
            }
        });
    });

    <?php if ($isEdit) { ?>
    function DeleteImage(img, el) {
        var id = $('#id').val();
        swal({
            title: "Remove this image?",
            text: "This image will be removed from the product.",
            icon: "warning",
            buttons: ["Cancel", "Remove"],
            dangerMode: true,
        }).then(function(willDelete) {
            if (!willDelete) {
                return;
            }
            $.ajax({
                url: "<?php echo base_url(); ?>/admin/delete-product-img",
                type: 'get',
                data: {id:id, img:img},
                cache: false,
                success: function(response){
                  if ($.trim(response) == '1')
                  {
                    $(el).closest('.product-img-card').remove();
                    if ($('#product-image-gallery .product-img-card').length === 0) {
                      $('#product-image-gallery').html('<p class="text-muted mb-0" id="no-product-images">No product images uploaded.</p>');
                    }
                    swal("Image has been deleted!", {
                      icon: "success",
                    });
                  } else {
                    swal("Image could not be deleted.", {
                      icon: "error",
                    });
                  }
                },
                error: function(){
                  swal("Image could not be deleted.", {
                    icon: "error",
                  });
                }
            });
        });
      }
    <?php } ?>
</script>
<?php include 'include/footer.php';?>
</body>
</html>
