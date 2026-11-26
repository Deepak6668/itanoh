<?php include 'include/header.php';?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span>
                Add Notification
                <h4 class="card-title float-left"><a href="<?php echo base_url() . '/admin/notifications';?>" class="btn btn-lg btn-gradient-primary">Notifications</a></h4>
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row gx-3">
                        <form class="pt-3" action="<?php echo base_url(); ?>/admin/save-notification" enctype="multipart/form-data" method="post" class="form form1" id="form">
                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
    
                            <?= csrf_field() ?>
                            
                            <div class="col-xl-8 col-md-10">
                                <div class="form-group">
                                  <label for="">Send To</label>
                                    <select name="users" class="form-control" id="users">
                                        <option value="all active user">All Active User</option>
                                        <option value="new user">New User</option>
                                    </select>
                                    
                                  <label id="users-error" class="error" for="users" style="display: none;">This field is required.</label>
                                </div>
                            </div>
    
                            <div class="col-xl-8 col-md-10">
                                <div class="form-group">
                                  <label for="">Subject</label>
                                  
                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject">
                                    
                                  <label id="subject-error" class="error" for="subject" style="display: none;">This field is required.</label>
                                </div>
                            </div>

                            <div class="col-xl-8 col-md-10">
                              <div class="form-group">
                              <label for="">Description</label>
                              <textarea class="form-control summernote" id="description" name="description"></textarea>
                              <label id="description-error" class="error" for="description" style="display: none;">This field is required.</label>
                            </div>
                            <div class="form-group">
                              <label for="">Attachment</label>
                              <input type="file" class="form-control" id="attachment" name="attachment" >

                            </div>
                          </div>
                      
                        <div class="col-xl-8 col-md-10">
                          <div class="progress mt-3" style="height:25px; display:none;" id="progressBox">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                 role="progressbar" style="width: 0%;" id="progressBar">0%</div>
                          </div>
                        </div>


                      <div class="col-md-12 align-self-end d-flex">
                      
                        <button type="submit" name="action" value="draft" class="btn btn-lg btn-gradient-primary">
                            Save as Draft
                        </button>
                        
                        <button type="submit" name="action" value="send" class="btn btn-lg btn-gradient-primary" style="margin-left:15px">
                            Save & Send
                        </button>
                      </div>
                    
                    </form>
                   
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!-- content-wrapper ends -->
         
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>

<!-- <script type="text/javascript" src="http://code.jquery.com/jquery.min.js"></script> -->
<!--<script type="text/javascript" src="jquery-te-Core.js"></script>-->
<!-- <link type="text/css" rel="stylesheet" href="jquery-te-Style.css" charset="utf-8" /> -->

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>


<script type="text/javascript">
    $(document).ready(function () {
       $('#form').validate({
            ignore: [],
            rules: {
                subject: {
                    required: true
                },
                users: {
                    required: true
                },
                description: {
                    required: function(textarea) {
                        // validate actual summernote content
                        return $('#description').summernote('isEmpty');
                    }
                }
            },
            messages: {
                subject: "Subject is required",
                users: "Please select user type",
                description: "Description is required"
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") === "description") {
                    error.insertAfter(".note-editor"); // show error below summernote
                } else {
                    error.insertAfter(element);
                }
            }
        });

        $('.summernote').summernote({
            height: 250,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['picture', 'link']],
                ['view', ['fullscreen', 'codeview']]
            ],
            callbacks: {
                onImageUpload: function(files) {
                    let data = new FormData();
                    data.append("file", files[0]);
                    data.append("<?= csrf_token() ?>", "<?= csrf_hash() ?>");
                    $.ajax({
                        url: "<?= base_url('admin/upload-editor-image') ?>", // create this route in CI4
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: data,
                        type: "POST",
                        success: function(url) {
                            $('.summernote').summernote('insertImage', url);
                        }
                    });
                }
            }
        });
        
        $("#form").on("submit", function(e) {
            e.preventDefault();
            if (!$("#form").valid()) {
                return false;
            }
            let form = this;
            let formData = new FormData(form);
        
            // detect which button clicked
            let action = $(document.activeElement).val(); 
            formData.append("action", action);
        
            $("#progressBox").show();
            $("#progressBar").css("width","0%").text("0%");
        
            $.ajax({
                xhr: function() {
                    let xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            let percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            $("#progressBar").css("width", percentComplete + "%").text(percentComplete + "%");
                        }
                    }, false);
                    return xhr;
                },
                url: "<?= base_url('admin/save-notification') ?>",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    // alert(res.notification_id);
                    if (res.notification_id && action === "send") {
                         window.location.href = "<?= base_url('admin/notifications') ?>";
                        // keep polling until mail sending is complete
                        /*pollProgress(res.notification_id, function() {
                            window.location.href = "<?= base_url('admin/notifications') ?>";
                        });*/
                    } else {
                        // if draft, or save-only
                        window.location.href = "<?= base_url('admin/notifications') ?>";
                    }
                }
            });
        });


        function pollProgress(notificationId, callback) {
            let interval = setInterval(function() {
                $.getJSON("<?= base_url('admin/notification-progress/') ?>" + notificationId, function(data) {
                    if (data && typeof data.percent !== "undefined") {
                        $("#progressBar").css("width", data.percent + "%").text(data.percent + "%");
                    }
        
                    if (data.percent >= 100) {
                        clearInterval(interval);
                        if (typeof callback === "function") callback();
                    }
                });
            }, 2000);
        }
    });
</script>
<?php //include 'include/footer.php';?>
</body>
</html>