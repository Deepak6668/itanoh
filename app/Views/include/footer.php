<div id="pageMessages2" style="display:none;">

    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong>Le panier est vide!</strong><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>

</div>

<div id="successMessages" style="display:none;">
    <div class="alert animated flipInX alert-success alert-dismissible" id="successMessageText">
    </div>
</div>
<div id="errorMessages" style="display:none;">
    <div class="alert animated flipInX alert-danger alert-dismissible" id="errorMessageText">
    </div>
</div>

<div class="show_chat"></div>
<!-- why this modal -->
<div class="modal fade modal1" id="whythismodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="">
  	<div class="modal-dialog modal-dialog-centered">
  	    <!-- max-width: 600px;-->
    	<div class="modal-content">
      		<div class="modal-header">
      			<h5 class="modal-title text-center w-100" id="exampleModalLabel">Pourquoi la vérification du compte est requise</h5>
            		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          	<div class="modal-body p-4">
            	<div class="row gx-0 h-100">
                  	<div class="col-lg-12 col-12">
                        <div class="post-body">
            				<div class="d-flex mb-2 post-comment_bx">
	                            <div class="w-100">
	                              <div class="comment-text">
	                                <p class="mb-2">
	                                	1. Pour rendre votre identité visible sur ce site Web.
	                                </p>
	                                <p class="mb-2">
	                                	2. Vous ne pouvez rien publier sur le site Web
	                                </p>
	                                <p class="mb-0">
	                                	3. Vous ne pouvez être ami avec personne.
	                                </p>
	                              </div>
	                            </div>
	                        </div>
                    	</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="reportModal" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
        <div class="modal-header align-items-center">
            <h5 class="modal-title" id="modalBasicLabel">Rapport</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="card card1">
            <div class="card-body">
                <form action="<?php echo base_url(); ?>" method="post" id="form1" class="form form1">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <input type="hidden" id="postId" name="postId">
                    <div class="row mb-3">
                        <div class="col-md-3 col-12">
                            <label for="reason" class="form-label fs-14 mb-md-0">Raison</label>
                        </div>
                        <div class="col-md-9 col-12">
                            <textarea id="reason" class="form-control" name="reason" id="reason" style="height: 150px;" value="" required></textarea>
                            <spna id="reason-error" style="display:none"></spna>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <input class="btn btn1 mt-2" type="button" name="submit_report" id="submit_report" value="Sauvegarder" >
                        <button class="btn btn1 btn-light mx-1 mt-2" data-bs-dismiss="modal" aria-label="Close">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
      </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $('#country').select2({
        placeholder: "Sélectionner",
        allowClear: true,
        width: '100%'
    });
</script>
<script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
<script>
  const player = new Plyr('#player1');
</script>

<script type="text/javascript">

    setTimeout(function() {
        $('#pageMessages').fadeOut('fast');
    }, 30000);
    setTimeout(function() {
        $('#pageMessages1').fadeOut('fast');
    }, 30000);

    Fancybox.bind('[data-fancybox="photos"]', {
    }); 
    
    // Throttle: was firing AJAX on every mouse move (major lag).
    var itanohLastPing = 0;
    var itanohPingBusy = false;
    function resetInteractionTimeout()
    {
        var now = Date.now();
        if (itanohPingBusy || (now - itanohLastPing) < 60000) {
            return;
        }
        itanohLastPing = now;
        itanohPingBusy = true;
        $.ajax({
            url: "<?php echo base_url(); ?>/update-login-time",
            type: "get",
            data: {keyword:'keyword'},
            cache: false,
            success: function(result)
            {
                if(result=='loggedout')
                {
                  window.location.href= "<?php echo base_url(); ?>/logout"; 
                }
            },
            complete: function() {
                itanohPingBusy = false;
            }
        });
    }
    $(document).on('mousedown keypress', function(){
      resetInteractionTimeout();
    });
    // Soft presence ping every 2 min (instead of mousemove flood)
    setInterval(resetInteractionTimeout, 120000);

    $(function(){
    
        $.ajax({
        type: 'get',
        url: "<?php echo base_url(); ?>/get-conference-button-detail",
        data: {
            "test": "test"
        },
        success: function(data) {
            if(data=='hide')
            {
                $('#upcoming_conference').hide();
            }
            else
            {
                $('#upcoming_conference').show();
            }
        }
    });
    
        $.ajax({
        type: 'get',
        url: "<?php echo base_url(); ?>/get-verify-status",
        data: {
            "test": "test"
        },
        success: function(data) {
            if(data=='hide')
            {
                $('#verify-reminder').hide();
            }
            else
            {
                $('#verify-reminder').show();
            }
        }
    });

        $('#notifi_content').hide();

        $('.alert-dismissible').click(function(){

        $('#pageMessages').fadeOut();

    });

        $('.open_chat').click(function(e) {
        var id = $(this).attr('id');
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        var c = $('.chat-body');
        c.scrollTop(c.prop("scrollHeight"));
        $.ajax({
              url: "<?php echo base_url(); ?>/chat-message",
              type: 'post',
              data: {id:id,[csrfName]:csrfHash},
              cache: false,
              success: function(result){
                var divLen = $('.wrapper').length;
                if(divLen == 3)
                {
                    $('.show_chat').find('div:first').remove();
                    $('.show_chat').append(result);
                    $('#add_chat').append(result);
                    $('#live_chat'+id).css('marginRight', '0px');
                }
                if($('#live_chat'+id).is(':visible'))
                {
                    $('#new_chat'+id).addClass(''+divLen);
                    $('#new_chat_ids'+id).addClass(''+divLen);
                }
                else if($('#live_chat'+id).is(':hidden'))
                {
                    $('#live_chat'+id).show();
                }
                else
                {
                    $('.show_chat').append(result);
                    $('#add_chat').append(result);
                    if(divLen == 0)
                    {
                        $('#new_chat'+id).addClass(''+divLen);
                        $('#new_chat_ids'+id).addClass(''+divLen);
                    }
                    else
                    { 
                        var mar = divLen*310;
                        $('#new_chat'+id).addClass(''+divLen);
                        $('#new_chat_ids'+id).addClass(''+divLen);
                        $('#live_chat'+id).css('marginRight', mar+'px');
                    }
                }
                var c = $('.chat-body');
                c.scrollTop(c.prop("scrollHeight"));
            },
        });
    });
        var arrow = $('.chat-head img');
        var textarea = $('.chat-text textarea');
        arrow.on('click', function(){
            var src = arrow.attr('src');
            $('.chat-body').slideToggle('fast');
        });
    });
    
    function itanohVerifyShowState(state) {
        var $box = $('#verify-reminder');
        if (!$box.length) { return; }
        $box.show();
        $box.find('.itanoh-verify-state').hide();
        $box.removeClass('alert-danger alert-warning alert-success alert-info');
        if (state === 'wait') {
            $box.addClass('alert-warning');
            $('#verifyWaitState').show();
        } else if (state === 'ok') {
            $box.addClass('alert-success');
            $('#verifyOkState').show();
        } else if (state === 'err') {
            $box.addClass('alert-danger');
            $('#verifyErrState').show();
        } else {
            $box.addClass('alert-danger');
            $('#verifyAskState').show();
        }
    }
    function send_verification_link()
    {
        if (window.itanohVerifyBusy) { return; }
        window.itanohVerifyBusy = true;
        itanohVerifyShowState('wait');
        $.ajax({
            type: 'get',
            url: "<?php echo base_url(); ?>/send-verify-mail",
            data: { "test": "test" },
            success: function(data) {
                var res = String(data || '').trim();
                if (res === 'verified' || res === 'sent') {
                    itanohVerifyShowState('ok');
                    if (typeof toastr !== 'undefined') {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.success('', "Un lien de vérification a été envoyé à votre e-mail.");
                    }
                } else {
                    $('#verifyErrText').text(res || "L'envoi de l'e-mail a échoué. Réessayez.");
                    itanohVerifyShowState('err');
                    if (typeof toastr !== 'undefined') {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.error('', res || "Échec de l'envoi");
                    }
                }
            },
            error: function() {
                $('#verifyErrText').text("L'envoi de l'e-mail a échoué. Réessayez.");
                itanohVerifyShowState('err');
            },
            complete: function() {
                window.itanohVerifyBusy = false;
            }
        });
    }
        
    function why_this()
    {
        $('#whythismodal').modal('show');
    }
    
</script>



