<?php



namespace Config;



// Create a new instance of our RouteCollection class.

$routes = Services::routes();



/*

 * --------------------------------------------------------------------

 * Router Setup

 * --------------------------------------------------------------------

 */

$routes->setDefaultNamespace('App\Controllers');

$routes->setDefaultController('Home');

$routes->setDefaultMethod('index');

$routes->setTranslateURIDashes(false);

$routes->set404Override();

// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps

// where controller filters or CSRF protection are bypassed.

// If you don't want to define all routes, please use the Auto Routing (Improved).

// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.

// $routes->setAutoRoute(false);



/*

 * --------------------------------------------------------------------

 * Route Definitions

 * --------------------------------------------------------------------

 */



// We get a performance increase by specifying the default

// route since we don't have to scan directories.

$routes->get('/', 'Home::login');



use App\Controllers\Home;

use App\Controllers\PostController;

use App\Controllers\PhotoController;

use App\Controllers\ChatController;

use App\Controllers\AdminController;

use App\Controllers\ProductController;

use App\Controllers\ShippingController;

use App\Controllers\OrderController;

use App\Controllers\StripeController;

use App\Controllers\VideoController;

use App\Controllers\LiveStreaming;

use App\Controllers\CommentController;

use App\Controllers\GroupController;

use App\Controllers\UserlistController;

use App\Controllers\GrouplistController;

use App\Controllers\EventController;

use App\Controllers\EventsController;

use App\Controllers\AudioController;
use App\Controllers\homeSet;
use App\Controllers\StoryController;

use App\Controllers\NotificationController;



$routes->get('signup',[Home::class,'signup'],['namespace' => 'signup']);

$routes->post('dosignup',[Home::class,'dosignup']);


$routes->post('/get-states',[Home::class,'getStates']);
$routes->post('/get-cities',[Home::class,'getCities']);

$routes->get('login',[Home::class,'login']);

/*------story-------*/
$routes->get('create-story',[StoryController::class,'create_story']);
$routes->get('add-story',[StoryController::class,'add_story']);
$routes->post('submit-story',[StoryController::class,'submit_story']);
$routes->post('submitstory',[StoryController::class,'submitstory']);
$routes->post('submit-text-story',[StoryController::class,'submit_text_story']);
$routes->get('get-story',[StoryController::class,'get_story']);
$routes->get('view-story/(:any)',[StoryController::class,'view_story']);
$routes->get('storyDetail',[StoryController::class,'storyDetail']);
$routes->post('add-story-reaction',[StoryController::class,'add_story_reaction']);
$routes->post('add-story-comment',[StoryController::class,'add_story_comment']);
$routes->post('post-story-comment',[StoryController::class,'post_story_comment']);
$routes->post('send-story-to-friends',[StoryController::class,'send_story_to_friends']);
$routes->get('story-live-comments',[StoryController::class,'story_live_comments']);
$routes->get('story-comments',[StoryController::class,'story_comments']);
$routes->post('delete-story-comment',[StoryController::class,'delete_story_comment']);
$routes->post('add-story-comment-reaction',[StoryController::class,'add_story_comment_reaction']);
$routes->get('story-view',[StoryController::class,'story_view']);
$routes->get('deleteStoryById',[StoryController::class,'deleteStoryById']);

$routes->post('submit-video-story',[StoryController::class,'submit_video_story']);
/*----story---------*/

$routes->get('user-activity',[Home::class,'user_activity']);
$routes->get('update-login-time',[Home::class,'update_login_time']);

$routes->post('dologin',[Home::class,'dologin']);

$routes->get('get-verify-status',[Home::class,'get_verify_status']);
$routes->get('send-verify-mail',[Home::class,'get_verify_mail']);
$routes->get('activate-account/(:any)',[Home::class,'activate_account']);


$routes->get('home',[Home::class,'home']);

$routes->get('delete-data/(:id)',[Home::class,'delete_data']);

$routes->get('orphane',[Home::class,'orphane']);



