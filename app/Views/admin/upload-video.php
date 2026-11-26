<!DOCTYPE html>
<html>
<head>
    <title>Chunked Video</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/plupload/3.1.2/plupload.full.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>Video Upload</h2>
        <div id="uploader-container">
            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <button type="button" id="uploader" class="btn btn-primary">Select Files</button>
            <button type="button" id="start-upload" class="btn btn-success">Start Upload</button>
            <div id="filelist">Your browser doesn't support native upload.</div>
        </div>
        <div class="progress" id="elementId" style="display: none;">
            <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
       var csrfName = $('.txt_csrfname').attr('name'); 
       var csrfHash = $('.txt_csrfname').val();
        
        var uploader = new plupload.Uploader({
            browse_button: 'uploader',
            url: '<?php echo base_url(); ?>/admin/upload_video1',
            chunk_size: '1mb', // Chunk size
            filters: {
                max_file_size: '4000mb', // Maximum file size
                mime_types: [
                    { title: 'Video files', extensions: 'mp4,avi,mov',csrfName: 'csrfHash'  }
                ]
            },
            init: {
                PostInit: function () {
                    document.getElementById('start-upload').onclick = function () {
                        document.getElementById("elementId").style.display="block"
                        uploader.start();
                        return false;
                    };
                },
                FilesAdded: function (up, files) {
                    plupload.each(files, function (file) {
                        document.getElementById('filelist').innerHTML += '<div id="' + file.id + '">' + file.name + ' (' + plupload.formatSize(file.size) + ') <b></b></div>';
                    });
                },
                UploadProgress: function (up, file) {
                    var progressBar = document.getElementById('progress-bar');
                    progressBar.style.width = file.percent + '%';
                    progressBar.setAttribute('aria-valuenow', file.percent);
                    progressBar.innerHTML = file.percent + '%';
                },
                Error: function (up, err) {
                    document.getElementById('filelist').innerHTML += "\nError #" + err.code + ": " + err.message;
                }
            }
        });

        uploader.init();
    </script>
</body>
</html>
