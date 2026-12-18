<?php
$sidebarRows = isset($friend_list) && is_array($friend_list) ? $friend_list : (isset($friend_list) && is_object($friend_list) ? $friend_list : []);
$sidebarMore = !empty($sidebar_friends_more) ? 1 : 0;
$hasFriends = !empty($sidebarRows);
?>
<div class="message-box itanoh-amies">
    <div class="scrollbar" id="itanohAmiesScroll">
        <div class="inner">
            <div class="itanoh-amies-head">
                <h6 class="text-muted fw-500 mb-0 text-uppercase">Amies</h6>
                <span class="itanoh-amies-count" id="itanohAmiesCount"><?php echo $hasFriends ? count($sidebarRows) : 0; ?><?php echo $sidebarMore ? '+' : ''; ?></span>
            </div>
            <div class="chatslist" id="itanohAmiesList">
                <?php
                if (!$hasFriends) {
                    echo '<p class="itanoh-amies-empty-base"><a href="' . base_url() . '/friends">Tu n\'as pas d\'amis sur Itanoh<br>explorez les gens que vous connaissez</a></p>';
                } else {
                    echo view('friend_sidebar_rows', ['friend_list' => $sidebarRows]);
                }
                ?>
                <div class="itanoh-amies-search-empty" id="itanohAmiesSearchEmpty" style="display:none;">
                    Aucun ami trouvé avec ce nom
                </div>
                <div class="itanoh-amies-loading" id="itanohAmiesLoading" aria-live="polite">
                    <span></span>
                    <p>Recherche...</p>
                </div>
                <div class="itanoh-amies-more-loading" id="itanohAmiesMoreLoading" aria-live="polite">
                    <span></span>
                </div>
            </div>
        </div>
    </div>
    <div class="search-box2 itanoh-amies-search">
        <input type="text" id="friend-search" class="form-control" placeholder="Rechercher un ami" autocomplete="off">
        <i class="fa-solid fa-search icon d-none d-lg-block"></i>
    </div>
</div>
<script type="text/javascript">
(function () {
    if (window.itanohAmiesReady) { return; }
    window.itanohAmiesReady = true;

    var page = 1;
    var busy = false;
    var done = <?php echo $sidebarMore ? 'false' : 'true'; ?>;
    var searching = false;
    var searchTimer = null;
    var baseUrl = "<?php echo base_url(); ?>";
    var $scroll = null;
    var $list = null;
    var $empty = null;
    var $loading = null;
    var $moreLoading = null;
    var cacheHtml = null;

    function els() {
        $scroll = $('#itanohAmiesScroll');
        $list = $('#itanohAmiesList');
        $empty = $('#itanohAmiesSearchEmpty');
        $loading = $('#itanohAmiesLoading');
        $moreLoading = $('#itanohAmiesMoreLoading');
    }

    function stripMeta(html) {
        var meta = /<!--itanoh-sidebar more="(\d)" next="(\d+)"-->/.exec(html || '');
        return {
            more: meta ? meta[1] === '1' : false,
            next: meta ? parseInt(meta[2], 10) || 0 : 0,
            html: (html || '').replace(/<!--itanoh-sidebar[\s\S]*?-->/, '')
        };
    }

    function showSearchLoading(on) {
        if (!$loading) { return; }
        $loading.toggleClass('is-on', !!on);
    }

    function showMoreLoading(on) {
        if (!$moreLoading) { return; }
        $moreLoading.toggleClass('is-on', !!on);
    }

    function updateCount() {
        var n = $list.find('.itanoh-amies-row:visible').length;
        $('#itanohAmiesCount').text(n + (!searching && !done ? '+' : ''));
    }

    function loadMore() {
        if (busy || done || searching) { return; }
        busy = true;
        showMoreLoading(true);
        $.ajax({
            url: baseUrl + '/load_more_sidebar_friends',
            type: 'get',
            data: { page: page },
            dataType: 'html',
            cache: false
        }).done(function (response) {
            var parsed = stripMeta(response);
            if ($.trim(parsed.html) !== '') {
                $list.find('.itanoh-amies-empty-base').remove();
                $moreLoading.before(parsed.html);
            }
            if (!parsed.more) {
                done = true;
            } else {
                page = parsed.next;
            }
            updateCount();
        }).always(function () {
            showMoreLoading(false);
            busy = false;
        });
    }

    function runSearch(keyword) {
        keyword = (keyword || '').trim();
        els();
        if (!keyword) {
            searching = false;
            $empty.hide();
            showSearchLoading(false);
            if (cacheHtml !== null) {
                $list.find('.itanoh-amies-row, .itanoh-amies-empty-base').remove();
                $moreLoading.before(cacheHtml);
            } else {
                $list.find('.itanoh-amies-row').show().addClass('d-flex');
            }
            updateCount();
            return;
        }

        searching = true;
        showSearchLoading(true);
        $empty.hide();
        $.ajax({
            url: baseUrl + '/search_sidebar_friends',
            type: 'get',
            data: { keyword: keyword },
            dataType: 'html',
            cache: false
        }).done(function (response) {
            var html = (response || '').replace(/<!--itanoh-sidebar[\s\S]*?-->/, '');
            $list.find('.itanoh-amies-row, .itanoh-amies-empty-base').remove();
            if ($.trim(html) === '') {
                $empty.show();
            } else {
                $empty.hide();
                $moreLoading.before(html);
            }
            updateCount();
        }).fail(function () {
            // client fallback
            var q = keyword.toLowerCase();
            var shown = 0;
            $list.find('.itanoh-amies-row').each(function () {
                var n = ($(this).attr('data-name') || '').toLowerCase();
                var ok = n.indexOf(q) !== -1;
                $(this).toggle(ok).toggleClass('d-flex', ok);
                if (ok) { shown++; }
            });
            $empty.toggle(shown === 0);
            updateCount();
        }).always(function () {
            showSearchLoading(false);
        });
    }

    window.friendsearch = function (name) {
        clearTimeout(searchTimer);
        var keyword = name || '';
        if (!keyword.trim()) {
            runSearch('');
            return;
        }
        els();
        showSearchLoading(true);
        searchTimer = setTimeout(function () {
            runSearch(keyword);
        }, 280);
    };

    $(document).ready(function () {
        els();
        cacheHtml = $list.find('.itanoh-amies-row').clone().wrapAll('<div/>').parent().html() || '';

        $(document).off('keyup.itanohAmies input.itanohAmies', '#friend-search')
            .on('keyup.itanohAmies input.itanohAmies', '#friend-search', function () {
                friendsearch(this.value);
            });

        $scroll.off('scroll.itanohAmies').on('scroll.itanohAmies', function () {
            if (searching || busy || done) { return; }
            var el = this;
            if (el.scrollTop + el.clientHeight >= el.scrollHeight - 80) {
                loadMore();
            }
        });
    });
})();
</script>