$routes->get('logout',[Home::class,'logout']);



$routes->post('loginwithocean',[Home::class,'loginwithocean']);

$routes->post('signupwithocean',[Home::class,'signupwithocean']);





$routes->get('profile',[Home::class,'profile']);
$routes->get('remove-hobby',[Home::class,'remove_hobby']);

$routes->post('add-education',[Home::class,'add_education']);
$routes->post('add-work',[Home::class,'add_work']);

$routes->get('remove-work',[Home::class,'remove_work']);
$routes->get('remove-education',[Home::class,'remove_education']);

$routes->post('profile-pic',[Home::class,'profile_pic']);

$routes->post('cover-pic',[Home::class,'cover_pic']); 

$routes->post('profile',[Home::class,'profileupdate']);



$routes->get('setting',[Home::class,'setting']);

$routes->post('setting',[Home::class,'updatesetting']);

$routes->post('update-account-privacy',[Home::class,'update_account_privacy']);



$routes->post('checksetting',[Home::class,'checkpassword']);

$routes->get('friends',[Home::class,'peope_may_know']);
$routes->get('load_more_friends',[Home::class,'load_more_friends']);
$routes->get('load_more_sidebar_friends',[Home::class,'load_more_sidebar_friends']);
$routes->get('search_sidebar_friends',[Home::class,'search_sidebar_friends']);

$routes->get('friend-list',[Home::class,'friend_list']);



$routes->get('add-friend',[Home::class,'add_friend']);

$routes->get('request-confirm',[Home::class,'request_confirm']);

$routes->post('unfriend-request',[Home::class,'unfriend_request']);


$routes->get('search-friend',[Home::class,'search_friend']);

$routes->get('remove-friend',[Home::class,'remove_friend']);

$routes->get('delete-request',[Home::class,'delete_request']);

$routes->get('remove-request',[Home::class,'remove_request']);

$routes->post('add-hobby',[Home::class,'add_hobby']);

//$routes->post('add-bio',[Home::class,'add_bio']);

$routes->get('forget-password',[Home::class,'forget_password']);

$routes->post('forget-password',[Home::class,'send_link']);

$routes->get('reset-code',[Home::class,'reset_code']);

$routes->post('reset-code',[Home::class,'reset_password']);

$routes->get('reset-password',[Home::class,'change_password']);

$routes->post('reset-password',[Home::class,'set_password']);

$routes->post('add-post',[PostController::class,'add_post']);

$routes->get('share-event',[PostController::class,'share_event']);

$routes->get('notify',[PostController::class,'notify']);

$routes->post('add-like',[PostController::class,'add_like']);
$routes->post('get-post-likes',[PostController::class,'get_post_likes']);
$routes->get('get-post-likes',[PostController::class,'get_post_likes']);

$routes->post('delete-img',[PostController::class,'delete_img']);

$routes->post('edit-post',[PostController::class,'edit_post']);

$routes->post('edit-group-post',[PostController::class,'edit_group_post']);

//$routes->post('add-comment',[PostController::class,'add_comment']);

$routes->post('show-notification',[PostController::class,'show_notification']);

$routes->post('message-read',[PostController::class,'message_read']);

$routes->post('post-read',[PostController::class,'post_read']);

$routes->post('delte-post',[PostController::class,'delete_post']);

$routes->post('request-read',[PostController::class,'request_read']);

$routes->get('photos',[PhotoController::class,'photos']);

$routes->post('read-all',[PostController::class,'read_all_notification']);

$routes->post('chat-message',[ChatController::class,'chat_message']);

$routes->post('add-chat',[ChatController::class,'add_chat']);

$routes->post('show-chat',[ChatController::class,'show_chat']);

$routes->get('add-new-chat/(:any)',[ChatController::class,'add_new_chat']);

$routes->post('add-chat',[ChatController::class,'add_chat']);

$routes->post('show-chat',[ChatController::class,'show_chat']);



