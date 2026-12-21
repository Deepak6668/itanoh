          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="container-fluid d-flex justify-content-between">
              <span class="text-muted d-block text-center text-sm-start d-sm-inline-block">Copyright © 2024 Itanoh. Design & Developed by <a href="https://www.primowebsoft.com/">Primo websoft</a></span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
  

   <!--cmnt <script src="<?php //echo base_url();?>/admin-assets/vendors/js/vendor.bundle.base.js"></script>-->

    
    <!-- container-scroller -->
    <!-- plugins:js -->
    
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!--<script src="<?php echo base_url();?>/admin/assets/vendors/chart.js/Chart.min.js"></script>
    <script src="<?php echo base_url();?>/admin/assets/js/jquery.cookie.js" type="text/javascript"></script>-->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="<?php echo base_url();?>/admin-assets/js/off-canvas.js"></script>
    <script src="<?php echo base_url();?>/admin-assets/js/hoverable-collapse.js"></script>
    <!-- <script src="<?php //echo base_url();?>/admin-assets/js/misc.js"></script> -->
    <!-- endinject -->
    
    <!-- Custom js for this page -->
    <!--<script src="<?php echo base_url();?>/admin/assets/js/dashboard.js"></script>-->
    <!--<script src="<?php echo base_url();?>/admin/assets/js/todolist.js"></script>-->
    <!-- End custom js for this page -->
    <!-- Custom js for this page -->
    <!--<script src="<?php echo base_url();?>/admin/assets/js/chart.js"></script>-->
    <!-- End custom js for this page -->

    <?php if (session()->getFlashdata('success_message') !== NULL) : ?>
        <script type="text/javascript">
          swal("<?php echo session()->getFlashdata('success_message'); ?>", {
            icon: "success",
          });
        </script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error_message') !== NULL) : ?>
        <script type="text/javascript">
          swal("<?php echo session()->getFlashdata('error_message'); ?>", {
            icon: "error",
          });
        </script>
    <?php endif; ?>