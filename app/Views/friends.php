<?php include 'include/header.php';?>

    <div class="d-flex itanoh-friends">
        <?php include 'include/sidebar.php';?>

        <div class="content w-100">
            <div class="container-fluid p-0 profile-section itanoh-friends-wrap">
                <?php include 'include/verify-reminder.php';?>

                <div class="itanoh-friends-head">
                    <h1>Amis</h1>
                    <p>Gérez vos amis, demandes et suggestions</p>
                </div>

                <div class="itanoh-friends-tabs" role="tablist">
                    <button type="button" class="itanoh-friends-tab is-active" id="show_frnd_list" data-panel="list">Liste d'amis</button>
                    <button type="button" class="itanoh-friends-tab" id="show_frnd_req" data-panel="req">
                        Demande d'ami
                        <?php if (!empty($friend_re_count)) { ?>
                            <span class="itanoh-friends-badge"><?php echo (int) $friend_re_count; ?></span>
                        <?php } ?>
                    </button>
                </div>

                <div class="row g-3" id="frnd_list">
                    <?php
                    if (empty($friend_list)) {
                        ?>
                        <div class="col-12">
                            <div class="itanoh-friends-empty">Pas d'ami!</div>
                        </div>
                        <?php
                    } else {
                        echo view('friends_cards', [
                            'rows' => $friend_list,
                            'type' => 'list',
                            'more' => !empty($friend_list_more) ? 1 : 0,
                            'next' => 1,
                        ]);
                    }
                    ?>
                </div>
                <div class="itanoh-friends-loading" id="itanohFriendsLoading" aria-live="polite">
                    <span></span>
                    <p>Loading friends...</p>
                </div>

                <div id="frnd_req" style="display:none;">
                    <div class="row g-3" id="request_list">
                        <?php
                        if (empty($friend_re)) {
                            ?>
                            <div class="col-12">
                                <div class="itanoh-friends-empty">Aucune demande</div>
                            </div>
                            <?php
                        } else {
                            echo view('friends_cards', [
                                'rows' => $friend_re,
                                'type' => 'request',
                                'more' => !empty($friend_re_more) ? 1 : 0,
                                'next' => 1,
                            ]);
                        }
                        ?>
                    </div>
                    <div class="itanoh-friends-loading" id="itanohRequestLoading" aria-live="polite">
                        <span></span>
                        <p>Loading requests...</p>
                    </div>

                    <div class="col-12">
                        <h6 class="itanoh-friends-sub">Demandes envoyées</h6>
                    </div>
                    <div class="row g-3" id="sent_list">
                        <?php
                        if (empty($friend_by)) {
                            ?>
                            <div class="col-12">
                                <div class="itanoh-friends-empty">Aucune demande envoyée</div>
                            </div>
                            <?php
                        } else {
                            echo view('friends_cards', [
                                'rows' => $friend_by,
                                'type' => 'sent',
                                'more' => !empty($friend_by_more) ? 1 : 0,
                                'next' => 1,
                            ]);
                        }
                        ?>
                    </div>
                    <div class="itanoh-friends-loading" id="itanohSentLoading" aria-live="polite">
                        <span></span>
                        <p>Loading sent...</p>
                    </div>
                </div>

                <div class="itanoh-friends-suggest">
                    <h5>Les gens que vous connaissez peut-être</h5>
                    <div class="row g-3" id="suggest_list">
                        <?php
                        if (empty($peope_may_know)) {
                            ?>
                            <div class="col-12">
                                <div class="itanoh-friends-empty">Aucune suggestion</div>
                            </div>
                            <?php
                        } else {
                            echo view('friends_cards', [
                                'rows' => $peope_may_know,
                                'type' => 'suggest',
                                'more' => !empty($suggest_more) ? 1 : 0,
                                'next' => 1,
                            ]);
                        }
                        ?>
                    </div>
                    <div class="itanoh-friends-loading" id="itanohSuggestLoading" aria-live="polite">
                        <span></span>
                        <p>Loading more...</p>
                    </div>
                </div>
            </div>
        </div>

        <?php include('friend-list.php'); ?>
    </div>

