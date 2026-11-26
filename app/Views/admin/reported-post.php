<?php include 'include/header.php';?>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <div class="main-panel">
      <div class="content-wrapper">
        <div class="page-header">
          <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
              <i class="mdi mdi-account"></i>
            </span> Reported Post
          </h3>
        </div>
        <div class="row gx-4">
          <div class="col-12 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                <div class="row gx-3">
                   <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <p>Reported By - <?php echo $result->report_by_detail['name']; ?></p>
                    <p>Posted By - <?php echo $result->post_by_detail['name']; ?></p>
                    <p>Reason  - <?php echo $result->reason; ?></p>
                    <p>
                        <?php echo $result->post_content; ?>
                    </p>
        
            <div class="col-lg-12" id="div<?php echo $result->post->p_id; ?>">
                <div class="posts-box" style="display: block;">
                    
                    <?php if($result->post->p_content!=""){ ?>
                    <div class="post-txt txt">
                        <p class="text-muted">
                        <?php 
                            $link = html_entity_decode(strip_tags($result->post->p_content));
                            if (filter_var($link, FILTER_VALIDATE_URL))
                            { 
                                $link_text = html_entity_decode(strip_tags($result->post->p_content));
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
                                echo htmlspecialchars_decode($result->post->p_content);
                            }
                        ?>
                        </p>
                    </div>
                    <?php } ?>
                    <?php if(isset($result->event) && !empty($result->event)){ ?>
                     <?php if(isset($p) && !empty($p)){ ?>   
                    <a href="<?php echo $p->event->event_url; ?>">
                        <div class="post-event"  <?php if($result->editor=='yes' || $result->admin=='yes'){ ?>title="Not editable" <?php } ?>>
                            <div class="row g-3">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                    <div class="group-boxs" style="background-color: #eaeaea">
                                        <div class="">
                                            <?php if($result->event->banner_img!=""){ ?>
                                            <img src="<?php echo base_url(); ?>/<?php echo $result->event->banner_img; ?>" class="img-fluid w-100" alt="">
                                        <?php }else{ ?>
                                            <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                        <?php } ?>
                                        </div>
                                        <div class="txt">
                                            <h5 class="fs-6 mb-1"><?php echo ucfirst($result->event->title); ?></h5>
                                            <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($result->event->start_date)); ?> <span><i class="fas fa-circle mx-1"></i></span> <?php echo date('d-m-Y',strtotime($result->event->end_date)) ?></p>
                                            <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo $result->event->location; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php 
                            }
                        } ?>
                    <?php if(isset($result->video) && !empty($result->video)){ ?>
                    <div class="post-video"  <?php if(isset($result->editor) && ($result->editor=='yes' || $result->admin=='yes')){ ?>title="Not editable" <?php } ?>>
                        <div class="row g-3">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="group-boxs" style="background-color: #eaeaea">
                                    <a href="<?php echo base_url(); ?>/video/<?php echo $result->video->id; ?>">
                                        <div class="">
                                            <?php if($result->video->img!=""){ ?>
                                            <img src="<?php echo base_url(); ?>/<?php echo $result->video->img; ?>" class="img-fluid w-100" alt="">
                                        <?php }else{ ?>
                                            <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                        <?php } ?>
                                        </div>
                                    </a>
                                    <div class="txt">
                                        <h5 class="fs-6 mb-1"><?php echo ucfirst($result->video->title); ?></h5>
                                        <p class="text-muted mb-1 fs-13"><span><i class="fas fa-circle mx-1"></i></span> <?php echo $result->video->description; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="post-img">
                        <?php
                        if($result->post->p_img!="")
                        {
                            $ex = explode(',',$result->post->p_img);
                            $coun = count($ex);
                            $extension = strrchr($ex[0], '.');
                            if($coun == 1 && $extension != '.mp4')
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
                            else
                            {
                                if($coun == 1)
                                {
                                    ?>
                                <video width="596" height="240" controls>
                                  <source src="<?php echo base_url().'/'.$ex[0];?>" type="video/mp4">
                                </video>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <div class="swiper swiper-post">
                                        <div class="swiper-wrapper">
                                        <?php
                                        for($i=0;$i<$coun;$i++)
                                        {
                                            $extension = strrchr($ex[$i], '.');
                                            if($extension == '.mp4')
                                            {
                                                if($coun == 1)
                                                {
                                                    ?>
                                                <video width="596" height="240" controls>
                                                  <source src="<?php echo base_url().'/'.$ex[$i];?>" type="video/mp4">
                                                </video>
                                                    <?php
                                                }
                                                elseif($coun >= 2 && $extension == '.mp4')
                                                {
                                                    $wid = 580;
                                                    $width = intdiv($wid,$coun);
                                                    $width = 450;
                                                    ?>
                                                 <div class="swiper-slide">
                                                <video width="<?php echo $width;?>" height="300" controls>
                                                  <source src="<?php echo base_url().'/'.$ex[$i];?>" type="video/mp4">
                                                </video>
                                                </div>
                                                <?php
                                                }
                                            }
                                        }
                                        ?>
                                        </div>
                                        <div class="swiper-pagination"></div>
                                    </div>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </div>
                    
                </div>
            </div>
            
                    <div>
                        <a href="javascript:void(0);" onclick="ignoreReport('<?php echo $result->report_id; ?>')" class="btn btn1 mt-2 btn-info">Ignore Report</a>
                        <a href="javascript:void(0);" onclick="deleteReport('<?php echo $result->report_id; ?>')" class="btn btn1 mt-2 btn-warning">Delete Post</a>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
      <script>
        var swiper = new Swiper(".swiper", {
            loop: true,
            spaceBetween: 10,
            slidesPerView: 5,
            freeMode: true,
            watchSlidesProgress: true,
        });
      </script>
      <script>
          function ignoreReport(id)
          {
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/admin/ignore-report",
                type: "POST",
                data: {id:id,[csrfName]: csrfHash},
                cache: false,
                success: function(result){
                    swal({
                        title: 'Success',
                        text: 'Redirecting...',
                        icon: 'success',
                        timer: 2000,
                        buttons: false,
                    })
                    .then(() => {
                        location.href = "<?php echo base_url(); ?>/admin";
                    });
                }
            });
          }
          function deleteReport(id)
          {
                var csrfName = $('.txt_csrfname').attr('name');
                var csrfHash = $('.txt_csrfname').val();
                $.ajax({
                    url: "<?php echo base_url(); ?>/admin/delete-report",
                    type: "GET",
                    data: {id:id,[csrfName]: csrfHash},
                    cache: false,
                    success: function(result){
                        console.log(result);
                        swal({
                            title: 'Success',
                            text: 'Redirecting...',
                            icon: 'success',
                            timer: 2000,
                            buttons: false,
                        })
                        .then(() => {
                            location.href = "<?php echo base_url(); ?>/admin";
                        });
                    }
                });
          }
      </script>
<?php include 'include/footer.php';?>