$routes->get('get-new-msg-notification',[ChatController::class,'get_new_msg_notification']);



$routes->get('chats',[ChatController::class,'all_chats']);

$routes->get('chats/(:any)',[ChatController::class,'all_chats']);
$routes->get('load_more_chat_list',[ChatController::class,'load_more_chat_list']);
$routes->get('search_chat_friends',[ChatController::class,'search_chat_friends']);

$routes->get('chat-list',[ChatController::class,'chat_list']);

$routes->get('chat-page',[ChatController::class,'chat_page']);

$routes->get('chatpage-interval',[ChatController::class,'chatpage_interval']);

$routes->get('default-chat',[ChatController::class,'default_chat']);

$routes->get('load-old-messages',[ChatController::class,'load_old_messages']);

$routes->get('user-chat',[ChatController::class,'user_chat']);

$routes->post('chat-image',[ChatController::class,'chat_image']);

$routes->get('comment_from_ajax',[CommentController::class,'comment_from_ajax']);
$routes->post('add-comment-reaction',[CommentController::class,'add_comment_reaction']);
$routes->post('delete-comment',[CommentController::class,'delete_comment']);
$routes->get('mention-friends',[CommentController::class,'mention_friends']);

$routes->get('msg-notification',[ChatController::class,'msg_notification']);

$routes->get('get-msg-time-date',[ChatController::class,'get_msg_time_date']);



$routes->get('events',[EventsController::class,'index']);
$routes->get('event/(:num)',[EventsController::class,'event_page']);
$routes->get('get-event-detail',[EventsController::class,'detail']);


$routes->get('get-conference-button-detail',[Home::class,'get_conference_button_detail']);

$routes->get('audios',[AudioController::class,'audios']);
$routes->get('audio-download',[AudioController::class,'audio_download']);
$routes->get('admin/delete-audio',[AudioController::class,'delete_audio']);



/*admin pages*/

$routes->get('admin/',[AdminController::class,'login']);

$routes->post('admin/logincheck',[AdminController::class,'logincheck']);

$routes->get('admin/home',[AdminController::class,'home']);

$routes->get('admin/logout',[AdminController::class,'logoutadmin']);

$routes->get('admin/profile',[AdminController::class,'profile']);

$routes->post('admin/profile',[AdminController::class,'profile_update']);

$routes->get('admin/change-password',[AdminController::class,'change_password']);

$routes->post('admin/change-password',[AdminController::class,'update_password']);

$routes->post('admin/match-password',[AdminController::class,'match_password']);

$routes->get('admin/add-category',[ProductController::class,'add_category']);

$routes->post('admin/add-category',[ProductController::class,'save_category']);

$routes->get('admin/category',[ProductController::class,'category']);

$routes->get('admin/category/(:num)',[ProductController::class,'update_category']);

$routes->post('admin/edit-category',[ProductController::class,'edit_category']);

$routes->get('admin/delete-category',[ProductController::class,'delete_category']);

$routes->get('admin/add-product',[ProductController::class,'add_product']);

$routes->post('admin/add-product',[ProductController::class,'save_product']);

$routes->get('admin/edit-product/(:num)',[ProductController::class,'edit_product']);

$routes->post('admin/edit-product/',[ProductController::class,'update_product']);

$routes->get('admin/product',[ProductController::class,'product_list']); 

$routes->get('admin/delete-product/',[ProductController::class,'delete_product']);

$routes->get('admin/delete-product-img/',[ProductController::class,'delete_product_img']);

$routes->get('admin/shipping',[ShippingController::class,'shipping_list']);

$routes->get('admin/get-product',[ShippingController::class,'get_product']);

$routes->get('admin/get-city',[ShippingController::class,'get_city']);

$routes->post('admin/add-shipping',[ShippingController::class,'add_shipping']);

$routes->post('admin/add-shippingvalue',[ShippingController::class,'add_shippingvalue']);

$routes->post('admin/get-shipping',[ShippingController::class,'get_shipping']);