<script type="text/javascript">
(function () {
    var feeds = {
        list: { page: 1, busy: false, done: <?php echo empty($friend_list_more) ? 'true' : 'false'; ?>, box: '#frnd_list', loader: '#itanohFriendsLoading' },
        request: { page: 1, busy: false, done: <?php echo empty($friend_re_more) ? 'true' : 'false'; ?>, box: '#request_list', loader: '#itanohRequestLoading' },
        sent: { page: 1, busy: false, done: <?php echo empty($friend_by_more) ? 'true' : 'false'; ?>, box: '#sent_list', loader: '#itanohSentLoading' },
        suggest: { page: 1, busy: false, done: <?php echo empty($suggest_more) ? 'true' : 'false'; ?>, box: '#suggest_list', loader: '#itanohSuggestLoading' }
    };
    var userScrolled = false;
    var activePanel = 'list';

    function stripMeta(html) {
        var meta = /<!--itanoh more="(\d)" next="(\d+)"-->/.exec(html || '');
        return {
            more: meta ? meta[1] === '1' : false,
            next: meta ? parseInt(meta[2], 10) || 0 : 0,
            html: (html || '').replace(/<!--itanoh[\s\S]*?-->/, '')
        };
    }

    function showLoader(id, on) {
        $(id).toggleClass('is-on', !!on);
    }

    function loadFriends(type) {
        var feed = feeds[type];
        if (!feed || feed.busy || feed.done) { return; }
        if (type === 'list' && activePanel !== 'list') { return; }
        if ((type === 'request' || type === 'sent') && activePanel !== 'req') { return; }
        feed.busy = true;
        showLoader(feed.loader, true);
        $.ajax({
            url: "<?php echo base_url(); ?>/load_more_friends?type=" + type + "&page=" + feed.page,
            type: 'get',
            dataType: 'html',
            cache: false
        }).done(function (response) {
            var parsed = stripMeta(response);
            showLoader(feed.loader, false);
            if ($.trim(parsed.html) !== '') {
                $(feed.box).find('.itanoh-friends-empty').closest('.col-12').remove();
                $(feed.box).append(parsed.html);
            }
            if (!parsed.more) {
                feed.done = true;
            } else {
                feed.page = parsed.next;
            }
            feed.busy = false;
        }).fail(function () {
            showLoader(feed.loader, false);
            feed.busy = false;
        });
    }

    function nearBottom($el) {
        if (!$el.length || !$el.is(':visible')) { return false; }
        var viewBottom = $(window).scrollTop() + $(window).height();
        return viewBottom > ($el.offset().top + $el.outerHeight() - 140);
    }

    function maybeLoad() {
        if (!userScrolled) { return; }
        if (activePanel === 'list') {
            if (nearBottom($('#frnd_list'))) { loadFriends('list'); }
        }
        if (activePanel === 'req') {
            if (nearBottom($('#request_list'))) { loadFriends('request'); }
            if (nearBottom($('#sent_list'))) { loadFriends('sent'); }
        }
        var $suggest = $('#suggest_list');
        if ($suggest.length && nearBottom($suggest)) {
            loadFriends('suggest');
        }
    }

    $(window).on('wheel touchmove scroll', function () {
        userScrolled = true;
        maybeLoad();
    });

    $(document).ready(function () {
        $('#frnd_req').hide();
        $('#show_frnd_req').on('click', function () {
            activePanel = 'req';
            $('#show_frnd_list').removeClass('is-active');
            $('#show_frnd_req').addClass('is-active');
            $('#frnd_list').hide();
            $('#itanohFriendsLoading').removeClass('is-on');
            $('#frnd_req').show();
        });

        $('#show_frnd_list').on('click', function () {
            activePanel = 'list';
            $('#show_frnd_list').addClass('is-active');
            $('#show_frnd_req').removeClass('is-active');
            $('#frnd_req').hide();
            $('#itanohRequestLoading, #itanohSentLoading').removeClass('is-on');
            $('#frnd_list').show();
        });

        $(document).on('click', '.add_friend', function () {
            var $btn = $(this);
            if ($btn.hasClass('is-sending') || $btn.prop('disabled')) { return; }
            var friend_id = $btn.val();
            var req_sent = '#req_sent' + friend_id;
            var delete_req = '#delete_req' + friend_id;
            var add_friend = '#add_friend' + friend_id;
            var remove_frnd = '#remove_frnd' + friend_id;
            var prevText = $btn.text();
            $btn.addClass('is-sending').prop('disabled', true).text('Envoi...');
            $(req_sent).addClass('is-sent').text('Demande envoyée').show();
            $(delete_req).show();
            $(add_friend).hide();
            $(remove_frnd).hide();
            $.ajax({
                url: "<?php echo base_url(); ?>/add-friend",
                type: "GET",
                data: {friend_id: friend_id},
                cache: false,
                success: function (result) {
                    if (String(result).trim() == '1') {
                        $(req_sent).addClass('is-sent').text('Demande envoyée').show();
                        $(delete_req).show();
                        $(add_friend).hide();
                        $(remove_frnd).hide();
                    } else {
                        $(req_sent).hide().removeClass('is-sent');
                        $(delete_req).hide();
                        $(add_friend).show().removeClass('is-sending').prop('disabled', false).text(prevText || 'Ajouter un ami');
                        $(remove_frnd).show();
                    }
                },
                error: function () {
                    $(req_sent).hide().removeClass('is-sent');
                    $(delete_req).hide();
                    $(add_friend).show().removeClass('is-sending').prop('disabled', false).text(prevText || 'Ajouter un ami');
                    $(remove_frnd).show();
                }
            });
        });

        $(document).on('click', '.confirm_req', function () {
            var confirm_id = $(this).val();
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/request-confirm",
                type: "GET",
                data: {confirm_id: confirm_id, [csrfName]: csrfHash},
                cache: false,
                success: function () {
                    $("#del_frnd" + confirm_id).hide();
                }
            });
        });

        $(document).on('click', '.remove_frnd', function () {
            var friend_id = $(this).val();
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url();?>/remove-friend",
                type: "get",
                data: {remove_friend: friend_id, [csrfName]: csrfHash},
                cache: false,
                success: function () {
                    $('#re_hide' + friend_id).hide();
                }
            });
        });

        $(document).on('click', '.delete_req', function () {
            var delete_req = $(this).val();
            var id_n = this.id;
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url();?>/delete-request",
                type: "get",
                data: {delete_req: delete_req, [csrfName]: csrfHash},
                cache: false,
                success: function () {
                    $('#del_frnd' + id_n).hide();
                }
            });
        });

        $(document).on('click', '.delete_req1', function () {
            var friend_id = $(this).val();
            var req_sent = '#req_sent' + friend_id;
            var delete_req1 = '#delete_req' + friend_id;
            var add_friend = '#add_friend' + friend_id;
            var remove_frnd = '#remove_frnd' + friend_id;
            $.ajax({
                url: "<?php echo base_url();?>/delete-request",
                type: "GET",
                data: {delete_req: friend_id},
                cache: false,
                success: function (result) {
                    if (result == 1) {
                        $(req_sent).hide();
                        $(delete_req1).hide();
                        $(add_friend).show();
                        $(remove_frnd).show();
                    }
                }
            });
        });

        $(document).on('click', '.unfriend_req', function () {
            var unfriend_req = $(this).val();
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/unfriend-request",
                type: "POST",
                data: {unfriend_req: unfriend_req, [csrfName]: csrfHash},
                cache: false,
                success: function () {
                    $("#unfrnd" + unfriend_req).hide();
                }
            });
        });
    });
})();
</script>

<?php include 'include/footer.php';?>
