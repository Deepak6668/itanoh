<?php include 'include/header.php';?> 
    <div class="d-flex">
        <?php include 'include/sidebar.php';?> 
        <div class="main-div w-100">
            <div class="container-fluid p-0 profile-section">
                <?php include 'include/verify-reminder.php';?>
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card card1 cover-image overflow-hidden mb-0">
                            <div class="card-body position-relative p-0">
                                <form method="post" id="form" class="form form1" enctype="multipart/form-data">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <?php
                                    if($detail['cover_pic'] == null)
                                    {
                                    ?>
                                        <img id="dummy_pro" src="<?php echo base_url(); ?>/assets/images/img1.jpg" alt="" class="img-fluid w-100 img1">
                                        <img id="cover_img1" alt="" class="img-fluid w-100 img1">
                                    <?php
                                    }
                                    else
                                    {
                                        ?>
                                        <img src="<?php echo base_url() .'/'.$detail['cover_pic']; ?>" id="cover_img" alt="" class="img-fluid w-100 img1">
                                        <img id="cover_img1" alt="" class="img-fluid w-100 img1"> 
                                        <?php
                                    }
                                    ?>
                                    <input type="file" name="coverPic" id="coverPic" accept="image/*" style="display: none;">
                                    <a href="javascript:void(0);" class="edit" onclick="cverpic();"><i class="fas fa-camera me-lg-1"></i> <span class="d-none d-lg-inline"> Edit Cover Photo</span></a>
                                </form>
                            </div>
                        </div>

                        <div class="card card1 profile-box">
                            <div class="card-body text-lg-start">
                                <div class="d-flex align-items-end flex-wrap flex-lg-nowrap justify-content-center">
                                    <div class=" me-lg-3">
                                        <div class="img1 mb-3 mb-lg-0">
                                        
                                        <form method="post" id="form" class="form form1" enctype="multipart/form-data">
                                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                            <input type="file" name="profilePic" id="profilePic" accept="image/*" style="display: none;">
                                            <?php
                                            if($detail['profile_pic'] == null)
                                            { ?>
                                                <img src="<?php echo base_url(); ?>/assets/images/user.jpg" alt="" id="pro_img1" class="img-fluid">
                                            <?php
                                            }
                                            else
                                            { ?>
                                                <img src="<?php echo base_url() .'/'.$detail['profile_pic']; ?>" id="pro_img1" alt="" class="img-fluid">
                                                    <?php
                                            } ?>
                                            
                                            <a href="javascript:void(0);" class="edit" onclick="pic();"><i class="fas fa-camera"></i></a>
                                        </form>
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <h5 class="fs-18 mb-1"><?php echo ucwords(strtolower($detail['name'])); ?></h5>
                                        <p class="text-muted mb-2"><?php echo $detail['username']; ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="dropdown dropdown1">
                                <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                    <li><a class="dropdown-item" href="<?php echo base_url(); ?>/profile">Profile</a></li>
                                    <li><a class="dropdown-item" href="<?php echo base_url(); ?>/setting">Change Password</a></li>
                                    <li><a class="dropdown-item" href="<?php echo base_url(); ?>/logout">Logout</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- bio -->
                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="w-100">
                                        <h5 class="mb-0 fs-18">Bio</h5>
                                    </div>
                                    <div class="text-end ms-2">
                                        <button onclick="togglediv('bio');" class="btn btn1">Edit</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="bioDiv" style="display: none;">
                                    <form action="<?php echo base_url(); ?>/profile" method="post" id="bioform" class="form form1">
                                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                        <textarea name="bio" id="bio" value="<?php echo $detail['bio'];?>" class="form-control" style="height: 140px"><?php echo $detail['bio']; ?></textarea>
                                        <div class="text-center mt-3">
                                            <input class="btn btn1 mt-2" type="submit" id="submit_bio" name="submit_bio" value="Save">
                                            <button onclick="togglediv('bio');" class="btn btn1 btn-light mx-1 mt-2" type="button">Cancel</button>
                                        </div>
                                    </form>
                                    <hr>
                                </div>
                                
                                <div>
                                <?php if($detail['bio']!=""){ ?>
                                    <p id="bio-detail"><?php echo $detail['bio']; ?></p>
                                <?php }else{ echo "You have not added bio.";}?>
                                </div>
                            </div>
                        </div>

                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="w-100">
                                        <h5 class="mb-0 fs-18">Profile Details</h5>
                                    </div>
                                    <div class="text-end ms-2">
                                        <input class="btn btn1" id="myBtn" type="submit" value="Edit" name="submit_profile" data-bs-toggle="modal" data-bs-target="#myModal">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">Full Name</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="ufullname">
                                    <?php echo ucwords(strtolower($detail['name']));?>
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">Email</label>
                                    </div>
                                    <div class="col-md-9 col-12">
                                        <?php echo $detail['email']; ?>
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">Phone</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="uphone">
                                        <?php echo $detail['code'].$detail['phone']; ?>
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">Gender</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="ugender">
                                        <?php echo $detail['gender']; ?>
                                    </div>
                                </div>
                                
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">Country</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="ucountry">
                                        <?php echo $country_name; ?>
                                    </div>
                                </div>
                                
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">State</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="ustate">
                                        <?php echo $state_name; ?>
                                    </div>
                                </div>
                                
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">City</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="ucity">
                                        <?php echo $city_name; ?>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">Address</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="uaddress">
                                        <?php echo $detail['address']; ?>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-3 col-12">
                                        <label for="" class="form-label fs-14 mb-md-0">Status</label>
                                    </div>
                                    <div class="col-md-9 col-12" id="ustatus">
                                         <?php if($detail['m_status'] == 'Single')
                                            echo 'Single';
                                         ?>
                                         <?php if($detail['m_status'] == 'Married')
                                            echo 'Married';
                                         ?>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <!-- hobby detail -->
                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="w-100">
                                        <h5 class="mb-0 fs-18">Hobbies</h5>
                                    </div>
                                    <div class="text-end ms-2">
                                        <button onclick="togglediv('hobby');" class="btn btn1">Add</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="hobbyDiv" style="display: none;">
                                    <form action="<?php echo base_url(); ?>/profile" method="post" id="hobbyform" class="form-inline">
                                        <div class="row"> 
                                            <div class="col-md-7">
                                                <div class="form-group">
                                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                                    <input type="text" class="form-control" name="hobbies" id="hobbies" />
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <input class="btn btn1 mt-2 mt-md-0" type="submit" id="submit_hobby" name="submit_hobby" value="Save">
                                                    <button type="button" class="btn btn1 btn-light mx-1 mt-2 mt-md-0" onclick="togglediv('hobby');">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <hr>
                                </div>

                                <div id="hobby-detail">
                                <?php 
                                if($detail['hobbies']!="")
                                {
                                    $hobby = explode(',',$detail['hobbies']);
                                    $count = count($hobby);
                                    if($count>0)
                                    {
                                        for ($i=0; $i < $count; $i++) { 
                                            ?>
                                    <label class="hobby <?php echo $hobby[$i]; ?>"><?php echo $hobby[$i]; ?> <a href="javascript:void(0);" style="color: red;" onclick="remove_hobby('<?php echo $hobby[$i]; ?>');"><i class="fa-regular fa-circle-xmark"></i></a></label>
                                            <?php
                                        }
                                    }
                                }
                                else
                                {
                                    echo "You have not added any hobbies.";
                                }
                                ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- education -->
                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="w-100">
                                        <h5 class="mb-0 fs-18">Education Detail</h5>
                                    </div>
                                    <div class="text-end ms-2">
                                        <button onclick="togglediv('education');" class="btn btn1">Add</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="educationDiv" style="display:none;">
                                    <form action="<?php echo base_url(); ?>/add-education" method="post" id="edu-form" class="form form1">
                                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-md-3 col-12">
                                                <label for="school" class="form-label fs-14 mb-md-0">School/Institute Name</label>
                                            </div>
                                            <div class="col-md-9 col-12">
                                                <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                                <input type="text" class="form-control" name="school" id="school">
                                                <label id="school-error" class="error" for="school" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-md-3 col-12">
                                                <label for="class" class="form-label fs-14 mb-md-0">Course/Class Name</label>
                                            </div>
                                            <div class="col-md-9 col-12">
                                                <input type="text" class="form-control" name="class" id="classs">
                                                <label id="class-error" class="error" for="class" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-md-3 col-12">
                                                <label for="passing_year" class="form-label fs-14 mb-md-0">Passing Year</label>
                                            </div>
                                            <div class="col-md-9 col-12">
                                                <input type="text" class="form-control" name="passing_year" id="passing_year">
                                                
                                            </div>
                                        </div>
                                        <div class="text-center mt-3">
                                            <input class="btn btn1 mt-2" type="submit" id="submit_bio" name="submit_bio" value="Save">
                                            <button onclick="togglediv('education');" class="btn btn1 btn-light mx-1 mt-2" type="button">Cancel</button>
                                        </div>
                                    </form>
                                    <hr>
                                </div>
                                
                                <div id="edu-detail">
                                <?php 
                                if(isset($education) && !empty($education))
                                {
                                    ?>
                                    <table class="table" id="education-table">
                                        <thead>
                                            <tr>
                                                <th>Institute/School</th>
                                                <th>Course/Class</th>
                                                <th>Year Of Passing</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="edu-body">
                                        <?php
                                        foreach ($education as $edu) 
                                        {
                                            ?>
                                            <tr class="education-<?php echo $edu->edu_id; ?>">
                                                <td><?php echo $edu->school_name; ?></td>
                                                <td><?php echo $edu->course_name; ?></td>
                                                <td><?php echo $edu->passing_year; ?></td> 
                                                <td><a href="javascript:void(0);" onclick="delete_education('<?php echo $edu->edu_id; ?>');" style="color: red;"><i class="fa-regular fa-circle-xmark"></i></a></td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                    <?php
                                }
                                else
                                { echo "You have not added education detail."; }
                                ?>
                                </div>
                            </div>
                        </div>
                        <!-- education -->
                        <div class="card card1">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="w-100">
                                        <h5 class="mb-0 fs-18">Work Detail</h5>
                                    </div>
                                    <div class="text-end ms-2">
                                        <button onclick="togglediv('work');" class="btn btn1">Add</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="workDiv" style="display:none;">
                                    <form action="<?php echo base_url(); ?>/add-work" method="post" id="workform" class="form form1">
                                        <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-md-3 col-12">
                                                <label for="company" class="form-label fs-14 mb-md-0">Company Name</label>
                                            </div>
                                            <div class="col-md-9 col-12">
                                                <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                                <input type="text" class="form-control" name="company" id="company">
                                                <label id="company-error" class="error" for="company" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-md-3 col-12">
                                                <label for="designation" class="form-label fs-14 mb-md-0">Designation</label>
                                            </div>
                                            <div class="col-md-9 col-12">
                                                <input type="text" class="form-control" name="designation" id="designation">
                                                <label id="designation-error" class="error" for="designation" style="display: none;">This field is required.</label>
                                            </div>
                                        </div>
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-md-3 col-12">
                                                <label for="from" class="form-label fs-14 mb-md-0">Work From</label>
                                            </div>
                                            <div class="col-md-9 col-12">
                                                <input type="text" class="form-control" name="from" id="from">
                                            </div>
                                        </div>
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-md-3 col-12">
                                                <label for="to" class="form-label fs-14 mb-md-0">Work To</label>
                                            </div>
                                            <div class="col-md-9 col-12">
                                                <input type="text" class="form-control" name="to" id="to">
                                            </div>
                                        </div>
                                        <div class="text-center mt-3">
                                            <input class="btn btn1 mt-2" type="submit" id="submit_bio" name="submit_bio" value="Save">
                                            <button onclick="togglediv('work');" class="btn btn1 btn-light mx-1 mt-2" type="button">Cancel</button>
                                        </div>
                                    </form>
                                    <hr>
                                </div>
                                
                                <div id="work-detail">
                                <?php 
                                if(isset($work) && !empty($work))
                                {
                                    ?>
                                    <table class="table" id="worktable">
                                        <thead>
                                            <tr>
                                                <th>Company Name</th>
                                                <th>Designation</th>
                                                <th>Work From</th>
                                                <th>Work To</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="work-body">
                                        <?php
                                        foreach ($work as $wo) 
                                        {
                                            ?>
                                            <tr class="work-<?php echo $wo->wid; ?>">
                                                <td><?php echo $wo->company_name; ?></td>
                                                <td><?php echo $wo->designation; ?></td>
                                                <td><?php echo $wo->work_from; ?></td> 
                                                <td><?php echo $wo->work_to; ?></td>
                                                <td><a href="javascript:void(0);" onclick="delete_work('<?php echo $wo->wid; ?>');" style="color: red;"><i class="fa-regular fa-circle-xmark"></i></a></td> 
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                    <?php
                                }
                                else
                                {
                                    echo "You have not added work detail.";
                                }
                                ?>
                                </div>
                            </div>
                        </div>
                        <!-- profile detail edit modal -->
                        <div id="myModal" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                <div class="modal-header align-items-center">
                                    <h5 class="modal-title" id="modalBasicLabel">Edit Profile Detail</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="card card1">
                                    <div class="card-body">
                                        <form action="<?php echo base_url(); ?>/profile" method="post" id="form1" class="form form1">
                                            <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-3 col-12">
                                                    <label for="" class="form-label fs-14 mb-md-0">Full Name</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $detail['user_id']; ?>">
                                                    <input type="text" class="form-control" name="name" id="name" value="<?php echo ucwords(strtolower($detail['name'])); ?>">
                                                    <label id="name-error" class="error" for="name" style="display: none;">This field is required.</label>
                                                </div>
                                            </div>

                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-3 col-12">
                                                    <label for="" class="form-label fs-14 mb-md-0">Email</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <input type="email" class="form-control" name="email" id="email" value="<?php echo $detail['email']; ?>" readonly>
                                                    <label id="email-error" class="error" for="email" style="display: none;">This field is required.</label>
                                                </div>
                                            </div>

                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-3 col-12">
                                                    <label for="" class="form-label fs-14 mb-md-0">Phone</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <!--<input type="text" class="form-control" name="phone" id="phone" value="<?php echo $detail['phone']; ?>">-->
                                                    <input type="tel" class="form-control" id="number" name="phone_number" placeholder="Téléphone">
                                                    <input type="hidden" name="old_code" id="old_code" value="<?php echo $detail['code'];?>">
                                                    <input type="hidden" name="old_number" id="old_number" value="<?php echo $detail['phone'];?>">
                                                    <input type="hidden" name="phone_code" id="phone_code" value="<?php if($detail['code']!=NULL && $detail['code']!=""){ echo $detail['code']; }else{ echo "+1";}?>">
                                                    <label id="phone-error" class="error" for="phone" style="display: none;">This field is required.</label>
                                                </div>
                                            </div>

                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-3 col-12">
                                                    <label class="form-label fs-14 mb-md-0">Gender</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <label>
                                                        <input type="radio" class="gender" name="gender" value="Male" <?= $detail['gender'] == 'Male' ? 'checked' : '' ?>>
                                                        Male
                                                    </label>

                                                    <label>
                                                        <input type="radio" class="gender" name="gender" value="Female" <?= $detail['gender'] == 'Female' ? 'checked' : '' ?>>
                                                        Female
                                                    </label>

                                                    <label>
                                                        <input type="radio" class="gender" name="gender" value="Other" <?= $detail['gender'] == 'Other' ? 'checked' : '' ?>>
                                                        Other
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-3 col-12">
                                                    <label class="form-label fs-14 mb-md-0">Country</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <select class="form-control select2-field" name="country" id="country">
                                                        <option value="">Select</option>
                                                        <?php
                                                        if(isset($country)) {
                                                            $s="";
                                                            foreach($country as $countr) {
                                                                ?>
                                                        <option value="<?php echo $countr->Country_ID; ?>" <?php if($detail['country']== $countr->Country_ID){ echo "selected"; } ?>><?php echo $countr->Name; ?></option>
                                                                    <?php
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    <label id="country-error" class="error" for="country"></label>
                                                </div>
                                            </div>
                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-3 col-12">
                                                    <label for="" class="form-label fs-14 mb-md-0">State</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <select class="form-control select2-field" name="state" id="state">
                                                        <option value="">Select</option>
                                                        <?php
                                                            if(isset($states))
                                                            {
                                                                foreach($states  as $state)
                                                                {
                                                                    ?>
                                                        <option value="<?php echo $state->id; ?>" <?php if($detail['state']==$state->id){ echo "selected"; } ?>><?php echo $state->name; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                    <label id="state-error" class="error" for="state"></label>
                                                </div>
                                            </div>
                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-3 col-12">
                                                    <label for="" class="form-label fs-14 mb-md-0">City</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <select class="form-control select2-field" name="city" id="city">
                                                        <option value="">Select</option>
                                                        <?php
                                                            if(isset($cities))
                                                            {
                                                                foreach($cities  as $city)
                                                                {
                                                                    ?>
                                                        <option value="<?php echo $city->id; ?>" <?php if($detail['city']==$city->id){ echo "selected"; } ?>><?php echo $city->name; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                    <label id="city-error" class="error" for="city"></label>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-3 col-12">
                                                    <label for="" class="form-label fs-14 mb-md-0">Status</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <select class="form-control" name="m_status" id="m_status">
                                                        <option value="">Select</option>
                                                        <option value="Single" <?php if($detail['m_status'] == 'Single') echo 'selected="selected"';?>>Single</option>
                                                        <option value="Married" <?php if($detail['m_status'] == 'Married') echo 'selected="selected"';?>>Married</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-3 col-12">
                                                    <label for="" class="form-label fs-14 mb-md-0">Address</label>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <textarea name="address" id="address" class="form-control" name="address" id="address" style="height: 150px;" value="<?php echo $detail['address']; ?>"><?php echo $detail['address']; ?></textarea>
                                                </div>
                                            </div>

                                            <div class="text-center mt-3">
                                                <input class="btn btn1 mt-2" type="submit" name="submit_profile" value="Save">
                                                <button class="btn btn1 btn-light mx-1 mt-2" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <?php include('friend-list.php'); ?>
                    
    </div>
<?php include 'include/footer.php';?>