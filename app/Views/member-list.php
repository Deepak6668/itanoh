<?php
$loginId = session()->id;
if($row->group_admin == $loginId){
if(!empty($request)){ ?>
<div class="col-lg-12 col-12" >
	<div class="card card1">
	    <div class="card-header">
	        <h5 class="fs-6 mb-0">Member Request</h5>
	    </div>
	    <div class="card-body">
	    	<?php
	    		foreach($request as $req)
	    		{
	    			$profile_img1 = base_url().'/assets/images/user.jpg';
	    			if($req->profile_pic !="")
	    			{
	    				$profile_img1 = base_url().'/'.$req->profile_pic;
	    			}

	    			?>
	    		<div class="pages-box d-flex align-items-center">
			        <div class="me-3">
			         	<img src="<?php echo $profile_img1; ?>" class="img-fluid user" alt="">
			        </div>
			        <div class="w-100">
			            <a href="<?php echo base_url(); ?>/<?php echo $req->username; ?>" id="" target="_blank">
			               	<h6 class="mb-0 fw-normal"><?php echo ucwords(strtolower($req->name));?></h6>
			        	</a>
			        	<span class="float-end">
				        	<a onclick="reject_group_request('<?php echo $req->group_id; ?>','<?php echo $req->user_id; ?>')" title="cancel"><i class="fa fa-times-circle text-danger"></i></a>
				        	<a onclick="accept_group_request('<?php echo $req->group_id; ?>','<?php echo $req->user_id; ?>')" title="accept"><i class="fa fa-check-circle text-success"></i></a>
			        	</span>
			        </div>
			    </div>	
	    			<?php
	    		}
	    	?>
	        
	    </div>
	</div>
</div>
<?php } } ?>
<div class="col-lg-12 col-12" >
	<div class="card card1">
	    <div class="card-header">
	        <h5 class="fs-6 mb-0">Members</h5>
	    </div>
	    <div class="card-body">
	    	<?php
	    	if(!empty($row))
	    	{
	    		$profile_pic = base_url().'/assets/images/user.jpg';
				if($row->profile_pic !="")
				{
					$profile_pic = base_url().'/'.$row->profile_pic;
				}
	    		?>
	    		<a href="<?php echo base_url(); ?>/<?php echo $row->username; ?>" id="" target="_blank">
		    		<div class="pages-box d-flex align-items-center">
				        <div class="me-3">
				         	<img src="<?php echo $profile_pic; ?>" class="img-fluid user" alt="">
				        </div>
				        <div class="w-100">
				            <h6 class="mb-0 fw-normal"><?php echo ucwords(strtolower($row->name));?></h6><span class="text-muted fs-12">Admin</span>
				        </div>
				    </div>
			    </a>
	    		<?php
	    	}
	    	if(!empty($result))
	    	{
	    		foreach($result as $res)
	    		{
	    			$profile_img = base_url().'/assets/images/user.jpg';
	    			if($res->profile_pic !="")
	    			{
	    				$profile_img = base_url().'/'.$res->profile_pic;
	    			}

	    			?>
	    		<div class="pages-box d-flex align-items-center">
			        <div class="me-3">
			         	<img src="<?php echo $profile_img; ?>" class="img-fluid user" alt="">
			        </div>
			        <div class="w-100">
			            <a href="<?php echo base_url(); ?>/<?php echo $res->username; ?>" id="" target="_blank">
			               	<h6 class="mb-0 fw-normal"><?php echo ucwords(strtolower($res->name));?></h6>
			        	</a>
			        </div>
			    </div>	
	    			<?php
	    		}
	    	}
	    	?>
	        
	    </div>
	</div>
</div>