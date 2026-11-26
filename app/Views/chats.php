<?php include 'include/header.php';?> 
    <style type="text/css">
        .msgDiv{
            cursor: pointer;
        }
        .date_time{
            font-size: 12px;
            display: none;
        }
        .card-body {
          height: 500px;
          overflow-y: auto;
        }
    </style>
    <div class="d-flex flex-wrap">
        <div class="d-block d-lg-none">
            <?php include 'include/sidebar.php';?>
        </div>

        <div class="chat-lists">
            <div>
                <div class="d-flex align-items-center mb-3">
                    <div class="w-100">
                        <h5 class="mb-0">Discussions</h5>
                    </div>
                    <div class="ms-2 d-block d-lg-none">
                        <a href="javascript:void(0);" class="chat-toggle link"><i class="fa-solid fa-times"></i></a>
                    </div>
                </div>
                <div class="search">
                    <input type="text" id="srch_friend" class="form-control srch_frnd" placeholder="Search" fdprocessedid="7o5ggc">
                    <i class="fa-solid fa-search icon"></i>
                     <a href="javascript:void(0);" class="bar-toggle d-block d-lg-none"><i class="fa-solid fa-bars"></i></a>
                    <div id="show_searh" class="scrollbar" style="display: none;">
                    </div>
                </div>
            </div>

            <div class="chat-lists-body scrollbar" id="chatList">
                <?php
                $url = service('uri');
                $base = base_url() . '/chats/';
                $current_user = str_replace($base,"",$url);
                if(!empty($friend_list))
                {
                    foreach($friend_list as $val1)
                    {
                        if($val1->profile_pic == null)
                        {
                            $img = base_url().'/assets/images/user.jpg';
                        }
                        else
                        {
                            $img = base_url().'/'.$val1->profile_pic;
                        }
                        $n='';
                        if(isset($val1->unread_msg) && $val1->unread_msg !="" && $val1->unread_msg !=0) 
                        {
                            $n = 'active';
                        }
                        $uri = current_url(); // Get full current URL
                        $lastParam = basename($uri); 
                        $pera = esc($lastParam);
                        $c = md5($val1->user_id);
                        $act = "";
                        if($c==$pera)
                        {
                           $act = 'active'; 
                        }
                ?>
                <div id="chats<?php echo $val1->user_id;?>" >
                    <a href="<?php echo base_url(); ?>/chats/<?php echo md5($val1->user_id); ?>" >
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <div class="chat-friend d-flex align-items-center <?php echo $act; ?> <?php echo md5($val1->user_id); ?> <?php if(isset($chat_user_id) && ((md5($val1->user_id) == $chat_user_id))){ echo 'active-chat'; }?> <?php echo $n; ?>" id="chat_friend<?php echo $val1->user_id;?>">
                        <div class="img1">
                            <img src="<?php echo $img;?>" class="img-fluid user" alt=""> 
                            <?php if($val1->login_status == 'Active'){ ?>
                            <i class="fa-solid fa-circle"></i>
                            <?php } ?>       
                        </div>
                        <div class="c-right">
                            <p class="fw-500 mb-0 text-black"><?php echo ucwords(strtolower($val1->name)); if(isset($val1->unread_msg) && $val1->unread_msg!=0){ ?> <span class="badge bg-info"><?php echo $val1->unread_msg; ?></span><?php } ?></p>
                            <p><?php echo $val1->lastmsg; ?></p>
                        </div>
                    </div>
                    </a>
                </div>
                <?php } } else{ "Pas d'ami!"; } ?>
            </div>
        </div>

        <div class="w-100 d-block d-lg-none mt-3">
            <div class="container-fluid text-end">
                <a href="javascript:void(0);" class="chat-toggle btn btn1"><i class="fa-solid fa-bars"></i> Toutes les discussions</a>
            </div>
        </div>

        <?php
        if(isset($chat_user_id) && $chat_user_id!="")
        {
        ?>
        <input type="hidden" id="code" value="<?php echo $chat_user_id; ?>"> 
        <div class="content w-100 chat-content">
            <div class="card card1 h-100">
                <div id="opn_chat" class=""></div>
                <div class="card-footer border-top-0" id="textara_chat">
                    <div class="position-relative send-input">
                        <div data-emojiarea data-type="unicode" data-global-picker="false" class="position-relative">
                            <div class="emoji-button comment-emoji">&#x1f604;</div>
                            <div class="filearray">  
                            </div>
                            <input class="form-control chat_textarea" id="" onkeydown="submit_chaat(this)"  placeholder="Send" style="padding-right: 100px;">
                            <div class="d-flex send-icon">
                                <span class="order-1"><a onclick="submit_chat_by_button();"><i class="fa fa-paper-plane" aria-hidden="true"></i></a></span>
                                <form method="post" id="form_img" enctype="multipart/form-data" accept-charset="utf-8">
                                    <label class="fw-500">
                                        <i class="fa-regular fa-images text-main fs-5 align-middle me-2"></i>
                                        <input type="file" class="d-none" name="chat_img[]"  multiple="multiple" id="chat_img" accept="image/*">
                                        <input type="hidden" id="us_id" name="us_id">
                                    </label>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }else{ ?>
        <div class="content w-100 chat-content">
            <div class="card card1 h-100">
                <div>
                    <center><i class="fa-solid fa-comments" style="font-size: 100px;margin-top:15%"></i></center>
                </div>
            </div>
        </div>
        <?php }?>
        <div class="chat-profile d-none d-xl-block">
            <div class="scrollbar h-100">
               <div id="profile_data"></div>
            </div>
        </div>

        <div class="d-block d-lg-none">
            <div class="message-box">
                <div class="scrollbar">
                    <div class="inner">
                        <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>
                        <?php include('friend-list.php'); ?>      
                    </div>
                </div>
            </div>
        </div>
    </div>
