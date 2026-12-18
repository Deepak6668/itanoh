<?php include 'include/header.php'; ?>
<?php
$hasChat = isset($chat_user_id) && $chat_user_id != '';
$chatMore = !empty($chat_list_more) ? 1 : 0;
?>
<input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

<div class="itanoh-chats-page<?php echo $hasChat ? ' has-active-chat' : ' no-active-chat'; ?>">
    <div class="d-lg-none">
        <?php include 'include/sidebar.php'; ?>
        </div>

    <aside class="chat-lists itanoh-chat-lists<?php echo $hasChat ? '' : ' show'; ?>" id="itanohChatLists">
        <div class="itanoh-chat-lists-head">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <div>
                    <h5 class="mb-0 itanoh-chat-title">Discussions</h5>
                    <p class="itanoh-chat-sub mb-0">Vos conversations</p>
                </div>
                <a href="javascript:void(0);" class="chat-toggle itanoh-chat-close d-lg-none" aria-label="Fermer">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
            <div class="search itanoh-chat-search">
                <i class="bi bi-search icon"></i>
                <input type="text" id="srch_friend" class="form-control srch_frnd" placeholder="Rechercher un ami..." autocomplete="off">
                        </div>
                    </div>

        <div class="chat-lists-body scrollbar itanoh-chat-scroll" id="chatList"
             data-page="1"
             data-more="<?php echo (int) $chatMore; ?>"
             data-mode="browse"
             data-code="<?php echo $hasChat ? htmlspecialchars((string) $chat_user_id, ENT_QUOTES, 'UTF-8') : ''; ?>">
            <?php if (!empty($friend_list)) {
                echo view('chat_list_rows', [
                    'rows' => $friend_list,
                    'activeCode' => $hasChat ? (string) $chat_user_id : '',
                ]);
            } else { ?>
                <div class="itanoh-chat-empty" id="itanohChatEmpty">
                    <i class="bi bi-chat-dots"></i>
                    <p>Aucune discussion pour le moment</p>
                </div>
            <?php } ?>
            <div class="itanoh-chat-load-wrap" id="itanohChatLoadWrap" style="<?php echo $chatMore ? '' : 'display:none;'; ?>">
                <div class="itanoh-chat-loader" id="itanohChatLoader" style="display:none;">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                </div>
            </div>
            <div class="itanoh-chat-empty" id="itanohChatSearchEmpty" style="display:none;">
                <i class="bi bi-search"></i>
                <p>Aucun ami trouvé</p>
            </div>
        </div>
    </aside>

    <div class="itanoh-chat-mobile-bar d-lg-none">
        <a href="javascript:void(0);" class="chat-toggle btn itanoh-chat-toggle-btn" id="itanohChatOpenList">
            <i class="bi bi-list"></i> Discussions
        </a>
        </div>

    <?php if ($hasChat) { ?>
        <input type="hidden" id="code" value="<?php echo htmlspecialchars((string) $chat_user_id, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="chat-content itanoh-chat-pane">
            <div class="card card1 itanoh-chat-card">
                <div id="opn_chat" class="itanoh-chat-thread"></div>
                <div class="card-footer border-top-0 itanoh-chat-composer" id="textara_chat">
                    <div class="position-relative send-input">
                        <div data-emojiarea data-type="unicode" data-global-picker="false" class="position-relative">
                            <div class="emoji-button comment-emoji">&#x1f604;</div>
                            <div class="filearray"></div>
                            <input class="form-control chat_textarea" id="" onkeydown="submit_chaat(this)" placeholder="Écrire un message..." style="padding-right: 100px;">
                            <div class="d-flex send-icon">
                                <span class="order-1"><a href="javascript:void(0);" onclick="submit_chat_by_button();" aria-label="Envoyer"><i class="fa fa-paper-plane" aria-hidden="true"></i></a></span>
                                <form method="post" id="form_img" enctype="multipart/form-data" accept-charset="utf-8">
                                    <label class="fw-500 mb-0">
                                        <i class="bi bi-image text-main fs-5 align-middle me-2"></i>
                                        <input type="file" class="d-none" name="chat_img[]" multiple="multiple" id="chat_img" accept="image/*">
                                        <input type="hidden" id="us_id" name="us_id">
                                    </label>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="chat-content itanoh-chat-pane">
            <div class="card card1 itanoh-chat-card itanoh-chat-blank">
                <div class="itanoh-chat-blank-inner">
                    <i class="bi bi-chat-heart"></i>
                    <h5>Sélectionnez une discussion</h5>
                    <p>Choisissez un ami dans la liste pour commencer à discuter</p>
                    <a href="javascript:void(0);" class="chat-toggle btn itanoh-chat-toggle-btn d-lg-none mt-2">
                        <i class="bi bi-list"></i> Voir les discussions
                    </a>
                </div>
            </div>
        </div>
    <?php } ?>

    <div class="chat-profile itanoh-chat-profile d-none d-xl-block">
            <div class="scrollbar h-100">
               <div id="profile_data"></div>
        </div>
    </div>
