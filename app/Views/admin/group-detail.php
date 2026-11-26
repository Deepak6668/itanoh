<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Group Detail
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Group Cover</label>
                          <br />
                            <?php
                                if(isset($group_detail->group_cover) && $group_detail->group_cover != '')
                                {
                                  ?>
                                    <img src="<?php echo base_url() . '/' .$group_detail->group_cover;?>" width="200" height="200">
                                  <?php
                                }
                                else
                                {
                                  ?>
                                    <img src="<?php echo base_url();?>/assets/images/user.jpg" width="200" height="200">
                                    
                                  <?php
                                }
                              ?>
                        </div>
                      </div>
                    
                    <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Cover Pic</label>
                          <br />
                            <?php
                                if(isset($group_detail->cover) && $group_detail->cover 
                                  != '')
                                {
                                  ?>
                                  <img src="<?php echo base_url() . '/' .$group_detail->cover;?>" width="200" height="200">

                                  <?php
                                }
                                else
                                {
                                  ?>
                                    <img src="<?php echo base_url();?>/assets/images/user.jpg" width="200" height="200">

                                  <?php
                                }
                              ?>
                        </div>
                      </div>

                      <?php
                        if(isset($group_detail->group_name))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Name</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Name" value="<?php echo $group_detail->group_name;?>" readonly>
                        </div>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if(isset($group_detail->group_description))
                        {
                      ?>
                      <div class="col-xl-6 col-md-10">
                        <div class="form-group">
                          <label for="">Group Description</label>
                            <p id="read_txt"><?php echo $group_detail->group_description;?></p>

                            <!--<a id="toggleButton" onclick="toggleText();" href="javascript:void(0);">Read More</a>-->
                        </div>
                      </div>
                      <?php
                        }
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

<script type="text/javascript">
/*
var txtlen = $('#read_txt').len();
alert(txtlen);
var status = "less";

function toggleText()
{
    var text="Here is some text that I want added to the HTML file";
    
    if (status == "less") {
        document.getElementById("textArea").innerHTML=text;
        document.getElementById("toggleButton").innerText = "See Less";
        status = "more";
    } else if (status == "more") {
        document.getElementById("textArea").innerHTML = "";
        document.getElementById("toggleButton").innerText = "See More";
        status = "less"
    }
}*/
</script>


<?php include 'include/footer.php';?>
</body>
</html>