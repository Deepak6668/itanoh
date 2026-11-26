<?php include 'include/header.php';
error_reporting(0);?>
    <div class="d-flex itanoh-home">

        <?php include 'include/sidebar.php';?> 

        <div class="main-div w-100">

            <div class="container-fluid p-0 overflow-hidden">
                
                <div class="card card1 cover-image overflow-hidden d-none">

                    <div class="card-body position-relative p-0">
                        <?php
                        $cover_pic = $detail['cover_pic'];
                        if($cover_pic == null)
                        {
                        ?>
                        <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" alt="" class="img-fluid w-100 img1">
                        <?php
                        }
                        else
                        {
                        ?>
                        <img src="<?php echo base_url() . '/' . $cover_pic;?>" class="img-fluid w-100 img1" alt="">
                        <?php
                        }
                        ?>
                        <h3 class="wName">Bienvenue, <?php echo ucwords(strtolower($detail['name']));?></h3>
                        <a href="<?php echo base_url();?>/profile" class="edit">Editer le profil</a>
                        <input type="hidden" value="<?php echo $detail['verify_status'] ?>" id="verify_status">
                    </div>
                </div>
                
                <div class="card card1 community-box d-block d-lg-none">
                    <div class="card-body text-center">
                        <div class="img1">
                        <?php
                        $profile_pic = $detail['profile_pic'];
                        if($detail['profile_pic'] == null)
                        {
                        ?>
                            <img src="<?php echo base_url(); ?>/assets/images/user.jpg" alt="" class="img-fluid">
                        <?php
                        }
                        else
                        {
                        ?>
                            <img src="<?php echo base_url() .'/'.$detail['profile_pic']; ?>" id="pro_img" alt="" class="img-fluid">
                        <?php
                        }
                        ?>
                        </div>
                        <h5 class="fs-18 mb-1"><?php echo ucwords(strtolower($detail['name'])); ?></h5>
                        <p class="text-muted"><?php echo $detail['username']; ?></p>
                        <hr class="hr1">
                        <div>
                            <a href="<?php echo base_url();?>/profile" class="btn btn1 mx-1 mt-2">Mon profil</a>
                        </div>
                    </div>
                </div>
                
                <div id="storyModal" class="modal fade modal1 modal-story" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered mx-auto" style="width: 300px;">
                        <div class="modal-content">
                            <div class="card-body">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="swiper-div">
                                    <div class="swiper swiperStory2">
                                      <div class="swiper-wrapper" id="StorySlider2">
                                    
                                      </div>
                            
                                        <div class="swiper-button-prev"></div>
                                        <div class="swiper-button-next"></div>
                                        
                                        <div class="swiper-pagination"></div>
                                    
                                    </div>
                                </div>
                            </div>
                      </div>
                    </div>
                </div>
                
                <?php include 'include/verify-reminder.php';?>
                <div class="row">
                    <div class="col-lg-8 col-12 order-lg-1">
                        <section class="itanoh-hero">
                            <div class="itanoh-hero-copy">
                                <h2>A Global <br>Community<br>for Life, Faith<br>&amp; Purpose</h2>
                                <p>Connect • Share • Shop • Grow</p>
                                <a class="itanoh-hero-btn" href="<?php echo base_url();?>/group">Join the Community <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </section>
                        <div class="card card1 itanoh-stories mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h5 class="fs-6 mb-0">Stories</h5>
                                    <a href="#StorySlider" class="ms-auto itanoh-viewall">View All</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="swiper-div">
                                    <div class="swiper swiperStory">
                                      <div class="swiper-wrapper" id="StorySlider">
                                        <div class="swiper-slide">
                                            <div class="story-box first">
                                                <a href="<?php echo base_url();?>/create-story">
                                                    <img src="<?php echo ($detail['profile_pic'] == null) ? base_url().'/assets/images/user.jpg' : base_url().'/'.$detail['profile_pic']; ?>" class="img-fluid w-100 img2" alt="">
                                                    <div class="text-center txt2">
                                                        <span class="icon"><i class="bi bi-plus-lg"></i></span>
                                                        <div class="name text-center">
                                                            <p class="fw-500 mb-0 text-black">Create Story</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <span class="itanoh-story-label">Your Story</span>
                                        </div>
                                      </div>
                                      <div class="swiper-button-prev"></div>
                                      <div class="swiper-button-next"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card card1 d-block d-lg-none">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="w-100">
                                        <h6 class="mb-0">À propos du groupe</h6>
                                    </div>
                                    <div class="ms-3">
                                        <div class="dropdown dropdown1">
                                            <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="#">Modifier</a></li>
                                                <li><a class="dropdown-item" href="#">Supprimer</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-12">
                                <div class="card card1 itanoh-composer">
                                    <div class="card-body position-relative">
                                        <form method="get" id="form11" action="<?php echo base_url(); ?>/add-post" class="form form1" enctype="multipart/form-data">
                                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                            <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                            <input type="hidden" name="type" id="type" value="">
                                            <input type="hidden" name="image_selected" id="image_selected" value="image_selected">
                                            <?php
                                            $composePic = ($detail['profile_pic'] == null || $detail['profile_pic'] == '')
                                                ? base_url().'/assets/images/user.jpg'
                                                : base_url().'/'.$detail['profile_pic'];
                                            ?>
                                            <div class="itanoh-compose-top">
                                                <img class="itanoh-compose-av" src="<?php echo $composePic; ?>" alt="">
                                                <div data-emojiarea data-type="unicode" data-global-picker="false" class="itanoh-compose-field">
                                                    <div class="emoji-button create-post-emoji" aria-hidden="true"><i class="bi bi-emoji-smile"></i></div>
                                                    <div id="videoContainer"></div>
                                                    <textarea class="form-control" name="post_content" id="post_content" rows="1" placeholder="Share something with the community..."></textarea>
                                                </div>
                                            </div>
                                            <div class="filearray d-inline-block position-relative"></div>
                                            <div class="filearray_video position-relative" style="display:none;">
                                                <img src="<?php echo base_url() . '/assets/images/video-x-generic.svg';?>" alt="preview" id="preview_video">
                                            </div>
                                            <div class="itanoh-compose-actions">
                                                <label class="itanoh-compose-act itanoh-act-photo" id="itanoh_pick_photo">
                                                    <i class="bi bi-image"></i> Photo
                                                    <input type="file" class="d-none" name="post_img[]" multiple="multiple" id="post_img" accept="image/gif,image/jpeg,image/png,image/jpg" />
                                                </label>
                                                <button type="button" class="itanoh-compose-act itanoh-act-video" id="itanoh_pick_video"><i class="bi bi-play-btn"></i><i class="bi bi-youtube itanoh-mob-only"></i> Video</button>
                                                <button type="button" class="itanoh-compose-act itanoh-act-live"><i class="bi bi-broadcast"></i> Live</button>
                                                <button type="button" class="itanoh-compose-act itanoh-act-product"><i class="bi bi-bag"></i> Product</button>
                                                <button type="button" class="itanoh-compose-act itanoh-act-poll"><i class="bi bi-bar-chart"></i> Poll</button>
                                                <input class="btn btn1 itanoh-compose-send" type="submit" name="submit_post" id="submit_post" value="Poste" disabled>
                                                <span class="itanoh-compose-progress" style="display: none;" id="progress_div"><img height="10px" src="<?php echo base_url();?>/assets/images/dots.gif" alt=""></span>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <nav class="itanoh-feed-tabs" aria-label="Feed">
                                    <a class="is-active" href="<?php echo base_url(); ?>/home">For You</a>
                                    <a href="<?php echo base_url(); ?>/friends">Following</a>
                                    <a href="<?php echo base_url(); ?>/group">Groups</a>
                                    <a href="<?php echo base_url(); ?>/marketplace">Marketplace</a>
                                </nav>
                                <div class="row mx-auto" id="postDiv">
                                    <div id="show_post"></div>
                                </div>
                                <div class="itanoh-feed-loading is-on" id="itanohFeedLoading" aria-live="polite">
                                    <span></span>
                                    <p>Loading posts...</p>
                                </div>
                            </div>
                        </div>
                        <!-- Modal -->
                    </div>
                    <div class="col-lg-4 col-12 order-lg-2">
                        <section class="itanoh-side-card">
                            <div class="itanoh-side-head">
                                <i class="bi bi-fire text-danger"></i>
                                <span>Trending Topics</span>
                                <a href="<?php echo base_url();?>/home">View All</a>
                            </div>
                            <a class="itanoh-trend" href="<?php echo base_url();?>/home"><span>#Faith</span><span>12.4K posts</span></a>
                            <a class="itanoh-trend" href="<?php echo base_url();?>/home"><span>#Motivation</span><span>8.7K posts</span></a>
                            <a class="itanoh-trend" href="<?php echo base_url();?>/home"><span>#Family</span><span>6.2K posts</span></a>
                            <a class="itanoh-trend" href="<?php echo base_url();?>/home"><span>#Health</span><span>5.8K posts</span></a>
                            <a class="itanoh-trend" href="<?php echo base_url();?>/home"><span>#Prayer</span><span>4.9K posts</span></a>
                        </section>
                        <section class="itanoh-side-card">
                            <div class="itanoh-side-head">
                                <i class="bi bi-shop"></i>
                                <span>Marketplace Picks</span>
                                <a href="<?php echo base_url();?>/marketplace">View All</a>
                            </div>
                            <div class="itanoh-picks">
                                <a class="itanoh-pick" href="<?php echo base_url();?>/marketplace">
                                    <span class="itanoh-pick-photo">
                                        <img src="<?php echo base_url();?>/assets/images/itanoh-headphones.png" alt="Wireless Headphones">
                                    </span>
                                    <strong>Wireless Headphones</strong>
                                    <b>$49.99</b>
                                    <span class="itanoh-pick-meta">
                                        <em><i class="bi bi-star-fill"></i> 4.8 (245)</em>
                                        <span class="itanoh-pick-cart"><i class="bi bi-cart"></i></span>
                                    </span>
                                </a>
                                <a class="itanoh-pick" href="<?php echo base_url();?>/marketplace">
                                    <span class="itanoh-pick-photo">
                                        <img src="<?php echo base_url();?>/assets/images/itanoh-shoes.png" alt="Running Shoes">
                                    </span>
                                    <strong>Running Shoes</strong>
                                    <b>$69.99</b>
                                    <span class="itanoh-pick-meta">
                                        <em><i class="bi bi-star-fill"></i> 4.7 (189)</em>
                                        <span class="itanoh-pick-cart"><i class="bi bi-cart"></i></span>
                                    </span>
                                </a>
                            </div>
                        </section>
                        <section class="itanoh-side-card">
                            <div class="itanoh-side-head">
                                <i class="bi bi-people"></i>
                                <span>Suggested People</span>
                                <a href="<?php echo base_url(); ?>/friends">View All</a>
                            </div>
                            <?php
                            if(isset($people_you_may_know) && !empty($people_you_may_know))
                            {
                                foreach($people_you_may_know as $people)
                                {
                                    $suggestPic = (isset($people->profile_pic) && $people->profile_pic != null && $people->profile_pic != '')
                                        ? base_url() . '/' . $people->profile_pic
                                        : base_url() . '/assets/images/user.jpg';
                                    ?>
                            <div class="itanoh-suggest">
                                <a href="<?php echo base_url().'/'.$people->username; ?>">
                                    <img src="<?php echo $suggestPic; ?>" alt="">
                                </a>
                                <a class="itanoh-suggest-copy" href="<?php echo base_url().'/'.$people->username; ?>">
                                    <strong><?php echo ucwords(strtolower($people->name)); ?></strong>
                                    <span><?php echo $people->username; ?></span>
                                </a>
                                <button class="itanoh-follow req_sent" id="req_sent<?php echo $people->user_id;?>" value="<?php echo $people->user_id;?>" style="display: none;">Sent</button>
                                <button class="itanoh-follow itanoh-follow-muted delete_req1" id="delete_req<?php echo $people->user_id;?>" value="<?php echo $people->user_id;?>" style="display: none;">Cancel</button>
                                <button class="itanoh-follow add_friend" id="add_friend<?php echo $people->user_id;?>" value="<?php echo $people->user_id;?>">Follow</button>
                            </div>
                                    <?php
                                }
                            }
                            ?>
                        </section>
                        <section class="itanoh-side-card">
                            <div class="itanoh-side-head">
                                <i class="bi bi-calendar-event"></i>
                                <span>Upcoming Events</span>
                                <a href="<?php echo base_url(); ?>/events">View All</a>
                            </div>
                            <a class="itanoh-event" href="<?php echo base_url(); ?>/events">
                                <span class="itanoh-event-date">
                                    <small class="text-danger">NOV</small>
                                    <strong class="text-dark">15</strong>
                                </span>
                                <span class="itanoh-event-copy">
                                    <strong>ODG Global Prayer Meet</strong>
                                    <em>Online Event</em>
                                    <em><i class="bi bi-clock"></i> 3:00 PM (GMT)</em>
                                </span>
                            </a>
                        </section>
                    </div>
                </div>
            </div>
        </div>
        
        <?php
            include('friend-list.php');
        ?> 
                    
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
<div id="myModal" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

