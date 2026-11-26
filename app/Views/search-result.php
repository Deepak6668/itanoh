<?php 
if(isset($people) && !empty($people))
{
	foreach($people as $peop)
	{
		if($peop->profile_pic!="")
		{
			$img = base_url().'/'.$peop->profile_pic;
		}
		else
		{
			$img = base_url().'/assets/images/user.jpg';
		}
		?>
<div class="pages-box d-flex align-items-center">
    <a href="<?php echo base_url().'/'.$peop->username; ?>">
    	<div class="me-3">
    		<img src="<?php echo $img; ?>" class="img-fluid user" alt="">
    	</div>
    </a>
    <a href="<?php echo base_url().'/'.$peop->username; ?>">
    	<div class="w-100">
    		<h6 class="mb-0 fw-normal">
    		 <?php echo $peop->name; ?>
    		</h6>
    		<p>People</p>
    	</div>
    </a>
</div>			
		<?php
	}
}
if(isset($post) && !empty($post))
{ 
	?>
	<div class="pages-box d-flex align-items-center">
	    <a href="<?php echo base_url(); ?>/search/<?php echo $keyword; ?>">
	    	<div class="me-3">
	    		<i class="fa fa-search"></i>
	    	</div>
	   	</a>
	   	<a href="<?php echo base_url(); ?>/search/<?php echo $keyword; ?>">
	    	<div class="w-100">
	    		<h6 class="mb-0 fw-normal">
	    		 <?php echo $keyword; ?>
	    		</h6>
	    		<p>Post</p>
	    	</div>
	    </a>
	</div>	
<?php
}
if(isset($group) && !empty($group))
{
	foreach ($group as $g) 
	{
 ?>
	<div class="pages-box d-flex align-items-center">
	    <a href="<?php echo base_url(); ?>/group-info/<?php echo $g->group_id; ?>">
	    	<div class="me-3">
	    		<i class="fa fa-search"></i>
	    	</div>
	   	</a>
	   	<a href="<?php echo base_url(); ?>/group-info/<?php echo $g->group_id; ?>">
	    	<div class="w-100">
	    		<h6 class="mb-0 fw-normal">
	    		 <?php echo $g->group_name; ?>
	    		</h6>
	    		<p>Group</p>
	    	</div>
	    </a>
	</div>	
<?php
	}
}
if(isset($product) && !empty($product))
{
	foreach($product as $produ)
	{
		?>
	<div class="pages-box d-flex align-items-center">
	    <a href="<?php echo base_url().'/product/'.$produ->id; ?>">
	    	<div class="me-3">
	    		<i class="fa fa-search"></i>
	    	</div>
	    </a>
	    <a href="<?php echo base_url().'/product/'.$produ->id; ?>">
	    	<div class="w-100">
	    		<h6 class="mb-0 fw-normal">
	    		 <?php echo $produ->title; ?>
	    		</h6>
	    		<p>Marketplace</p>
	    	</div>
	    </a>
	</div>	
		<?php
	}
}
?>
<div class="pages-box d-flex align-items-center">
    <a href="<?php echo base_url(); ?>/search/all/<?php echo $keyword; ?>">
    	<div class="me-3">
    		<i class="fa fa-search"></i>
    	</div>
   	</a>
   	<a href="<?php echo base_url(); ?>/search/all/<?php echo $keyword; ?>">
    	<div class="w-100">
    		<h6 class="mb-0 fw-normal">Search for <?php echo $keyword; ?></h6>
    	</div>
    </a>
</div>	