<script>

    $('.bar-toggle').click(function(){

        $('.sidebar').toggleClass('show');

    });



    $('.msg-toggle').click(function(){

        $('.message-box').toggleClass('show');

    });



    $('.chat-toggle').click(function(){

        $('.chat-lists').toggleClass('show');

    });

    $('#show_data').hide();

    function searchBytext(keyword) {
        if(keyword!="")
        {
            $.ajax({
                url: "<?php echo base_url(); ?>/global-search",
                type: "get",
                data: {keyword:keyword},
                cache: false,
                success: function(result)
                {
                    $('#show_data').show();
                    $('#show_data').html(result);
                    $('#searchIcon').addClass('d-none');
                    $('#closeIcon').removeClass('d-none');
                }

            });
        }
        else
        {
            $('#show_data').html('');
            $('#show_data').hide();
            $('#searchIcon').removeClass('d-none');
            $('#closeIcon').addClass('d-none');
        }
    }
    
    $('#closeIcon').on('click',function(){
        $('#srch_frnd').val('');
        $('#show_data').hide();
    });

    function read_notification(id)
    {
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/message-read",
            type: 'post',
            data: {id:id,[csrfName]:csrfHash},
            cache: false,
            success: function(response){
                if(response == 1)
                {
                    window.location.href= "<?php echo base_url(); ?>/home";
                }
            },
        });
    }

    function read_notification1(id)
    {

        //alert(id);

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();



        $.ajax({

              url: "<?php echo base_url(); ?>/message-read",

              type: 'post',

              data: {id:id,[csrfName]:csrfHash},

              cache: false,

              success: function(response){

                //alert(response);

                if(response == 1)

                {

                    window.location.href= "<?php echo base_url(); ?>/home";

                }

              },

        });

    }

    function read_notification2(id)
    {

       

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();



        $.ajax({

              url: "<?php echo base_url(); ?>/request-read",

              type: 'post',

              data: {id:id,[csrfName]:csrfHash},

              cache: false,

              success: function(response){

                

                if(response != 0)

                {

                    window.location.href= "<?php echo base_url(); ?>/"+response;

                }

              },

        });

    }

    function read_all_notification(id)
    {

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();



        $.ajax({

              url: "<?php echo base_url(); ?>/read-all",

              type: 'post',

              data: {id:id,[csrfName]:csrfHash},

              cache: false,

              success: function(response){

                //alert(response);

                $('.live_msg').hide();

              },

        });

    }

    function close_dash(id)
    {

        $('#chat_body'+id).slideToggle();

    }

    function close_div(id)
    {

        var divMargin = $('#live_chat'+id).css('marginRight');

        //alert(divMargin);

        var divLen = $('.wrapper').length;

        

        if($('#live_chat'+id).is(':hidden'))

        {

            $('#live_chat'+id).show();

        }

        else

        {

            $('#remove_div'+id).remove();

        }

    }

    $('#new_chat').hide();

    function submit_text(ele) {
        if(event.key === 'Enter') 
        {
            var chat_txt = ele.value;
            var id = event.target.className;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/add-chat",
                type: 'post',
                data: {id:id,chat_txt:chat_txt,[csrfName]:csrfHash},
                cache: false,
                success: function(response){
                    var res = JSON.parse(response);
                    $('#new_chat').show();
                    $('#new_chat'+res.id).append(res.html);
                    $('#chats'+id).remove();
                    $('.chatslist').prepend(res.chat_data);
                    $('.'+id).val('');
                    var c = $('.card-body');
                    c.scrollTop(c.prop("scrollHeight"));
                },
            });
        }
    }

<?php
if(isset($page_url) && ($page_url=='chats')){
?>
setInterval(function() {
var divLen = $('.chat-box').length;
var i;
for(i=0; i<=divLen; i++)
{
    var new_chat_id = $('.new_chat_id').val();
    var new_chat_ids = $('.new_chat_id.'+i).val();
    var arr = [];
    arr.push(new_chat_ids);
    var csrfName = $('.txt_csrfname').attr('name');
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
          url: "<?php echo base_url(); ?>/show-chat",
          type: 'post',
          data: {id:new_chat_ids,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            if(response != '')
            {
                var res = JSON.parse(response);
                $('.add_chat').hide();
                $('#new_chat'+res.id).html(res.html);
                var c = $('.card-body');
                c.scrollTop(c.prop("scrollHeight"));
            }
          },
    });
}
}, 4000);
<?php } ?> 

function loadIt()
{

    $('#chat_msgs').show();

    var rece_id = "<?php echo (isset($detail) && is_array($detail) && isset($detail['user_id'])) ? $detail['user_id'] : ''; ?>";

}