</div>
<div id="storyLoader" class="text-center" style="display: none; position: fixed; top: 0; left: 0; 
     width: 100%; height: 100%; background: rgba(0,0,0,0.5); 
     z-index: 9999; justify-content: center; align-items: center;">
    <div class="spinner-border text-light" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<script type="text/javascript">
/*emoji*/

    const button = document.querySelector('.emoji-button');
    const postField = document.querySelector('#post_content');
    const fieldWrap = document.querySelector('.itanoh-compose-field');
    if (postField && window.matchMedia('(max-width: 991px)').matches) {
        postField.placeholder = 'Share something...';
    }

    const picker = new EmojiButton({position:"bottom-start", autoHide:false});
    picker.on('emoji', emoji => {
        postField.value += emoji;
        postField.dispatchEvent(new KeyboardEvent('keyup', {bubbles:true}));
    });
    button.addEventListener('mousedown', (event) => {
        event.preventDefault();
        event.stopPropagation();
    });
    button.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();
        picker.togglePicker(button);
        setTimeout(() => {
            document.querySelectorAll('body > .wrapper').forEach((el) => {
                if (el.querySelector('.emoji-picker')) {
                    el.style.zIndex = '4000';
                }
            });
        }, 0);
    });
    const showEmoji = () => {
        fieldWrap.classList.add('is-active');
        button.removeAttribute('aria-hidden');
    };
    const hideEmoji = () => {
        if (picker.pickerVisible) {
            return;
        }
        if (document.activeElement === postField || fieldWrap.contains(document.activeElement)) {
            return;
        }
        fieldWrap.classList.remove('is-active');
        button.setAttribute('aria-hidden', 'true');
    };
    postField.addEventListener('focus', showEmoji);
    postField.addEventListener('click', showEmoji);
    postField.addEventListener('blur', () => {
        setTimeout(hideEmoji, 220);
    });
    document.addEventListener('click', (event) => {
        if (fieldWrap.contains(event.target)) {
            return;
        }
        if (event.target.closest && event.target.closest('.emoji-picker, .wrapper')) {
            return;
        }
        setTimeout(hideEmoji, 0);
    });

