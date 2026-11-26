<?php
$array = [];
if(!empty($requested))
{
    foreach ($requested as $request) {
        $req_group = $request->group_id;
        array_push($array, $req_group);
    }
} 
if($group): ?>
<?php foreach($group as $group): ?>
<div class="col-lg-4 col-md-4 col-sm-12 col-12">
    <div class="group-boxs">
        <div class="img1">
            <a href="<?php echo base_url(); ?>/group-info/<?php echo $group->group_id; ?>"> 
            	<?php if($group->group_cover!=""){ ?>
                <img src="<?php echo base_url(); ?>/<?php echo $group->group_cover; ?>" class="img-fluid w-100" alt="">
            <?php }else{ ?>
            	<img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
            <?php } ?>
            </a>
        </div>
        <div class="txt">
            <h5 class="fs-6 mb-1"><a href="<?php echo base_url(); ?>/group-info/<?php echo $group->group_id; ?>"><?php echo ucfirst($group->group_name); ?></a></h5>
            <p class="text-muted mb-1 fs-13"><?php echo $group->members_count; ?> membres </p>
            <div>
                <?php
                if(!in_array($group->group_id,$array))
                {
                    ?>
                <a href="javascript:void(0);" onclick="joingroup('<?php echo $group->group_id; ?>')" class="btn btn1 mt-3 w-100 sugg-<?php echo $group->group_id; ?>">Rejoindre le groupe</a>
                <a href="javascript:void(0);" style="display:none;" class="btn btn1 mt-3 w-100 sugge-<?php echo $group->group_id; ?>">Demandée</a>
                    <?php
                }
                else
                {
                    ?>
                <a href="javascript:void(0);" class="btn btn1 mt-3 w-100">Demandée</a>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>