<?php include 'include/header.php';?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> Live Streaming
                <!--<h4 class="card-title float-left">
                  <a class="btn btn-icon icon-left btn-primary" href="<?php echo base_url() . '/admin/add-streaming/';?>">Add Restream</a>
                  <a class="btn btn-icon icon-left btn-primary" href="<?php echo base_url() . '/admin/streaming/';?>">Add Agora Streaming</a>
                </h4>-->
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">

                    <div class="table-responsive">
                      <!--<table id="roletable" class="table table-striped border" style="min-width:600px">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Stream Platform</th>
                                <th>Live</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">Comment Count</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php
                              $i= 1;
                              /*foreach($order_detail as $val)
                              {*/
                          ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php //echo $val->title;?></td>
                                <td>
                                 
                                </td>
                                <td>
                               
                                </td>
                                <td></td>
                                <td class="text-center">
                                </td>
                                
                       
                            </tr>
                          <?php
                              $i++;
                            //}
                          ?> 
                        </tbody>
                    </table>-->

                    </div>
                    <div class="clearfix text-center">
                        <a href="<?php echo base_url();?>/admin/go-live" class="btn btn-primary btn-lg" tabindex="2">Go Live</a>
                    </div>
                  </div>
                  
                </div>
              </div>

            </div>

          </div>


<?php include 'include/footer.php';?>
</body>
</html>