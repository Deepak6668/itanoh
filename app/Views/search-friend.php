<?php
if(!empty($srch_data))
{
    if($srch_data == false)
    {
        echo "no firends!";
    }
    elseif($srch_data == true)
    {
        foreach($srch_data as $srch_data1)
        {
?>
    <div class="pages-box d-flex align-items-center">
        <div class="me-3">
            <?php
                $profile_pic = $srch_data1->profile_pic;
                if($srch_data1 == null)
                {
                    ?>
                        <img src="<?php echo base_url();?>/assets/images/user.jpg" class="img-fluid user" alt="">
                    <?php
                }
                else
                {
                    ?>
                        <img src="<?php echo base_url() . '/' . $profile_pic;?>" class="img-fluid user" alt="">
                    <?php
                }
            ?>
            
        </div>
        <div class="w-100">
            
                
                <?php
                    if($friend_val->status == 1)
                    {
                        ?>
                            <h6 class="mb-0 fw-normal"><?php echo $friend_val->name;?>
                            <span class="float-end text-muted fs-12">
                            <i class="fa-solid fa-circle float-end"></i>
                        <?php
                    }
                    elseif($friend_val->status == 0)
                    {
                        ?>
                            <h6 class="mb-0 fw-normal"><?php echo $friend_val->name;?>
                            <span class="float-end text-muted fs-12">
                        <?php
                        $s = $friend_val->last_logi;
                                        
                        $SECOND = 1;
                        $MINUTE = 60 * $SECOND;
                        $HOUR = 60 * $MINUTE;
                        $DAY = 24 * $HOUR;
                        $MONTH = 30 * $DAY;
                        $before = time() - $s;
                        
                        if ($before < 0)
                        {
                            echo "not yet";
                        }

                        if ($before < 1 * $MINUTE)
                        {
                            echo ($before <5) ? " just now" : $before . " sec";
                        }

                        if ($before < 2 * $MINUTE)
                        {
                            echo "1 min";
                        }

                        if ($before < 45 * $MINUTE)
                        {
                            echo floor($before / 60) . " min";
                        }

                        if ($before > 45 * $MINUTE && $before < 90 * $MINUTE)
                        {
                            echo "1 hour";
                        }

                        if ($before > 90 * $MINUTE && $before < 24 * $HOUR)
                        {

                            echo floor($before / 60 / 60). " hour";
                        }

                        if ($before > 24 * $HOUR && $before < 48 * $HOUR)
                        {
                            echo "1 day";
                        }

                        if ($before > 48 * $HOUR && $before < 30 * $DAY)
                        {
                            echo floor($before / 60 / 60 / 24) . " day";
                        }


                        if ($before > 30 * $DAY && $before < 12 * $MONTH)
                        {
                            $months = floor($before / 60 / 60 / 24 / 30);
                            echo $months <= 1 ? "1 month" : $months . " month";
                        }
                        elseif($before > 12 * $MONTH)
                        {
                            $years = floor  ($before / 60 / 60 / 24 / 30 / 12);
                            echo $years <= 1 ? "1 year ago" : $years." years";
                        }
                    }
                ?>
            </span>
            </h6>
        </div>
    </div>
<?php
        }
    }
}
?>