setInterval(loadIt, 10000);

    $(document).ready(function() {
        $('#user_notifi').click(function(){
            var id = "<?php echo (isset($detail) && is_array($detail) && isset($detail['user_id'])) ? $detail['user_id'] : ''; ?>";
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                  url: "<?php echo base_url(); ?>/show-notification",
                  type: 'post',
                  data: {id:id,[csrfName]:csrfHash},
                  cache: false,
                  success: function(response){
                    //   console.log(response);
                    $('#frnd_req').show();
                    $('#notifi_content').html(response);
                    $('#notifi_content').toggle();
                    
                    return false;
                  },
            });
        });
        $('#body-section').click(function(){
            $('#notifi_content').hide();
        });
        (function () {
            var REACT_META = {
                like:  { icon: 'bi-hand-thumbs-up-fill', cls: 'itanoh-r-like',  label: 'Like',  emoji: '👍' },
                love:  { icon: 'bi-heart-fill',          cls: 'itanoh-r-love',  label: 'Love',  emoji: '❤️' },
                haha:  { icon: 'bi-emoji-laughing-fill', cls: 'itanoh-r-haha',  label: 'Haha',  emoji: '😆' },
                wow:   { icon: 'bi-emoji-surprise-fill', cls: 'itanoh-r-wow',   label: 'Wow',   emoji: '😮' },
                sad:   { icon: 'bi-emoji-frown-fill',    cls: 'itanoh-r-sad',   label: 'Sad',   emoji: '😢' },
                angry: { icon: 'bi-emoji-angry-fill',    cls: 'itanoh-r-angry', label: 'Angry', emoji: '😡' }
            };
            var hoverTimer = null;
            var openWrap = null;
            var reactBusy = {};

            function csrfPair() {
                return {
                    name: $('.txt_csrfname').attr('name'),
                    hash: $('.txt_csrfname').val()
                };
            }

            function ensureReactModal() {
                if ($('#itanohReactModal').length) { return; }
                $('body').append(
                    '<div id="itanohReactModal" class="itanoh-react-modal" aria-hidden="true">' +
                        '<div class="itanoh-react-modal-card">' +
                            '<div class="itanoh-react-modal-head">' +
                                '<div class="itanoh-react-modal-tabs" id="itanohReactTabs"></div>' +
                                '<button type="button" class="itanoh-react-modal-close" aria-label="Fermer">&times;</button>' +
                            '</div>' +
                            '<div class="itanoh-react-modal-body" id="itanohReactList"><div class="itanoh-react-modal-loading">Chargement...</div></div>' +
                        '</div>' +
                    '</div>'
                );
            }

            function closePicker() {
                $('.itanoh-like-wrap.is-open').removeClass('is-open');
                openWrap = null;
            }

            function paintPostReact(postId, mine, count, top) {
                var $foot = $('.itanoh-post-foot[data-post-id="' + postId + '"]');
                if (!$foot.length) { return; }
                $foot.attr('data-mine', mine || '');
                var $btn = $('#like_id' + postId);
                var $count = $('#text_black' + postId);
                var $icons = $('#react_icons' + postId);
                var $summary = $foot.find('.itanoh-reacts-open');
                $count.text(count || 0);
                $summary.toggleClass('is-empty', !(count > 0));

                var iconsHtml = '';
                (top || []).forEach(function (rk) {
                    var m = REACT_META[rk];
                    if (!m) { return; }
                    iconsHtml += '<i class="bi ' + m.icon + ' ' + m.cls + '" data-react="' + rk + '"></i>';
                });
                $icons.html(iconsHtml);

                $btn.removeClass('text-main itanoh-reacted itanoh-reacted-like itanoh-reacted-love itanoh-reacted-haha itanoh-reacted-wow itanoh-reacted-sad itanoh-reacted-angry');
                $foot.find('.itanoh-react-opt').removeClass('is-active');
                if (mine && REACT_META[mine]) {
                    var meta = REACT_META[mine];
                    $btn.addClass('text-main itanoh-reacted itanoh-reacted-' + mine)
                        .attr('data-react', mine)
                        .find('i.bi').attr('class', 'bi ' + meta.icon);
                    $btn.find('.itanoh-like-label').text(meta.label);
                    $foot.find('.itanoh-react-opt[data-react="' + mine + '"]').addClass('is-active');
                } else {
                    $btn.attr('data-react', 'like')
                        .find('i.bi').attr('class', 'bi bi-hand-thumbs-up');
                    $btn.find('.itanoh-like-label').text('Like');
                }
            }

            function sendPostReact(postId, react) {
                if (!postId || reactBusy[postId]) { return; }
                reactBusy[postId] = true;
                closePicker();
                var csrf = csrfPair();
                var data = { like_val: postId, react: react, format: 'json' };
                if (csrf.name) { data[csrf.name] = csrf.hash; }
                $.ajax({
                    url: "<?php echo base_url(); ?>/add-like",
                    type: "POST",
                    data: data,
                    dataType: 'json',
                    cache: false
                }).done(function (res) {
                    if (res && res.ok) {
                        paintPostReact(postId, res.mine || '', res.count || 0, res.top || []);
                    }
                }).always(function () {
                    reactBusy[postId] = false;
                });
            }

            function escapeHtml(str) {
                return $('<div>').text(str || '').html();
            }

            function renderReactList(res, filter) {
                var counts = (res && res.counts) || {};
                var total = (res && res.count) || 0;
                var list = (res && res.list) || [];
                var tabs = '<button type="button" class="itanoh-react-tab' + (!filter ? ' is-active' : '') + '" data-filter="">All <b>' + total + '</b></button>';
                Object.keys(REACT_META).forEach(function (rk) {
                    var c = counts[rk] || 0;
                    if (!c) { return; }
                    tabs += '<button type="button" class="itanoh-react-tab' + (filter === rk ? ' is-active' : '') + '" data-filter="' + rk + '" title="' + REACT_META[rk].label + '">' +
                        REACT_META[rk].emoji + ' <b>' + c + '</b></button>';
                });
                $('#itanohReactTabs').html(tabs);

                if (!list.length) {
                    $('#itanohReactList').html('<div class="itanoh-react-modal-empty">Aucune réaction</div>');
                    return;
                }
                var html = '';
                list.forEach(function (row) {
                    var m = REACT_META[row.react] || REACT_META.like;
                    var profile = "<?php echo base_url(); ?>/" + (row.username || '');
                    var action = '';
                    if (!row.is_me && !row.is_friend) {
                        if (row.request_sent) {
                            action = '<span class="itanoh-react-row-action"><button type="button" class="itanoh-react-add-friend is-sent" disabled>Request sent</button></span>';
                        } else {
                            action = '<span class="itanoh-react-row-action"><button type="button" class="itanoh-react-add-friend" data-user-id="' + row.user_id + '">Add Friend</button></span>';
                        }
                    }
                    html += '<div class="itanoh-react-row" data-user-id="' + row.user_id + '">' +
                        '<a class="itanoh-react-row-avatar" href="' + profile + '">' +
                            '<img src="' + (row.profile_pic || '') + '" alt="">' +
                            '<span class="itanoh-react-row-badge" title="' + m.label + '">' + m.emoji + '</span>' +
                        '</a>' +
                        '<div class="itanoh-react-row-meta">' +
                            '<a class="itanoh-react-row-name" href="' + profile + '">' + escapeHtml(row.name || '') +
                            (row.is_me ? ' <em>(you)</em>' : '') + '</a>' +
                            '<span class="itanoh-react-row-sub"><span class="itanoh-react-row-emoji">' + m.emoji + '</span> ' + escapeHtml(m.label) + '</span>' +
                        '</div>' +
                        action +
                    '</div>';
                });
                $('#itanohReactList').html(html);
            }

            function openReactModal(postId, filter) {
                ensureReactModal();
                var $modal = $('#itanohReactModal');
                $modal.addClass('is-open').attr('data-post-id', postId).attr('aria-hidden', 'false');
                $('#itanohReactList').html('<div class="itanoh-react-modal-loading">Chargement...</div>');
                var csrf = csrfPair();
                var data = { post_id: postId, filter: filter || '' };
                if (csrf.name) { data[csrf.name] = csrf.hash; }
                $.ajax({
                    url: "<?php echo base_url(); ?>/get-post-likes",
                    type: "POST",
                    data: data,
                    dataType: 'json',
                    cache: false
                }).done(function (res) {
                    if (res && res.ok) {
                        renderReactList(res, filter || '');
                    } else {
                        $('#itanohReactList').html('<div class="itanoh-react-modal-empty">Impossible de charger</div>');
                    }
                }).fail(function () {
                    $('#itanohReactList').html('<div class="itanoh-react-modal-empty">Impossible de charger</div>');
                });
            }

            var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
            function canHoverReact() {
                return finePointer.matches;
            }

            $("body").on("mouseenter", ".itanoh-like-wrap", function () {
                if (!canHoverReact()) { return; }
                var $wrap = $(this);
                clearTimeout(hoverTimer);
                hoverTimer = setTimeout(function () {
                    $('.itanoh-like-wrap.is-open').not($wrap).removeClass('is-open');
                    $wrap.addClass('is-open');
                    openWrap = $wrap;
                }, 350);
            });
            $("body").on("mouseleave", ".itanoh-like-wrap", function () {
                if (!canHoverReact()) { return; }
                clearTimeout(hoverTimer);
                hoverTimer = setTimeout(closePicker, 450);
            });
            $("body").on("mouseenter", ".itanoh-react-picker", function () {
                if (!canHoverReact()) { return; }
                clearTimeout(hoverTimer);
            });

            var pressTimer = null;
            var pressOpened = false;
            $("body").on("touchstart", ".itanoh-like-wrap .like_clic", function (e) {
                var $wrap = $(this).closest('.itanoh-like-wrap');
                pressOpened = false;
                pressTimer = setTimeout(function () {
                    pressOpened = true;
                    $('.itanoh-like-wrap.is-open').not($wrap).removeClass('is-open');
                    $wrap.addClass('is-open');
                    openWrap = $wrap;
                }, 380);
            });
            $("body").on("touchend touchmove touchcancel", ".itanoh-like-wrap .like_clic", function (e) {
                clearTimeout(pressTimer);
                if (pressOpened) {
                    e.preventDefault();
                }
            });
            $(window).on('scroll.itanohReactPicker', function () {
                if ($('.itanoh-like-wrap.is-open').length) {
                    closePicker();
                }
            });

            $("body").on("click", ".itanoh-react-opt", function (e) {
                e.preventDefault();
                e.stopPropagation();
                var postId = $(this).data('post-id') || $(this).closest('.itanoh-post-foot').data('post-id');
                var react = $(this).data('react');
                sendPostReact(postId, react);
            });

            $("body").on("click", ".itanoh-react-add-friend", function (e) {
                e.preventDefault();
                e.stopPropagation();
                var $btn = $(this);
                if ($btn.hasClass('is-sending') || $btn.hasClass('is-sent') || $btn.prop('disabled')) { return; }
                var friendId = $btn.data('user-id');
                if (!friendId) { return; }
                $btn.addClass('is-sending').prop('disabled', true).text('Sending...');
                $.ajax({
                    url: "<?php echo base_url(); ?>/add-friend",
                    type: "GET",
                    data: { friend_id: friendId },
                    cache: false
                }).done(function (result) {
                    if (String(result).trim() === '1') {
                        $btn.removeClass('is-sending').addClass('is-sent').text('Request sent');
                    } else {
                        $btn.removeClass('is-sending').prop('disabled', false).text('Add Friend');
                    }
                }).fail(function () {
                    $btn.removeClass('is-sending').prop('disabled', false).text('Add Friend');
                });
            });

            $("body").on("click", ".itanoh-reacts-open", function (e) {
                e.preventDefault();
                var postId = $(this).data('post-id');
                var count = parseInt($('#text_black' + postId).text(), 10) || 0;
                if (count < 1) { return; }
                openReactModal(postId, '');
            });

            $("body").on("click", "#itanohReactTabs .itanoh-react-tab", function () {
                var postId = $('#itanohReactModal').attr('data-post-id');
                openReactModal(postId, $(this).data('filter') || '');
            });
            $("body").on("click", ".itanoh-react-modal-close, #itanohReactModal", function (e) {
                if (e.target !== this && !$(e.target).hasClass('itanoh-react-modal-close')) { return; }
                $('#itanohReactModal').removeClass('is-open').attr('aria-hidden', 'true');
            });

            $("body").on("click", ".like_clic", function(event){
                if ($(this).closest('.itanoh-video-act').length || $(this).hasClass('itanoh-video-act')) {
                    return;
                }
                if (pressOpened) {
                    pressOpened = false;
                    event.preventDefault();
                    return;
                }
                event.preventDefault();
                var $btn = $(this);
                if (!$btn.closest('.itanoh-post-foot').length && !$btn.hasClass('itanoh-action')) {
                    // older markup fallback — legacy toggle
                    var like_val = $btn.val();
                    var like_coun = '#text_black' + like_val;
                    var wasLiked = $btn.hasClass('text-main');
                    var count = parseInt($(like_coun).text(), 10) || 0;
                    var csrf = csrfPair();
                    var payload = { like_val: like_val, type: 'page' };
                    if (csrf.name) { payload[csrf.name] = csrf.hash; }
                    if (wasLiked) {
                        $btn.removeClass('text-main');
                        $(like_coun).text(Math.max(0, count - 1));
                    } else {
                        $btn.addClass('text-main');
                        $(like_coun).text(count + 1);
                    }
                    $.ajax({
                        url: "<?php echo base_url(); ?>/add-like",
                        type: "POST",
                        data: payload,
                        cache: false
                    });
                    return;
                }
                var postId = $btn.val();
                var mine = String($btn.closest('.itanoh-post-foot').attr('data-mine') || '');
                if (mine) {
                    sendPostReact(postId, mine);
                } else {
                    sendPostReact(postId, 'like');
                }
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.itanoh-like-wrap').length) {
                    closePicker();
                }
            });
        })();
    });
    function like_post(id)
    {
        var $foot = $('.itanoh-post-foot[data-post-id="' + id + '"]');
        if ($foot.length) {
            var mine = String($foot.attr('data-mine') || '');
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            var data = { like_val: id, react: mine || 'like', format: 'json' };
            if (csrfName) { data[csrfName] = csrfHash; }
            $.ajax({
                url: "<?php echo base_url(); ?>/add-like",
                type: "POST",
                data: data,
                dataType: 'json',
                cache: false,
                success: function (res) {
                    if (!res || !res.ok) { return; }
                    var $btn = $('#like_id' + id);
                    $('#text_black' + id).text(res.count || 0);
                    if (res.mine) {
                        $btn.addClass('text-main');
                        $foot.attr('data-mine', res.mine);
                    } else {
                        $btn.removeClass('text-main');
                        $foot.attr('data-mine', '');
                    }
                }
            });
            return;
        }
        var like_coun = '#text_black'+id;
        var like_count_val = $(like_coun).text();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
                url: "<?php echo base_url(); ?>/add-like",
                type: "POST",
                data: {like_val:id,[csrfName]:csrfHash},
                cache: false,
                success: function(result){
                    if(result == 1)
                    {
                        if(like_count_val == 0)
                        {
                            countval1 = 1;
                            $(like_coun).text(countval1);
                        }
                        else
                        {
                            countval1 = parseInt(like_count_val)+1;
                            $(like_coun).text(countval1);
                        }
                        $('#like_id'+id).addClass('text-main');
                    }
                    if(result == 0)
                    {
                        if(like_count_val == 0)
                        {}
                        else
                        {
                            countval1 = parseInt(like_count_val)-1;
                            $(like_coun).text(countval1);
                        }
                        $('#like_id'+id).removeClass('text-main');
                    }
                }
            });
    }