/*emoji*/
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script type="text/javascript">
    $('#pageMessages').hide();
    $('#pageMessages1').hide();
    /*onload*/
    var SITEURL = "<?php echo base_url(); ?>";
    var page = 0;
    var isDataLoading = true;
    var isLoading = false;
    var itanohBooted = false;
    var itanohUserScroll = false;
    function itanohMaybeLoad(fromUser) {
        if (isLoading || !isDataLoading) {
            return;
        }
        if (!itanohBooted) {
            itanohBooted = true;
            isLoading = true;
            load_more(page);
            page++;
            return;
        }
        if (!fromUser) {
            return;
        }
        if ($(window).scrollTop() + $(window).height() < $(document).height() - 180) {
            return;
        }
        itanohUserScroll = false;
        isLoading = true;
        load_more(page);
        page++;
    }
    $(window).on('wheel touchmove', function () {
        itanohUserScroll = true;
        itanohMaybeLoad(true);
    });
    $(window).on('scroll', function () {
        if (itanohUserScroll) {
            itanohMaybeLoad(true);
        }
    });
    itanohMaybeLoad(false);
    function itanohFeedLoading(on) {
        var $box = $('#itanohFeedLoading');
        $box.toggleClass('is-on', !!on);
        if (on && page > 0) {
            var el = $box[0];
            if (el && el.scrollIntoView) {
                el.scrollIntoView({block: 'end'});
            }
        }
    }
    function load_more(pageNum) {
        var started = Date.now();
        itanohFeedLoading(true);
        $.ajax({
            url: SITEURL+"/load_more_post?page=" + pageNum,
            type: "GET",
            dataType: "html",
        }).done(function (data) {
            var wait = Math.max(0, 450 - (Date.now() - started));
            setTimeout(function () {
                isLoading = false;
                itanohFeedLoading(false);
                if (data.length == 0) {
                    isDataLoading = false;
                    return;
                }
                $('#postDiv').append(data);
                document.querySelectorAll('.itanoh-video-card video').forEach(function (video) {
                    if (video.readyState >= 1) {
                        itanohSyncVideo(video);
                    }
                });
                const swiper = new Swiper('.swiper-post', {
                    loop: true,
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                });
            }, wait);
        }).fail(function () {
            isLoading = false;
            itanohFeedLoading(false);
        });
    }
    
    
$('.vp-title').hide();