$routes->post('admin/shipping-status',[AdminController::class,'shipping_status']);



$routes->post('admin/rest-world',[ShippingController::class,'rest_world']);

$routes->get('/admin/customer-order',[AdminController::class,'customer_order']);

$routes->get('/admin/video',[VideoController::class,'video_list']);

$routes->get('/admin/reported_post/(:num)',[AdminController::class,'reported_post']);
$routes->post('/admin/ignore-report',[AdminController::class,'ignore_report']);
$routes->get('/admin/delete-report',[AdminController::class,'delete_report']);

$routes->get('/admin/add-video',[VideoController::class,'add_video']);

$routes->get('/admin/vimeo-video',[VideoController::class,'vimeo_video']);
$routes->post('/admin/vimeo-video',[VideoController::class,'vimeo_video']);

$routes->post('/admin/save-video',[VideoController::class,'save_video']);

$routes->get('/admin/edit-video/(:num)',[VideoController::class,'edit_video']);

$routes->post('/admin/update-video/',[VideoController::class,'update_video']);

$routes->get('/admin/delete-video/',[VideoController::class,'delete_video']);

$routes->get('admin/video-upload', 'VideoController::video_upload');
//$routes->get('admin/video-upload',[homeSet::class,'video_upload']);
//$routes->get('admin/upload_video1',[homeSet::class,'upload_video']);
$routes->post('admin/upload_video1',[VideoController::class,'upload_video']);



$routes->get('/admin/user-list/',[UserlistController::class,'user_list']);

$routes->get('/admin/user-detail/(:num)',[UserlistController::class,'user_detail']); 

$routes->get('/admin/user-post/(:num)',[UserlistController::class,'user_post']); 

$routes->post('admin/delete-user',[UserlistController::class,'delete_user']);

$routes->get('/admin/load_more_post',[UserlistController::class,'load_more_post']); 


$routes->get('/admin/group-list/',[GrouplistController::class,'group_list']);

$routes->get('admin/delete-post',[UserlistController::class,'delete_post']);



$routes->get('admin/comment_from_ajax',[UserlistController::class,'comment_from_ajax']);



$routes->post('/admin/userstatus/',[UserlistController::class,'userstatus']);

$routes->post('/admin/groupstatus/',[GrouplistController::class,'groupstatus']);

$routes->get('/admin/group-detail/(:num)',[GrouplistController::class,'group_detail']);

$routes->get('/admin/audio-list/',[AudioController::class,'audio_list']);

$routes->get('/admin/add-audio/',[AudioController::class,'add_audio']);

$routes->post('/admin/save-audio/',[AudioController::class,'save_audio']);

$routes->get('/admin/audio-detail/(:num)',[AudioController::class,'audio_detail']);

$routes->post('/admin/update-audio',[AudioController::class,'update_audio']);

$routes->post('/admin/audio-status',[AudioController::class,'audio_status']);


$routes->get('/admin/events/',[EventController::class,'events']);

$routes->get('/admin/add-event/',[EventController::class,'add_event']);

$routes->post('/admin/save-event/',[EventController::class,'save_event']);

$routes->get('/admin/edit-event/(:num)',[EventController::class,'edit_event']);

$routes->post('/admin/update-event/',[EventController::class,'update_event']);

$routes->get('/admin/delete-event',[EventController::class,'delete_event']);

$routes->get('/admin/conference-button-hide-show',[AdminController::class,'conference_button_hide_show']);

$routes->get('/admin/visitor-stats',[AdminController::class,'getVisitorStats']);
$routes->get('/admin/get-user-visit-data',[AdminController::class,'country_wise_visitor']);

$routes->get('/admin/add-notification',[NotificationController::class,'addNotification']);

$routes->get('/admin/notifications',[NotificationController::class,'index']);
$routes->post('/admin/upload-editor-image',[NotificationController::class,'uploadEditorImage']);
$routes->post('/admin/save-notification',[NotificationController::class,'saveNotification']);
$routes->get('/admin/notification-progress/(:num)',[NotificationController::class,'progress']);

