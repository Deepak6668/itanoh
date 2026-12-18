<?php
if (!empty($ajax)) {
    echo '<!--itanoh more="'.(int) ($more ?? 0).'" next="'.(int) ($next ?? 0).'"-->';
}
$type = $type ?? 'list';
$rows = $rows ?? [];
foreach ($rows as $row) {
    $uid = (int) $row->user_id;
    $name = htmlspecialchars($row->name ?? '', ENT_QUOTES, 'UTF-8');
    $username = htmlspecialchars($row->username ?? '', ENT_QUOTES, 'UTF-8');
    $pic = empty($row->profile_pic)
        ? base_url().'/assets/images/user.jpg'
        : base_url().'/'.$row->profile_pic;
    $profileUrl = base_url().'/'.$row->username;

    if ($type === 'list') {
        $chatUrl = base_url().'/chats/'.md5((string) $uid);
        ?>
        <div class="col-lg-4 col-md-6 col-12" id="unfrnd<?php echo $uid; ?>" data-chat="<?php echo $chatUrl; ?>">
            <div class="friend-list itanoh-friend-card">
                <a class="itanoh-friend-photo" href="<?php echo $profileUrl; ?>">
                    <img src="<?php echo $pic; ?>" alt="" class="img-fluid w-100">
                </a>
                <div class="txt">
                    <h5 class="fs-6 mb-1"><a href="<?php echo $profileUrl; ?>"><?php echo $name; ?></a></h5>
                    <p class="text-muted mb-1">@<?php echo $username; ?></p>
                    <div class="itanoh-friend-actions">
                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                        <button value="<?php echo $uid; ?>" class="btn btn1 mt-2 w-100 unfriend_req">Ne plus être ami</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } elseif ($type === 'request') {
        ?>
        <div class="col-lg-4 col-md-6 col-12" id="del_frnd<?php echo $uid; ?>">
            <div class="friend-list itanoh-friend-card">
                <a class="itanoh-friend-photo" href="<?php echo $profileUrl; ?>">
                    <img src="<?php echo $pic; ?>" alt="" class="img-fluid w-100">
                </a>
                <div class="txt">
                    <h5 class="fs-6 mb-1"><a href="<?php echo $profileUrl; ?>"><?php echo $name; ?></a></h5>
                    <p class="text-muted mb-1">@<?php echo $username; ?></p>
                    <div class="itanoh-friend-actions">
                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                        <button value="<?php echo $uid; ?>" class="btn btn1 mt-2 w-100 confirm_req">Confirmer</button>
                        <button name="delete_req" id="<?php echo $uid; ?>" value="<?php echo $uid; ?>" class="btn btn1 btn-light mt-2 w-100 delete_req">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } elseif ($type === 'sent') {
        ?>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="friend-list itanoh-friend-card">
                <a class="itanoh-friend-photo" href="<?php echo $profileUrl; ?>">
                    <img src="<?php echo $pic; ?>" alt="" class="img-fluid w-100">
                </a>
                <div class="txt">
                    <h5 class="fs-6 mb-1"><a href="<?php echo $profileUrl; ?>"><?php echo $name; ?></a></h5>
                    <p class="text-muted mb-1">@<?php echo $username; ?></p>
                    <div class="itanoh-friend-actions">
                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                        <button class="btn btn1 mt-2 w-100 req_sent" id="req_sent<?php echo $uid; ?>" value="<?php echo $uid; ?>">Demande envoyée</button>
                        <button id="delete_req<?php echo $uid; ?>" value="<?php echo $uid; ?>" class="btn btn1 btn-light mt-2 w-100 delete_req1">Supprimer la demande</button>
                        <button class="btn btn1 mt-2 w-100 add_friend" id="add_friend<?php echo $uid; ?>" value="<?php echo $uid; ?>" style="display: none;">Ajouter un ami</button>
                        <button id="remove_frnd<?php echo $uid; ?>" value="<?php echo $uid; ?>" class="btn btn1 btn-light mt-2 w-100 remove_frnd" style="display: none;">Retirer</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } else {
        ?>
        <div class="col-lg-4 col-md-6 col-12" id="re_hide<?php echo $uid; ?>">
            <div class="friend-list itanoh-friend-card">
                <a class="itanoh-friend-photo" href="<?php echo $profileUrl; ?>">
                    <img src="<?php echo $pic; ?>" alt="" class="img-fluid w-100">
                </a>
                <div class="txt">
                    <h5 class="fs-6 mb-1"><a href="<?php echo $profileUrl; ?>"><?php echo $name; ?></a></h5>
                    <p class="text-muted mb-1">@<?php echo $username; ?></p>
                    <div class="itanoh-friend-actions">
                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                        <button class="btn btn1 mt-2 w-100 req_sent" id="req_sent<?php echo $uid; ?>" value="<?php echo $uid; ?>" style="display: none;">Demande envoyée</button>
                        <button id="delete_req<?php echo $uid; ?>" value="<?php echo $uid; ?>" class="btn btn1 btn-light mt-2 w-100 delete_req1" style="display: none;">Supprimer la demande</button>
                        <button class="btn btn1 mt-2 w-100 add_friend" id="add_friend<?php echo $uid; ?>" value="<?php echo $uid; ?>">Ajouter un ami</button>
                        <button id="remove_frnd<?php echo $uid; ?>" value="<?php echo $uid; ?>" class="btn btn1 btn-light mt-2 w-100 remove_frnd">Retirer</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
