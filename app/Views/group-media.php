<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1">
                            <div class="card-header border-0 pb-1">
                                <h5 class="mb-0 fs-18"><?php echo $group->group_name."'s"; ?> media</h5>
                            </div>
                            
                            <div class="card-body">
                                <div class="row g-3">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <?php
                                    $path=base_url().'/group'.$group->group_id;
                                    foreach($posts as $post)
                                    {
                                        $arr = explode(',',$post->post_img);
                                        $count = count($arr);
                                        if($count>0)
                                        {
                                            for($k=0;$k<$count;$k++)
                                            {
                                        if($arr[$k]!="")
                                        {
                                            $val=$arr[$k];
                                            $extension = pathinfo($val,PATHINFO_EXTENSION);
                                            if(file_exists($val) && $val != '' && !empty($val) && $extension != 'mp4')
                                            {
                                        ?>
                                    <div class="col-xl-4 col-md-4 col-sm-6 col-12">
                                        <div class="photos-box">
                                            <a data-fancybox="photos" data-src="<?php echo base_url() . '/' . $val ?>">
                                                <img src="<?php echo base_url() . '/' . $val ?>" class="img-fluid img1">
                                            </a>
                                        </div>
                                    </div>
                                    <?php
                                            }
                                            if($extension == 'mp4')
                                            {
                                                ?>
                                    <div class="col-xl-4 col-md-4 col-sm-6 col-12">
                                        <div class="photos-box">
                                            <a data-fancybox="photos" data-src="<?php echo base_url() . '/' . $val ?>">
                                                <video width="320" height="200" controls>
                                                    <source src="<?php echo base_url() . '/' . $val; ?>" type="">
                                                </video>
                                            </a>
                                        </div>
                                    </div>  
                                                    <?php
                                                }
                                                    }
                                                }
                                            }
                                        }
                                    ?>

                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="message-box">
            <div class="scrollbar">
                

                <div class="inner">
                    <h6 class="text-muted fw-500 mb-4 text-uppercase">Friends</h6>
    
                    <?php
                        include('friend-list.php');
                    ?>

                </div>

                
            </div>

            <div class="search-box2">
                <input type="text" class="form-control" placeholder="Search" fdprocessedid="7o5ggc">
                <i class="fa-solid fa-search icon d-none d-lg-block"></i>
            </div>
        </div>
    </div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js" integrity="sha512-9UR1ynHntZdqHnwXKTaOm1s6V9fExqejKvg5XMawEMToW4sSw+3jtLrYfZPijvnwnnE8Uol1O9BcAskoxgec+g==" crossorigin="anonymous"></script>

<script type="text/javascript">
$(document).ready(function(){        
  var tagInputEle = $('#tags-input');
  tagInputEle.tagsinput();
  /*tagInputEle.tagsinput('add', 'Reading');
  tagInputEle.tagsinput('add', 'Travelling');
  tagInputEle.tagsinput('add', 'Cooking');*/
});
</script>


<?php include 'include/footer.php';?>