<script type="text/javascript">

    const button = document.querySelector('.emoji-button');
    const picker = new EmojiButton({
        position: 'auto'
      });
    picker.on('emoji', emoji => {
        document.querySelector('.chat_textarea').value += emoji;
      });
    button.addEventListener('click', () => {
      picker.togglePicker(button);
    });

</script>
<script type="text/javascript">
<?php
    if(isset($chat_user_id) && $chat_user_id!="")
    {
    ?>
    jQuery(document).ready(function() {
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        var id = $('.chat-friend').attr('id');
        var code = $('#code').val();
        $('.'+code).addClass('active');
        $.ajax({
            url: "<?php echo base_url(); ?>/default-chat",
            type: 'get',
            data: {id:id,code:code,[csrfName]:csrfHash},
            cache: false,
            success: function(response){
                var res = JSON.parse(response);
                $('#textara_chat').show();
                $('#opn_chat').html(res.html);
                bindScrollToCardBody();
                $('#profile_data').html(res.profile);
                $('.chat_textarea').prop('id',res.id);
                
                $('#us_id').val(res.id);
                $('.card-body').scrollTop($('.card-body')[0].scrollHeight);
            },
        });
    });
<?php } ?>
    $("#chat_img").on('change',function(){
        var is_upload = 0;
        var files = $('#chat_img')[0].files;
        var file_size = this.files[0].size;

        $(".filearray").empty();//you can remove this code if you want previous user input
        var file_type = this.files[0].type;
        var validImageTypes = ["image/gif","image/jpeg","image/png","image/jpg"];
        if (!validImageTypes.includes(file_type))
        {}
        else
        {
            for(let i=0;i<this.files.length;++i){
                let filereader = new FileReader();
                let $img=jQuery.parseHTML("<img src='' class='preview_imgs'> <a href='javascript:void(0);' onclick='chat_image();' name='chat_image' id='chat_image' class='btn btn1 ms-2 mt-2'>Envoyer l'image</a>");
                filereader.onload = function(){
                    $img[0].src=this.result;
                };
                filereader.readAsDataURL(this.files[i]);

                $(".card-body").append($img);
                $('.card-body').scrollTop($('.card-body')[0].scrollHeight);
            }
        }  
    });

    function chat_image() {
        var formData = new FormData($("#form_img")[0]);
        var code = $('#code').val();
        formData.append('code',code)
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();

        formData.append([csrfName],csrfHash);
        $.ajax({
            url : "<?php echo base_url(); ?>/chat-image",
            //dataType : 'json',
            type : 'POST',
            data : formData,
            contentType : false,
            processData : false,
            success: function(resp) {
            $('.preview_imgs').hide();
            $('#chat_image').hide();
            $('.card-body').append(resp);  
            }
        });
    }
    
    function submit_chat_by_button()
    {
        var id = $('.chat_textarea').attr('id');
        var chat_txt = $('#'+id).val();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        if(chat_txt!="")
        {
            $.ajax({
              url: "<?php echo base_url(); ?>/user-chat",
              type: 'get',
              data: {id:id,chat_txt:chat_txt,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                var res = JSON.parse(response);
                $('#chats'+id).remove();
                $('.chat-lists-body').prepend(res.chat_data);
                $('.card-body').append(res.html);
                $('.chat_textarea').val('');
                $('.card-body').scrollTop($('.card-body')[0].scrollHeight);
              },
            });
        }
    }

    function submit_chaat(ele) {
        if(event.key === 'Enter') {
            var chat_txt = ele.value;
            var id = ele.id;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
              url: "<?php echo base_url(); ?>/user-chat",
              type: 'get',
              data: {id:id,chat_txt:chat_txt,[csrfName]:csrfHash},
              cache: false,
              success: function(response){
                var res = JSON.parse(response);
                $('#chats'+id).remove();
                $('.chat-lists-body').prepend(res.chat_data);
                $('.card-body').append(res.html);
                $('.chat_textarea').val('');
                $('.card-body').scrollTop($('.card-body')[0].scrollHeight);
              },
            });
        }
    }

    $('#srch_friend').keyup(function(){
        var keyword = $('#srch_friend').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/search-friend",
            type: "get",
            data: {keyword:keyword},
            cache: false,
            success: function(result)
            {
                $('#show_searh').show();
                data = jQuery.parseJSON(result);
                var html_to_append = '';
                $.each(data, function(i, item) {
                    if(item.profile_pic == null)
                    {
                        html_to_append += '<div class="pages-box d-flex align-items-center">'+
                            '<a href="'+item.username+'"><div class="me-3">'+
                                '<img src="<?php echo base_url(); ?>/assets/images/user.jpg" class="img-fluid user" alt="">'+
                            '</div></a>'+
                            '<a href="'+item.username+'"><div class="w-100">'+
                                '<h6 class="mb-0 fw-normal"> '+item.name+'</h6>'+
                            '</div></a></div>';
                    }
                    else
                    {
                        html_to_append += '<div class="pages-box d-flex align-items-center">'+
                            '<a href="'+item.username+'"><div class="me-3">'+
                                '<img src="<?php echo base_url(); ?>/'+item.profile_pic+'" class="img-fluid user" alt="">'+
                            '</div>'+
                            '<div class="w-100">'+
                                '<h6 class="mb-0 fw-normal"> '+item.name+'</h6></a>'+
                            '</div></a></div>';
                    }
                });
                $('#show_searh').html(html_to_append);
            }
        });
    });
