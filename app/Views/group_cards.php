<?php
if (!empty($ajax)) {
    echo '<!--itanoh-groups more="' . (int) ($more ?? 0) . '" next="' . (int) ($next ?? 0) . '"-->';
}
$type = $type ?? 'suggest';
$rows = $rows ?? [];
$requestedIds = $requestedIds ?? [];

foreach ($rows as $row) {
    if (is_array($row)) {
        $gid = (int) ($row['group_id'] ?? 0);
        $name = (string) ($row['group_name'] ?? '');
        $cover = (string) ($row['group_cover'] ?? '');
        $members = (int) ($row['members_count'] ?? 0);
    } else {
        if (!empty($row->group) && is_object($row->group)) {
            $gid = (int) ($row->group->group_id ?? $row->group_id ?? 0);
            $name = (string) ($row->group->group_name ?? '');
            $cover = (string) ($row->group->group_cover ?? '');
        } else {
            $gid = (int) ($row->group_id ?? 0);
            $name = (string) ($row->group_name ?? '');
            $cover = (string) ($row->group_cover ?? '');
        }
        $members = (int) ($row->members_count ?? 0);
    }
    if ($gid < 1) {
        continue;
    }
    $coverUrl = $cover !== ''
        ? base_url() . '/' . $cover
        : base_url() . '/assets/images/img1.jpg';
    $infoUrl = base_url() . '/group-info/' . $gid;
    $safeName = htmlspecialchars(ucfirst($name), ENT_QUOTES, 'UTF-8');
    ?>
    <div class="col-xl-4 col-lg-4 col-md-6 col-12" data-group-id="<?php echo $gid; ?>">
        <article class="itanoh-group-card group-boxs">
            <a class="itanoh-group-cover img1" href="<?php echo $infoUrl; ?>">
                <img src="<?php echo $coverUrl; ?>" class="img-fluid w-100" alt="">
            </a>
            <div class="txt">
                <h5><a href="<?php echo $infoUrl; ?>"><?php echo $safeName; ?></a></h5>
                <p><?php echo $members; ?> membres</p>
                <div class="itanoh-group-actions">
                    <?php if ($type === 'mine' || $type === 'joined') { ?>
                        <a href="<?php echo $infoUrl; ?>" class="itanoh-group-btn">Visite en groupe</a>
                    <?php } else {
                        $requested = in_array($gid, $requestedIds, true);
                        ?>
                        <a href="javascript:void(0);"
                           onclick="joingroup('<?php echo $gid; ?>')"
                           class="itanoh-group-btn sugg-<?php echo $gid; ?>"
                           style="<?php echo $requested ? 'display:none;' : ''; ?>">Rejoindre le groupe</a>
                        <a href="javascript:void(0);"
                           class="itanoh-group-btn is-requested sugge-<?php echo $gid; ?>"
                           style="<?php echo $requested ? '' : 'display:none;'; ?>">Demandée</a>
                    <?php } ?>
                </div>
            </div>
        </article>
    </div>
    <?php
}
?>