$routes->post('admin/notifications/send/(:num)', 'NotificationController::send/$1');
$routes->post('admin/notifications/resend/(:num)', 'NotificationController::resend/$1');
$routes->post('admin/notifications/send_remaining/(:num)', 'NotificationController::sendRemaining/$1');
$routes->get('admin/notifications/poll/(:num)', 'NotificationController::poll/$1');

/*admin pages*/



//$routes->get('/test-page',[Stripe::class,'index']);



//$routes->post('add-comment',[PostController/add_comment]);

$routes->post('add-comment', [PostController::class,'add_comment']);

$routes->get('get-metadata', [PostController::class,'get_metadata']);





/*market place*/

$routes->get('marketplace',[ProductController::class,'marketplace']);

$routes->get('product/(:num)',[ProductController::class,'product_details']);

$routes->post('remove-cart',[ProductController::class,'remove_cart']);

$routes->post('update-cart',[ProductController::class,'update_cart']);

$routes->get('cart',[ProductController::class,'viewcart']);

$routes->post('cart',[ProductController::class,'addtocart']);

$routes->get('checkout',[ProductController::class,'checkout']);

$routes->post('checkout',[ProductController::class,'checkout']);

$routes->post('get-state',[ProductController::class,'get_state']);

$routes->post('get-city',[ProductController::class,'get_city']);

$routes->post('save-order',[ProductController::class,'save_order']);

$routes->get('order',[ProductController::class,'order_page']);
$routes->get('my-orders',[ProductController::class,'order_page']);

$routes->get('live-stream',[LiveStreaming::class,'live_stream']);
$routes->post('livestream-comment',[LiveStreaming::class,'livestream_comment']);

$routes->post('admin/stream-comment',[LiveStreaming::class,'stream_comment']);

$routes->post('video-comment',[LiveStreaming::class,'video_comment']);

$routes->get('videos',[VideoController::class,'videos']);

$routes->post('get-vimeo-video',[VideoController::class,'get_vimeo_video']);

$routes->get('video/(:num)',[VideoController::class,'video_page']);

$routes->get('get-video-detail',[VideoController::class,'video_detail']);

$routes->get('share-video',[PostController::class,'share_video']);

$routes->post('video_like',[VideoController::class,'video_like']);

$routes->post('video_comment',[VideoController::class,'video_comment']);

$routes->post('add-videocomment',[VideoController::class,'add_videocomment']);



$routes->get('navdynamic',[LiveStreaming::class,'navdynamic']);

$routes->get('mail',[StripeController::class,'mail']);

$routes->post('send-data',[StripeController::class,'senddata']);
$routes->get('send-data',[StripeController::class,'senddata']);

$routes->get('admin/livestreaming',[LiveStreaming::class,'livestreaming']);

$routes->get('live-streaming',[LiveStreaming::class,'live_streaming']);




$routes->get('admin/add-streaming',[LiveStreaming::class,'add_streaming']);
$routes->post('admin/do_add_restream',[LiveStreaming::class,'do_add_restream']);
$routes->post('admin/update_add_restream',[LiveStreaming::class,'update_add_restream']);


$routes->get('admin/go-live',[LiveStreaming::class,'go_live']);
$routes->get('admin/go-live-view',[LiveStreaming::class,'go_liveview']);

$routes->get('admin/restream-live/(:num)',[LiveStreaming::class,'restream_live']);







$routes->get('admin/restream-live/(:num)',[LiveStreaming::class,'restream_live']);

$routes->get('admin/streaming',[LiveStreaming::class,'streaming']);

$routes->get('admin/add_agora_live_streaming',[LiveStreaming::class,'add_agora_live_streaming']);

$routes->get('admin/get_live_streaming',[LiveStreaming::class,'get_live_streaming']);

$routes->post('admin/stream-comment',[LiveStreaming::class,'stream_comment']);

