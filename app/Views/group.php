<?php include 'include/header.php';
error_reporting(0);
$loginId = session()->id; 
?>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="content w-100">
            <div class="container-fluid p-0">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="w-100 me-2">
                        <h5 class="mb-0">Groupes</h5>
                    </div>
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <div class="text-end">
                        <a href="<?php echo base_url(); ?>/creategroup" class="btn btn1 mt-2">Créer un groupe</a>
                    </div>
                </div>

                <nav>
                    <div class="nav nav-tabs nav-tabs-1 mb-3 flex-nowrap" id="nav-tab" role="tablist">
                        <button class="nav-link w-50 active" id="nav-g1-tab" data-bs-toggle="tab" data-bs-target="#nav-g1" type="button" role="tab" aria-controls="nav-g1" aria-selected="true">Mon groupe</button>
                        <button class="nav-link w-50" id="nav-g2-tab" data-bs-toggle="tab" data-bs-target="#nav-g2" type="button" role="tab" aria-controls="nav-g2" aria-selected="false">Groupe rejoint</button>
                    </div>
                </nav>
                <div class="tab-content border-0 p-0" id="nav-tabContent">
                    <div class="tab-pane fade active show" id="nav-g1" role="tabpanel" aria-labelledby="nav-g1-tab">
                        <div class="row g-3">
                            <?php if($mygroups){ ?>
                                <?php foreach($mygroups as $mygr){ 
                                   ?>
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        <div class="group-boxs">
                                            <div class="img1">
                                                <a href="<?php echo base_url(); ?>/group-info/<?php echo $mygr['group_id']; ?>"> 
                                                    <?php if($mygr['group_cover']!=""){ ?>
                                                    <img src="<?php echo base_url(); ?>/<?php echo $mygr['group_cover']; ?>" class="img-fluid w-100" alt="">
                                                <?php }else{ ?>
                                                    <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                                <?php } ?>
                                                </a>
                                            </div>
                                            <div class="txt">
                                                <h5 class="fs-6 mb-1"><a href="<?php echo base_url(); ?>/group-info/<?php echo $mygr['group_id']; ?>"><?php echo ucfirst($mygr['group_name']); ?></a></h5>
                                                <p class="text-muted mb-1 fs-13"><?php echo $mygr['members_count']; ?> membres <!-- <span><i class="fas fa-circle mx-1"></i></span> 10 posts a day --></p>
                                                <div>
                                                    <a href="<?php echo base_url(); ?>/group-info/<?php echo $mygr['group_id']; ?>" class="btn btn1 mt-3 w-100">Visite en groupe</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php }else{
                                ?>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                    <?php  echo "Vous n'avez pas encore créé de groupe."; ?>
                                </div>
                                <?php
                            } ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="nav-g2" role="tabpanel" aria-labelledby="nav-g2-tab">
                        <div class="row g-3">
                            <?php if($joined){ ?>
                                <?php foreach($joined as $joinedgr){ 
                                   
                                   ?>
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        <div class="group-boxs">
                                            <div class="img1">
                                                <a href="<?php echo base_url(); ?>/group-info/<?php echo $joinedgr->group->group_id; ?>"> 
                                                    <?php if($joinedgr->group->group_cover!=""){ ?>
                                                    <img src="<?php echo base_url(); ?>/<?php echo $joinedgr->group->group_cover; ?>" class="img-fluid w-100" alt="">
                                                <?php }else{ ?>
                                                    <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                                <?php } ?>
                                                </a>
                                            </div>
                                            <div class="txt">
                                                <h5 class="fs-6 mb-1"><a href="<?php echo base_url(); ?>/group-info/<?php echo $joinedgr->group->group_id; ?>"><?php echo ucfirst($joinedgr->group->group_name); ?></a></h5>
                                                <p class="text-muted mb-1 fs-13"><?php echo $joinedgr->members_count; ?> members <!-- <span><i class="fas fa-circle mx-1"></i></span> 10 posts a day --></p>
                                                <div>
                                                    <a href="<?php echo base_url(); ?>/group-info/<?php echo $joinedgr->group->group_id; ?>" class="btn btn1 mt-3 w-100">Visite en groupe</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php }
                            else{
                                ?>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                    <center><?php echo "Vous n'avez encore rejoint aucun groupe."; ?></center>
                                </div>
                                <?php
                            } ?>
                        </div>
                    </div>
                </div>

                
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="w-100 me-2">
                        <h5 class="mb-0">suggéré pour vous</h5>
                    </div>
                    <!-- <div class="text-end">
                        <a href="<?php echo base_url(); ?>/creategroup" class="btn btn1 mt-2">Create group</a>
                    </div> -->
                </div>
                <div class="row g-3" id="main">
                    <?php if($group){ 
                        $array = [];
                        if(!empty($requested))
                        {
                            foreach ($requested as $request) {
                                $req_group = $request->group_id;
                                array_push($array, $req_group);
                            }
                        }
                        $join_array = [];
                        if(!empty($joined))
                        {
                            foreach ($joined as $join) {
                                $join_group = $join->group_id;
                                array_push($join_array, $join_group);
                            }
                        }
                        ?>
                        <?php foreach($group as $gr){ 
                            if(!in_array($gr['group_id'],$join_array)){
                            ?>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                <div class="group-boxs">
                                    <div class="img1">
                                        <a href="<?php echo base_url(); ?>/group-info/<?php echo $gr['group_id']; ?>"> 
                                            <?php if($gr['group_cover']!=""){ ?>
                                            <img src="<?php echo base_url(); ?>/<?php echo $gr['group_cover']; ?>" class="img-fluid w-100" alt="">
                                        <?php }else{ ?>
                                            <img src="<?php echo base_url(); ?>/assets/images/img1.jpg" class="img-fluid w-100" alt="">
                                        <?php } ?>
                                        </a>
                                    </div>
                                    <div class="txt">
                                        <h5 class="fs-6 mb-1"><a href="<?php echo base_url(); ?>/group-info/<?php echo $gr['group_id']; ?>"><?php echo ucfirst($gr['group_name']); ?></a></h5>
                                        <p class="text-muted mb-1 fs-13"><?php echo $gr['members_count']; ?> membres <!-- <span><i class="fas fa-circle mx-1"></i></span> 10 posts a day --></p>
                                        <div>
                                            <?php
                                            if(!in_array($gr['group_id'],$array))
                                            {
                                                ?>
                                            <a href="javascript:void(0);" onclick="joingroup('<?php echo $gr['group_id']; ?>')" class="btn btn1 mt-3 w-100">Rejoindre le groupe</a>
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
                        <?php } } ?>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="message-box">

            <div class="scrollbar">

                <div class="inner">

                    <h6 class="text-muted fw-500 mb-4 text-uppercase">Amies</h6>
                        <div class="chatslist">
                            <?php
                                include('friend-list.php');
                            ?>
                        </div>
                </div>

            </div>

            <div class="search-box2">

                <input type="text" class="form-control" placeholder="Recherche" fdprocessedid="7o5ggc">

                <i class="fa-solid fa-search icon d-none d-lg-block"></i>

            </div>

        </div>
	</div>
<script>

    var SITEURL = "<?php echo base_url(); ?>";
    var page = 1;
    var isDataLoading = true;
    var isLoading = false;
    $(window).scroll(function () {
        if ($(window).scrollTop() + $(window).height() >= $(document).height() - 500) {
            if (isLoading == false) {
                isLoading = true;
                if (isDataLoading) {
                    load_more(page);
                    page++;
                }
            }
        }
    });
    function load_more(page) {
        $.ajax({
            url: SITEURL+"/load_more_group?page=" + page,
            type: "GET",
            dataType: "html",
        }).done(function (data) {
            isLoading = false;
            if (data.length == 0) {
                isDataLoading = false;
                $('#loader').hide();
                return;
            }
            $('#loader').hide();
            $('#main').append(data).show('slow');
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }
</script>
<?php include 'include/footer.php';?>