</div>

<script type="text/javascript">
(function () {
    var button = document.querySelector('.emoji-button');
    if (button && typeof EmojiButton !== 'undefined') {
        var picker = new EmojiButton({ position: 'auto' });
        picker.on('emoji', function (emoji) {
            var input = document.querySelector('.chat_textarea');
            if (input) {
                input.value += emoji;
                input.focus();
            }
        });
        button.addEventListener('click', function () {
            picker.togglePicker(button);
        });
    }
})();

var itanohChatSending = false;
var itanohChatSearchTimer = null;

function itanohChatCsrf() {
    return {
        name: $('.txt_csrfname').attr('name'),
        hash: $('.txt_csrfname').val()
    };
}

function itanohScrollChatBottom() {
    var box = $('.card-body')[0];
    if (!box) {
        return;
    }
    box.scrollTop = box.scrollHeight;
    requestAnimationFrame(function () {
        box.scrollTop = box.scrollHeight;
    });
    setTimeout(function () {
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    }, 120);
}

function itanohCloseMobileList() {
    if (window.matchMedia('(max-width: 991.98px)').matches) {
        $('.chat-lists').removeClass('show');
        $('body').removeClass('itanoh-chat-list-open');
    }
}

function itanohOpenMobileList() {
    $('.chat-lists').addClass('show');
    $('body').addClass('itanoh-chat-list-open');
}

function itanohSendMessage(id, chatTxt) {
    if (!id || !chatTxt || itanohChatSending) {
        return;
    }
    itanohChatSending = true;
    var csrf = itanohChatCsrf();
    $('.chat_textarea').prop('disabled', true);
    $.ajax({
        url: "<?php echo base_url(); ?>/user-chat",
        type: 'get',
        data: { id: id, chat_txt: chatTxt, [csrf.name]: csrf.hash },
        cache: false,
        success: function (response) {
            try {
                var res = JSON.parse(response);
                if (res.chat_data) {
                    $('#chats' + id).remove();
                    $('.chat-lists-body').prepend(res.chat_data);
                }
                if (res.html) {
                    $('.card-body').append(res.html);
                }
                $('.chat_textarea').val('');
                itanohScrollChatBottom();
            } catch (e) {}
        },
        complete: function () {
            itanohChatSending = false;
            $('.chat_textarea').prop('disabled', false).focus();
        }
    });
}

function submit_chat_by_button() {
    var id = $('.chat_textarea').attr('id');
    var chatTxt = $('.chat_textarea').val();
    if (chatTxt && String(chatTxt).trim() !== '') {
        itanohSendMessage(id, String(chatTxt).trim());
    }
}

function submit_chaat(ele) {
    if (event.key === 'Enter') {
        event.preventDefault();
        var chatTxt = ele.value;
        if (chatTxt && String(chatTxt).trim() !== '') {
            itanohSendMessage(ele.id, String(chatTxt).trim());
        }
    }
}

function get_time_date(elem) {
    var id = elem.parentNode.id;
    var idd = id.substring(0, id.indexOf(','));
    $('.date_time').hide();
    $('#date' + idd).show();
}

function bindScrollToCardBody() {
    var isLoading = false;
    var hasMore = String($('.card-body').attr('data-has-more') || '1') === '1';

    $('.card-body').off('scroll.itanohOld').on('scroll.itanohOld', function () {
        if ($(this).scrollTop() > 40 || isLoading || !hasMore) {
            return;
        }
        var firstMsgId = $('.card-body .msgDiv').first().attr('id');
        if (!firstMsgId) {
            return;
        }
        isLoading = true;
        $('#itanohOldMsgLoader').show();
        var code = $('#code').val();
        var csrf = itanohChatCsrf();
        $.ajax({
            url: "<?php echo base_url(); ?>/load-old-messages",
            type: 'get',
            dataType: 'json',
            data: {
                last_msg_id: firstMsgId,
                code: code,
                [csrf.name]: csrf.hash
            },
            success: function (response) {
                var html = response && response.html ? String(response.html) : '';
                if (html.trim() !== '') {
                    var chatBox = $('.card-body')[0];
                    var oldScrollHeight = chatBox.scrollHeight;
                    $('#itanohOldMsgLoader').after(html);
                    chatBox.scrollTop = chatBox.scrollHeight - oldScrollHeight;
                }
                hasMore = !!(response && String(response.has_more) === '1');
                $('.card-body').attr('data-has-more', hasMore ? '1' : '0');
            },
            complete: function () {
                isLoading = false;
                $('#itanohOldMsgLoader').hide();
            }
        });
    });
}

