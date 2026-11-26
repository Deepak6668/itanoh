<?php
$html_to_append='';
foreach($result as $val)
{
    if($val->sendMsg == $user_id)
    {
        $tag_txt = '<div class="sendMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'">';
    }
    elseif($val->receMsg == $user_id)
    {
        $tag_txt = '<div class="receMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'">';
    }

    if($val->img == null)
    {
        if($val->msg != "")
        {
            $ids = "'".$val->id.",".$val->sender_id.",".$val->receiver_id."'";
            $idss = $val->id.",".$val->sender_id.",".$val->receiver_id;

            if($val->img!="")
            {
                $html_to_append .= $tag_txt . '<p class="in mb-0" id="msg'.$val->id.'" onclick="get_time_date(this)"><img src="'.base_url().'/'.base64_decode($val->img).' class="img-fluid"></p><br><span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span></div>';
            }
            else
            {
                $html_to_append .= $tag_txt . '<p class="in mb-0" id="msg'.$val->id.'" onclick="get_time_date(this)">'.base64_decode($val->msg).'</p><br><span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span></div>';
            }
        }
    }
    else
    {
        $ids = "'".$val->id.",".$val->sender_id.",".$val->receiver_id."'";
        $idss = $val->id.",".$val->sender_id.",".$val->receiver_id;
        $html_to_append .= $tag_txt . '<p class="in mb-0" id="msg'.$val->id.'" onclick="get_time_date(this)"><img src="'.base_url().'/'.base64_decode($val->img).'" class="img-fluid"></p><br>
                <span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span>
            </div>';
    }

}
echo $html_to_append;
?>