/*onload close*/
let selectedFiles = []; // Global array to store selected files
$(document).ready(function(){
    var itanohStoryNext = 0;
    var itanohStoryBusy = false;
    var itanohStoryDone = false;
    function itanohStoryLoader(on) {
        $('#StorySlider .itanoh-story-loading').remove();
        if (on) {
            var loader = '<div class="swiper-slide itanoh-story-loading" aria-hidden="true"><span></span></div>';
            var $staticStory = $('#StorySlider .itanoh-static-story').first();
            if ($staticStory.length) {
                $staticStory.before(loader);
            } else {
                $('#StorySlider').append(loader);
            }
        }
        if (typeof swiperStory !== 'undefined') {
            swiperStory.update();
        }
    }
    function get_story(offset) {
        offset = offset || 0;
        if (itanohStoryBusy || itanohStoryDone) {
            return;
        }
        itanohStoryBusy = true;
        itanohStoryLoader(true);
        $.ajax({
            url: "<?php echo base_url(); ?>/get-story?offset=" + offset,
            type: 'get',
            cache: false,
            dataType:'html',
        }).done(function (response) {
            var meta = /<!--itanoh more="(\d)" next="(\d+)"-->/.exec(response || '');
            var html = (response || '').replace(/<!--itanoh[\s\S]*?-->/, '');
            itanohStoryLoader(false);
            if (offset === 0) {
                $('#StorySlider').html(html);
            } else if ($.trim(html) !== '') {
                var $static = $('#StorySlider .itanoh-static-story').first();
                if ($static.length) {
                    $static.before(html);
                } else {
                    $('#StorySlider').append(html);
                }
            }
            if (!meta || meta[1] === '0') {
                itanohStoryDone = true;
            } else {
                itanohStoryNext = parseInt(meta[2], 10) || 0;
            }
            if (typeof swiperStory !== 'undefined') {
                swiperStory.update();
            }
            itanohStoryBusy = false;
        }).fail(function () {
            itanohStoryLoader(false);
            itanohStoryBusy = false;
        });
    }
    get_story(0);
    if (typeof swiperStory !== 'undefined') {
        swiperStory.on('reachEnd', function () {
            get_story(itanohStoryNext);
        });
        swiperStory.on('slideChange', function () {
            if (swiperStory.slides.length && swiperStory.activeIndex >= swiperStory.slides.length - 2) {
                get_story(itanohStoryNext);
            }
        });
    }
    
    $('#post_content').keyup(function()
    {
        var url = $('#post_content').val();
        if(selectedFiles.length === 0)
        {
            $('#submit_post').prop('disabled', true);    
        }
        
        if(url!="")
        {
            $('#submit_post').prop('disabled', false);
        }
        const regex = /^(http|https):\/\/[^\s]+$/;
        if(regex.test(url))
        {
            var csrfName = $('.txt_csrfname').attr('name');  
            var csrfHash = $('.txt_csrfname').val(); 
            $.ajax({
              url: "<?php echo base_url(); ?>/get-metadata",
              type: 'get',
              data: {url:url,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                $('#videoContainer').html(response);
              },
           });
        }
    });
    
    

    $('#itanoh_pick_photo').on('mousedown', function()
    {
        $('#post_img').attr('accept', 'image/gif,image/jpeg,image/png,image/jpg');
    });
    $('#itanoh_pick_video').on('click', function()
    {
        $('#post_img').attr('accept', 'video/mp4,video/webm,video/ogg,video/quicktime,.mp4,.mov,.webm,.m4v');
        $('#post_img').trigger('click');
    });

    $("#post_img").on('change',function()
    {
        var is_upload = 0;
        var files = $('#post_img')[0].files;
        var file_size = this.files[0].size;
        $(".filearray").empty();
        var file_type = this.files[0].type;
        var file_name = this.files[0].name || '';
        var isVideo = file_type.indexOf('video/') === 0 || /\.(mp4|mov|webm|ogg|m4v)$/i.test(file_name);
        var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg","video/mp4","video/webm","video/ogg","video/quicktime"];
        if (!isVideo && !validImageTypes.includes(file_type))
        {
            $('#type').val('');
            $('#pageMessages1').show();
            setTimeout(function() {
                $('#pageMessages1').fadeOut('fast');
            }, 1000);
        }
        else
        {
            if(isVideo)
            {
                $('#type').val('video');
                $(".filearray").empty();
                $(".filearray_video").hide();
                selectedFiles = Array.from(this.files);
                var videoUrl = URL.createObjectURL(this.files[0]);
                var $vid = $(
                    "<div class='image-wrapper itanoh-video-preview'>" +
                    "<video playsinline preload='metadata'></video>" +
                    "<input type='range' class='itanoh-video-bar' min='0' max='100' value='0'>" +
                    "<a href='javascript:void(0);' class='delete-preview-image' data-id='0'>" +
                    "<i class='fa fa-times'></i></a>" +
                    "</div>"
                );
                var videoEl = $vid[0].querySelector('video');
                var barEl = $vid[0].querySelector('.itanoh-video-bar');
                videoEl.src = videoUrl;
                videoEl.addEventListener('loadeddata', function(){
                    if (videoEl.duration > 0.2) {
                        videoEl.currentTime = 0.1;
                    }
                });
                videoEl.addEventListener('click', function(){
                    if (videoEl.paused) {
                        videoEl.play();
                    } else {
                        videoEl.pause();
                    }
                });
                videoEl.addEventListener('timeupdate', function(){
                    if (!videoEl.duration) {
                        return;
                    }
                    barEl.value = (videoEl.currentTime / videoEl.duration) * 100;
                });
                barEl.addEventListener('input', function(){
                    if (!videoEl.duration) {
                        return;
                    }
                    videoEl.currentTime = (barEl.value / 100) * videoEl.duration;
                });
                $(".filearray").append($vid);
                $('#submit_post').prop('disabled', false);
            }
            else
            {
                $('#type').val('image');
                
                $(".filearray").empty(); // Clear the file preview area
            
                selectedFiles = Array.from(this.files); // Store selected files in an array
            
                selectedFiles.forEach((file, i) => {
                    let filereader = new FileReader();
                    let $img = jQuery.parseHTML(
                        "<div class='image-wrapper'>" +
                        "<img src='' id='delete_im" + i + "' class='preview_imgs w-100'>" +
                        "<a href='javascript:void(0);' class='delete-preview-image' data-id='" + i + "'>" +
                        "<i class='fa fa-times'></i></a>" +
                        "</div>"
                    );
                    filereader.onload = function () {
                        $img[0].querySelector("img").src = this.result;
                    };
                    filereader.readAsDataURL(file);
                    $(".filearray").append($img);
                });
            
                $('#submit_post').prop('disabled', false);
            }
        }
    });
    $(".edit_img").on('change',function()
    {
        var res = $(this).attr('id');
        var id = res.replace(/\D/g, "");
        var is_upload = 0;
        var files = $('.edit_img')[0].files;
        var file_size = this.files[0].size;

        $("#filearraypost_img"+id).empty();//you can remove this code if you want previous user input
        var file_type = this.files[0].type;
        var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg","video/mp4"];
        if (!validImageTypes.includes(file_type))
        {
            $('#pageMessages1').show();
            setTimeout(function() {
                $('#pageMessages1').fadeOut('fast');
            }, 1000);
        }
        else
        {
            if(file_type != 'video/mp4')
            {
                for(let i=0;i<this.files.length;++i)
                {
                    let filereader = new FileReader();
                    let $img=jQuery.parseHTML("<img src='' id='delete_im1"+i+"' class='preview_imgs w-100'> ");
                    filereader.onload = function(){
                        $img[0].src=this.result;
                    };
                    filereader.readAsDataURL(this.files[i]);
                    $("#filearraypost_img"+id).append($img);
                }
            }
        } 
    });
    $("#form11").on('submit',function(e) 
    {
        var verify_status = $('#verify_status').val()
        e.preventDefault();
        /*if(verify_status==1)
        {*/
            // $('#submit_post').hide();
            $('#submit_post').prop('disabled', true);
            $('#progress_div').show();
            var file_size = 0;
            // var fd = new FormData(this);
            var formData = new FormData(this);
            var files = $('#post_img')[0].files;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val(); // CSRF hash
            var user_id = $('#user_id').val();
            var post_content = $('#post_content').val();
            var url = $('#form11').attr('action');
            var post_img1 =  $('#post_img').val();
            var type = $('#type').val();
            
           
            if(post_img1 == '')
            {
                if(post_content!="")
                {
                    var post_img1 = 'image_not_selected';
                    $.ajax({
                      url: url,
                      type: 'post',
                      data: {post_content:post_content,post_img1:post_img1,user_id:user_id,[csrfName]:csrfHash,type:type},
                      cache: false,
                      success: function(response){
                        //alert('aa '+response);
                        $('#videoContainer').hide();
                        $('#post_content').val('');
                        $("#show_post").show();
                        $("#show_post").after(response);
                        $('.text-muted p:empty').hide();
                        // $('#submit_post').show();
                        $('#submit_post').prop('disabled', true);
                        $('#progress_div').hide();
                        $(".filearray_video").removeClass('d-inline-block');
                        $('.filearray_video').hide();
                        $('#pageMessages').show();
                        setTimeout(function() {
                            $('#pageMessages').fadeOut('fast');
                        }, 1000);
                      },
                   });
                    // $('#submit_post').prop('disabled', true);
                }
                else
                {
                    return false;   
                }
            }
            else
            {     
                var file_type = files[0].type || '';
                var file_name = files[0].name || '';
                var isVideoFile = file_type.indexOf('video/') === 0 || /\.(mp4|mov|webm|ogg|m4v)$/i.test(file_name);
                var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg"];
                if(!isVideoFile && !validImageTypes.includes(file_type))
                {
                    $('#submit_post').prop('disabled', false);
                    $('#progress_div').hide();
                }
                else
                {
                    var file_size = files[0].size;
                    if(file_size <= 2147483648)
                    {
                        $.ajax({
                          url: url,
                          type: 'post',
                          data: formData,
                          contentType: false,
                          processData: false,
                          cache: false,
                          success: function(response){
                            $('#post_content').val('');
                            $('#post_img').val('');
                            $('#type').val('');
                            $('.filearray').empty();
                            $('.filearray_video').hide().removeClass('d-inline-block');
                            selectedFiles = [];
                            $('.itanoh-compose-field').removeClass('is-active');
                            $('#videoContainer').hide();
                            $('#progress_div').hide();
                            $('#submit_post').prop('disabled', true);
                            $('#pageMessages').show();
                            setTimeout(function() {
                                $('#pageMessages').fadeOut('fast');
                            }, 1000);
                            $("#show_post").show();
                            $("#show_post").after(response);
                            $('.text-muted p:empty').remove();
                            try {
                                new Swiper('.worksSlider', {
                                    loop: true,
                                    pagination: {
                                        el: ".swiper-pagination",
                                        clickable: true,
                                    },
                                });
                            } catch (err) {}
                          },
                          error: function(){
                            $('#progress_div').hide();
                            $('#submit_post').prop('disabled', false);
                            $('#pageMessages1').show();
                            setTimeout(function() {
                                $('#pageMessages1').fadeOut('fast');
                            }, 1500);
                          }
                       });
                       return false;
                    }
                    else
                    {
                        toastr.options.positionClass='toast-bottom-right';
                        toastr.error("", "La taille des fichiers doit être inférieure à 2 Go !",{iconClass:"toast-custom"});
                        $('#show_txt').text('La taille des fichiers doit être inférieure à 2 Go !');
                        $('#post_img').val('');
                        $('.preview_imgs').hide();
                        $(".filearray").empty();
                         $('#submit_post').prop('disabled', true);
                    }
                }
            }
        // }
        /*else
        {
            toastr.options.positionClass='toast-bottom-right';
            toastr.error("", "Veuillez vérifier votre compte.");  
        }*/
    });
});