function itanohLoadMoreChats() {
    var $list = $('#chatList');
    if ($list.data('mode') !== 'browse') {
        return;
    }
    if (String($list.data('more')) !== '1' || $list.data('loading')) {
        return;
    }
    $list.data('loading', 1);
    $('#itanohChatLoader').show();
    var page = parseInt($list.data('page'), 10) || 1;
    var code = $list.data('code') || '';
    $.ajax({
        url: "<?php echo base_url(); ?>/load_more_chat_list",
        type: 'get',
        data: { page: page, code: code },
        cache: false,
        success: function (html) {
            var more = 0;
            var next = page + 1;
            var m = String(html).match(/more="(\d+)"/);
            var n = String(html).match(/next="(\d+)"/);
            if (m) { more = parseInt(m[1], 10); }
            if (n) { next = parseInt(n[1], 10); }
            var clean = String(html).replace(/<!--itanoh-chats[\s\S]*?-->/, '');
            $('#itanohChatLoadWrap').before(clean);
            $list.data('page', next);
            $list.data('more', more);
            if (!more) {
                $('#itanohChatLoadWrap').hide();
            }
        },
        complete: function () {
            $list.data('loading', 0);
            $('#itanohChatLoader').hide();
        }
    });
}

function itanohSearchChats(keyword) {
    var $list = $('#chatList');
    var code = $list.data('code') || '';
    keyword = String(keyword || '').trim();

    if (keyword === '') {
        $list.data('mode', 'browse');
        $list.data('page', 1);
        $list.data('more', 1);
        $('#itanohChatSearchEmpty').hide();
        $('#itanohChatLoader').show();
        $.ajax({
            url: "<?php echo base_url(); ?>/load_more_chat_list",
            type: 'get',
            data: { page: 0, code: code },
            cache: false,
            success: function (html) {
                var more = 0;
                var next = 1;
                var m = String(html).match(/more="(\d+)"/);
                var n = String(html).match(/next="(\d+)"/);
                if (m) { more = parseInt(m[1], 10); }
                if (n) { next = parseInt(n[1], 10); }
                var clean = String(html).replace(/<!--itanoh-chats[\s\S]*?-->/, '');
                $list.find('.itanoh-chat-row, #itanohChatEmpty').remove();
                $('#itanohChatLoadWrap').before(clean);
                $list.data('page', next);
                $list.data('more', more);
                if (more) {
                    $('#itanohChatLoadWrap').show();
                } else {
                    $('#itanohChatLoadWrap').hide();
                }
            },
            complete: function () {
                $('#itanohChatLoader').hide();
            }
        });
        return;
    }

    $list.data('mode', 'search');
    $('#itanohChatLoadWrap').hide();
    $('#itanohChatLoader').show();
    $('#itanohChatSearchEmpty').hide();
    $.ajax({
        url: "<?php echo base_url(); ?>/search_chat_friends",
        type: 'get',
        data: { keyword: keyword, code: code },
        cache: false,
        success: function (html) {
            var clean = String(html).replace(/<!--itanoh-chats[\s\S]*?-->/, '');
            $list.find('.itanoh-chat-row, #itanohChatEmpty').remove();
            if ($.trim(clean) === '') {
                $('#itanohChatSearchEmpty').show();
            } else {
                $('#itanohChatLoadWrap').before(clean);
            }
        },
        complete: function () {
            $('#itanohChatLoader').hide();
        }
    });
}