</script>
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
<script>
    const swiper3 = new Swiper('.swiper-post', {

      loop: true,



      // If we need pagination

      pagination: {

        el: '.swiper-pagination',

        clickable: true,

      },



      /*autoplay: {

        delay: 2500,

        disableOnInteraction: false,

      },*/



      // Navigation arrows

      navigation: {

        nextEl: '.swiper-button-next',

        prevEl: '.swiper-button-prev',

      },



      // And if we need scrollbar

      scrollbar: {

        el: '.swiper-scrollbar',

      },

    });



      var minVal = 1,

      maxVal = 100; // Set Max and Min values

        // Increase product quantity on cart page

        $(".increaseQty").on("click", function () {

          var $parentElm = $(this).parents(".qtySelector");

          $(this).addClass("clicked");

          setTimeout(function () {

            $(".clicked").removeClass("clicked");

          }, 100);

          var value = $parentElm.find(".qtyValue").val();

          if (value < maxVal) {

            value++;

          }

          $parentElm.find(".qtyValue").val(value);

        });

        // Decrease product quantity on cart page

        $(".decreaseQty").on("click", function () {

          var $parentElm = $(this).parents(".qtySelector");

          $(this).addClass("clicked");

          setTimeout(function () {

            $(".clicked").removeClass("clicked");

          }, 100);

          var value = $parentElm.find(".qtyValue").val();

          if (value > 1) {

            value--;

          }

          $parentElm.find(".qtyValue").val(value);

        });


    var swiper = new Swiper(".mySwiper", {

      loop: false,

      spaceBetween: 10,

      slidesPerView: 5,

      freeMode: true,

      watchSlidesProgress: true,

    });

    var swiper2 = new Swiper(".mySwiper2", {

      loop: false,

      spaceBetween: 10,

      navigation: {

        nextEl: ".swiper-button-next",

        prevEl: ".swiper-button-prev",

      },

      thumbs: {

        swiper: swiper,

      },

    });





</script>







<script type="text/javascript">

$('#pageMessages2').hide();

function cart_msg()

{

    $('#pageMessages2').show();

    setTimeout(function() {

        $('#pageMessages2').fadeOut('fast');

    }, 1000);

}    

function createAlert(title, summary, details, severity, dismissible, autoDismiss, appendToId) {

  var iconMap = {

    info: "fa fa-info-circle",

    success: "fa fa-thumbs-up",

    warning: "fa fa-exclamation-triangle",

    danger: "fa ffa fa-exclamation-circle"

  };



  var iconAdded = false;



  var alertClasses = ["alert", "animated", "flipInX"];

  alertClasses.push("alert-" + severity.toLowerCase());



  if (dismissible) {

    alertClasses.push("alert-dismissible");

  }



  var msgIcon = $("<i />", {

    "class": iconMap[severity] // you need to quote "class" since it's a reserved keyword

  });



  var msg = $("<div />", {

    "class": alertClasses.join(" ") // you need to quote "class" since it's a reserved keyword

  });



  if (title) {

    var msgTitle = $("<h4 />", {

      html: title

    }).appendTo(msg);

    

    if(!iconAdded){

      msgTitle.prepend(msgIcon);

      iconAdded = true;

    }

  }



  if (summary) {

    var msgSummary = $("<strong />", {

      html: summary

    }).appendTo(msg);

    

    if(!iconAdded){

      msgSummary.prepend(msgIcon);

      iconAdded = true;

    }

  }



  if (details) {

    var msgDetails = $("<p />", {

      html: details

    }).appendTo(msg);

    

    if(!iconAdded){

      msgDetails.prepend(msgIcon);

      iconAdded = true;

    }

  }

  



  if (dismissible) {

    var msgClose = $("<span />", {

      "class": "close", // you need to quote "class" since it's a reserved keyword

      "data-dismiss": "alert",

      html: "<i class='fa fa-times-circle'></i>"

    }).appendTo(msg);

  }

  

  $('#' + appendToId).prepend(msg);

  

  if(autoDismiss){

    setTimeout(function(){

      msg.addClass("flipOutX");

      setTimeout(function(){

        msg.remove();

      },1000);

    }, 5000);

  }

}

    $(document).ready(function()
    {
        // Was 1s / 3s — too heavy; slowed whole app + uploads.
        setInterval(function() {
                var csrfName = $('.txt_csrfname').attr('name');
                var csrfHash = $('.txt_csrfname').val();
                $.ajax({
                url: '<?php echo base_url(); ?>/navdynamic',
                method: 'get',
                data: { [csrfName]: csrfHash },
                success: function(result) {
                    $('.nav-dynamic').show();
                    $('.nav-dynamic').html(result);
                }
            });
        }, 15000);

        setInterval(function() {
            $.ajax({
                url: '<?php echo base_url(); ?>/notify',
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    if(result.msg!="")
                    {
                        toastr.options.duration=50000;
                        toastr.options.closeButton = false;
                        toastr.options.positionClass='toast-bottom-right';
                        var msg = result.msg;
                        if(result.type=="Comment")
                        {
                            toastr.success("",msg,{iconClass:"toast-comment toast-success"},"info");
                        }
                        else if(result.type=="Liked")
                        {
                            toastr.success("",msg,{iconClass:"toast-like toast-success"},"info");
                        }
                        else
                        {
                            toastr.success("",msg,{iconClass:"toast-success"},"success");
                        }
                    }
                }
            });
        }, 12000);
    });
    
    
