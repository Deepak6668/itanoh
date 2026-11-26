<?php
	$id = $data->post_id;
	$post_type = $data->post_type;
	if($post_type=='event')
	{
		if(isset($eventdata) && !empty($eventdata))
		{
			if($eventdata->title!="")
			{
				$content = $eventdata->title;
			}
			$img = '<div class="post-img"><img src="'.base_url() . '/' . $eventdata->banner_img .'" alt="" class="img-fluid w-100"></div>';
		}
	}
	elseif($post_type=='video')
	{
		if(isset($videodata) && !empty($videodata))
		{
			if($videodata->title!="")
			{
				$content = $videodata->title."<br>".$videodata->description;
			}
			// $img = '<div class="post-img"><img src="'.base_url() . '/' . $videodata->img .'" alt="" class="img-fluid w-100"></div>';
			$img = '<div class="post-img">
	                    <video width="580" height="240" controls poster="'.base_url() . '/' . $videodata->img.'">
	                        <source src="'.$videodata->video_file.'" type="video/mp4">
	                    </video>
	                  </div>';
		}
	}
	else
	{
		if($data->post_content!="")
		{
			$content = $data->post_content;
		}
		if(isset($data->post_img)&&$data->post_img!=''&&$data->post_img!=null)
	    {
	       // $path = trim($data->post_img,',');
	        $path = explode(',',$data->post_img);
	        $coun = count($path);
	        $extension = strrchr($path[0], '.');
	        $v = base_url().'/'.$data->post_img;
	        if($coun == 1 && $extension == '.mp4')
            {
                $img = '<div class="post-img">
	                    <video width="580" height="240" controls>
	                        <source src="'.$v.'" type="video/mp4">
	                    </video>
	                  </div>';
            }
            elseif($coun > 1 && $extension != '.mp4')
            {
                $img = '<div class="swiper swiper-post"><div class="swiper-wrapper">';
                for($i=0;$i<$coun;$i++)
                {
                    $extension = strrchr($path[$i], '.');
                    if($extension == '.png' || $extension == '.jpg' || $extension == '.gif' || $extension == '.jpeg')
                    {
                        $img .= '<div class="swiper-slide">
                            <img src="'.base_url().'/'.$path[$i].'" alt="" class="img-fluid w-100">
                        </div>';
                    }
                }
                $img .= '</div><div class="swiper-pagination"></div></div>';
            }
	        else
	        {
	            for($i=0;$i<$coun;$i++)
                {
                    $extension = strrchr($path[$i], '.');
                    if($extension == '.mp4')
                    {
                        if($coun == 1)
                        {
	                            $img = '<video width="596" height="240" controls><source src="'.base_url().'/'.$path[$i].'" type="video/mp4"></video>';
	                    }
                        elseif($coun >= 2 && $extension == '.mp4')
                        {
                            $wid = 580;
                            $width = intdiv($wid,$coun);
	                                       
	                        $img = '<video width="'.$width.'" height="240" controls><source src="'.base_url().'/'.$path[$i].'" type="video/mp4"></video>';
	                   }
                    }
                }
	        }
	        /*else
	        {
	          $img = '<div class="post-img"><img src="'.base_url() . '/' . $path .'" alt="" class="img-fluid w-100"></div>';
	        }*/
	        
	    }
	}
	$user_pic = base_url().'/assets/images/img1.jpg';
	$user_url = '#';
	if(isset($detail) && !empty($detail))
	{
	    $user_pic = base_url().'/'.$detail['profile_pic'];
	    $user_url = base_url().'/'.$detail['username'];
	}
    
    if(isset($data->name)&&$data->name!=''&&$data->name!=null)
    {
       $na = $data->name;
    }
    if(isset($data->profile_pic) && $data->profile_pic != '' && $data->profile_pic != null)
    {
      $pic1 = $data->profile_pic;
    }
    if(isset($data->username)&&$data->username!=''&&$data->username!=null)
    {
       $uname = $data->username;
    }
    $editdelete = "";             
    if($editor=='yes'){ 
    	$editdelete = '<div class="me-3">
	                        <div class="dropdown dropdown1">
	                            <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
	                                <i class="fas fa-ellipsis-v"></i>
	                            </button>
	                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
	                                <li>
	                                    <button class="dropdown-item editPost" value="'.$id.'">Edit Post</button>
	                                </li>
	                                <li><button class="dropdown-item delete_post" value="'.$id.'">Delete Post</button></li>
	                            </ul>
	                        </div>
	                    </div>';
    }
    $img = '';