function delete_img(id)
{
    $('#delete_im'+id).hide();
    $('#delete_crs'+id).hide();
}

function delete_img1(id)
{
    $('#delete_im1'+id).hide();
    $('#delete_crs1'+id).hide();
}

// Handle delete icon click
$(document).on("click", ".delete-preview-image", function () {
    var id = $(this).data("id"); // Get the ID of the image to delete

    // Remove from preview
    $(this).closest(".image-wrapper").remove();

    // Remove the file from the array
    selectedFiles.splice(id, 1);

    // Create a new DataTransfer object to update the input's files
    let dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => dataTransfer.items.add(file)); // Add remaining files

    // Update the file input
    $("#post_img")[0].files = dataTransfer.files;
    if(selectedFiles.length === 0 && $('#post_content').val()=="")
    {
        $('#submit_post').prop('disabled', true);    
    }
});
</script>

<script>
const change = (event) => {
  const link = document.getElementById("post_content");
  link.text = link.text === 'open' ? 'close' : 'open';
  event.preventDefault();
}

$(document).ready(function() {
    $(".posts-box").slice(0, 3).show();
    if ($(".posts-box:hidden").length != 0) {
        $("#load").show();
    }
    $("#load").on("click", function(e) {
        e.preventDefault();
        $(".posts-box:hidden").slice(0, 5).slideDown();
        if ($(".posts-box:hidden").length == 0) {
            $("#load").text("No More Post").fadOut("slow");
        }
    });
    /*edit post*/
    $("body").on("click", ".ed_p_img", function(e){

        var ed_p_img = $(this).attr('id');
        var ed_val = $(this).val();
       
        $(this).parents('.post-img').fadeOut();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/delete-img",
            type: 'post',
            data: {ed_val:ed_val,ed_p_img:ed_p_img,[csrfName]:csrfHash},
            cache: false,
            success: function(response){
                // alert(response);
                if(response == 1)
                {
                    $('#'+ed_p_img).hide();
                    $('.post-img1 #del_p_img'+ed_id).hide();
                }
                return false;
            },
        });

    });

    $("body").on("click", ".ed_p_img1", function(e){

        var ed_p_img1 = $(this).attr('id');

        var ed_val1 = $(this).val();

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();

        $.ajax({

              url: "<?php echo base_url(); ?>/delete-img",

              type: 'post',

              data: {ed_val:ed_val1,ed_p_img:ed_p_img1,[csrfName]:csrfHash},

              cache: false,

              success: function(response){
                if(response == 1)
                {
                    $('#del_p_im'+ed_val1).hide();
                }
              },

        });

    });
    $("body").on("click", ".ed_p_img3", function(e){
        var ed_p_img1 = $(this).attr('id');
        var ed_val1 = $(this).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/delete-img",
            type: 'post',
            data: {ed_val:ed_val1,ed_p_img:ed_p_img1,[csrfName]:csrfHash},
            cache: false,
            success: function(response){
            },
        });
    });
    $(".edit_post11").on('submit',function(e) {
        var ed_id = $(this).attr('id');
        e.preventDefault();
        var file_size = 0;
        var formData = new FormData(this);
        var files = $('#post_img'+ed_id)[0].files;
        var csrfName = $('.txt_csrfname').attr('name'); 
        var csrfHash = $('.txt_csrfname').val(); 
        var post_content = $('#post_content'+ed_id).val();
        var url = $("#"+ed_id).attr('action');
        var post_img1 =  $('#post_img'+ed_id).val();
        if(post_img1 == '')
        {
            var post_img1 = 'image_not_selected';
            $.ajax({
              url: url,
              type: 'post',
              data: {post_content:post_content,post_img1:post_img1,ed_id:ed_id,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                $('#myModal'+ed_id).modal('hide');
                $('#div'+ed_id).show();
                $('.txt'+ed_id+' p').hide();
                $('.txt'+ed_id).html(response);
                $("#show_msg").text('Post updated successfully...');
                $("#pageMessages").show();
                $('#pageMessages').show();
                setTimeout(function() {
                    $('#pageMessages').fadeOut('fast');
                }, 1000);
              },
           });
           return false;
        }
        else
        {
            var file_type = files[0].type;
            var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg","video/mp4"];
            if (!validImageTypes.includes(file_type))
            {
                $("#show_txt").text("Ce format de fichier n'est pas pris en charge...");
                $("#pageMessages1").show();

                setTimeout(function() {

                    $('#pageMessages1').fadeOut('fast');

                }, 1000);

            }

            else

            {



                    var file_size = files[0].size;



                    if(file_size <= 2147483648)

                    {

                        $.ajax({

                          url: url,

                          type: 'post',

                          data: formData,

                          contentType: false,

                          processData: false,

                          cache: false,

                          success: function(response){

                            //alert(response);

                            $('#myModal'+ed_id).modal('hide');

                            $('#div'+ed_id).show();

                            $("#div"+ed_id).html(response);

                            const swiper = new Swiper('.editSlider', {

                                // Optional parameters

                                loop: true,

                                pagination: {

                                    el: ".swiper-pagination",

                                    clickable: true,

                                  },

                              });



                            $("#show_msg").text("Message mis à jour avec succès...");

                            $("#pageMessages").show();

                            setTimeout(function() {

                                $('#pageMessages').fadeOut('fast');

                            }, 1000);

                          },

                       });

                       return false;

                    }

                    else

                    {

                        $('#post_img').val('');

                        $('.preview_imgs').hide();

                        $("#show_txt").text("La taille du fichier ne dépasse pas 2 Go...");

                        $("#pageMessages1").show();

                        

                        setTimeout(function() {

                            $('#pageMessages1').fadeOut('fast');

                        }, 1000);
                }

            }

        }
    });
});

