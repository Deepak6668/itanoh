<?php include 'include/header.php'; ?>

<div class="d-flex itanoh-groups-page">
    <?php include 'include/sidebar.php'; ?>

    <div class="content w-100">
        <div class="container-fluid p-0 itanoh-groups-wrap">
            <?php include 'include/verify-reminder.php'; ?>

            <div class="itanoh-groups-head">
                <div>
                    <h1>Groupes</h1>
                    <p>Créez, rejoignez et explorez des communautés</p>
                </div>
                <a href="<?php echo base_url(); ?>/creategroup" class="itanoh-groups-create">
                    <i class="bi bi-plus-lg"></i> Créer un groupe
                </a>
            </div>

            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

            <div class="itanoh-groups-tabs" role="tablist">
                <button type="button" class="itanoh-groups-tab is-active" data-panel="mine">Mon groupe</button>
                <button type="button" class="itanoh-groups-tab" data-panel="joined">Groupe rejoint</button>
            </div>

            <div id="itanohGroupsMine">
                <div class="row g-3" id="mine_list">
                    <?php
                    if (empty($mygroups)) {
                        ?>
                        <div class="col-12">
                            <div class="itanoh-groups-empty">Vous n'avez pas encore créé de groupe.</div>
                        </div>
                        <?php
                    } else {
                        echo view('group_cards', [
                            'rows' => $mygroups,
                            'type' => 'mine',
                        ]);
                    }
                    ?>
                </div>
                <div class="itanoh-groups-loading" id="itanohMineLoading" aria-live="polite">
                    <span></span>
                    <p>Loading groups...</p>
                </div>
            </div>

            <div id="itanohGroupsJoined" style="display:none;">
                <div class="row g-3" id="joined_list">
                    <?php
                    if (empty($joined)) {
                        ?>
                        <div class="col-12">
                            <div class="itanoh-groups-empty">Vous n'avez encore rejoint aucun groupe.</div>
                        </div>
                        <?php
                    } else {
                        echo view('group_cards', [
                            'rows' => $joined,
                            'type' => 'joined',
                        ]);
                    }
                    ?>
                </div>
                <div class="itanoh-groups-loading" id="itanohJoinedLoading" aria-live="polite">
                    <span></span>
                    <p>Loading groups...</p>
                </div>
            </div>

            <div class="itanoh-groups-suggest">
                <h2>Suggéré pour vous</h2>
                <div class="row g-3" id="suggest_list">
                    <?php
                    if (empty($group)) {
                        ?>
                        <div class="col-12">
                            <div class="itanoh-groups-empty">Aucune suggestion</div>
                        </div>
                        <?php
                    } else {
                        echo view('group_cards', [
                            'rows' => $group,
                            'type' => 'suggest',
                            'requestedIds' => $requested_ids ?? [],
                        ]);
                    }
                    ?>
                </div>
                <div class="itanoh-groups-loading" id="itanohSuggestLoading" aria-live="polite">
                    <span></span>
                    <p>Loading more...</p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'friend-list.php'; ?>
</div>

<script type="text/javascript">
(function () {
    var feeds = {
        mine: { page: 1, busy: false, done: <?php echo empty($mygroups_more) ? 'true' : 'false'; ?>, box: '#mine_list', loader: '#itanohMineLoading', type: 'mine' },
        joined: { page: 1, busy: false, done: <?php echo empty($joined_more) ? 'true' : 'false'; ?>, box: '#joined_list', loader: '#itanohJoinedLoading', type: 'joined' },
        suggest: { page: 1, busy: false, done: <?php echo empty($suggest_more) ? 'true' : 'false'; ?>, box: '#suggest_list', loader: '#itanohSuggestLoading', type: 'suggest' }
    };
    var userScrolled = false;
    var activePanel = 'mine';
    var baseUrl = "<?php echo base_url(); ?>";

    function stripMeta(html) {
        var meta = /<!--itanoh-groups more="(\d)" next="(\d+)"-->/.exec(html || '');
        return {
            more: meta ? meta[1] === '1' : false,
            next: meta ? parseInt(meta[2], 10) || 0 : 0,
            html: (html || '').replace(/<!--itanoh-groups[\s\S]*?-->/, '')
        };
    }

    function showLoader(id, on) {
        $(id).toggleClass('is-on', !!on);
    }

    function loadGroups(key) {
        var feed = feeds[key];
        if (!feed || feed.busy || feed.done) { return; }
        if (key === 'mine' && activePanel !== 'mine') { return; }
        if (key === 'joined' && activePanel !== 'joined') { return; }
        feed.busy = true;
        showLoader(feed.loader, true);
        $.ajax({
            url: baseUrl + '/load_more_group?type=' + feed.type + '&page=' + feed.page,
            type: 'get',
            dataType: 'html',
            cache: false
        }).done(function (response) {
            var parsed = stripMeta(response);
            showLoader(feed.loader, false);
            if ($.trim(parsed.html) !== '') {
                $(feed.box).find('.itanoh-groups-empty').closest('.col-12').remove();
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
        if (activePanel === 'mine' && nearBottom($('#mine_list'))) {
            loadGroups('mine');
        }
        if (activePanel === 'joined' && nearBottom($('#joined_list'))) {
            loadGroups('joined');
        }
        if (nearBottom($('#suggest_list'))) {
            loadGroups('suggest');
        }
    }

    $(window).on('wheel touchmove scroll', function () {
        userScrolled = true;
        maybeLoad();
    });

    $(document).ready(function () {
        $('.itanoh-groups-tab').on('click', function () {
            var panel = $(this).data('panel');
            activePanel = panel;
            $('.itanoh-groups-tab').removeClass('is-active');
            $(this).addClass('is-active');
            if (panel === 'mine') {
                $('#itanohGroupsMine').show();
                $('#itanohGroupsJoined').hide();
                $('#itanohJoinedLoading').removeClass('is-on');
            } else {
                $('#itanohGroupsJoined').show();
                $('#itanohGroupsMine').hide();
                $('#itanohMineLoading').removeClass('is-on');
            }
        });
    });
})();
</script>

<?php include 'include/footer.php'; ?>
