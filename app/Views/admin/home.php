<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Dashboard
              </h3>
              <!-- <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav> -->
            </div>
            <div class="row gx-4">
              <div class="col-xl-3 col-sm-6 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                  <a href="<?php echo base_url(); ?>/admin/user-list">
                  <div class="card-body">
                    <img src="<?php echo base_url();?>/admin-assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Total Users <i class="mdi mdi-account-multiple mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5"><?php echo $total_user; ?></h2>
                  </div>
                  </a>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 stretch-card grid-margin">
                <div class="card bg-gradient-info card-img-holder text-white">
                  <a href="<?php echo base_url(); ?>/admin/product">
                    <div class="card-body">
                      <img src="<?php echo base_url();?>/admin-assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                      <h4 class="font-weight-normal mb-3">Total Product <i class="mdi mdi-chart-bar mdi-24px float-end"></i>
                      </h4>
                      <h2 class="mb-5"><?php if(isset($total_product)){ echo $total_product; }else{ echo '0'; }?></h2>
                    </div>
                  </a>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 stretch-card grid-margin">
                <div class="card bg-gradient-success card-img-holder text-white">
                  <a href="<?php echo base_url(); ?>/admin/customer-order">
                    <div class="card-body">
                      <img src="<?php echo base_url();?>/admin-assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                      <h4 class="font-weight-normal mb-3">Total Order Placed<i class="mdi mdi-chart-areaspline mdi-24px float-end"></i>
                      </h4>
                      <h2 class="mb-5"><?php if(isset($total_order)){ echo $total_order; }else{ echo 0; }?></h2>
                    </div>
                  </a>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 stretch-card grid-margin">
                <div class="card bg-gradient-dark card-img-holder text-white">
                  <a href="<?php echo base_url(); ?>/admin/video">
                    <div class="card-body">
                      <img src="<?php echo base_url();?>/admin-assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                      <h4 class="font-weight-normal mb-3">Total Video <i class="mdi mdi-video mdi-24px float-end"></i>
                      </h4>
                      <h2 class="mb-5"><?php if(isset($total_video)){ echo $total_video; }else{ echo 0; }?></h2>
                    </div>
                  </a>
                </div>
              </div>
            </div>

            <!--<div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-4 align-items-center">
                      <div class="col-md-6 mb-4 mb-md-0">
                          <h1 class="mb-4 display-3">Welcome back, your dashboard is ready!</h1>
                          <p class="mb-0">Great job, your affiliate dashboard is ready to go! You can view sales, generate links, prepare coupons, and download affiliate reports using this dashboard.</p>
                      </div>
                      <div class="col-md-6">
                        <img src="assets/images/trading.jpg" alt="" class="img-fluid">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>-->
            
            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="align-items-center d-flex conference-button">
                      <div class="w-100 me-3">
                          <h4 class="card-title mb-0">Conference Button</h4>
                      </div>
                      <div>
                            <div class="form-check form-switch">
                              <input class="form-check-input" type="checkbox" id="formSwitchCheckDefault" name="conference_button" <?php if(isset($conference_button) && ($conference_button->show_hide==1)){ echo "checked"; }?>>
                            </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="row gx-4">
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div id="visitorsChart" style="height: 275px; width: 100%;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div id="countryVisitChartContainer" style="height: 275px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row gx-4">
              <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                      <h4 class="card-title float-left">Reports</h4>
                    </div>
                    <div>
                        <ul>
                    <?php
                    $i= 1;
                    if(!empty($report))
                    {
                        foreach($report as $repo)
                        {
                            if($repo->report_status !='ignore')
                            {
                    ?>
                        <li>
                            <a href="<?php echo base_url(); ?>/admin/reported_post/<?php echo $repo->report_id; ?>">
                            <?php echo $repo->report_by_detail['name']; ?> report on <?php echo $repo->post_by_detail['name']; ?>'s post.
                            </a>
                        </li>
                    <?php
                            $i++;
                            }
                        }
                    }
                    ?>
                    </ul>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                      <h4 class="card-title float-left">Today's Registration</h4>
                    </div>
                    <div class="table-responsive">
                      <table id="roletable" class="table table-striped border">
                        <thead>
                            <tr>
                                <th>Profile Picture</th>
                                <th>User Name</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $i= 1;
                            if(!empty($today_registration))
                            {
                              foreach($today_registration as $regi)
                              {
                          ?>
                            <tr>
                                <td>
                                  <?php
                                    if($regi->profile_pic == '')
                                    {
                                      ?>
                                        <img src="<?php echo base_url();?>/assets/images/user.jpg" width="80">
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <img src="<?php echo base_url() . '/' .$regi->profile_pic;?>" width="80">
                                      <?php
                                    }
                                  ?>
                                </td>
                                <td>
                                  <?php echo $regi->name; ?>
                                </td>
                            </tr>
                          <?php
                              $i++;
                            }
                          }
                          else
                          {
                            ?>
                              <tr>
                                <td class="text-center" colspan="2">No records!</td>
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

              <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">User Transactions</h4>
                    <canvas id="doughnutChart" style="height:250px"></canvas>
                  </div>
                </div>
              </div>

              <div class="col-md-8 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                      <h4 class="card-title float-left">Transaction Summary</h4>
                    </div>
                    <canvas id="barChart" style="height:230px"></canvas>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <script type="text/javascript">
            $("body").on("click", ".showCommBox", function(event){
              var showCommBoxId = $(this).attr('id');
              var id = parseInt(showCommBoxId.replace("showCommBox", ""), 10);
              var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
              var csrfHash = $('.txt_csrfname').val();
              $.ajax({
                  url: "<?php echo base_url(); ?>/comment_from_ajax",
                  type: 'get',
                  data: {id:id,[csrfName]:csrfHash},
                  cache: false,
                  success: function(result){
                      $('#show_comm_box'+id).html(result);
                      $('#commentModal'+id).addClass('show');
                      jQuery('#commentModal'+id).modal('show');
                          
                  },
              });
          });
            $('input[name="conference_button"]').change(function () {
                var show = "";
                if (this.checked) {
                    show = 1;
                }
                else
                {
                    show = 0;
                }  
                var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
                var csrfHash = $('.txt_csrfname').val();
                $.ajax({
                    url: "<?php echo base_url(); ?>/admin/conference-button-hide-show",
                    type: 'get',
                    data: {show:show,[csrfName]:csrfHash},
                    cache: false,
                    success: function(result){
                    },
                });
            });
          </script>
<script src="https://code.highcharts.com/stock/highstock.js"></script>
<script src="https://code.highcharts.com/stock/modules/exporting.js"></script>
<script src="https://code.highcharts.com/stock/modules/accessibility.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    fetch('/admin/visitor-stats')
      .then(response => response.json())
      .then(data => {
        Highcharts.chart('visitorsChart', {
          chart: { type: 'column' },
          title: { text: 'Site Visitors' },
          xAxis: {
            categories: ['Today', 'This Week', 'This Month', 'Last 3 Months'],
            title: { text: null },
          },
          yAxis: {
            min: 0,
            title: { text: 'Number of Visitors', align: 'high' },
            labels: { overflow: 'justify' },
          },
          tooltip: { valueSuffix: ' visitors' },
          plotOptions: {
            column: {
              dataLabels: { enabled: true },
            },
          },
          series: [{
            name: 'Visitors',
            data: [data.today, data.thisWeek, data.thisMonth, data.lastThreeMonths],
            colorByPoint: true,
            colors: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'],
          }],
          credits: { enabled: false },
          exporting: { enabled: false },
        });
      })
      .catch(error => console.error('Error fetching data:', error));
    fetch('/admin/get-user-visit-data')
      .then(response => response.json())
      .then(data => {
        // Extract country names and visitor counts
        const chartData = data.countryWiseCounts.map(item => [item.country, parseInt(item.count)]);

        // Determine the number of records and set minimum view to 5
        const recordsToShow = Math.min(5, chartData.length);

        Highcharts.chart('countryVisitChartContainer', {
          chart: { type: 'bar', marginLeft: 100 },
          title: { text: 'Users visits by Country (last 3 months)' },
          xAxis: {
            type: 'category',
            title: { text: null },
            min: 0,
            max: recordsToShow - 1,
            scrollbar: { enabled: chartData.length > 5 }, // Enable scrollbar if more than 5 records
            tickLength: 0,
          },
          yAxis: {
            min: 0,
            title: { text: 'Visits', align: 'high' },
            labels: { overflow: 'justify' },
          },
          plotOptions: { bar: { dataLabels: { enabled: true } } },
          legend: { enabled: false },
          credits: { enabled: false },
          exporting: { enabled: false },
          series: [
            {
              name: 'User Visits',
              data: chartData, // Data in [label, count] format
              color: 'rgba(54, 162, 235, 0.5)',
            },
          ],
        });
      })
      .catch(error => console.error('Error fetching data:', error));
  });
</script>

<?php include 'include/footer.php';?>