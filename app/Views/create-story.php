<?php 
    include 'include/header.php';
    error_reporting(0);
?>
<style>
.btn-loading {
    pointer-events: none;
    opacity: 0.6;
    position: relative;
}
.btn-loading::after {
    content: '';
    position: absolute;
    right: 10px;
    top: 50%;
    width: 1rem;
    height: 1rem;
    border: 2px solid #fff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spinner 0.6s linear infinite;
    transform: translateY(-50%);
}

@keyframes spinner {
    to { transform: translateY(-50%) rotate(360deg); }
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
<div class="d-flex">
    <?php include 'include/sidebar.php';?> 
    <div class="content w-100">
        <div class="container-fluid p-0 overflow-hidden">
            <div class="row">
                <div class="col-lg-12 col-12">
                    <div class="card card1">
                        <div class="card-body py-5" id="storyadd">
                            <h4 class="mb-0 text-center mb-4 mb-sm-5">Create Your Story</h4><!--<span><a href="javascript:void(0);" onclick="privacyModal();"><i class="fa-solid fa-gear"></i></a></span>-->
                            <div class="create-story d-flex justify-content-center">
                                <div class="m-1 st-box">
                                    <form method="get" id="form11" action="<?php echo base_url(); ?>/submit-story" class="m-1 h-100" enctype="multipart/form-data">
                                        <label class="fw-500 text-center story-label">
                                            <i class="align-middle fa-image far text-main"></i>
                                            <span class="align-middle d-block">Create a Photo <br> Story</span>
                                            <!-- <input type="file" class="d-none" name="story_img" id="image" accept="image/*" /> -->
                                            <input type="file" class="d-none" name="story_imgs[]" id="image" accept="image/*" multiple />
                                            <input type="hidden" name="image_selected" id="image_selected" value="image_selected">
                                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                            <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                            <input type="hidden" value="<?php echo $detail['verify_status'] ?>" id="verify_status">
                                            <input type="hidden" name="type" id="type" value="">
                                            <input class="btn btn1 w-100 mt-2 d-none" type="submit" name="submit_post" id="submit_story_button" value="Poste">
                                        </label>
                                    </form>
                                </div>

                                <div class="m-1 st-box">
                                  <form method="post" id="videoStoryFormm" enctype="multipart/form-data" class="m-1 h-100">
                                    <label class="fw-500 text-center story-label" onclick="$('#videoStoryModal').modal('show')">
                                        <i class="align-middle fa-video fas text-main"></i>
                                        <span class="align-middle d-block">Create a Video <br> Story</span>
                                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="txt_csrfname" />
                                        <input type="hidden" name="user_id" value="<?= $detail['user_id']; ?>">
                                    </label>
                                  </form>
                                </div>
                                <div class="m-1 st-box">
                                  <label class="fw-500 text-center story-label" onclick="$('#textStoryModal').modal('show')">
                                    <i class="align-middle fa-font fas text-main"></i>
                                    <span class="align-middle d-block">Create a Text <br> Story</span>
                                  </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="previewStory" style="display:none;">
                        <div class="card card1">
                            <div class="card-body py-4">
                                <h4 class="mb-0 text-center mb-4 mb-sm-5">Story Preview</h4>
                            </div>
                        </div>

                        <div class="align-items-center d-flex justify-content-between">
                            <div class="me-2 mb-2">
                            </div>
                            <div class="mb-2">
                                <button type="button" class="btn btn1" id="create">Post Story</button>
                                <a href="<?php echo base_url(); ?>/create-story" class="btn btn1" style="background: #e01a42;">Discard</a>
                                <button class="btn btn1 w-100 mt-2 d-none" type="button" name="submit_post" id="submit_story" value="">Poste</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('friend-list.php'); ?>       
</div>

<div id="pageMessages" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Message mis à jour !</strong><p id="show_msg">Merci d'avoir soumis le message !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
</div>

<div id="pageMessages1" style="display: none;">
    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong id="show_txt">Quelque chose s'est mal passé</strong><p>Please try again!</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>
</div>

<div id="pageMessages3" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Message mis à jour !</strong><p id="show_msg">Merci d'avoir soumis le message !</p><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
</div>

<div id="pageMessages4" style="display: none;">
    <div class="alert animated flipInX alert-success alert-dismissible">
        <strong><i class="fa fa-thumbs-up"></i>Message supprimé !</strong><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span>
    </div>
</div>

<!-- edit post modal -->

<div id="privacyModal" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
</div>
<div class="modal fade modal1" id="textStoryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Text Story</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="textStoryForm">
          <!-- <div class="mb-3">
            <textarea id="textStoryContent" class="form-control" placeholder="Type your story..." rows="4" required></textarea>
          </div> -->
            <div class="mb-3 position-relative">
              <label class="d-flex justify-content-between align-items-center">
                <span>Story Text</span>
              </label>
              <textarea id="textStoryContent" class="form-control" placeholder="Type your story..." rows="4" required></textarea>
            </div>
          <div class="row mb-3">
            <div class="col">
              <label>Background Color</label>
              <input type="color" id="bgColorPicker" value="#FFC0CB" class="form-control form-control-color">
            </div>
            <div class="col">
              <label>Font Style</label>
              <select id="fontSelector" class="form-control">
                <optgroup label="clean">
                  <option value="'Roboto', sans-serif">Roboto</option>
                  <option value="'Poppins', sans-serif">Poppins</option>
                </optgroup>
                <optgroup label="simple">
                  <option value="Arial">Arial</option>
                  <option value="Verdana">Verdana</option>
                </optgroup>
                <optgroup label="Headline">
                  <option value="'Impact', sans-serif">Impact</option>
                  <option value="'Anton', sans-serif">Anton</option>
                </optgroup>
                <optgroup label="Fancy">
                  <option value="'Dancing Script', cursive">Dancing Script</option>
                  <option value="'Pacifico', cursive">Pacifico</option>
                </optgroup>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label>Preview</label>
            <div id="textPreview" class="d-flex flex-column justify-content-center mx-auto p-4 rounded-3 text-center h2" style="min-height: 450px;width: 300px;">
                Your text story will appear here...
            </div>
          </div>

          <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="txt_csrfname" />
          <input type="hidden" name="user_id" value="<?= $detail['user_id']; ?>">

          <button type="submit" class="btn btn1 w-100">Post Story</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade modal1" id="videoStoryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Video Story</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="videoStoryForm" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="videoInput" class="form-label">Upload Video (Max 30 seconds)</label>
            <input type="file" class="form-control" id="videoInput" accept="video/mp4,video/webm" required>
          </div>
          <div class="mb-3" id="videoPreviewWrapper" style="display:none;">
            <label>Preview</label>
            <video id="videoPreview" class="w-100" controls></video>
            <div class="mt-2 text-danger" id="videoError" style="display:none;"></div>
            <video id="videoTemp" style="display:none;"></video>
            <canvas id="videoCanvas" style="display:none;"></canvas>
          </div>

          <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="txt_csrfname" />
          <input type="hidden" name="user_id" value="<?= $detail['user_id']; ?>">

          <button type="submit" class="btn btn1 w-100 mt-3">Post Video Story</button>
        </form>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript">
/*emoji*/
    const button = document.querySelector('.emoji-button');
    const picker = new EmojiButton({position:"auto"});
    picker.on('emoji', emoji => {
        document.querySelector('#post_content').value += emoji;
    });
    button.addEventListener('click', () => {
        picker.togglePicker(button);
    });
/*emoji*/
</script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<script>
$(document).ready(function() {
    let croppers = [];
    let imageFiles = [];
    let previewContainer = $('<div class="row"></div>');

    $('#image').on('change', function(e) {
        $('#storyadd').hide();
        $('#previewStory').show();
        $('#previewStory .card-body').append(previewContainer);
        previewContainer.html("");
        
        const maxFiles = 5;
    
        imageFiles = Array.from(e.target.files);
        if (imageFiles.length > maxFiles) {
            toastr.warning("You can only upload a maximum of 5 images.");
            $(this).val(''); // Clear selected files
            location.reload();
            return;
        }

        imageFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (event) {
                const imageId = `preview-image-${index}`;
                const previewId = `preview-box-${index}`;
                const imageHtml = `
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <img id="${imageId}" src="${event.target.result}" style="max-width:100%; height:auto;">
                            <div class="preview mt-2" id="${previewId}"></div>
                            <button class="btn btn-sm btn-light rotate-left" data-index="${index}"><i class="fa fa-rotate-left"></i></button>
                            <button class="btn btn-sm btn-light rotate-right" data-index="${index}"><i class="fa fa-rotate-right"></i></button>
                        </div>
                    </div>`;

                previewContainer.append(imageHtml);

                const imageElem = document.getElementById(imageId);
                const cropper = new Cropper(imageElem, {
                    aspectRatio: 1 / 1,
                    viewMode: 2,
                    preview: `#${previewId}`,
                    cropBoxResizable: false,
                });
                croppers[index] = cropper;
            };
            reader.readAsDataURL(file);
        });
    });

    $(document).on('click', '.rotate-left', function() {
        const idx = $(this).data('index');
        if (croppers[idx]) croppers[idx].rotate(-90);
    });

    $(document).on('click', '.rotate-right', function() {
        const idx = $(this).data('index');
        if (croppers[idx]) croppers[idx].rotate(90);
    });

    $('#create').on('click', function(e) {
        e.preventDefault();
        const $btn = $(this);
        $btn.addClass('btn-loading').text('Posting...');
        let formData = new FormData();
        const csrfName = $('.txt_csrfname').attr('name');
        const csrfHash = $('.txt_csrfname').val();
        formData.append(csrfName, csrfHash);
    
        Promise.all(croppers.map((cropper, index) => {
            return new Promise((resolve) => {
                cropper.getCroppedCanvas().toBlob((blob) => {
                    formData.append('images[]', blob, `image_${index}.jpg`);
                    resolve();
                });
            });
        })).then(() => {
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>/submit-story',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if(response=='not') {
                        toastr.error("Something went wrong.");
                    } else {
                        toastr.success("Story created successfully!");
                        window.location.href = '<?php echo base_url(); ?>/home';
                    }
                },
                complete: function() {
                    $btn.removeClass('btn-loading').text('Post Story');
                }
            });
        });
    });

});
/*video story*/
    $(document).ready(function() {
        function dataURLToBlob(dataURL) {
            const parts = dataURL.split(';base64,');
            const contentType = parts[0].split(':')[1];
            const byteCharacters = atob(parts[1]);
            const byteArrays = [];
        
            for (let offset = 0; offset < byteCharacters.length; offset += 512) {
                const slice = byteCharacters.slice(offset, offset + 512);
                const byteNumbers = new Array(slice.length);
                for (let i = 0; i < slice.length; i++) {
                    byteNumbers[i] = slice.charCodeAt(i);
                }
                byteArrays.push(new Uint8Array(byteNumbers));
            }
        
            return new Blob(byteArrays, { type: contentType });
        }
        
        function generateVideoThumbnail(file, callback) {
            const video = document.createElement('video');
            video.preload = 'metadata';
        
            video.onloadeddata = function () {
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const dataURL = canvas.toDataURL('image/jpeg');
                callback(dataURL);
            };
        
            video.src = URL.createObjectURL(file);
        }

        let videoThumbnailBlob = null; // global variable

        $('#videoInput').on('change', function () {
            const file = this.files[0];
            const video = document.getElementById('videoPreview');
            const error = $('#videoError');
            error.hide().text('');
            videoThumbnailBlob = null; // reset
        
            if (file) {
                generateVideoThumbnail(file, function (thumbnailDataUrl) {
                    $('#videoPreviewWrapper').find('img').remove();
                    $('#videoPreviewWrapper').prepend(`<img src="${thumbnailDataUrl}" style="max-width: 100px; margin-bottom: 10px;">`);
                    videoThumbnailBlob = dataURLToBlob(thumbnailDataUrl); // store blob
                });
        
                const url = URL.createObjectURL(file);
                video.src = url;
                $('#videoPreviewWrapper').show();
        
                video.onloadedmetadata = function () {
                    if (video.duration > 30) {
                        toastr.error("Video is longer than 30 seconds. Please upload a shorter clip.");
                        $('#videoInput').val('');
                        $('#videoPreviewWrapper').hide();
                    }
                };
            }
        });

    $('#videoStoryForm').on('submit', function (e) {
        e.preventDefault();
        const $btn = $(this).find('button[type="submit"]');
        $btn.addClass('btn-loading').text('Posting...');
        const file = $('#videoInput')[0].files[0];
        const video = document.getElementById('videoPreview');
    
        if (!file || video.duration > 30) {
            toastr.error("Invalid or too long video.");
            return;
        }
    
        let formData = new FormData();
        const csrfName = $('.txt_csrfname').attr('name');
        const csrfHash = $('.txt_csrfname').val();
        const userId = $('input[name="user_id"]').val();
    
        formData.append(csrfName, csrfHash);
        formData.append('user_id', userId);
        formData.append('video_story', file);
    
        if (videoThumbnailBlob) {
            formData.append('video_thumb', videoThumbnailBlob, 'thumb.jpg');
        }
    
        $.ajax({
            type: 'POST',
            url: '<?= base_url(); ?>/submit-video-story',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                toastr.success("Video story posted!");
                $('#videoStoryModal').modal('hide');
                location.href = '<?= base_url(); ?>/home';
            },
            error: function () {
                toastr.error("Failed to upload video story.");
            },
            complete: function() {
                $btn.removeClass('btn-loading').text('Post Video Story');
            }
        });
    });

        
        function generateVideoThumbnail(file, callback) {
            const video = document.getElementById('videoTemp');
            const canvas = document.getElementById('videoCanvas');
            const context = canvas.getContext('2d');
            const url = URL.createObjectURL(file);
        
            video.preload = 'metadata';
            video.src = url;
            video.muted = true;
            video.playsInline = true;
        
            video.onloadeddata = function () {
                video.currentTime = 0.5; // capture at half a second
            };
        
            video.onseeked = function () {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
                const thumbnailDataUrl = canvas.toDataURL('image/jpeg');
                callback(thumbnailDataUrl);
        
                // Cleanup
                URL.revokeObjectURL(url);
            };
        }

    });