</script>
<script>
function like_from_ajax(id)
{
    var like_id = id;
    var like_val = $('#text_like'+id).text();
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
        url: "<?php echo base_url(); ?>/add-like",
        type: "POST",
        data: {like_val:id,[csrfName]:csrfHash},
        cache: false,
        success: function(result){
            if(result == 1)
            {
                if(like_val == 0)
                {
                    countval1 = 1;
                    $('#text_like'+id).text(countval1);
                    $('#text_black'+id).text(countval1);
                }
                else
                {
                    countval1 = parseInt(like_val)+1;
                    $('#text_like'+id).text(countval1);
                    $('#text_black'+id).text(countval1);
                }
                $('.like_ajax').addClass('text-main');
                $('#like_id'+id).addClass('text-main');
            }
            if(result == 0)
            {
                if(like_val != 0)
                {
                    countval1 = parseInt(like_val)-1;
                    $('#text_like'+id).text(countval1);
                    $('#text_black'+id).text(countval1);
                }
                $('.like_ajax').removeClass('text-main');
                $('#like_id'+id).removeClass('text-main');
            }
        }
    });
}
var itanohMeName = <?php echo json_encode(ucwords(strtolower($detail['name']))); ?>;
var itanohMePic = <?php echo json_encode($composePic); ?>;
function post_comment_aj(id)
{
    var post_commentid = id;
    var $input = $('#post_commen' + id);
    var post_comment = $.trim($input.val());
    if(post_comment === '')
    {
        return;
    }
    var safe = $('<div>').text(post_comment).html();
    var row = '<div class="d-flex mb-2 post-comment_bx itanoh-cmt-new">' +
        '<div class="img1 me-2"><img src="' + itanohMePic + '" alt="" class="img-fluid"></div>' +
        '<div class="w-100"><div class="comment-text"><h5 class="mb-1 fs-6 fw-500">' + $('<div>').text(itanohMeName).html() + '</h5>' +
        '<p class="mb-0">' + safe + '</p></div></div></div>';
    var $list = $('#cmt-scroll' + id);
    $list.prepend(row);
    $list.scrollTop(0);
    var count_comm = parseInt($('#text_commen' + post_commentid).text(), 10) || 0;
    $('#text_commen' + post_commentid).text(count_comm + 1);
    $('#text_comment' + post_commentid).text(count_comm + 1);
    $input.val('');
    var csrfName = $('.txt_csrfname').attr('name');
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
        url: "<?php echo base_url(); ?>/add-comment",
        type: 'post',
        data: {post_commentid:post_commentid,post_comment:post_comment,[csrfName]:csrfHash},
        cache: false,
        error: function(){
            $list.find('.itanoh-cmt-new').first().remove();
            $('#text_commen' + post_commentid).text(count_comm);
            $('#text_comment' + post_commentid).text(count_comm);
            $input.val(post_comment);
        }
    });
}
function deleteStoryById(id)
{
    if(id!="")
    {
        $.ajax({
            url: "<?php echo base_url(); ?>/deleteStoryById",
            type: 'get',
            data: {id:id},
            cache: false,
            success: function(response){
                location.reload();
            },
        });
    }
}