$routes->get('admin/get_viewer_list',[LiveStreaming::class,'get_viewer_list']);

$routes->get('admin/admin_get_streaming_comment',[LiveStreaming::class,'admin_get_streaming_comment']);

$routes->get('get_streaming_comment',[LiveStreaming::class,'get_streaming_comment']);

$routes->post('like_streaming',[LiveStreaming::class,'like_streaming']);

$routes->post('get_streaming_view',[LiveStreaming::class,'get_streaming_view']);

$routes->post('get_videopage_comment',[VideoController::class,'get_videopage_comment']);

$routes->get('admin/go_live_status',[LiveStreaming::class,'go_live_status']);

$routes->get('admin/edit-livestream/(:num)',[LiveStreaming::class,'edit_livestream']);

$routes->post('admin/edit-stream/',[LiveStreaming::class,'edit_stream']);

$routes->get('admin/delete-livestream/',[LiveStreaming::class,'delete_livestream']);



$routes->get("stripe", "ProductController::stripe");

$routes->get('payment-success',[ProductController::class,'payment_succuess']);
$routes->get('payment-success/(:num)',[ProductController::class,'payment_succuess']);
$routes->get('thank-you',[ProductController::class,'payment_succuess']);
$routes->get('thank-you/(:num)',[ProductController::class,'payment_succuess']);

/*market place*/



/*payment*/

/*payment*/



/*ajax load*/

$routes->get('load_chat',[ChatController::class,'load_chat']);

/*ajax load*/



/*--------group---------*/

$routes->post("add-group",[GroupController::class,'add_group']);

$routes->get("group-info/(:num)",[GroupController::class,'group_detail']);

$routes->get("leave-group",[GroupController::class,'leave_group']);



$routes->get("creategroup",[GroupController::class,'creategroup']);

$routes->get("group",[GroupController::class,'group']);

$routes->get('reject-invitation',[GroupController::class,'reject_invitation']);

$routes->get('accept-invitation',[GroupController::class,'accept_invitation']);

$routes->get('accept-group-request',[GroupController::class,'accept_group_request']);

$routes->get('reject-group-request',[GroupController::class,'reject_group_request']);

$routes->get('join-group',[GroupController::class,'join_group']);

$routes->get("load_more_group",[GroupController::class,'load_more_group']);



$routes->post('update-group-setting',[GroupController::class,'update_group_setting']);



$routes->post("update-group-cover",[GroupController::class,'update_group_cover']);

$routes->post("get-group-detail",[GroupController::class,'get_group_detail']);

$routes->post("update-group-detail",[GroupController::class,'update_group_detail']);



$routes->get("get-members-list",[GroupController::class,'get_members_list']);

$routes->get("load_more_group_post",[GroupController::class,'load_more_group_post']);



$routes->get("load_more_post",[PostController::class,'load_more_post']);
$routes->get("load_more_profile_post",[PostController::class,'load_more_profile_post']);
$routes->post("submit-report",[PostController::class,'submit_report']);

$routes->get('load_group_media',[GroupController::class,'load_group_media']);

$routes->get('group-media/(:num)',[GroupController::class,'group_media']);

$routes->post('get-group-post-detail',[GroupController::class,'get_group_post_detail']);



$routes->get('get_timezone',[GroupController::class,'get_timezone']);



/*====test=======*/



$routes->get('img',[PostController::class,'test_img']);

$routes->post('test-img-upload',[PostController::class,'test_img_upload']);



/*--------group---------*/



$routes->get('deleted-profile',[Home::class,'deleted_profile']);

$routes->get('(:any)', [Home::class,'friends_profile/$1']);



/*

 * --------------------------------------------------------------------

 * Additional Routing

 * --------------------------------------------------------------------

 *

 * There will often be times that you need additional routing and you

 * need it to be able to override any defaults in this file. Environment

 * based routes is one such time. require() additional route files here

 * to make that happen.

 *

 * You will have access to the $routes object within that file without

 * needing to reload it.

 */

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {

    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';

}