</script>
<script>

    function privacyModal()
    {
        $('.modal').modal('hide');
        $('#privacyModal').modal('show');
    }

      // Live preview
    $('#textStoryContent, #bgColorPicker, #fontSelector').on('input change', function () {
       
        var text = $('#textStoryContent').val();

        // Trim if it exceeds 700 characters
        if (text.length > 100) {
            text = text.substring(0, 100);
            $('#textStoryContent').val(text);
        }
        
        const bg = $('#bgColorPicker').val();
        const font = $('#fontSelector').val();

        $('#textPreview').css({
          'background-color': bg,
          'font-family': font
        }).text(text);
    });

    // Update story preview in real-time
    function updateStoryPreview() {
        const text = $('#textStoryContent').val();
        const bgColor = $('#bgColorPicker').val();
        const font = $('#fontSelector').val();
        $('#textPreview').text(text).css({
            'background-color': bgColor,
            'font-family': font,
            'color': getContrastingColor(bgColor),
        });
    }

    // Auto update when user types or changes font/color
    $('#textStoryContent, #bgColorPicker, #fontSelector').on('input change', updateStoryPreview);

    // Optional: Ensure text is readable
    function getContrastingColor(hex) {
        // Convert hex to RGB
        var r = parseInt(hex.substr(1,2),16);
        var g = parseInt(hex.substr(3,2),16);
        var b = parseInt(hex.substr(5,2),16);
        // Calculate brightness
        var brightness = (r*299 + g*587 + b*114) / 1000;
        return (brightness > 125) ? '#000000' : '#FFFFFF';
    }

    $('#textStoryContent').on('input', function () {
      let text = $(this).val();
      if (text.length > 100) {
        $(this).val(text.substring(0, 100));
        toastr.warning("Maximum 100 characters allowed.");
      }
    });
    // Submit text story
    $('#textStoryForm').on('submit', function (e) {
    e.preventDefault();
    const $btn = $(this).find('button[type="submit"]');
    $btn.addClass('btn-loading').text('Posting...');
    const content = $('#textStoryContent').val();
    const bg = $('#bgColorPicker').val();
    const font = $('#fontSelector').val();
    const csrfName = $('.txt_csrfname').attr('name');
    const csrfHash = $('.txt_csrfname').val();
    const user_id = $('input[name="user_id"]').val();
    const color = getContrastingColor(bg);
    let content1 = $('#textStoryContent').val().trim();
    if (content1.length === 0) {
        toastr.error("Story cannot be empty or just spaces.");
        return;
    }
    if(content !="")
    {
        $.ajax({
          type: 'POST',
          url: '<?= base_url(); ?>/submit-text-story',
          data: {
            content: content,
            background: bg,
            font: font,
            color:color,
            [csrfName]: csrfHash,
            user_id: user_id
          },
          success: function (res) {
            toastr.success("Text story posted!");
            $('#textStoryModal').modal('hide');
            location.href = '<?= base_url(); ?>/home';
          },
          error: function () {
            toastr.error("Failed to post story.");
          },
            complete: function() {
                $btn.removeClass('btn-loading').text('Post Story');
            }
        }); 
    }
    else
    {
        toastr.error("Failed to post story.");
    }
});
</script>
<?php include 'include/footer.php';?>