?>
<?php if(isset($img) && $img!=""){ ?>
<div class="modal fade modal1 commentModal" id="commentModal<?php echo $id;?>" tabindex="-1" data-bs-focus="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
  	<div class="modal-dialog posts-box modal-dialog-centered" style="display: block; max-width: 1199px;">
    	<div class="modal-content h-100">
      		<div class="modal-header">
      			<h5 class="modal-title text-center w-100" id="exampleModalLabel"><?php echo $na;?>'s Post</h5><?php echo $editdelete; ?>
            		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          	<div class="modal-body scrollbar py-0 px-0 h-100">
            	<div class="row gx-0 h-100">
              		<div class="col-lg-6 col-12 bg-black px-lg-3 pb-lg-3">
                		<div class="post-header">
                  			<div class="d-flex profile">
                    			<div class="me-3">
                      				<div class="img1">
				                        <a href="<?php echo base_url(); ?>/profile">
				                          <img src="<?php echo base_url(); ?>/<?php echo $pic1; ?>" alt="" class="img-fluid 22">
                                    	</a>
                                  	</div>
                                </div>
                                <div class="w-100">
                                  	<h5 class="mb-1 fs-6 text-white">
                                  		<a href="<?php echo base_url();?>/profile"><?php echo $na; ?></a>
                                  	</h5>
                                    <a href="<?php echo base_url(); ?>/profile">
                                        <p class="text-white-50 fs-12 mb-0">
                                                                                                   
                                        </p>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php if(isset($img)){ echo $img; } ?>
                    </div>
                  	<div class="col-lg-6 col-12">
                  		<?php
                  		if(isset($content) && $content!="")
                  		{
                  			?>
                  		<div class="post-body">
                  			<?php echo $content; ?>
                  		</div>
                  		<hr>
                  			<?php
                  		}
                  		?>
                    	<div class="post-body">
                      		<div class="d-flex">
                        		<div class="me-2 w-50">
                          			<p class="mb-0 text-muted">
                          				<button class="bg-transparent link showCommBox like_ajax" value="<?php echo $id; ?>" id="like_id<?php echo $id; ?>" href="javascript:void(0);" onclick="like_from_ajax('<?php echo $id; ?>');" fdprocessedid="szx6fh"><i class="fas fa-thumbs-up me-1"></i> Like</button>(<span class="ms-1 text-black" id="text_like<?php echo $id; ?>"><?php if($result2->like_sum==""){ echo 0; }else
                          				{ echo $result2->like_sum;}?></span> )
                          			</p>
                                </div>
                                <div class="me-2 text-center w-50">
                                  <p class="mb-0 text-muted">
                                  	<button class="bg-transparent link showCommBox" fdprocessedid="y9b23b"><i class="fa-regular fa-message me-1"></i> Comment
                                  	</button>(<span class="text-black" id="text_commen<?php echo $id; ?>"><?php echo $resultCount->post_comment_count;?></span>)
                                  </p>
                                </div>
                                <div class="w-50 text-end">
                                  <p class="mb-0 text-muted">
                                  	<a href="#" class="link"><i class="fas fa-share me-1"></i> Share</a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="scrollbar cmt-scroll comment-scroll" style="height: calc(100vh - 270px);">
                            <!---->
                            <div class="post-body comment-scroller" id="cmt-scroll<?php echo $id; ?>">
                          	<?php 
                          	foreach($result1 as $val)
        					{
				                if(isset($val->name) && $val->name != '' && $val->name != null)
				                {
				                   $na = $val->name;
				                }
				                if(isset($val->profile_pic) && $val->profile_pic != '' && $val->profile_pic != null)
				                {
				                   $pic = $val->profile_pic;
				                }
				                if(isset($val->username) && $val->username != '' && $val->username != null)
				                {
				                   $uname = $val->username;
				                }
				            ?>
                				<div class="d-flex mb-2 post-comment_bx">
		                            <div class="img1 me-2">
                                     	<a href="<?php echo $user_url; ?>">
                                     		<img src="<?php echo $user_pic; ?>" alt="" class="img-fluid 11">
                                     	</a>
                                  	</div>
		                            <div class="w-100">
		                              <div class="comment-text">
		                                <a href="<?php echo base_url(); ?>/profile">
		                                    <h5 class="mb-1 fs-6 fw-500">
		                                    	<?php echo $na; ?>
		                                    </h5>
		                                </a>
		                                <p class="text-muted fs-11 mb-1">
		                                	<?php echo $val->comment_date?>
		                                </p>
		                                <p class="mb-0">
		                                	<?php echo $val->post_comment?>
		                                </p>
		                              </div>
		                            </div>
		                        </div>
            				<?php } ?>
           						<div id="show_comm1<?php echo $id; ?>"></div>
                        	</div>
                    	</div>
                        <div class="post-body m-0 w-100">
                            <div class="d-flex">
                              	<div class="img1 me-2">
                                 	<a href="<?php echo $user_url; ?>">
                                 		<img src="<?php echo $user_pic; ?>" alt="" class="img-fluid 11">
                                 	</a>
                              	</div>
                                <div class="w-100 form form1">
                                    <div data-emojiarea="" data-type="unicode" data-global-picker="false" class="position-relative">
                                        <input class="form-control post_commen" name="post_commen"  id="post_commen<?php echo $id; ?>" href="javascript:void(0);" onchange="post_comment_aj('<?php echo $id; ?>');" placeholder="Write a comment..." style="padding-right: 40px;">
                                        <span class="send-icon" style="top: 10px;"><a onclick="post_comment_aj('<?php echo $id; ?>')"><i class="fa fa-paper-plane" aria-hidden="true"></i></a></span>
                                    </div>
                                    <p class="text-muted fs-12 mb-0 mt-1 ms-3">Press Enter to post.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php }else{ ?>
<div class="modal fade modal1 commentModal" id="commentModal<?php echo $id;?>" tabindex="-1" data-bs-focus="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
  	<div class="modal-dialog posts-box modal-dialog-centered" style="display: block; max-width: 600px;">
    	<div class="modal-content h-100">
      		<div class="modal-header">
      			<h5 class="modal-title text-center w-100" id="exampleModalLabel"><?php echo $na;?>'s Post</h5><?php echo $editdelete; ?>
            		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          	<div class="modal-body scrollbar py-0 px-0 h-100">
            	<div class="row gx-0 h-100">
                  	<div class="col-lg-12 col-12">
                  		<?php
                  		if(isset($content) && $content!="")
                  		{
                  			?>
                  		<div class="post-body">
                  			<?php echo $content; ?>
                  		</div>
                  		<hr>
                  			<?php
                  		}
                  		?>
                    	<div class="post-body">
                      		<div class="d-flex">
                        		<div class="me-2 w-50">
                          			<p class="mb-0 text-muted">
                          				<button class="bg-transparent link showCommBox like_ajax" value="<?php echo $id; ?>" id="like_id<?php echo $id; ?>" href="javascript:void(0);" onclick="like_from_ajax('<?php echo $id; ?>');" fdprocessedid="szx6fh"><i class="fas fa-thumbs-up me-1"></i> Like</button>(<span class="ms-1 text-black" id="text_like<?php echo $id; ?>"><?php if($result2->like_sum==""){ echo 0; }else
                          				{ echo $result2->like_sum;}?></span> )
                          			</p>
                                </div>
                                <div class="me-2 text-center w-50">
                                  <p class="mb-0 text-muted">
                                  	<button class="bg-transparent link showCommBox" fdprocessedid="y9b23b"><i class="fa-regular fa-message me-1"></i> Comment
                                  	</button>(<span class="text-black" id="text_commen<?php echo $id; ?>"><?php echo $resultCount->post_comment_count;?></span>)
                                  </p>
                                </div>
                                <div class="w-50 text-end">
                                  <p class="mb-0 text-muted">
                                  	<a href="#" class="link"><i class="fas fa-share me-1"></i> Share</a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="scrollbar cmt-scroll comment-scroll" id="cmt-scroll<?php echo $id; ?>" style="height: auto; max-height: 240px;">
                            <div class="post-body comment-scroller">
                            <div id="show_comm1<?php echo $id; ?>"></div>
                          	<?php 
                          	foreach($result1 as $val)
        					{
				                if(isset($val->name) && $val->name != '' && $val->name != null)
				                {
				                   $na = $val->name;
				                }
				                if(isset($val->profile_pic) && $val->profile_pic != '' && $val->profile_pic != null)
				                {
				                   $pic = $val->profile_pic;
				                }
				                if(isset($val->username) && $val->username != '' && $val->username != null)
				                {
				                   $uname = $val->username;
				                }
				            ?>
                				<div class="d-flex mb-2 post-comment_bx">
		                            <div class="img1 me-2">
                                     	<a href="<?php echo $user_url; ?>">
                                     		<img src="<?php echo $user_pic; ?>" alt="" class="img-fluid 11">
                                     	</a>
                                  	</div>
		                            <div class="w-100">
		                              <div class="comment-text">
		                                <a href="<?php echo base_url(); ?>/profile">
		                                    <h5 class="mb-1 fs-6 fw-500">
		                                    	<?php echo $na; ?>
		                                    </h5>
		                                </a>
		                                <p class="text-muted fs-11 mb-1">
		                                	<?php echo $val->comment_date?>
		                                </p>
		                                <p class="mb-0">
		                                	<?php echo $val->post_comment?>
		                                </p>
		                              </div>
		                            </div>
		                        </div>
            				<?php } ?>
                        	</div>
                    	</div>
                        <div class="post-body m-0 w-100 itanoh-cmt-form">
                            <div class="d-flex">
                              	<div class="img1 me-2">
                                 	<a href="<?php echo $user_url; ?>">
                                 		<img src="<?php echo $user_pic; ?>" alt="" class="img-fluid 11">
                                 	</a>
                              	</div>
                                <div class="w-100 form form1">
                                    <div data-emojiarea="" data-type="unicode" data-global-picker="false" class="position-relative">
                                        <input class="form-control post_commen" name="post_commen"  id="post_commen<?php echo $id; ?>" placeholder="Write a comment...">
                                        <button type="button" class="itanoh-cmt-emoji" aria-label="Emoji"><i class="bi bi-emoji-smile"></i></button>
                                        <span  class="send-icon" style="top: 10px;"><a onclick="post_comment_aj('<?php echo $id; ?>')"><i class="fa fa-paper-plane" aria-hidden="true"></i></a></span>
                                    </div>
                                    <p class="text-muted fs-12 mb-0 mt-1 ms-3">Press Enter to post.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>