function storyDetail(id) {
    if (id != "") {
        $.ajax({
            url: "<?php echo base_url(); ?>/storyDetail",
            type: 'get',
            data: { id: id },
            cache: false,
            dataType: 'html',

            // Show loader before request
            beforeSend: function () {
                $('#storyLoader').fadeIn();
            },

            success: function (response) {
                $('#StorySlider2').html(response);
                $('#storyModal').modal('show');
            },

            // Hide loader after request completes (both success and error)
            complete: function () {
                $('#storyLoader').fadeOut();
            },

            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    }
}


function post_comment_by_button(id)
{
    var post_comment = $('#'+id).val();
    var post_commentid = id;
    var csrfName = $('.txt_csrfname').attr('name'); 
    var csrfHash = $('.txt_csrfname').val();
    if(post_comment!="")
    {
        $.ajax({
              url: "<?php echo base_url(); ?>/add-comment",
              type: 'post',
              data: {post_commentid:post_commentid,post_comment:post_comment,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                $('#show_comm'+post_commentid).before(response);
                $('.post_comment').val('');
              },
        });
    }
}

$("body").on("keyup", ".post_comment", function(e){
    if(e.keyCode == 13)
    {
        var post_comment = $(this).val();
        var post_commentid = $(this).attr('id');
        var id = post_commentid.split('post_commen')[0];
        post_comment_by_button(id);
    }
});

var itanohCommentPicker = new EmojiButton({position:"top-end", autoHide:false, zIndex:5000});
var itanohCommentInput = null;
function itanohPutEmoji(emoji) {
    if (!itanohCommentInput) {
        return;
    }
    var el = itanohCommentInput;
    var start = typeof el.selectionStart === 'number' ? el.selectionStart : el.value.length;
    var end = typeof el.selectionEnd === 'number' ? el.selectionEnd : el.value.length;
    el.value = el.value.slice(0, start) + emoji + el.value.slice(end);
    var pos = start + emoji.length;
    try {
        el.setSelectionRange(pos, pos);
    } catch (err) {}
}
itanohCommentPicker.on('emoji', itanohPutEmoji);
document.addEventListener('focusin', function (e) {
    if (e.target.closest && e.target.closest('.emoji-picker, body > .wrapper')) {
        e.stopPropagation();
    }
}, true);
$(document).on('shown.bs.modal', '.commentModal', function () {
    $(document).off('focusin.bs.modal');
    var sc = this.querySelector('.cmt-scroll');
    if (sc) { sc.scrollTop = 0; }
});
$(document).on('mousedown', '.itanoh-cmt-emoji, .emoji-picker, body > .wrapper', function (e) {
    e.stopPropagation();
});
$(document).on('click', '.itanoh-cmt-emoji', function (e) {
    e.preventDefault();
    e.stopPropagation();
    itanohCommentInput = $(this).closest('.position-relative').find('.post_commen')[0];
    itanohCommentPicker.togglePicker(this);
});

$("body").on("keydown", ".post_commen", function(e){
    if(e.key === "Enter")
    {
        e.preventDefault();
        post_comment_aj(this.id.replace("post_commen", ""));
    }
});

var itanohCmtBusy = {};
var itanohCmtDone = {};
function itanohOldestComment(id) {
    var min = 0;
    $('#show_comm1'+id+' .post-comment_bx').each(function() {
        var n = parseInt(this.getAttribute('data-id'), 10);
        if (n && (!min || n < min)) { min = n; }
    });
    return min;
}
function itanohLoadComments(id, before) {
    if (itanohCmtBusy[id] || itanohCmtDone[id]) { return; }
    itanohCmtBusy[id] = true;
    var started = Date.now();
    var $list = $('#show_comm1'+id);
    $list.find('.itanoh-cmt-loading').remove();
    if (!before) {
        $list.html('<div class="itanoh-cmt-loading"><span></span><p>Loading comments...</p></div>');
    } else {
        $list.append('<div class="itanoh-cmt-loading is-more"><span></span><p>Loading more...</p></div>');
        var moreEl = $list.find('.itanoh-cmt-loading.is-more')[0];
        if (moreEl && moreEl.scrollIntoView) {
            moreEl.scrollIntoView({block: 'nearest'});
        }
    }
    $.ajax({
        url: "<?php echo base_url(); ?>/comment_from_ajax",
        type: 'get',
        data: {id:id, items:'1', before: before || 0},
        cache: false,
        dataType: 'html',
        success: function(result){
            var wait = Math.max(0, (before ? 280 : 120) - (Date.now() - started));
            setTimeout(function () {
                var $rows = $('<div>').html(result).children('.post-comment_bx');
                var sc = document.getElementById('cmt-scroll'+id);
                var $list = $('#show_comm1'+id);
                $list.find('.itanoh-cmt-loading').remove();
                if (!$rows.length) {
                    itanohCmtDone[id] = true;
                } else if (!before) {
                    $list.empty().append($rows);
                    if (sc) { sc.scrollTop = 0; }
                } else {
                    $list.append($rows);
                }
                if ($rows.length < 8) { itanohCmtDone[id] = true; }
                itanohCmtBusy[id] = false;
            }, wait);
        },
        error: function(){
            $('#show_comm1'+id+' .itanoh-cmt-loading').remove();
            itanohCmtBusy[id] = false;
        }
    });
}
function itanohCommentMore(el) {
    var id = String(el.id || '').replace('cmt-scroll', '');
    if (!id || itanohCmtDone[id] || itanohCmtBusy[id]) { return; }
    var canScroll = el.scrollHeight > el.clientHeight + 8;
    var nearEnd = el.scrollHeight - el.scrollTop - el.clientHeight < 48;
    if (canScroll && !nearEnd) { return; }
    if (!canScroll && el.dataset.pull !== '1') { return; }
    itanohLoadComments(id, itanohOldestComment(id));
}
function itanohCommentShell(id, title) {
    var safeTitle = $('<div>').text(title || 'Comments').html();
    return '<div class="modal fade modal1 commentModal" id="commentModal'+id+'" tabindex="-1" data-bs-focus="false">' +
        '<div class="modal-dialog"><div class="modal-content">' +
        '<div class="modal-header"><h5 class="modal-title text-center w-100">'+safeTitle+'</h5>' +
        '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>' +
        '<div class="modal-body"><div class="scrollbar cmt-scroll comment-scroll" id="cmt-scroll'+id+'"><div id="show_comm1'+id+'"><div class="itanoh-cmt-loading"><span></span><p>Loading comments...</p></div></div></div>' +
        '<div class="post-body m-0 w-100 itanoh-cmt-form"><div class="d-flex">' +
        '<div class="img1 me-2"><img src="'+itanohMePic+'" alt="" class="img-fluid"></div>' +
        '<div class="w-100 form form1"><div class="position-relative">' +
        '<input class="form-control post_commen" id="post_commen'+id+'" placeholder="Write a comment...">' +
        '<button type="button" class="itanoh-cmt-emoji" aria-label="Emoji"><i class="bi bi-emoji-smile"></i></button>' +
        '<span class="send-icon" style="top: 10px;"><a onclick="post_comment_aj(\''+id+'\')"><i class="fa fa-paper-plane" aria-hidden="true"></i></a></span>' +
        '</div><p class="text-muted fs-12 mb-0 mt-1 ms-3">Press Enter to post.</p></div></div></div></div></div></div></div>';
}
$("body").on("click", ".showCommBox", function(event){
    var showCommBoxId = $(this).attr('id');
    var id = parseInt(showCommBoxId.replace("showCommBox", ""), 10);
    if(!id){ return; }
    var $existing = $('#commentModal'+id);
    if($existing.length){
        $existing.modal('show');
        var openScroll = document.getElementById('cmt-scroll'+id);
        if (openScroll) { openScroll.scrollTop = 0; }
        return;
    }
    var title = $.trim($(this).closest('.posts-box').find('.post-header h5, .post-header a').first().text());
    var $box = $('#show_comm_box'+id);
    $box.html(itanohCommentShell(id, title));
    var $modal = $('#commentModal'+id);
    $modal.appendTo('body').modal('show');
    var scroller = document.getElementById('cmt-scroll'+id);
    if (scroller) {
        scroller.addEventListener('scroll', function(){ itanohCommentMore(scroller); });
        scroller.addEventListener('wheel', function(){ scroller.dataset.pull = '1'; itanohCommentMore(scroller); }, {passive:true});
        scroller.addEventListener('touchmove', function(){ scroller.dataset.pull = '1'; itanohCommentMore(scroller); }, {passive:true});
    }
    itanohLoadComments(id, 0);
});

function itanohTime(seconds) {
    seconds = Math.floor(seconds || 0);
    var m = Math.floor(seconds / 60);
    var s = seconds % 60;
    return m + ':' + (s < 10 ? '0' : '') + s;
}

function itanohSyncVideo(video) {
    if (!video || !video.duration || !isFinite(video.duration)) {
        return;
    }
    var card = video.closest('.itanoh-video-card');
    if (!card) {
        return;
    }
    var label = card.querySelector('.itanoh-duration');
    if (label) {
        label.textContent = itanohTime(video.duration);
    }
}

document.addEventListener('loadedmetadata', function (e) {
    if (e.target && e.target.matches && e.target.matches('.itanoh-video-card video')) {
        itanohSyncVideo(e.target);
    }
}, true);

document.addEventListener('timeupdate', function (e) {
    if (!e.target || !e.target.matches || !e.target.matches('.itanoh-video-card video')) {
        return;
    }
    var bar = e.target.closest('.itanoh-video-card').querySelector('.itanoh-video-progress i');
    if (bar && e.target.duration) {
        bar.style.width = (e.target.currentTime / e.target.duration * 100) + '%';
    }
}, true);

document.addEventListener('pause', function (e) {
    if (e.target && e.target.matches && e.target.matches('.itanoh-video-card video')) {
        e.target.closest('.itanoh-video-card').classList.remove('is-playing');
    }
}, true);

document.addEventListener('ended', function (e) {
    if (e.target && e.target.matches && e.target.matches('.itanoh-video-card video')) {
        e.target.closest('.itanoh-video-card').classList.remove('is-playing');
    }
}, true);

$(document).on('click', '.itanoh-video-card', function () {
    var video = this.querySelector('video');
    if (!video) {
        return;
    }
    if (video.paused) {
        $('.itanoh-video-card video').each(function () {
            if (this !== video) {
                this.pause();
            }
        });
        if (video.readyState < 2) {
            video.preload = 'auto';
            video.load();
        }
        var card = this;
        var playing = video.play();
        card.classList.add('is-playing');
        if (playing && playing.catch) {
            playing.catch(function () {
                card.classList.remove('is-playing');
            });
        }
    } else {
        video.pause();
        this.classList.remove('is-playing');
    }
});
$("body").on("click", ".delete_post", function(event){
    var id = $(this).val();
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
          url: "<?php echo base_url(); ?>/delte-post",
          type: 'post',
          data: {id:id,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            if(response != 0)
            {
                $('#div'+response).hide();
                $('.commentModal ').modal('hide');
                $('#pageMessages4').show();
                setTimeout(function() {
                    $('#pageMessages4').fadeOut('fast');
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.success("", "type de fichier invalide"); 
                }, 1000);
            }
          },
    });

});

