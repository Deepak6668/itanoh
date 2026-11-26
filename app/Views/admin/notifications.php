<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span>
                Notifications
                <h4 class="card-title float-left"><a href="<?php echo base_url() . '/admin/add-notification';?>" class="btn btn-lg btn-gradient-primary">Add Notification</a></h4>
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Subject</th>
                                    <th>User Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; foreach($notifications as $row): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= esc($row['subject']) ?></td>
                                    <td><?= esc($row['usertype']) ?></td>
                                    <td>
                                        <?php if ($row['action_type'] === 'send'): ?>
                                          <button onclick="startNotificationSend(<?= $row['id'] ?>,'send')" class="btn btn-success btn-sm">
                                            <i class="mdi mdi-send"></i> Send
                                          </button>
                                        <?php elseif ($row['action_type'] === 'send_remaining'): ?>
                                          <button onclick="startNotificationSend(<?= $row['id'] ?>,'send_remaining')" class="btn btn-warning btn-sm">
                                            <i class="mdi mdi-send-clock"></i> Send to Remaining
                                          </button>
                                        <?php else: ?>
                                          <button onclick="startNotificationSend(<?= $row['id'] ?>,'resend')" class="btn btn-info btn-sm">
                                            <i class="mdi mdi-reload"></i> Resend
                                          </button>
                                        <?php endif; ?>

                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          
          
          <!-- Progress Modal -->
        <div class="modal fade" id="mailProgressModal" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title">Sending Notification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="progress" style="height:25px;">
                  <div id="mailProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                       style="width:0%">0%</div>
                </div>
                <p class="mt-3 text-center" id="mailProgressStatus">Starting...</p>
              </div>
            </div>
          </div>
        </div>

          <!-- content-wrapper ends -->
          <script>
            var base_url = "<?= base_url() ?>/";
            function startNotificationSend(id, action) {
                console.log(id);
                $('#mailProgressModal').modal('show');
                $('#mailProgressBar').css('width','0%').text('0%').removeClass('bg-danger');
                $('#mailProgressStatus').text('Starting...');
            
                $.ajax({
                    url: base_url + "admin/notifications/" + action + "/" + id,
                    method: "POST",
                    dataType: "json",
                    data: {
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    },
                    success: function(res){
                        // console.log(res.notification_id);
                        if(res.success === false){
                            $('#mailProgressBar').addClass('bg-danger').css('width','100%').text('Error');
                            $('#mailProgressStatus').text(res.message);
                            return;
                          }
                        if(res.notification_id){
                            pollProgress(res.notification_id);
                        } else {
                            $('#mailProgressBar').addClass('bg-danger').css('width','100%').text('Error');
                            $('#mailProgressStatus').text('Error starting send');
                        }
                    },
                    error: function(){
                        $('#mailProgressBar').addClass('bg-danger').css('width','100%').text('Error');
                        $('#mailProgressStatus').text('Request failed');
                    }
                });
            }
            
            function pollProgress(id) {
                let interval = setInterval(function(){
                    $.ajax({
                        url: base_url + "admin/notifications/poll/" + id,
                        method: "GET",
                        dataType: "json",
                        success: function(res){
                            if(res && res.percent !== undefined){
                                $('#mailProgressBar')
                                    .css('width', res.percent + '%')
                                    .text(res.percent + '%');
            
                                $('#mailProgressStatus')
                                    .text("Sent " + res.sent + " / " + res.total);
            
                                // ✅ When done
                                if(res.status === 'done' || res.percent >= 100){
                                    clearInterval(interval);
            
                                    $('#mailProgressBar')
                                        .removeClass('bg-danger')
                                        .addClass('bg-success')
                                        .css('width','100%')
                                        .text('Completed');
            
                                    $('#mailProgressStatus').text("All mails sent successfully");
            
                                    // Auto-close modal after 2s
                                    setTimeout(function(){
                                        $('#mailProgressModal').modal('hide');
            
                                        // Refresh page or reload table
                                        location.reload(); 
                                        // 👉 if you use DataTables, replace with: $('#yourTableId').DataTable().ajax.reload();
                                    }, 2000);
                                }
                            }
                        },
                        error: function(){
                            clearInterval(interval);
                            $('#mailProgressBar')
                                .addClass('bg-danger')
                                .css('width','100%')
                                .text('Error');
                            $('#mailProgressStatus').text('Polling failed');
                        }
                    });
                }, 2000);
            }


          </script>
</body>
</html>