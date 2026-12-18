<?php
    if(!empty($post) && count($post)>0)
    {
        $user_profile_pic = base_url().'/assets/images/img1.jpg';
        $user_profile_url = "#";
        $user ='';
        if(isset($user_detail) && !empty($user_detail))
        {
            if($user_detail->profile_pic!="")
            {
                $user_profile_pic = base_url().'/'.$user_detail->profile_pic;
            }
            $user_profile_url = base_url().'/'.$user_detail->username;
            $user = $user_detail->user_id;
        }
        foreach($post as $p)
        {
            $profile_pic = base_url().'/assets/images/img1.jpg';
            if($p->u_profile!="")
            {
                $profile_pic = base_url().'/'.$p->u_profile;
            }
            $ago = itanoh_time_ago($p->p_added ?? '');
            $privacyBadge = itanoh_privacy_badge_html($p->u_privacy ?? 'public');

            ?>
            <div class="col-lg-12" id="div<?php echo $p->p_id; ?>">
                <div class="posts-box" style="display: block;">
                    <div class="post-header">
                        <div class="d-flex profile">
                            <div class="me-3">
                                <div class="img1">
                                    <a href="<?php echo base_url().'/'.$p->u_username; ?>">
                                        <img src="<?php echo $profile_pic; ?>" alt="" class="img-fluid">
                                    </a>
                                </div>
                            </div>
                            <div class="w-100">
                                <span class="mb-1 fs-6" style="font-weight: 600;">
                                    <a href="<?php echo base_url();?>/<?php echo $p->u_username;?>">
                                        <?php 
                                        echo ucwords(strtolower($p->u_name)); ?>
                                    </a>
                                </span>
                                <?php if(isset($p->group_name)){ ?> 
                                    posted on 
                                    <span class="mb-1 fs-6"  style="font-weight: 600;">
                                        <a href="<?php echo base_url();?>/group-info/<?php echo $p->group_id;?>"><?php echo ucfirst($p->group_name); ?>
                                        </a>
                                    </span>
                                <?php } ?>
                                <p class="text-muted fs-12 mb-0 itanoh-post-meta">
                                    <?php echo htmlspecialchars($ago, ENT_QUOTES, 'UTF-8'); ?>
                                    <?php echo $privacyBadge; ?>
                                </p>
                            </div>
                            <?php if($p->editor=='yes' || $p->admin=='yes'){ ?>
                            <div class="me-3">
                                <div class="dropdown dropdown1">
                                    <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                        <li>
                                            <button class="dropdown-item editPost" value="<?php echo $p->p_id;?>">Modifier le message</button>
                                        </li>
                                        <li><button class="dropdown-item delete_post" value="<?php echo $p->p_id;?>">Supprimer le message</button></li>
                                    </ul>
                                </div>
                            </div>
                        <?php }else{
                            ?>
                            <div class="me-3">
                                <div class="dropdown dropdown1">
                                    <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                        <li>
                                            <button class="dropdown-item reportPost" value="<?php echo $p->p_id;?>">Rapport</button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <?php
                        }?>
                         
                        </div>
                    </div>
                    <?php if($p->p_content!=""){ ?>
                    <div class="post-txt txt">
                        <p class="text-muted">
                        <?php 
                            $link = html_entity_decode(strip_tags($p->p_content));
                            if (filter_var($link, FILTER_VALIDATE_URL))
                            { 
                                $link_text = html_entity_decode(strip_tags($p->p_content));
                                // Extract HTML using curl 
                                $ch = curl_init(); 
                                curl_setopt($ch, CURLOPT_HEADER, 0); 
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
                                curl_setopt($ch, CURLOPT_URL, $link_text); 
                                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1); 
                                $data = curl_exec($ch); 
                                //print_r($data); die;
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
                                for($i=0; $i<$metas->length; $i++)
                                { 
                                    $meta = $metas->item($i); 
                                 
                                    if($meta->getAttribute('name') == 'description')
                                    { 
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
                                        //print_r($keywords);
                                        ?>
                                        <p class="text-main"><a href="<?php echo $link_text;?>" target="_blank"><?php echo $link_text;?></a></p>
                                        <div class="meta-links">
                                            <a href="<?php echo $link_text;?>" target="_blank"><img src="<?php echo $keywords;?>" height="200" width="350">
                                        
                                        <div class="meta-texts">
                                            <?php 
                                                echo $title;
                                                $sourceUrl = parse_url($link_text);
                                                echo '<p class="">' .$sourceUrl = $sourceUrl['host'] . '</p>';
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
                                        <div class="meta-links">
                                        
                                            <a href="<?php echo $link_text;?>" target="_blank"><img src="<?php echo $keywords;?>" height="200" width="350">
                                        
                                        <div class="meta-texts">
                                            <?php 
                                                echo $title;
                                                $sourceUrl = parse_url($link_text);
                                                echo '<p class="">' .$sourceUrl = $sourceUrl['host'] . '</p>';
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
                                echo htmlspecialchars_decode($p->p_content);
                            }
                        ?>
                        </p>
                    </div>
                    <?php } ?>
                    <?php if(isset($p->event) && !empty($p->event)){ ?>
                    <a href="<?php echo $p->event->event_url; ?>">
                        <div class="post-event"  <?php if($p->editor=='yes' || $p->admin=='yes'){ ?>title="Not editable" <?php } ?>>
                        <div class="row g-3">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="group-boxs" style="background-color: #eaeaea">
                                    <div class="">
                                        <?php if($p->event->banner_img!=""){ ?>
                                        <img src="<?php echo base_url(); ?>/<?php echo $p->event->banner_img; ?>" class="img-fluid w-100" alt="">
                                    <?php }else{ ?>
                                        <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                    <?php } ?>
                                    </div>
                                    <div class="txt">
                                        <h5 class="fs-6 mb-1"><?php echo ucfirst($p->event->title); ?></h5>
                                        <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($p->event->start_date)); ?> <span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($p->event->end_date)) ?></p>
                                        <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo $p->event->location; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </a>
                    <?php } ?>
                    <?php if(isset($p->video) && !empty($p->video)){ ?>
                    <div class="post-video"  <?php if($p->editor=='yes' || $p->admin=='yes'){ ?>title="Not editable" <?php } ?>>
                        <div class="row g-3">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="group-boxs" style="background-color: #eaeaea">
                                    <a href="<?php echo base_url(); ?>/video/<?php echo $p->video->id; ?>">
                                        <div class="">
                                            <?php if($p->video->img!=""){ ?>
                                            <img src="<?php echo base_url(); ?>/<?php echo $p->video->img; ?>" class="img-fluid w-100" alt="">
                                        <?php }else{ ?>
                                            <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                        <?php } ?>
                                        </div>
                                    </a>
                                    <div class="txt">
                                        <h5 class="fs-6 mb-1"><?php echo ucfirst($p->video->title); ?></h5>
                                        <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo $p->video->description; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="post-img">
                        <?php
                        $showLocalVideo = false;
                        if($p->p_img!="")
                        {
                            $ex = explode(',',$p->p_img);
                            $coun = count($ex);
                            $extension = strrchr($ex[0], '.');
                            $rawImg = $ex[0];
                            $isWebVideo = $coun == 1
                                && in_array(strtolower((string) $extension), ['.mp4','.webm','.mov','.m4v','.ogg'])
                                && strpos($rawImg, ':') === false
                                && stripos($rawImg, 'writable') === false;
                            if($isWebVideo)
                            {
                                $showLocalVideo = true;
                                ?>
                                <div class="itanoh-video-card">
                                    <video src="<?php echo base_url().'/'.$ex[0]; ?>" playsinline preload="metadata"></video>
                                    <button type="button" class="itanoh-play" aria-label="Play">
                                        <i class="bi bi-play-fill itanoh-ico-play"></i>
                                        <i class="bi bi-pause-fill itanoh-ico-pause"></i>
                                    </button>
                                    <span class="itanoh-duration">0:00</span>
                                    <span class="itanoh-video-progress"><i></i></span>
                                </div>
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
                        $vimeoId = '';
                        if(!$showLocalVideo && !empty($p->v_id))
                        {
                            $exp = explode(',', (string) $p->v_id);
                            $vimeoId = preg_replace('/\D/', '', (string) $exp[0]);
                        }
                        if(strlen($vimeoId) >= 6)
                        {
                            ?>
                            <iframe src="https://player.vimeo.com/video/<?php echo $vimeoId; ?>?title=0&byline=0&portrait=0&dnt=1"
                                class="post-iframe"
                                allow="autoplay; fullscreen; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                            <?php
                        }
                        ?>
                    </div>

                    <?php
                    echo view('partials/post_react_foot', [
                        'post_id' => (int) $p->p_id,
                        'like_count' => (int) ($p->like_count ?? 0),
                        'liked' => $p->liked ?? 'no',
                        'my_react' => $p->my_react ?? '',
                        'react_top' => $p->react_top ?? [],
                        'comment_count' => (int) ($p->comment_count ?? 0),
                    ]);
                    ?>
                </div>
            </div>
            <?php
        }
    }
?>