$("body").on("click", ".editPost", function(event){
    var id = $(this).val();
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
        url: "<?php echo base_url(); ?>/get-group-post-detail",
        type: 'post',
        data: {group_id:id,[csrfName]:csrfHash},
        cache: false,
        // dataType:'html',
        success: function(response){
            $('#myModal').html(response);
            $('#myModal').modal('show');
        },
    });
});


    $("document").ready(function(){


        //$("#show_add").hide();
        $('.add_friend').click(function(){
            var $this = $(this);
            var friend_id = $(this).val();
            var req_sent = '#req_sent'+friend_id;
            var delete_req = '#delete_req'+friend_id;
            var add_friend = '#add_friend'+friend_id;
            var remove_frnd = '#remove_frnd'+friend_id;

            $.ajax({
                url: "<?php echo base_url(); ?>/add-friend",
                type: "GET",
                data: {friend_id:friend_id},
                cache: false,
                success: function(result){
                    if(result == 1)
                    {
                        $(req_sent).show();
                        $(delete_req).show();
                        $(add_friend).hide();
                        $(remove_frnd).hide();
                    }
                }
            });
        });

        $('.confirm_req').click(function(){
            var confirm_id = $(this).val();

            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                    url: "<?php echo base_url(); ?>/request-confirm",
                    type: "GET",
                    data: {confirm_id:confirm_id,[csrfName]: csrfHash
                    },
                    cache: false,
                    success: function(result){
                        $("#del_frnd"+confirm_id).hide();
                    }
            });
        });

        $('.remove_frnd').click(function(){
            var remove_friend = $(this).val();
            var id_n = this.id;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            var friend_id = $(this).val();

            var req_sent = '#req_sent'+friend_id;
            var delete_req = '#delete_req'+friend_id;
            var add_friend = '#add_friend'+friend_id;
            var remove_frnd = '#remove_frnd'+friend_id;
            
            $.ajax({
                url:"<?php echo base_url();?>/remove-friend",
                type: "get",
                data: {remove_friend:friend_id,[csrfName]: csrfHash},
                cache: false,
                success: function(result){
                    $('#re_hide'+friend_id).hide();
                }
                });
            
        });

        $('.delete_req').click(function(){
            var delete_req = $(this).val();
            var id_n = this.id;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();

            $.ajax({
                url:"<?php echo base_url();?>/delete-request",
                type: "get",
                data: {delete_req:delete_req,[csrfName]: csrfHash},
                cache: false,
                success: function(result){
                    console.log(result);
                   $('#del_frnd'+id_n).hide();
                }
            });
        });
        
        $('.delete_req1').click(function(){

            var delete_req = $(this).val();
            var $this = $(this);

            var friend_id = $(this).val();

            var hide_request = '#de'+friend_id;
            var add_frd = '#add'+friend_id;

            value = $(hide_request).text();



            var req_sent = '#req_sent'+friend_id;
            var delete_req1 = '#delete_req'+friend_id;
            var add_friend = '#add_friend'+friend_id;
            var remove_frnd = '#remove_frnd'+friend_id;

            

            $.ajax({
                url:"<?php echo base_url();?>/delete-request",
                type: "GET",
                data: {delete_req:delete_req},
                cache: false,
                success: function(result){

                    if(result == 1)
                    {
                        $(req_sent).hide();
                        $(delete_req1).hide();
                        $(add_friend).show();
                        $(remove_frnd).show();
                    }
                }
            });
        });
        
    });
    function getContrastingColor(hex) {
        // Convert hex to RGB
        var r = parseInt(hex.substr(1,2),16);
        var g = parseInt(hex.substr(3,2),16);
        var b = parseInt(hex.substr(5,2),16);
        // Calculate brightness
        var brightness = (r*299 + g*587 + b*114) / 1000;
        return (brightness > 125) ? '#000000' : '#FFFFFF';
    }

</script>
<?php include 'include/footer.php';?>