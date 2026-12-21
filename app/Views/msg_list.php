<?php
$html_to_append = '';
foreach ($result as $val) {
    $senderId = (int) ($val->sender_id ?? 0);
    $isMine = ($senderId === (int) $user_id);
    $tag_txt = $isMine
        ? '<div class="sendMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'">'
        : '<div class="receMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'">';

    if (!empty($val->img)) {
        $html_to_append .= $tag_txt
            . '<p class="in mb-0" id="msg'.$val->id.'" onclick="get_time_date(this)"><img src="'.base_url().'/'.base64_decode($val->img).'" class="img-fluid"></p><br>'
            . '<span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i', strtotime($val->submit_date)).'</span></div>';
    } elseif ($val->msg != '') {
        $html_to_append .= $tag_txt
            . '<div class="in mb-0" id="msg'.$val->id.'" onclick="get_time_date(this)">'.itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</div><br>'
            . '<span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i', strtotime($val->submit_date)).'</span></div>';
    }
}
echo $html_to_append;
?>
