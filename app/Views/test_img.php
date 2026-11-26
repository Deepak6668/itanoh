<!DOCTYPE html>
<html>
<head>
	<title>img test</title>
</head>
<body>
	<form method="post" id="form11" action="<?php echo base_url(); ?>/test-img-upload" class="form form1" enctype="multipart/form-data">
        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
        
        <div class="mb-3 d-flex">
            <div class="w-75">
                <label class="fw-500">
                    <i class="far fa-image text-main fs-4 align-middle me-2"></i><span class="align-middle text-muted">Add Photo/Video</span>
                    <input type="file" class="d-none" name="post_img[]" multiple="multiple" id="post_img"/>
                    <input type="hidden" name="image_selected" id="image_selected" value="image_selected">
                </label>
            </div>
        </div>
        <div class="filearray d-inline-block position-relative"> 
        </div>
        <div class="filearray_video position-relative" style="display:none;">
            <img src="<?php echo base_url() . '/assets/images/video-x-generic.svg';?>" alt="preview" id="preview_video">
        </div>
        <div class="mb-3">
           
            <div data-emojiarea data-type="unicode" data-global-picker="false" class="">
                <div class="emoji-button d-flex align-items-center fw-500 text-muted create-post-emoji">
                    <i class="far fa-smile me-1 text-main"></i>  Emoji's
                </div>
                <div id="videoContainer"></div>
                <textarea class="form-control" name="post_content" id="post_content" placeholder="What's on your mind ?" style="height: 100px;"></textarea>
            </div>
        </div>
        <div class="text-center mt-3">
            <input class="btn btn1 w-100 mt-2" type="submit" name="submit_post" id="submit_post" value="Post">
            <span class="btn btn1 w-100 mt-2" style="display: none;" id="progress_div"><img height="10px" src="<?php echo base_url();?>/assets/images/dots.gif" alt=""></span>
        </div>
    </form>
</body>
</html>