jQuery(document).ready(function ($) {
    <?php if ($hasChat) { ?>
    (function () {
        var csrf = itanohChatCsrf();
        var code = $('#code').val();
        $('.' + code).addClass('active active-chat');
        itanohCloseMobileList();
        $.ajax({
            url: "<?php echo base_url(); ?>/default-chat",
            type: 'get',
            data: { code: code, [csrf.name]: csrf.hash },
            cache: false,
            success: function (response) {
                try {
                var res = JSON.parse(response);
                $('#textara_chat').show();
                $('#opn_chat').html(res.html);
                    if (!$('#opn_chat .itanoh-chat-back').length) {
                        $('#opn_chat .card-header .profile').prepend(
                            '<a href="javascript:void(0);" class="chat-toggle itanoh-chat-back d-lg-none" aria-label="Discussions"><i class="bi bi-chevron-left"></i></a>'
                        );
                    }
                    $('.card-body')
                        .attr('data-has-more', res.has_more ? '1' : '0')
                        .prepend('<div id="itanohOldMsgLoader" class="itanoh-old-msg-loader" style="display:none;"><div class="spinner-border spinner-border-sm text-primary" role="status"></div></div>');
                bindScrollToCardBody();
                $('#profile_data').html(res.profile);
                    $('.chat_textarea').prop('id', res.id);
                $('#us_id').val(res.id);
                    itanohScrollChatBottom();
                    $('.card-body img').on('load', function () {
                        itanohScrollChatBottom();
                    });
                } catch (e) {}
            }
        });
    })();
    <?php } else { ?>
    if (window.matchMedia('(max-width: 991.98px)').matches) {
        itanohOpenMobileList();
    }
    <?php } ?>

    $(document).on('click', '.chat-toggle', function (e) {
        e.preventDefault();
        if ($('.chat-lists').hasClass('show')) {
            itanohCloseMobileList();
        } else {
            itanohOpenMobileList();
        }
    });

    $('#chatList').on('scroll', function () {
        var el = this;
        if (el.scrollTop + el.clientHeight >= el.scrollHeight - 80) {
            itanohLoadMoreChats();
        }
    });

    $('#srch_friend').on('input', function () {
        var kw = $(this).val();
        clearTimeout(itanohChatSearchTimer);
        itanohChatSearchTimer = setTimeout(function () {
            itanohSearchChats(kw);
        }, 280);
    });

    $("#chat_img").on('change', function () {
        if (!this.files || !this.files.length) {
            return;
        }
        var fileType = this.files[0].type;
        var validImageTypes = ["image/gif", "image/jpeg", "image/png", "image/jpg"];
        if (!validImageTypes.includes(fileType)) {
            return;
        }
        $(".filearray").empty();
        for (var i = 0; i < this.files.length; ++i) {
            (function (file) {
                var filereader = new FileReader();
                var $img = jQuery.parseHTML("<img src='' class='preview_imgs'> <a href='javascript:void(0);' onclick='chat_image();' name='chat_image' id='chat_image' class='btn btn1 ms-2 mt-2'>Envoyer l'image</a>");
                filereader.onload = function () {
                    $img[0].src = this.result;
                };
                filereader.readAsDataURL(file);
                $(".card-body").append($img);
                itanohScrollChatBottom();
            })(this.files[i]);
        }  
    });
    });

    function chat_image() {
        var formData = new FormData($("#form_img")[0]);
        var code = $('#code').val();
    formData.append('code', code);
    var csrf = itanohChatCsrf();
    formData.append(csrf.name, csrf.hash);
        $.ajax({
        url: "<?php echo base_url(); ?>/chat-image",
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (resp) {
            $('.preview_imgs').hide();
            $('#chat_image').hide();
            $('.card-body').append(resp);  
            itanohScrollChatBottom();
            }
        });
    }
    
<?php if ($hasChat) { ?>
setInterval(function () {
    var newChatId = $('.card-body .msgDiv').last().attr('id');
    if (newChatId === undefined) {
        newChatId = 0;
    }
    var csrf = itanohChatCsrf();
    var code = $('#code').val();
    $.ajax({
          url: "<?php echo base_url(); ?>/chatpage-interval",
          type: 'get',
        data: { id: newChatId, code: code, [csrf.name]: csrf.hash },
          cache: false,
        success: function (response) {
            if (!response) {
                return;
            }
            try {
                var res = JSON.parse(response);
                if (res.result == 1) {
                    $('.add_chat').hide();
                    var parts = String(newChatId).split(',');
                    var mId = parseInt(parts[0], 10) || 0;
                    if (parseInt(res.message_id, 10) > mId) {
                        if (res.chat_data && res.sender_id) {
                            $('#chats' + res.sender_id).remove();
                        $('.chat-lists-body').prepend(res.chat_data);
                        }
                		$('.card-body').append(res.html);
                        itanohScrollChatBottom();
                    }
                }
            } catch (e) {}
            }
    });
}, 8000);
<?php } ?>
</script>
<?php include 'include/footer.php'; ?>
