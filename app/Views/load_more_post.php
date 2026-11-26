<?php
    date_default_timezone_set('Canada/Central');

	if(!empty($post) && count($post)>0)
	{
	    $user_profile_pic = base_url().'/assets/images/img1.jpg';
	    $user_profile_url = "#";
	    if(isset($user_detail) && !empty($user_detail))
	    {
	       if($user_detail->profile_pic!="")
			{
				$user_profile_pic = base_url().'/'.$user_detail->profile_pic;
			}
			$user_profile_url = base_url().'/'.$user_detail->username;
	    }
		foreach($post as $p)
		{
			$profile_pic = base_url().'/assets/images/img1.jpg';
			if($p->profile_pic!="")
			{
				$profile_pic = base_url().'/'.$p->profile_pic;
			}
            $s = $p->post_added;
            $time=strtotime($s);
            $SECOND = 1;
            $MINUTE = 60 * $SECOND;
            $HOUR = 60 * $MINUTE;
            $DAY = 24 * $HOUR;
            $MONTH = 30 * $DAY;
            $before = time() - $time;
            $ago = '';
            if ($before > 0 && $before < 1 * $MINUTE)
            {
                $ago = $before . " sec ago";
            }
            if ($before > 1 * $MINUTE && $before < 2 * $MINUTE)
            {
                $ago = "1 min ago";
            }
            if ($before > 2 * $MINUTE && $before < 45 * $MINUTE)
            {
                $ago = floor($before / 60) . " min ago";
            }
            if ($before > 45 * $MINUTE && $before < 90 * $MINUTE)
            {
                $ago = "1 hour ago";
            }
            if ($before > 90 * $MINUTE && $before < 24 * $HOUR)
            {
                $ago = floor($before / 60 / 60). " hour ago";
            }
            if ($before > 24 * $HOUR && $before < 48 * $HOUR)
            {
                $ago = "1 day ago";
            }
            if ($before > 48 * $HOUR && $before < 30 * $DAY)
            {
                $ago = floor($before / 60 / 60 / 24) . " day ago";
            }
            if ($before > 30 * $DAY && $before < 12 * $MONTH)
            {
                $months = floor($before / 60 / 60 / 24 / 30);
                $ago = $months <= 1 ? "1 month" : $months . " month ago";
            }
            elseif($before > 12 * $MONTH)
            {
                $years = floor  ($before / 60 / 60 / 24 / 30 / 12);
                $ago = $years <= 1 ? "1 year ago" : $years." years ago";
            }
            $now = new DateTime;
                $ago = new DateTime($s);
                $diff = $now->diff($ago);

                $diff->w = floor($diff->d / 7);
                $diff->d -= $diff->w * 7;

                $string = array(
                    'y' => 'year',
                    'm' => 'month',
                    'w' => 'week',
                    'd' => 'day',
                    'h' => 'hour',
                    'i' => 'minute',
                    's' => 'second',
                );
                foreach ($string as $k => &$v) {
                    if ($diff->$k) {
                        $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
                    } else {
                        unset($string[$k]);
                    }
                }
                $full = false;
                if (!$full) $string = array_slice($string, 0, 1);
                $ago = $string ? implode(', ', $string) . ' ago' : 'just now';

			?>
			<div class="col-lg-12" id="div<?php echo $p->post_id; ?>">
                <div class="posts-box" style="display: block;">
                    <div class="post-header">
                        <div class="d-flex profile">
                            <div class="me-3">
                                <div class="img1">
                                    <a href="<?php echo base_url().'/'.$p->username; ?>">
                                        <img src="<?php echo $profile_pic; ?>" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div>
                            <div class="w-100">
                                <h5 class="mb-1 fs-6"><a href="<?php echo base_url().'/'.$p->username; ?>"><?php echo ucfirst($p->name); ?></a></h5>
                                <a href="#">
                                    <p class="text-muted fs-12 mb-0">
                                    <?php echo $ago; ?>
                                    </p>
                                </a>
                            </div>
                            <?php if($p->editor=='yes' || $p->admin=='yes'){ ?>
                            <div class="me-3">
                                <div class="dropdown dropdown1">
                                    <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                        <li>
                                            <button class="dropdown-item editPost" value="<?php echo $p->post_id;?>">Modifier le message</button>
                                        </li>
                                        <li><button class="dropdown-item delete_post" value="<?php echo $p->post_id;?>">Supprimer le message</button></li>
                                    </ul>
                                </div>
                            </div>
                        <?php } ?>
                         
                        </div>
                    </div>
                    <?php if($p->post_content!=""){ ?>
                    <div class="post-txt txt">
                        <p class="text-muted">
                            <?php 
                            $link = html_entity_decode(strip_tags($p->post_content));
                            if (filter_var($link, FILTER_VALIDATE_URL))
                            { 
                                $link_text = html_entity_decode(strip_tags($p->post_content));
                                $ch = curl_init(); 
                                curl_setopt($ch, CURLOPT_HEADER, 0); 
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
                                curl_setopt($ch, CURLOPT_URL, $link_text); 
                                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1); 
                                 
                                $data = curl_exec($ch); 
                                curl_close($ch); 
                                 
                                // Load HTML to DOM object 
                                $dom = new DOMDocument(); 
                                @$dom->loadHTML($data); 
                                 
                                // Parse DOM to get Title data 
                                $nodes = $dom->getElementsByTagName('title');

                                $title = $nodes->item(0)->nodeValue; 
                                 
                                // Parse DOM to get meta data 
                                $metas = $dom->getElementsByTagName('meta');


                                $description = $keywords = ''; 
                                for($i=0; $i<$metas->length; $i++){ 
                                    $meta = $metas->item($i); 
                                     
                                    if($meta->getAttribute('name') == 'description'){ 
                                        $description = $meta->getAttribute('content');
                                    }

                                    if($meta->getAttribute('property') == 'og:title'){ 
                                        $title = $meta->getAttribute('content');
                                    } 
                                     
                                    if($meta->getAttribute('name') == 'keywords'){ 
                                        $keywords = $meta->getAttribute('content'); 
                                    }
                                    if($meta->getAttribute('name') == 'twitter:image'){ 
                                        $keywords = $meta->getAttribute('content');
                                    }
                                    elseif($meta->getAttribute('property') == 'og:image'){ 
                                        $keywords = $meta->getAttribute('content');
                                        ?>
                                        <p class="text-main"><a href="<?php echo $link_text;?>" target="_blank"><?php echo $link_text;?></a></p>
                                        <div class="meta-links text-main">
                                        
                                            <a href="<?php echo $link_text;?>" target="_blank"><img src="<?php echo $keywords;?>" height="200" width="350">
                                        
                                        <div class="meta-texts text-main">
                                            <?php 
                                                echo $title;
                                                $sourceUrl = parse_url($link_text);
                                                echo '<p>' .$sourceUrl = $sourceUrl['host'] . '</p>';
                                            ?>
                                        </div>
                                        </a>
                                        </div>
                                        <?php
                                    }
                                    elseif($meta->getAttribute('property') == 'image'){ 
                                        $keywords = $meta->getAttribute('content');
                                        ?>
                                        <p class="text-main"><a href="<?php echo $link_text;?>" target="_blank"><?php echo $link_text;?></a></p>
                                        <div class="meta-links text-main">
                                        
                                            <a href="<?php echo $link_text;?>" target="_blank"><img src="<?php echo $keywords;?>" height="200" width="350">
                                        
                                        <div class="meta-texts text-main">
                                            <?php 
                                                echo $title;
                                                $sourceUrl = parse_url($link_text);
                                                echo '<p>' .$sourceUrl = $sourceUrl['host'] . '</p>';
                                            ?>
                                        </div>
                                        </a>
                                        </div>
                                        <?php
                                    }
                                } 
                            }
                            else
                            {
                                echo htmlspecialchars_decode($p->post_content);
                            }
                                
                            ?>
                        </p>
                    </div>
                	<?php } ?>

                	<div class="post-img">
                        <?php
                        if($p->post_img!="")
                        {
                            $ex = explode(',',$p->post_img);
                            $coun = count($ex);
                            $extension = strrchr($ex[0], '.');
                            if($coun == 1 && in_array(strtolower($extension), ['.mp4','.webm','.mov','.m4v','.ogg']))
                            {
                                ?>
                                <video src="<?php echo base_url().'/'.$ex[0]; ?>" controls playsinline controlslist="nodownload nofullscreen" style="width:100%;max-height:420px;background:#111;border-radius:12px;"></video>
                                <?php
                            }
                            elseif($coun == 1 && $extension != '.mp4')
                            {
                                ?>
                                <img src="<?php echo base_url().'/'.$ex[0]; ?>" alt="" class="img-fluid w-100">
                                <?php
                            }
                            elseif($coun > 1 && $extension != '.mp4')
                            {
                                ?>
                                <div class="swiper swiper-post">
                                    <div class="swiper-wrapper">
                            	<?php
                                for($i=0;$i<$coun;$i++)
                                {
                                    $extension = strrchr($ex[$i], '.');
                                    if($extension == '.png' || $extension == '.jpg' || $extension == '.gif' || $extension == '.jpeg')
                                    {
                                        ?>
                                        <div class="swiper-slide">
                                            <img src="<?php echo base_url().'/'.$ex[$i];?>" alt="" class="img-fluid w-100">
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
	                                </div>
	                                <div class="swiper-pagination"></div>
                            	</div>
                                <?php
                            }
                        }
                        if(!empty($p->video_id) || $p->video_id != "")
                        {

                                $exp = explode(',',$p->video_id);
                                $count_vimeo = count($exp);

                                if($count_vimeo == 1)
                                {
                                    ?>
                                    
                                    <iframe src="https://player.vimeo.com/video/<?php echo $exp[0]?>?title=0&byline=0&portrait=0"
                                        class="post-iframe"
                                        allow="autoplay fullscreen; picture-in-picture;
                                        fullscreen; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <div class="swiper swiper-post">
                                        <div class="swiper-wrapper">
                                    <?php
                                    for($i=0;$i<$count_vimeo;$i++)
                                    {
                                        $extension = strrchr($exp[$i], '.');
                                        if($count_vimeo == 1)
                                        {
                                            ?>
                                            
                                            <iframe src="https://player.vimeo.com/video/<?php echo $exp[0]?>?title=0&byline=0&portrait=0"
                                            class="post-iframe"
                                            allow="autoplay fullscreen; picture-in-picture;
                                            fullscreen; picture-in-picture"
                                            allowfullscreen>
                                            </iframe>
                                            <?php
                                        }
                                        elseif($count_vimeo >= 2)
                                        {
                                            $wid = 580;
                                            $width = intdiv($wid,$count_vimeo);
                                            $width = 450;
                                            ?>
                                         <div class="swiper-slide">
                                            
                                            <iframe src="https://player.vimeo.com/video/<?php echo $exp[$i]?>?title=0&byline=0&portrait=0"
                                            class="post-iframe"
                                            allow="autoplay fullscreen; picture-in-picture;
                                            fullscreen; picture-in-picture"
                                            allowfullscreen>
                                            </iframe>
                                        </div>
                                        <?php
                                        }
                                    }
                                    ?>
                                        </div>
                                        <div class="swiper-pagination"></div>
                                    </div>
                                    <?php
                                }
                            }
                        ?>
                    </div>

                    <div class="post-body">
                         <?php
                        if(isset($p->comments) && !empty($p->comments))
                        {
                            $k=1;
                            foreach($p->comments as $comment)
                            {
                                if($k<=2)
                                {
                                $date = $comment->comment_date;
                                $date1 = strtotime($date);
                                if($comment->user_id == $user_id)
                                {
                                    $link = base_url() . '/profile';
                                }
                                else
                                {
                                    $link = base_url() . '/' . $comment->username;
                                }
                                if($comment->profile_pic == '' || ($comment->profile_pic == null))
                                {
                                    $img = base_url() . '/assets/images/user.jpg';
                                }
                                else
                                {
                                    $img = base_url() . '/' . $comment->profile_pic;
                                }
                        ?>
                        <div class="d-flex mb-2">
                            <div class="img1 me-2">
                                <a href="<?php echo $link; ?>">
                                    <img src="<?php echo $img; ?>" alt="" class="img-fluid">
                                </a>
                            </div> 
                            <div class="w-100">
                                <div class="comment-text">
                                    <a href="<?php echo $link; ?>">
                                    <h5 class="mb-1 fs-6 fw-500"><?php echo ucwords(strtolower($comment->name)); ?></h5>
                                    </a>
                                    <p class="text-muted fs-11 mb-1"><?php echo date("d", strtotime($date)).' '.date("F", strtotime($date)).' at '. date('H:i', $date1); ?></p>
                                    <p class="mb-0"><?php echo $comment->post_comment;?></p>
                                </div>
                            </div>
                        </div>
                        <?php $k++; } } 
                            
                        } 
                            if($p->comment_count>2)
                            {
                                ?>
                               <center> <a href="javascript:void(0);" class="link showCommBox" id="showCommBox<?php echo $p->post_id;?>">Afficher tous les commentaires</a></center>
                                <?php
                            }
                        ?>
                        <div class="d-flex">
                            <div class="me-2 w-50">
                                <p class="mb-0 text-muted comment-txt">
                                    <button class="bg-transparent link like_clic px-0 <?php if($p->liked=='yes'){ echo 'text-main'; } ?>" value="<?php echo $p->post_id;?>" id="like_id<?php echo $p->post_id;?>" type="group">
                                        <i class="fas fa-thumbs-up me-1"></i>Comme
                                    </button>
                                    (<span class="text-black" id="text_black<?php echo $p->post_id;?>"><?php echo $p->like_count; ?></span>)
                                </p>
                            </div>
                            <div class="me-2 text-center w-50">
                            	<p class="mb-0 text-muted comment-txt">
                                    <button class="bg-transparent link showCommBox px-0" id="showCommBox<?php echo $p->post_id;?>"><i class="fa-regular fa-message me-1"></i>Commentaire</button><span class="text-black" id="text_comment<?php echo $p->post_id;?>"></span> 
                                </p>
                            </div>
                            <div id="show_comm_box<?php echo $p->post_id;?>"></div>
                            <div class="w-50 text-end comment-txt">
                                <p class="mb-0 text-muted"><a href="#" class="link"><i class="fas fa-share me-1"></i>Partager</a></p>
                            </div>
                        </div>
                    </div>

                    <div class="post-body">
                    	<div id="show_comm<?php echo $p->post_id;?>"></div>
                        <div class="d-flex mt-3">
                            <div class="img1 me-2">
                                <a href="<?php echo $user_profile_url; ?>">
                                    <img src="<?php echo $user_profile_pic; ?>" alt="" class="img-fluid">
                                </a>
                            </div>
                            <div class="w-100 form form1">
                                <div data-emojiarea data-type="unicode" data-global-picker="false" class="position-relative">
                                    <input class="form-control post_comment posts_comms<?php echo $p->post_id;?>" name="post_comment" id="<?php echo $p->post_id;?>" placeholder="Écrire un commentaire...">

                                    <div class="emoji-button comment-emoji emoji-icon<?php echo $p->post_id;?>" href="javascript:void(0);" onclick="emojiFunction(<?php echo $p->post_id;?>);">&#x1f604;</div>
                                    
                                    <span class="send-icon"><a onclick="post_comment_by_button('<?php echo $p->post_id; ?>')"><i class="fa fa-paper-plane" aria-hidden="true"></i></a></span>
                                </div>
                                <p class="text-muted fs-12 mb-0 mt-1 ms-3">Appuyez sur Entrée pour publier.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			<?php
		}
	}
?>