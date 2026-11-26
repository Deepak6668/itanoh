<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <?php include 'include/verify-reminder.php';?>
                <div class="">
                    <div class="row g-3">
                        <?php
                        if(count($product_list)>0)
                        {
                           foreach($product_list as $val)
                            {
                                $ex = explode(',',$val->pro_img);
                        ?>
                        <div class="col-xl-3 col-md-4 col-sm-6 col-12">
                            <div class="marketplace-box">
                                <div class="img1">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <a href="<?php echo base_url() . '/product/' . $val->id ; ?>">
                                        <?php
                                            if($val->pro_img == '')
                                            {
                                                ?>
                                                <img src="<?php echo base_url();?>/assets/images/img1.jpg" class="img-fluid img1 w-100">
                                                <?php
                                            }
                                            else
                                            {
                                                ?>
                                                <img src="<?php echo base_url() . '/' . $ex[0];?>" class="img-fluid img1 w-100">
                                                <?php
                                            }
                                        ?>
                                    </a>
                                </div>
                                <div class="txt">
                                    <a href="<?php echo base_url() . '/product/' . $val->id ; ?>">
                                    <h5 class="fs-6 mb-2"><?php echo ucwords(strtolower($val->title));?></a></h5>
                                    <input type="hidden" class="quantity" name="quantity" id="quantity" value="1">
                                    <?php
                                        if($val->discounted_price != '')
                                        {
                                    ?>
                                    <h5 class="mb-0">$<?php echo $val->discounted_price;?> 
                                        <del class="fs-6 fw-normal small text-muted">$<?php echo $val->price;?></del>
                                        <input type="hidden" class="price_val" name="price" id="price<?php echo $val->id;?>" value="<?php echo $val->discounted_price;?>">

                                    </h5>
                                    <?php
                                        }
                                        else
                                        {
                                            ?>
                                            <h5 class="mb-0">$<?php echo $val->price;?></h5>
                                            <input type="hidden" name="price" id="price<?php echo $val->id;?>" value="<?php echo $val->price;?>">
                                            <?php
                                        }
                                    ?>

                                    <div>
                                        <button class="btn btn1 mt-3 w-100 addtocart" id="addtocart<?php echo $val->id;?>" onclick="createAlert('','Panier mis à jour !','Produit ajouté avec succès au panier !','success',true,true,'pageMessages','pageMessages1');" value="<?php echo $val->id;?>">Add to cart</button>
                                        <a class="btn btn1 mt-3 w-100 addtocart" href="<?php echo base_url() . '/cart' ;?>" id="view_cart<?php echo $val->id;?>" style="display: none;">Voir le panier</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                            }
                        }
                        else
                        {
                            echo "<p>Produit non disponible.</p>";
                        }
                        ?>

                        
                    </div>
                </div>
            </div>
        </div>

        <div class="d-block d-lg-none">
            <div class="message-box">
                <div class="scrollbar">

                    <div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>
        
                        <?php
                            include('friend-list.php');
                        ?>

                    </div>
                </div>

                <div class="search-box2">
                    <input type="text" class="form-control" placeholder="Recherche" fdprocessedid="7o5ggc">
                    <i class="fa-solid fa-search icon d-none d-lg-block"></i>
                </div>
            </div>
        </div>
    </div>
<div id="pageMessages">
</div>
<div id="pageMessages1">
    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong>Quelque chose s'est mal passé</strong><p>Veuillez ajouter à nouveau !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>
</div>
<script type="text/javascript">
$(document).ready(function(){        

  $('#pageMessages').hide();
  $('#pageMessages1').hide();
  $('.addtocart').click(function(){
    var id = $(this).attr('id');
    var val = $(this).val();
    var price = $('#price'+val).val();
    var quantity = $('.quantity').val();
    //alert(price);

    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();

    $.ajax({
          url: "<?php echo base_url(); ?>/cart",
          type: 'post',
          data: {id:val,price:price,quantity:quantity,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            //alert(response);
            if(response == 1)
            {
                $('#pageMessages').show();
                $('#addtocart'+val).hide();
                $('#view_cart'+val).show();
            }
            else
            {
                $('#pageMessages1').show();
            }
            return false;
          },
    });

  });

});
</script>



<?php include 'include/footer.php';?>