<?php
if(isset($chat_user_id) && $chat_user_id!="")
{
?>
setInterval(function() {
    var new_chat_id = $('.card-body .msgDiv').last().attr('id');
    if(new_chat_id==undefined)
    {
        new_chat_id = 0;
    }
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    var code = $('#code').val();
    $.ajax({
          url: "<?php echo base_url(); ?>/chatpage-interval",
          type: 'get',
          data: {id:new_chat_id,code:code,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            if(response != '')
            {
                var res = JSON.parse(response);
                if(res.result==1)
                {
                    $('.add_chat').hide();
                    var new_chat_ids = new_chat_id.split(',');
    	            var m_id = new_chat_ids[0];
    	            var u_id = new_chat_ids[1];
                    var message_id = res.message_id;
                    var sender_id = res.sender_id;
                    var receiver_id = res.receiver_id;
                    if(message_id > m_id)
                    {
                        $('#chats'+sender_id).remove();
                        $('.chat-lists-body').prepend(res.chat_data);
                		$('.card-body').append(res.html);
                        $('.card-body').scrollTop($('.card-body')[0].scrollHeight);
                    }
                }
            }
        },
    });
}, 8000);
<?php } ?>
setInterval(function() {
    var code = $('#code').val();
    if(code==undefined)
    {
        code = 0;
    }
    $.ajax({
        url: "<?php echo base_url(); ?>/chat-list",
        type: 'get',
        data: {test:'test',code:code},
        cache: false,
        success: function(response){
            $('#chatList').html(response);
        },
    });
}, 8000);
function get_time_date(elem) {
    var id = elem.parentNode.id;
    var idd = id.substring(0, id.indexOf(','));
    $('.date_time').hide();
    $('#date'+idd).show();
}

function bindScrollToCardBody() {
    let isLoading = false;

    $('.card-body').off('scroll').on('scroll', function () {
        if ($(this).scrollTop() <= 10 && !isLoading) {
            isLoading = true;

            let first_msg_id = $('.msgDiv').first().attr('id');
            let code = $('#code').val();
            let csrfName = $('.txt_csrfname').attr('name');
            let csrfHash = $('.txt_csrfname').val();

            $.ajax({
                url: "<?php echo base_url(); ?>/load-old-messages",
                type: 'get',
                data: {
                    last_msg_id: first_msg_id,
                    code: code,
                    [csrfName]: csrfHash
                },
                success: function (response) {
                    // console.log(response.html);
                    if (response.html.trim() !== "") {
                        const chatBox = $('.card-body')[0];
                        const oldScrollHeight = chatBox.scrollHeight;

                        $('.card-body').prepend(response.html);

                        const newScrollHeight = chatBox.scrollHeight;
                        $('.card-body').scrollTop(newScrollHeight - oldScrollHeight);
                    }
                    isLoading = false;
                }
            });
        }
    });
}

</script>
<?php include 'include/footer.php';?>