$("body").on("click", ".reportPost", function(event){
    var id = $(this).val();
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    $('#postId').val(id);
    $('#reportModal').modal('show');
});
$("body").on("click", "#submit_report", function(event){
    var reason = $('#reason').val();
    var postId = $('#postId').val();

    if(reason!="")
    {
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>/submit-report",
            data: {reason:reason,postId:postId,[csrfName]:csrfHash},
            success: function(data) {
                // console.log(data);
                $('#form1')[0].reset();
                $('#reportModal').modal('hide');
                var result = "Reported";
                toastr.options.positionClass='toast-bottom-right';
                toastr.success("",result);
            }
        });
    }
    else
    {
        $('#reason-error').text('Veuillez entrer la raison.');
        $('#reason-error').css('color','red');
        $('#reason-error').show();
    }
});
    
    function playaudiobuttonclick()
    {
        var url = 'https://itanoh.com/assets/notification.mp3';
        const audio = new Audio(url);
    }

    function joingroup(id) {
        $.ajax({
            url: "<?php echo base_url(); ?>/join-group",
            type: "GET",
            data:{group_id:id},
        }).done(function (data) {
            if(data == 1)
            {
                $('#groupuser'+id).text('Requested'); 
                $('.currentgroupuser').text('Requested');
                $('.sugg-'+id).hide();
                $('.sugge-'+id).show().addClass('is-requested');
            }
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }
    
    if (!window.itanohAmiesReady) {
        window.friendsearch = function (name) {
            name = (name || '').toString().trim().toLowerCase();
            var $items = $('.message-box .chatslist .pages-box, .message-box .chatslist .itanoh-amies-row');
            var $empty = $('#itanohAmiesSearchEmpty');
            var $loading = $('#itanohAmiesLoading');
            $loading.addClass('is-on');
            setTimeout(function () {
                var shown = 0;
                $items.each(function () {
                    var n = (($(this).attr('data-name') || $(this).text() || '') + '').toLowerCase();
                    var ok = !name || n.indexOf(name) !== -1;
                    $(this).toggle(ok).toggleClass('d-flex', ok);
                    if (ok) { shown++; }
                });
                if ($empty.length) {
                    $empty.toggle(!!name && shown === 0);
                }
                $loading.removeClass('is-on');
            }, 180);
        };
    }

    function group_setting(id) {
        $('#group_setting').modal('show');
    }

    function updateGroupSetting() {
        var group_id = $('#group_id').val();
        var group_type = $('#group_type').val();
        var can_post = $('#can_post').val();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/update-group-setting",
            type: "post",
            data:{group_id:group_id,group_type:group_type,can_post:can_post,[csrfName]:csrfHash},
        }).done(function (data) {
            $('#group_setting').modal('hide');
            $('#groupUpdated').show();
            setTimeout(function() {
                $('#groupUpdated').fadeOut('fast');
            }, 1000);
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }

    function shareIcon(id) {
        $('#event_id').val(id);
        $.ajax({
            url: "<?php echo base_url(); ?>/get-event-detail",
            type: "get",
            data:{event_id:id},
        }).done(function (data) {
            $('#event-preview').html(data);
            $('#share_event').modal('show');
            
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }

    function shareVideo(id) {
        $('#video_id').val(id);
        $.ajax({
            url: "<?php echo base_url(); ?>/get-video-detail",
            type: "get",
            data:{id:id},
        }).done(function (data) {
            $('#video-preview').html(data);
            $('#share_video').modal('show');
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }

    function shareVideos(id) {
        var id = $('#video_id').val();
        var content = $('#post_content101').val();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        if(id!="")
        {
            $.ajax({
                url: "<?php echo base_url(); ?>/share-video",
                type: "get",
                data:{id:id,content:content,[csrfName]:csrfHash},
                dataType: 'json',
            }).done(function (data) {
                $('.txt_csrfname').val(data.token);
                $('#share_video').modal('hide');
                $('#form101')[0].reset();
                $('#video-preview').html('');
                if(data.status!='not')
                {
                    var result = "Successfully shared.";
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.success("",result);
                }
                else
                {
                    $('#errorMessageText').text("Quelque chose s'est mal passé.");
                    $('#errorMessages').show();
                     setTimeout(function() {
                        $("#errorMessages").hide();
                    }, 2000);
                }
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
               
            });
        }
        else
        {
            alert('wrong');
        }
    }

    function shareEvent() {
        var id = $('#event_id').val();
        var content = $('#post_content101').val();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        if(id!="")
        {
            $.ajax({
                url: "<?php echo base_url(); ?>/share-event",
                type: "get",
                data:{event_id:id,content:content,[csrfName]:csrfHash},
                dataType: 'json',
            }).done(function (data) {
                $('.txt_csrfname').val(data.token);
                $('#share_event').modal('hide');
                $('#form101')[0].reset();
                $('#event-preview').html('');
                if(data.status!='not')
                {
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.success("","Successfully shared.");
                }
                else
                {
                    $('#errorMessageText').text("Quelque chose s'est mal passé.");
                    $('#errorMessages').show();
                     setTimeout(function() {
                        $("#errorMessages").hide();
                    }, 2000);
                }
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
               
            });
        }
        else
        {
            alert('wrong');
        }
    }

    setInterval(function() {
        $.ajax({
            url: "<?php echo base_url(); ?>/msg-notification",
            type: 'get',
            data: {test:'test'},
            cache: false,
            success: function(response){
                if(response=='msg')
                {
                    // $('#chatAudio')[0].play();
                    $('.newmsgnptificationbar').show();
                }
                else
                {
                   $('.newmsgnptificationbar').hide(); 
                }
            },
        });
    }, 12000);
    
/*Emoji daynamic on posts*/
function emojiFunction(id)
{
    /*emoji*/
    const button1 = document.querySelector('.emoji-icon'+id);
    const picker1 = new EmojiButton({position:"auto"});
    picker1.on('emoji', emoji => {
        document.querySelector('.posts_comms'+id).value += emoji;
      });
    button1.addEventListener('click', () => {
      picker1.togglePicker(button1);
    });
    /*emoji*/
}
/*Emoji daynamic on posts*/

</script>
<script type="text/javascript">
/*emoji*/
    if ($('.emoji-button2').length > 0) {
        const button2 = document.querySelector('.emoji-button2');
        const picker2 = new EmojiButton({position:"auto"});
        picker2.on('emoji', emoji => {
            document.querySelector('#post_comment2').value += emoji;
          });
        button2.addEventListener('click', () => {
          picker2.togglePicker(button2);
        }); 
    }
/*emoji*/
</script>
<script type="text/javascript">
    var swiperStory = new Swiper('.swiperStory', {
      loop: false,
      spaceBetween: 10,
      slidesPerView: 2.4,
      spaceBetween: 12,
      
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      breakpoints: {
        575: {
          slidesPerView: 3.2
        },
        768: {
          slidesPerView: 4
        },
        992: {
          slidesPerView: 6
        },
        1280: {
          slidesPerView: 6
        }
      }
    });
    
    function DeletedAccount()
    {
        var result = "This account was deleted.";
        toastr.options.positionClass='toast-bottom-right';
        toastr.warning("", result);
    }
</script>


<script type="text/javascript">
    var swiperStory2;
    
    // Event listener for modal show
    var myModal = document.getElementById('storyModal');
    if (myModal) {
    myModal.addEventListener('shown.bs.modal', function () {
        var $root = $('.swiperStory2');
        var slideCount = $root.find('.swiper-wrapper > .swiper-slide').length;
        itanohStorySlideCount = slideCount;
        itanohBuildStoryProgress(slideCount);
        var multi = slideCount > 1;
        $root.toggleClass('is-single-story', !multi);
        $root.find('.swiper-button-prev, .swiper-button-next').toggle(multi);
        if (swiperStory2 && swiperStory2.destroy) {
            try { swiperStory2.destroy(true, true); } catch (err) {}
            swiperStory2 = null;
        }
        swiperStory2 = new Swiper('.swiperStory2', {
            loop: multi,
            spaceBetween: 0,
            slidesPerView: 1,
    	    speed: 500,
            allowTouchMove: multi,
            autoplay: multi ? {
                delay: 30000,
                disableOnInteraction: false
            } : false,
            pagination: {
                el: ".swiper-pagination",
                // type: "fraction"
            },
            navigation: multi ? {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            } : false,
            watchSlidesProgress: true,
            on: {
                init: function () {
                    itanohSyncStoryPlayback(this);
                },
                slideChangeTransitionStart: function () {
                    itanohClearStoryVideoWatch();
                    var videos = document.querySelectorAll('.swiperStory2 .swiper-slide video');
                    videos.forEach(function(video) {
                        video.pause();
                        video.currentTime = 0;
                    });
                },
                slideChangeTransitionEnd: function () {
                    itanohSyncStoryPlayback(this);
                }
            }
        });
        itanohSyncStoryPlayback(swiperStory2);
    });

    // Optional: Destroy Swiper when the modal is hidden
    myModal.addEventListener('hidden.bs.modal', function () {
      itanohClearStoryVideoWatch();
      itanohStopStoryProgress();
      if (swiperStory2) {
        try { swiperStory2.destroy(true, true); } catch (err) {}
        swiperStory2 = null;
      }
    });
    }

    var itanohStoryVideoTimer = null;
    var itanohStoryVideoEnded = null;
    var itanohStoryWatchedVideo = null;
    var itanohStorySlideCount = 0;
    var itanohStoryProgressTimer = null;
    var itanohStoryProgressRaf = null;
    var itanohStoryProgressVideo = null;
    var itanohStoryProgressOnTime = null;

    function itanohBuildStoryProgress(count) {
        var wrap = document.getElementById('itanohStoryProgress');
        if (!wrap) { return; }
        var html = '';
        var total = Math.max(1, count || 1);
        for (var i = 0; i < total; i++) {
            html += '<span class="itanoh-story-progress-seg"><i></i></span>';
        }
        wrap.innerHTML = html;
    }

    function itanohStopStoryProgress() {
        if (itanohStoryProgressTimer) {
            clearTimeout(itanohStoryProgressTimer);
            itanohStoryProgressTimer = null;
        }
        if (itanohStoryProgressRaf) {
            cancelAnimationFrame(itanohStoryProgressRaf);
            itanohStoryProgressRaf = null;
        }
        if (itanohStoryProgressVideo && itanohStoryProgressOnTime) {
            itanohStoryProgressVideo.removeEventListener('timeupdate', itanohStoryProgressOnTime);
        }
        itanohStoryProgressVideo = null;
        itanohStoryProgressOnTime = null;
    }

    function itanohSetStoryProgress(index, ratio) {
        var segs = document.querySelectorAll('#itanohStoryProgress .itanoh-story-progress-seg');
        segs.forEach(function (seg, i) {
            var bar = seg.querySelector('i');
            if (!bar) { return; }
            if (i < index) {
                seg.classList.add('is-done');
                bar.style.width = '100%';
            } else if (i === index) {
                seg.classList.remove('is-done');
                bar.style.width = Math.max(0, Math.min(100, ratio * 100)) + '%';
            } else {
                seg.classList.remove('is-done');
                bar.style.width = '0%';
            }
        });
    }

    function itanohStartImageProgress(index, durationMs) {
        itanohStopStoryProgress();
        var started = Date.now();
        itanohSetStoryProgress(index, 0);
        function tick() {
            var ratio = (Date.now() - started) / durationMs;
            itanohSetStoryProgress(index, ratio);
            if (ratio < 1) {
                itanohStoryProgressRaf = requestAnimationFrame(tick);
            }
        }
        itanohStoryProgressRaf = requestAnimationFrame(tick);
    }

    function itanohStartVideoProgress(index, video) {
        itanohStopStoryProgress();
        itanohSetStoryProgress(index, 0);
        itanohStoryProgressVideo = video;
        itanohStoryProgressOnTime = function () {
            var duration = video.duration;
            if (!isFinite(duration) || duration <= 0) { return; }
            itanohSetStoryProgress(index, video.currentTime / duration);
        };
        video.addEventListener('timeupdate', itanohStoryProgressOnTime);
    }

    function itanohClearStoryVideoWatch() {
        if (itanohStoryVideoTimer) {
            clearTimeout(itanohStoryVideoTimer);
            itanohStoryVideoTimer = null;
        }
        if (itanohStoryWatchedVideo && itanohStoryVideoEnded) {
            itanohStoryWatchedVideo.removeEventListener('ended', itanohStoryVideoEnded);
        }
        itanohStoryWatchedVideo = null;
        itanohStoryVideoEnded = null;
    }

    function itanohStoryIsLastSlide(swiper) {
        if (!swiper) { return true; }
        if (swiper.params.loop) {
            return swiper.realIndex >= Math.max(0, itanohStorySlideCount - 1);
        }
        return swiper.isEnd || swiper.activeIndex >= swiper.slides.length - 1;
    }

    function itanohAdvanceStory(swiper) {
        if (!swiper) { return; }
        if (itanohStoryIsLastSlide(swiper)) {
            $('#storyModal').modal('hide');
            return;
        }
        swiper.slideNext();
    }

    function itanohSyncStoryPlayback(swiper) {
        if (!swiper) { return; }
        itanohClearStoryVideoWatch();
        itanohStopStoryProgress();
        var index = swiper.params.loop ? swiper.realIndex : swiper.activeIndex;
        var activeSlide = swiper.slides[swiper.activeIndex];
        var video = activeSlide && activeSlide.querySelector('video');
        document.querySelectorAll('.swiperStory2 .swiper-slide video').forEach(function (item) {
            if (item !== video) {
                item.pause();
            }
        });
        if (!video) {
            itanohStartImageProgress(index, 30000);
            if (swiper.params.autoplay && swiper.autoplay) {
                swiper.params.autoplay.delay = 30000;
                swiper.autoplay.start();
            }
            return;
        }
        itanohStartVideoProgress(index, video);
        if (swiper.autoplay) { swiper.autoplay.stop(); }
        video.muted = false;
        try { video.currentTime = 0; } catch (err) {}
        var playPromise = video.play();
        if (playPromise && playPromise.catch) {
            playPromise.catch(function () {
                video.muted = true;
                video.play();
            });
        }
        itanohStoryVideoEnded = function () {
            itanohClearStoryVideoWatch();
            itanohAdvanceStory(swiper);
        };
        itanohStoryWatchedVideo = video;
        video.addEventListener('ended', itanohStoryVideoEnded);
        var waitMs = 31000;
        if (isFinite(video.duration) && video.duration > 0) {
            waitMs = Math.ceil(video.duration * 1000) + 250;
        }
        itanohStoryVideoTimer = setTimeout(function () {
            itanohStoryVideoEnded();
        }, waitMs);
        if (!isFinite(video.duration) || video.duration <= 0) {
            var onMeta = function () {
                video.removeEventListener('loadedmetadata', onMeta);
                if (isFinite(video.duration) && video.duration > 0 && itanohStoryVideoTimer) {
                    clearTimeout(itanohStoryVideoTimer);
                    itanohStoryVideoTimer = setTimeout(function () {
                        if (itanohStoryVideoEnded) { itanohStoryVideoEnded(); }
                    }, Math.ceil(video.duration * 1000) + 250);
                }
            };
            video.addEventListener('loadedmetadata', onMeta);
        }
    }

    function itanohPaintStoryReacts($wrap, mine) {
        mine = String(mine || '');
        var on = mine === '❤️';
        $wrap.attr('data-mine', on ? '❤️' : '');
        var $btn = $wrap.find('.itanoh-story-heart-btn');
        if (!$btn.length) {
            $wrap.html(
                '<button type="button" class="itanoh-story-heart-btn'+(on ? ' is-active' : '')+'" data-emoji="❤️" title="Like" aria-label="Like">' +
                '<i class="bi bi-heart'+(on ? '-fill' : '')+'"></i></button>'
            );
            return;
        }
        $btn.toggleClass('is-active', on);
        $btn.find('i.bi').attr('class', on ? 'bi bi-heart-fill' : 'bi bi-heart');
        $btn.find('.itanoh-story-heart-count').remove();
    }
    $(document).on('click', '.itanoh-story-heart-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $wrap = $(this).closest('.itanoh-story-reacts');
        var storyId = parseInt($wrap.attr('data-story-id'), 10) || 0;
        if (!storyId || $wrap.data('busy')) { return; }
        var emoji = '❤️';
        var prevMine = String($wrap.attr('data-mine') || '');
        var nextMine = (prevMine === emoji) ? '' : emoji;
        $wrap.data('busy', 1);
        itanohPaintStoryReacts($wrap, nextMine);
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/add-story-reaction",
            type: 'post',
            dataType: 'json',
            data: { story_id: storyId, emoji: emoji, [csrfName]: csrfHash },
            success: function (res) {
                if (res && res.ok) { itanohPaintStoryReacts($wrap, res.mine || ''); }
                else { itanohPaintStoryReacts($wrap, prevMine); }
            },
            error: function () { itanohPaintStoryReacts($wrap, prevMine); },
            complete: function () { $wrap.data('busy', 0); }
        });
    });
    function itanohSendStoryReply($footer) {
        var $input = $footer.find('.itanoh-story-reply-input');
        var text = $.trim($input.val() || '');
        var storyId = parseInt($footer.attr('data-story-id'), 10) || 0;
        if (!text || !storyId || $footer.data('busy')) { return; }
        $footer.data('busy', 1);
        var $send = $footer.find('.itanoh-story-send-btn').prop('disabled', true);
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/add-story-comment",
            type: 'post',
            dataType: 'json',
            data: { story_id: storyId, comment: text, [csrfName]: csrfHash },
            success: function (res) {
                if (res && res.ok) {
                    $input.val('');
                    if (window.toastr) {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.success('', 'Sent to chat');
                    }
                } else if (window.toastr) {
                    toastr.options.positionClass = 'toast-bottom-right';
                    toastr.error('', 'Could not send');
                }
            },
            error: function () {
                if (window.toastr) {
                    toastr.options.positionClass = 'toast-bottom-right';
                    toastr.error('', 'Could not send');
                }
            },
            complete: function () {
                $footer.data('busy', 0);
                $send.prop('disabled', false);
            }
        });
    }
    $(document).on('click', '.itanoh-story-send-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        itanohSendStoryReply($(this).closest('.itanoh-story-footer'));
    });
    $(document).on('keydown', '.itanoh-story-reply-input', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            itanohSendStoryReply($(this).closest('.itanoh-story-footer'));
        }
    });
    var itanohStorySendId = 0;
    function itanohRenderStoryFriendPick(list) {
        var $box = $('#itanohStorySendList').empty();
        if (!list || !list.length) {
            $box.html('<p class="itanoh-story-send-empty">No friends found</p>');
            return;
        }
        list.forEach(function (f) {
            var id = parseInt(f.id, 10) || 0;
            if (!id) { return; }
            var name = $('<div/>').text(f.name || '').html();
            var user = $('<div/>').text(f.username ? ('@' + f.username) : '').html();
            var pic = $('<div/>').text(f.pic || '').html();
            $box.append(
                '<label class="itanoh-story-send-row">' +
                '<input type="checkbox" class="itanoh-story-send-check" value="'+id+'">' +
                '<img src="'+pic+'" alt="">' +
                '<span class="itanoh-story-send-meta"><b>'+name+'</b>'+(user ? '<small>'+user+'</small>' : '')+'</span>' +
                '</label>'
            );
        });
    }
    function itanohLoadStoryFriends(q) {
        $.ajax({
            url: "<?php echo base_url(); ?>/mention-friends",
            type: 'get',
            dataType: 'json',
            data: { q: q || '', limit: 40 },
            success: function (res) {
                itanohRenderStoryFriendPick((res && res.list) ? res.list : []);
            },
            error: function () {
                itanohRenderStoryFriendPick([]);
            }
        });
    }
    $(document).on('click', '.itanoh-story-share-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        itanohStorySendId = parseInt($(this).attr('data-story-id'), 10) || 0;
        if (!itanohStorySendId) { return; }
        $('#itanohStorySendSearch').val('');
        itanohLoadStoryFriends('');
        var el = document.getElementById('itanohStorySendModal');
        if (el && window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
    });
    $(document).on('input', '#itanohStorySendSearch', function () {
        var q = $.trim($(this).val() || '');
        clearTimeout(window.__itanohStorySendTimer);
        window.__itanohStorySendTimer = setTimeout(function () { itanohLoadStoryFriends(q); }, 220);
    });
    $(document).on('click', '#itanohStorySendConfirm', function (e) {
        e.preventDefault();
        var ids = [];
        $('#itanohStorySendList .itanoh-story-send-check:checked').each(function () {
            var id = parseInt($(this).val(), 10) || 0;
            if (id) { ids.push(id); }
        });
        if (!itanohStorySendId || !ids.length) {
            if (window.toastr) {
                toastr.options.positionClass = 'toast-bottom-right';
                toastr.error('', 'Select at least one friend');
            }
            return;
        }
        var $btn = $(this).prop('disabled', true);
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/send-story-to-friends",
            type: 'post',
            dataType: 'json',
            data: { story_id: itanohStorySendId, friend_ids: ids, [csrfName]: csrfHash },
            success: function (res) {
                if (res && res.ok) {
                    var el = document.getElementById('itanohStorySendModal');
                    if (el && window.bootstrap && bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(el).hide();
                    }
                    if (window.toastr) {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.success('', 'Story sent');
                    }
                } else if (window.toastr) {
                    toastr.options.positionClass = 'toast-bottom-right';
                    toastr.error('', 'Could not send story');
                }
            },
            error: function () {
                if (window.toastr) {
                    toastr.options.positionClass = 'toast-bottom-right';
                    toastr.error('', 'Could not send story');
                }
            },
            complete: function () { $btn.prop('disabled', false); }
        });
    });
    var itanohStoryCommentId = 0;
    var itanohStoryCommentCanPost = 0;
    var itanohStoryCommentIsOwner = 0;
    var itanohStoryCommentParentId = 0;
    var itanohStoryCommentEmojiPicker = null;
    function itanohInsertAtCursor(input, text) {
        if (!input) { return; }
        var start = input.selectionStart || 0;
        var end = input.selectionEnd || 0;
        var val = String(input.value || '');
        input.value = val.slice(0, start) + text + val.slice(end);
        var pos = start + String(text).length;
        try {
            input.setSelectionRange(pos, pos);
        } catch (err) {}
        input.focus();
    }
    function itanohInitStoryCommentEmoji() {
        var button = document.getElementById('itanohStoryCommentEmoji');
        var input = document.getElementById('itanohStoryCommentInput');
        if (!button || !input || typeof EmojiButton === 'undefined' || itanohStoryCommentEmojiPicker) {
            return;
        }
        itanohStoryCommentEmojiPicker = new EmojiButton({ position: 'top-start', autoHide: false });
        itanohStoryCommentEmojiPicker.on('emoji', function (emoji) {
            itanohInsertAtCursor(input, emoji);
        });
        button.addEventListener('mousedown', function (event) {
            event.preventDefault();
            event.stopPropagation();
        });
        button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            itanohStoryCommentEmojiPicker.togglePicker(button);
            setTimeout(function () {
                document.querySelectorAll('body > .wrapper').forEach(function (el) {
                    if (el.querySelector('.emoji-picker')) {
                        el.style.zIndex = '1065';
                    }
                });
            }, 0);
        });
    }
    function itanohStoryCommentHeartHtml(id, loved, likes) {
        var likeBadge = likes > 0 ? '<b class="itanoh-story-cmt-like-count">'+likes+'</b>' : '';
        return '<button type="button" class="itanoh-story-cmt-heart'+(loved ? ' is-active' : '')+'" data-comment-id="'+id+'" title="Like" aria-label="Like">' +
            '<i class="bi bi-heart'+(loved ? '-fill' : '')+'"></i>'+likeBadge+'</button>';
    }
    function itanohStoryCommentRowHtml(item, isOwner) {
        var name = $('<div/>').text(item.name || 'User').html();
        var text = $('<div/>').text(item.text || '').html();
        var pic = $('<div/>').text(item.pic || '').html();
        var id = parseInt(item.id, 10) || 0;
        var loved = (item.loved == 1 || item.loved === true);
        var likes = parseInt(item.likes, 10) || 0;
        var isReply = (item.is_reply == 1 || item.is_reply === true || parseInt(item.parent_id, 10) > 0);
        var del = (item.mine == 1 || item.mine === true)
            ? '<button type="button" class="itanoh-story-comment-del" data-comment-id="'+id+'" title="Delete" aria-label="Delete"><i class="bi bi-trash3"></i></button>'
            : '';
        var replyBtn = (isOwner && !isReply)
            ? '<button type="button" class="itanoh-story-comment-reply" data-comment-id="'+id+'" data-name="'+name+'" title="Reply">Reply</button>'
            : '';
        var repliesHtml = '';
        if (!isReply && item.replies && item.replies.length) {
            repliesHtml = '<div class="itanoh-story-comment-replies">';
            item.replies.forEach(function (reply) {
                repliesHtml += itanohStoryCommentRowHtml($.extend({}, reply, { is_reply: 1 }), isOwner);
            });
            repliesHtml += '</div>';
        }
        return '<div class="itanoh-story-comment-block'+(isReply ? ' is-reply' : '')+'" data-comment-id="'+id+'">' +
            '<div class="itanoh-story-comment-row" data-comment-id="'+id+'">' +
            '<img src="'+pic+'" alt="">' +
            '<div class="itanoh-story-comment-body"><b>'+name+'</b><span>'+text+'</span>'+replyBtn+'</div>' +
            '<div class="itanoh-story-comment-actions">' +
            del +
            itanohStoryCommentHeartHtml(id, loved, likes) +
            '</div></div>' + repliesHtml + '</div>';
    }
    function itanohRenderStoryCommentsModalList(list, isOwner) {
        var $list = $('#itanohStoryCommentsList').empty();
        if (!list || !list.length) {
            $list.html('<p class="itanoh-story-comments-empty">No comments yet</p>');
            return;
        }
        list.forEach(function (item) {
            $list.append(itanohStoryCommentRowHtml(item, !!isOwner));
        });
    }
    function itanohClearStoryCommentReplyTarget() {
        itanohStoryCommentParentId = 0;
        $('#itanohStoryCommentReplyHint').addClass('d-none').text('');
        $('#itanohStoryCommentInput').attr('placeholder', 'Write a comment...');
    }
    function itanohOpenStoryCommentsModal(storyId, canPost) {
        itanohStoryCommentId = parseInt(storyId, 10) || 0;
        itanohStoryCommentCanPost = 1;
        itanohStoryCommentIsOwner = 0;
        itanohClearStoryCommentReplyTarget();
        if (!itanohStoryCommentId) { return; }
        $('#itanohStoryCommentsCompose').show();
        $('#itanohStoryCommentInput').val('');
        $('#itanohStoryCommentsList').html('<p class="itanoh-story-comments-empty">Loading...</p>');
        itanohInitStoryCommentEmoji();
        var el = document.getElementById('itanohStoryCommentsModal');
        if (el && window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
        $.ajax({
            url: "<?php echo base_url(); ?>/story-comments",
            type: 'get',
            dataType: 'json',
            data: { story_id: itanohStoryCommentId },
            success: function (res) {
                itanohStoryCommentIsOwner = (res && parseInt(res.is_owner, 10) === 1) ? 1 : 0;
                itanohRenderStoryCommentsModalList((res && res.list) ? res.list : [], itanohStoryCommentIsOwner);
            },
            error: function () {
                itanohRenderStoryCommentsModalList([], 0);
            }
        });
    }
    $(document).on('click', '.itanoh-story-comments-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var storyId = parseInt($(this).attr('data-story-id'), 10)
            || parseInt($(this).closest('.itanoh-story-footer').attr('data-story-id'), 10)
            || 0;
        var canPost = String($(this).attr('data-can-post') || '0') === '1';
        itanohOpenStoryCommentsModal(storyId, canPost);
    });
    $(document).on('click', '.itanoh-story-comment-reply', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (!itanohStoryCommentIsOwner) { return; }
        var parentId = parseInt($(this).attr('data-comment-id'), 10) || 0;
        var name = String($(this).attr('data-name') || 'User');
        if (!parentId) { return; }
        itanohStoryCommentParentId = parentId;
        $('#itanohStoryCommentReplyHint').removeClass('d-none').html(
            'Replying to <b></b> <button type="button" class="itanoh-story-comment-reply-cancel">Cancel</button>'
        );
        $('#itanohStoryCommentReplyHint b').text(name);
        $('#itanohStoryCommentInput').attr('placeholder', 'Reply to '+name+'...').val('@'+name+' ').trigger('focus');
    });
    $(document).on('click', '.itanoh-story-comment-reply-cancel', function (e) {
        e.preventDefault();
        itanohClearStoryCommentReplyTarget();
        $('#itanohStoryCommentInput').val('');
    });
    $(document).on('click', '#itanohStoryCommentSend', function (e) {
        e.preventDefault();
        var $input = $('#itanohStoryCommentInput');
        var text = $.trim($input.val() || '');
        if (!text || !itanohStoryCommentId) { return; }
        var parentId = parseInt(itanohStoryCommentParentId, 10) || 0;
        if (parentId > 0 && !itanohStoryCommentIsOwner) { return; }
        var $btn = $(this).prop('disabled', true);
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/post-story-comment",
            type: 'post',
            dataType: 'json',
            data: { story_id: itanohStoryCommentId, parent_id: parentId, comment: text, [csrfName]: csrfHash },
            success: function (res) {
                if (res && res.ok && res.comment) {
                    $input.val('');
                    itanohClearStoryCommentReplyTarget();
                    var $list = $('#itanohStoryCommentsList');
                    $list.find('.itanoh-story-comments-empty').remove();
                    var c = res.comment;
                    if (parseInt(c.parent_id, 10) > 0) {
                        var $parent = $list.find('.itanoh-story-comment-block[data-comment-id="'+c.parent_id+'"]').first();
                        if ($parent.length) {
                            var $wrap = $parent.children('.itanoh-story-comment-replies');
                            if (!$wrap.length) {
                                $wrap = $('<div class="itanoh-story-comment-replies"></div>').appendTo($parent);
                            }
                            $wrap.append(itanohStoryCommentRowHtml($.extend({}, c, { is_reply: 1 }), itanohStoryCommentIsOwner));
                        }
                    } else {
                        $list.append(itanohStoryCommentRowHtml($.extend({}, c, { replies: [] }), itanohStoryCommentIsOwner));
                    }
                    if (window.toastr) {
                        toastr.options.positionClass = 'toast-bottom-right';
                        toastr.success('', parentId ? 'Reply added' : 'Comment added');
                    }
                } else if (window.toastr) {
                    toastr.options.positionClass = 'toast-bottom-right';
                    toastr.error('', 'Could not comment');
                }
            },
            error: function () {
                if (window.toastr) {
                    toastr.options.positionClass = 'toast-bottom-right';
                    toastr.error('', 'Could not comment');
                }
            },
            complete: function () { $btn.prop('disabled', false); }
        });
    });
    $(document).on('keydown', '#itanohStoryCommentInput', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('#itanohStoryCommentSend').trigger('click');
        }
    });
    $(document).on('click', '.itanoh-story-comment-del', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);
        var commentId = parseInt($btn.attr('data-comment-id'), 10) || 0;
        var $row = $btn.closest('.itanoh-story-comment-row');
        var $list = $('#itanohStoryCommentsList');
        if (!commentId || $btn.data('busy')) { return; }
        $btn.data('busy', 1).prop('disabled', true);
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/delete-story-comment",
            type: 'post',
            dataType: 'json',
            data: { comment_id: commentId, [csrfName]: csrfHash },
            success: function (res) {
                if (res && res.ok) {
                    var $block = $row.closest('.itanoh-story-comment-block');
                    if ($block.hasClass('is-reply')) {
                        $block.remove();
                    } else {
                        $block.remove();
                    }
                    if (!$list.find('.itanoh-story-comment-row').length) {
                        $list.html('<p class="itanoh-story-comments-empty">No comments yet</p>');
                    }
                } else {
                    $btn.data('busy', 0).prop('disabled', false);
                }
            },
            error: function () {
                $btn.data('busy', 0).prop('disabled', false);
            }
        });
    });
    $(document).on('click', '.itanoh-story-cmt-heart', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);
        var commentId = parseInt($btn.attr('data-comment-id'), 10) || 0;
        if (!commentId || $btn.data('busy')) { return; }
        var wasActive = $btn.hasClass('is-active');
        var prevCount = parseInt($btn.find('.itanoh-story-cmt-like-count').text(), 10) || 0;
        var nextActive = !wasActive;
        var nextCount = Math.max(0, prevCount + (nextActive ? 1 : -1));
        $btn.toggleClass('is-active', nextActive);
        $btn.find('i.bi').attr('class', nextActive ? 'bi bi-heart-fill' : 'bi bi-heart');
        $btn.find('.itanoh-story-cmt-like-count').remove();
        if (nextCount > 0) {
            $btn.append('<b class="itanoh-story-cmt-like-count">'+nextCount+'</b>');
        }
        $btn.data('busy', 1);
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/add-story-comment-reaction",
            type: 'post',
            dataType: 'json',
            data: { comment_id: commentId, emoji: '❤️', [csrfName]: csrfHash },
            success: function (res) {
                if (!(res && res.ok)) {
                    $btn.toggleClass('is-active', wasActive);
                    $btn.find('i.bi').attr('class', wasActive ? 'bi bi-heart-fill' : 'bi bi-heart');
                    $btn.find('.itanoh-story-cmt-like-count').remove();
                    if (prevCount > 0) {
                        $btn.append('<b class="itanoh-story-cmt-like-count">'+prevCount+'</b>');
                    }
                    return;
                }
                var liked = parseInt(res.loved, 10) === 1;
                var likes = parseInt(res.likes, 10) || 0;
                $btn.toggleClass('is-active', liked);
                $btn.find('i.bi').attr('class', liked ? 'bi bi-heart-fill' : 'bi bi-heart');
                $btn.find('.itanoh-story-cmt-like-count').remove();
                if (likes > 0) {
                    $btn.append('<b class="itanoh-story-cmt-like-count">'+likes+'</b>');
                }
            },
            error: function () {
                $btn.toggleClass('is-active', wasActive);
                $btn.find('i.bi').attr('class', wasActive ? 'bi bi-heart-fill' : 'bi bi-heart');
                $btn.find('.itanoh-story-cmt-like-count').remove();
                if (prevCount > 0) {
                    $btn.append('<b class="itanoh-story-cmt-like-count">'+prevCount+'</b>');
                }
            },
            complete: function () { $btn.data('busy', 0); }
        });
    });
    $(document).on('click', '.itanoh-story-reply-input, .itanoh-story-send-btn, .itanoh-story-share-btn, .itanoh-story-heart-btn, .itanoh-story-comments-btn', function (e) {
        e.stopPropagation();
    });
