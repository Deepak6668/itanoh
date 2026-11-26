<div class="message-box">
    <div class="scrollbar">
        <div class="inner">
            <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>
            <div class="chatslist">
<?php
    if(isset($friend_list) && $friend_list == '')
    {
        echo "pas d'amis!";
    }
    elseif(isset($friend_list) && $friend_list != '')
    {
        foreach($friend_list as $friend_val)
        {
?>

    <div class="pages-box d-flex align-items-center <?php echo $friend_val->name;?> <?php echo ucwords(strtolower($friend_val->name));?> <?php echo strtolower($friend_val->name);?>" id="chats<?php echo $friend_val->user_id;?>">
        <div class="me-3">
            
            <?php
                $profile_pic = $friend_val->profile_pic;
                if($profile_pic == null)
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
                <a href="<?php echo base_url(); ?>/chats/<?php echo md5($friend_val->user_id); ?>">
                <!--<a href="#">-->
                <?php
                    if($friend_val->status == 1)
                    {
                        ?>
                    <h6 class="mb-0 fw-normal"><?php echo ucwords(strtolower($friend_val->name));?>
                    <span class="float-end text-muted fs-12">
                    <i class="fa-solid fa-circle float-end"></i>

                    <?php
                    
                    ?>
                    <span id="chat_msgs" style="display: none;">
                        <?php
                            
                        ?>
                    </span>
                        <?php
                        
                    }
                    elseif($friend_val->status == 0)
                    {
                        ?>
                            <h6 class="mb-0 fw-normal"><?php echo ucwords(strtolower($friend_val->name));?>
                            <span class="float-end text-muted fs-12">
                        <?php
                        $s=0;
                        $before=0;
                        if($friend_val->last_logi!='')
                        {
                            $s = $friend_val->last_logi;
                            $SECOND = 1;
                            $MINUTE = 60 * $SECOND;
                            $HOUR = 60 * $MINUTE;
                            $DAY = 24 * $HOUR;
                            $MONTH = 30 * $DAY;
                            $before = time()-$s;
                        }  
                        
                        if ($before < 0 || $before == 0)
                        {
                            echo "not yet";
                        }

                        if ($before < 1 * $MINUTE)
                        {
                            echo ($before <5) ? " just now" : $before . " sec";
                        }

                        if ($before <= 2 * $MINUTE)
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

                            echo floor($before / 60 / 60). " hour ago";
                        }

                        if ($before > 24 * $HOUR && $before < 48 * $HOUR)
                        {
                            echo "1 day";
                        }

                        if ($before > 48 * $HOUR && $before < 30 * $DAY)
                        {
                            echo floor($before / 60 / 60 / 24) . " day ago";
                        }


                        if ($before > 30 * $DAY && $before < 12 * $MONTH)
                        {
                            $months = floor($before / 60 / 60 / 24 / 30);
                            echo $months <= 1 ? "1 month" : $months . " month ago";
                        }
                        elseif($before > 12 * $MONTH)
                        {
                            $years = floor  ($before / 60 / 60 / 24 / 30 / 12);
                            echo $years <= 1 ? "1 year ago" : $years." years ago";
                        }
                    }
                ?>
            </span>
        </a>
            </h6>
        </div>
    </div>
<?php
        }
    }
    else
    {
        echo '<p><a href="'.base_url().'/friends">Tu nas pas damis sur Itanoh <br>explorez les gens que vous connaissez</a></p>';
    }
?>
 </div>
                </div>
            </div>
            <div class="search-box2">
                <input type="text" id="friend-search" onkeyup="friendsearch(this.value);" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">
                <i class="fa-solid fa-search icon d-none d-lg-block"></i>
            </div>
        </div>