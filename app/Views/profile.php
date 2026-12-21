<?php include 'include/header.php';?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<?php
$profilePic = !empty($detail['profile_pic']) ? base_url() . '/' . $detail['profile_pic'] : base_url() . '/assets/images/user.jpg';
$coverPic = !empty($detail['cover_pic']) ? base_url() . '/' . $detail['cover_pic'] : base_url() . '/assets/images/img1.jpg';
$displayName = ucwords(strtolower((string) $detail['name']));
$bioText = trim((string) ($detail['bio'] ?? ''));
?>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?>
        <div class="main-div w-100">
            <div class="container-fluid p-0 profile-section itanoh-profile-page">
                <?php include 'include/verify-reminder.php';?>
                <div class="itanoh-profile-shell">
                    <div class="itanoh-profile-hero">
                        <div class="itanoh-profile-cover">
                            <img src="<?php echo esc($coverPic); ?>" id="dummy_pro" alt="" class="itanoh-profile-cover-img" <?php echo !empty($detail['cover_pic']) ? 'style="display:none;"' : ''; ?>>
                            <img src="<?php echo esc($coverPic); ?>" id="cover_img" alt="" class="itanoh-profile-cover-img" <?php echo empty($detail['cover_pic']) ? 'style="display:none;"' : ''; ?>>
                            <img id="cover_img1" alt="" class="itanoh-profile-cover-img" style="display:none;">
                            <input type="file" name="coverPic" id="coverPic" class="itanoh-profile-file" accept="image/*">
                            <label class="itanoh-profile-cover-btn" for="coverPic">
                                <i class="bi bi-camera"></i>
                                <span>Edit cover</span>
                            </label>
                        </div>

                        <div class="itanoh-profile-identity">
                            <div class="itanoh-profile-avatar-wrap">
                                <img src="<?php echo esc($profilePic); ?>" id="pro_img1" alt="" class="itanoh-profile-avatar">
                                <input type="file" name="profilePic" id="profilePic" class="itanoh-profile-file" accept="image/*">
                                <label class="itanoh-profile-avatar-btn" for="profilePic" aria-label="Edit profile photo">
                                    <i class="bi bi-camera"></i>
                                </label>
                            </div>
                            <div class="itanoh-profile-identity-text">
                                <h1><?php echo esc($displayName); ?></h1>
                                <p>@<?php echo esc($detail['username']); ?></p>
                            </div>
                            <div class="dropdown dropdown1 itanoh-profile-menu">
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
                    </div>

                    <div class="itanoh-profile-card">
                        <div class="itanoh-profile-card-head">
                            <h2>Bio</h2>
                            <button type="button" onclick="togglediv('bio');" class="itanoh-profile-btn">Edit</button>
                        </div>
                        <div class="itanoh-profile-card-body">
                            <div id="bioDiv" style="display: none;">
                                <form action="<?php echo base_url(); ?>/profile" method="post" id="bioform" class="form form1">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <textarea name="bio" id="bio" class="form-control" rows="5" maxlength="500"><?php echo esc($detail['bio']); ?></textarea>
                                    <div class="itanoh-profile-actions">
                                        <button class="itanoh-profile-btn" type="submit" id="submit_bio" name="submit_bio">Save</button>
                                        <button onclick="togglediv('bio');" class="itanoh-profile-btn is-light" type="button">Cancel</button>
                                    </div>
                                </form>
                            </div>
                            <p id="bio-detail" class="itanoh-profile-bio<?php echo $bioText === '' ? ' is-empty' : ''; ?>"><?php echo $bioText !== '' ? esc($bioText) : 'You have not added bio.'; ?></p>
                        </div>
                    </div>

                    <div class="itanoh-profile-card">
                        <div class="itanoh-profile-card-head">
                            <h2>Profile Details</h2>
                            <button class="itanoh-profile-btn" id="myBtn" type="button" data-bs-toggle="modal" data-bs-target="#myModal">Edit</button>
                        </div>
                        <div class="itanoh-profile-card-body">
                            <div class="itanoh-profile-details">
                                <div><span>Full Name</span><strong id="ufullname"><?php echo esc($displayName); ?></strong></div>
                                <div><span>Email</span><strong><?php echo esc($detail['email']); ?></strong></div>
                                <div><span>Phone</span><strong id="uphone"><?php echo esc($detail['code'] . $detail['phone']); ?></strong></div>
                                <div><span>Gender</span><strong id="ugender"><?php echo esc($detail['gender'] !== '' && $detail['gender'] !== null ? $detail['gender'] : '--'); ?></strong></div>
                                <div><span>Country</span><strong id="ucountry"><?php echo esc($country_name !== '' ? $country_name : '--'); ?></strong></div>
                                <div><span>State</span><strong id="ustate"><?php echo esc($state_name !== '' ? $state_name : '--'); ?></strong></div>
                                <div><span>City</span><strong id="ucity"><?php echo esc($city_name !== '' ? $city_name : '--'); ?></strong></div>
                                <div><span>Address</span><strong id="uaddress"><?php echo esc($detail['address'] !== '' && $detail['address'] !== null ? $detail['address'] : '--'); ?></strong></div>
                                <div><span>Status</span><strong id="ustatus"><?php echo esc($detail['m_status'] !== '' && $detail['m_status'] !== null ? $detail['m_status'] : '--'); ?></strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="itanoh-profile-card">
                        <div class="itanoh-profile-card-head">
                            <h2>Hobbies</h2>
                            <button type="button" onclick="togglediv('hobby');" class="itanoh-profile-btn">Add</button>
                        </div>
                        <div class="itanoh-profile-card-body">
                            <div id="hobbyDiv" style="display: none;">
                                <form action="<?php echo base_url(); ?>/profile" method="post" id="hobbyform" class="form-inline">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <div class="itanoh-profile-inline">
                                        <input type="text" class="form-control" name="hobbies" id="hobbies" placeholder="Add a hobby" />
                                        <button class="itanoh-profile-btn" type="submit" id="submit_hobby" name="submit_hobby">Save</button>
                                        <button type="button" class="itanoh-profile-btn is-light" onclick="togglediv('hobby');">Cancel</button>
                                    </div>
                                </form>
                            </div>
                            <div id="hobby-detail" class="itanoh-profile-hobbies">
                            <?php
                            if (!empty($detail['hobbies'])) {
                                $hobby = array_filter(array_map('trim', explode(',', $detail['hobbies'])));
                                foreach ($hobby as $hobbyName) {
                                    ?>
                                    <label class="hobby <?php echo esc($hobbyName); ?>"><?php echo esc($hobbyName); ?> <a href="javascript:void(0);" onclick="remove_hobby('<?php echo esc($hobbyName, 'js'); ?>');"><i class="fa-regular fa-circle-xmark"></i></a></label>
                                    <?php
                                }
                            } else {
                                echo '<p class="itanoh-profile-empty">You have not added any hobbies.</p>';
                            }
                            ?>
                            </div>
                        </div>
                    </div>

                    <div class="itanoh-profile-card">
                        <div class="itanoh-profile-card-head">
                            <h2>Education Detail</h2>
                            <button type="button" onclick="togglediv('education');" class="itanoh-profile-btn">Add</button>
                        </div>
                        <div class="itanoh-profile-card-body">
                            <div id="educationDiv" style="display:none;">
                                <form action="<?php echo base_url(); ?>/add-education" method="post" id="edu-form" class="form form1">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <input type="hidden" name="user_id" id="user_id" value="<?php echo (int) $detail['user_id']; ?>">
                                    <div class="itanoh-profile-form-grid">
                                        <label>School/Institute Name<input type="text" class="form-control" name="school" id="school"></label>
                                        <label>Course/Class Name<input type="text" class="form-control" name="class" id="classs"></label>
                                        <label>Passing Year<input type="text" class="form-control" name="passing_year" id="passing_year"></label>
                                    </div>
                                    <div class="itanoh-profile-actions">
                                        <button class="itanoh-profile-btn" type="submit">Save</button>
                                        <button onclick="togglediv('education');" class="itanoh-profile-btn is-light" type="button">Cancel</button>
                                    </div>
                                </form>
                            </div>
                            <div id="edu-detail">
                            <?php if (isset($education) && !empty($education)) { ?>
                                <div class="itanoh-profile-table-wrap">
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
                                        <?php foreach ($education as $edu) { ?>
                                            <tr class="education-<?php echo (int) $edu->edu_id; ?>">
                                                <td><?php echo esc($edu->school_name); ?></td>
                                                <td><?php echo esc($edu->course_name); ?></td>
                                                <td><?php echo esc($edu->passing_year); ?></td>
                                                <td><a href="javascript:void(0);" onclick="delete_education('<?php echo (int) $edu->edu_id; ?>');"><i class="fa-regular fa-circle-xmark"></i></a></td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } else { echo '<p class="itanoh-profile-empty">You have not added education detail.</p>'; } ?>
                            </div>
                        </div>
                    </div>

                    <div class="itanoh-profile-card">
                        <div class="itanoh-profile-card-head">
                            <h2>Work Detail</h2>
                            <button type="button" onclick="togglediv('work');" class="itanoh-profile-btn">Add</button>
                        </div>
                        <div class="itanoh-profile-card-body">
                            <div id="workDiv" style="display:none;">
                                <form action="<?php echo base_url(); ?>/add-work" method="post" id="workform" class="form form1">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <input type="hidden" name="user_id" value="<?php echo (int) $detail['user_id']; ?>">
                                    <div class="itanoh-profile-form-grid">
                                        <label>Company Name<input type="text" class="form-control" name="company" id="company"></label>
                                        <label>Designation<input type="text" class="form-control" name="designation" id="designation"></label>
                                        <label>Work From<input type="text" class="form-control" name="from" id="from"></label>
                                        <label>Work To<input type="text" class="form-control" name="to" id="to"></label>
                                    </div>
                                    <div class="itanoh-profile-actions">
                                        <button class="itanoh-profile-btn" type="submit">Save</button>
                                        <button onclick="togglediv('work');" class="itanoh-profile-btn is-light" type="button">Cancel</button>
                                    </div>
                                </form>
                            </div>
                            <div id="work-detail">
                            <?php if (isset($work) && !empty($work)) { ?>
                                <div class="itanoh-profile-table-wrap">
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
                                        <?php foreach ($work as $wo) { ?>
                                            <tr class="work-<?php echo (int) $wo->wid; ?>">
                                                <td><?php echo esc($wo->company_name); ?></td>
                                                <td><?php echo esc($wo->designation); ?></td>
                                                <td><?php echo esc($wo->work_from); ?></td>
                                                <td><?php echo esc($wo->work_to); ?></td>
                                                <td><a href="javascript:void(0);" onclick="delete_work('<?php echo (int) $wo->wid; ?>');"><i class="fa-regular fa-circle-xmark"></i></a></td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } else { echo '<p class="itanoh-profile-empty">You have not added work detail.</p>'; } ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="modalBasicLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content itanoh-profile-modal">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalBasicLabel">Edit Profile Detail</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?php echo base_url(); ?>/profile" method="post" id="form1" class="form form1">
                                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                    <input type="hidden" name="user_id" id="user_id" value="<?php echo (int) $detail['user_id']; ?>">
                                    <div class="itanoh-profile-form-grid">
                                        <label>Full Name
                                            <input type="text" class="form-control" name="name" id="name" value="<?php echo esc($displayName); ?>">
                                        </label>
                                        <label>Email
                                            <input type="email" class="form-control" name="email" id="email" value="<?php echo esc($detail['email']); ?>" readonly>
                                        </label>
                                        <label>Phone
                                            <input type="tel" class="form-control" id="number" name="phone_number" placeholder="Téléphone">
                                            <input type="hidden" name="old_code" id="old_code" value="<?php echo esc($detail['code']); ?>">
                                            <input type="hidden" name="old_number" id="old_number" value="<?php echo esc($detail['phone']); ?>">
                                            <input type="hidden" name="phone_code" id="phone_code" value="<?php echo esc(($detail['code'] != null && $detail['code'] != '') ? $detail['code'] : '+1'); ?>">
                                        </label>
                                        <div class="itanoh-profile-gender">
                                            <span>Gender</span>
                                            <label><input type="radio" class="gender" name="gender" value="Male" <?= $detail['gender'] == 'Male' ? 'checked' : '' ?>> Male</label>
                                            <label><input type="radio" class="gender" name="gender" value="Female" <?= $detail['gender'] == 'Female' ? 'checked' : '' ?>> Female</label>
                                            <label><input type="radio" class="gender" name="gender" value="Other" <?= $detail['gender'] == 'Other' ? 'checked' : '' ?>> Other</label>
                                        </div>
                                        <label>Country
                                            <select class="form-control select2-field" name="country" id="country">
                                                <option value="">Select</option>
                                                <?php if (isset($country)) { foreach ($country as $countr) { ?>
                                                    <option value="<?php echo (int) $countr->Country_ID; ?>" <?php echo ($detail['country'] == $countr->Country_ID) ? 'selected' : ''; ?>><?php echo esc($countr->Name); ?></option>
                                                <?php } } ?>
                                            </select>
                                        </label>
                                        <label>State
                                            <select class="form-control select2-field" name="state" id="state">
                                                <option value="">Select</option>
                                                <?php if (isset($states)) { foreach ($states as $state) { ?>
                                                    <option value="<?php echo (int) $state->id; ?>" <?php echo ($detail['state'] == $state->id) ? 'selected' : ''; ?>><?php echo esc($state->name); ?></option>
                                                <?php } } ?>
                                            </select>
                                        </label>
                                        <label>City
                                            <select class="form-control select2-field" name="city" id="city">
                                                <option value="">Select</option>
                                                <?php if (isset($cities)) { foreach ($cities as $city) { ?>
                                                    <option value="<?php echo (int) $city->id; ?>" <?php echo ($detail['city'] == $city->id) ? 'selected' : ''; ?>><?php echo esc($city->name); ?></option>
                                                <?php } } ?>
                                            </select>
                                        </label>
                                        <label>Status
                                            <select class="form-control" name="m_status" id="m_status">
                                                <option value="">Select</option>
                                                <option value="Single" <?php echo ($detail['m_status'] == 'Single') ? 'selected' : ''; ?>>Single</option>
                                                <option value="Married" <?php echo ($detail['m_status'] == 'Married') ? 'selected' : ''; ?>>Married</option>
                                            </select>
                                        </label>
                                        <label class="is-full">Address
                                            <textarea name="address" id="address" class="form-control" rows="4"><?php echo esc($detail['address']); ?></textarea>
                                        </label>
                                    </div>
                                    <div class="itanoh-profile-actions">
                                        <button class="itanoh-profile-btn" type="submit" name="submit_profile">Save</button>
                                        <button class="itanoh-profile-btn is-light" type="button" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="itanohCropModal" class="modal fade" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content itanoh-profile-modal">
                            <div class="modal-header">
                                <h5 class="modal-title" id="itanohCropTitle">Crop photo</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p class="itanoh-crop-help" id="itanohCropHelp">Drag the box to choose the area. Resize the corners to set how much of the photo to keep.</p>
                                <div class="itanoh-crop-stage">
                                    <img id="itanohCropImage" alt="">
                                </div>
                                <div class="itanoh-crop-tools">
                                    <button type="button" class="itanoh-profile-btn is-light" id="itanohCropZoomOut"><i class="bi bi-zoom-out"></i></button>
                                    <button type="button" class="itanoh-profile-btn is-light" id="itanohCropZoomIn"><i class="bi bi-zoom-in"></i></button>
                                    <button type="button" class="itanoh-profile-btn is-light" id="itanohCropRotate"><i class="bi bi-arrow-clockwise"></i></button>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="itanoh-profile-btn is-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="itanoh-profile-btn" id="itanohCropSave">Save photo</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include('friend-list.php'); ?>
    </div>
<?php include 'include/footer.php';?>