</script>

<div class="modal fade" id="itanohStoryCommentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content itanoh-story-comments-modal">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Story comments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2">
                <div id="itanohStoryCommentsList" class="itanoh-story-comments-list scrollbar"></div>
                <div id="itanohStoryCommentReplyHint" class="itanoh-story-comment-reply-hint d-none"></div>
                <div id="itanohStoryCommentsCompose" class="itanoh-story-comments-compose">
                    <button type="button" class="itanoh-story-cmt-emoji" id="itanohStoryCommentEmoji" title="Emoji" aria-label="Emoji">
                        <i class="bi bi-emoji-smile"></i>
                    </button>
                    <input type="text" id="itanohStoryCommentInput" class="form-control" placeholder="Write a comment..." maxlength="500" autocomplete="off">
                    <button type="button" class="btn btn-primary" id="itanohStoryCommentSend">Post</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="itanohStorySendModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content itanoh-story-send-modal">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Send story</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2">
                <input type="search" id="itanohStorySendSearch" class="form-control itanoh-story-send-search" placeholder="Search friends..." autocomplete="off">
                <div id="itanohStorySendList" class="itanoh-story-send-list scrollbar"></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-primary w-100" id="itanohStorySendConfirm">Send</button>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-4 col-md-4 col-sm-6 col-12">

</div>

</body>

<?php
    if($page=='profile')
    {
        ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="<?php echo base_url();?>/assets/js/profile.js?v=20261221h"></script>
        <?php
    }
?>

</html>