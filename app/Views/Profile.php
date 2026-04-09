<?php
$this->layout('Layout', ['mainContent' => $this->fetch('Layout')]);
$this->start('mainContent');
$this->insert('Errors/Toasts');
$this->insert('Layout/Header');
?>

<div class="osahan-profile">
    <div class="d-none">
        <div class="bg-primary border-bottom p-3 d-flex align-items-center">
            <a class="toggle togglew toggle-2" href="#"><span></span></a>
            <h4 class="fw-bold m-0 text-white">Profile</h4>
        </div>
    </div>
    <!-- profile -->
    <div class="container mb-5 pt-2 position-relative">
        <div class="py-2 osahan-profile row">
            <div class="col-md-4 mb-3">
                <div class="bg-white rounded shadow-sm sticky_sidebar overflow-hidden">
                    <a href="/profile" class="">
                        <div class="d-flex align-items-center p-3">
                            <div class="left me-3">
                                <img alt="#" src="https://ui-avatars.com/api/?name=<?= $_SESSION['user']['full_name'] ?>" class="rounded-circle">
                            </div>
                            <div class="right">
                                <h6 class="mb-1 fw-bold"><?= $_SESSION['user']['full_name'] ?></h6>
                                <p class="text-muted m-0 small"><?= $_SESSION['user']['mobile_number'] ?></p>
                            </div>
                        </div>
                    </a>
                    <div class="osahan-credits d-flex align-items-center p-3 bg-light">
                        <p class="m-0">Account Wallet</p>
                        <h5 class="m-0 ms-auto text-primary">&#8369;0.00</h5>
                    </div>
                    <!-- profile-details -->
                    <div class="bg-white profile-details">
                        <a data-bs-toggle="modal" data-bs-target="#exampleModal" class="d-flex w-100 align-items-center border-bottom p-3">
                            <div class="left me-3">
                                <h6 class="fw-bold mb-1 text-dark">Address</h6>
                                <p class="small text-muted m-0">Add or remove a delivery address</p>
                            </div>
                            <div class="right ms-auto">
                                <span class="fw-bold m-0"><i class="feather-chevron-right h6 m-0"></i></span>
                            </div>
                        </a>
                        <a class="d-flex align-items-center border-bottom p-3" data-bs-toggle="modal" data-bs-target="#inviteModal">
                            <div class="left me-3">
                                <h6 class="fw-bold mb-1">Refer Friends</h6>
                                <p class="small text-primary m-0">Get &#8369;10.00 FREE</p>
                            </div>
                            <div class="right ms-auto">
                                <span class="fw-bold m-0"><i class="feather-chevron-right h6 m-0"></i></span>
                            </div>
                        </a>
                        <a href="faq.html" class="d-flex w-100 align-items-center border-bottom px-3 py-4">
                            <div class="left me-3">
                                <h6 class="fw-bold m-0 text-dark"><i class="feather-truck bg-danger text-white p-2 rounded-circle me-2"></i> Delivery Support</h6>
                            </div>
                            <div class="right ms-auto">
                                <span class="fw-bold m-0"><i class="feather-chevron-right h6 m-0"></i></span>
                            </div>
                        </a>
                        <a href="contact-us.html" class="d-flex w-100 align-items-center border-bottom px-3 py-4">
                            <div class="left me-3">
                                <h6 class="fw-bold m-0 text-dark"><i class="feather-phone bg-primary text-white p-2 rounded-circle me-2"></i> Contact</h6>
                            </div>
                            <div class="right ms-auto">
                                <span class="fw-bold m-0"><i class="feather-chevron-right h6 m-0"></i></span>
                            </div>
                        </a>
                        <a href="terms.html" class="d-flex w-100 align-items-center border-bottom px-3 py-4">
                            <div class="left me-3">
                                <h6 class="fw-bold m-0 text-dark"><i class="feather-info bg-success text-white p-2 rounded-circle me-2"></i> Term of use</h6>
                            </div>
                            <div class="right ms-auto">
                                <span class="fw-bold m-0"><i class="feather-chevron-right h6 m-0"></i></span>
                            </div>
                        </a>
                        <a href="privacy.html" class="d-flex w-100 align-items-center px-3 py-4">
                            <div class="left me-3">
                                <h6 class="fw-bold m-0 text-dark"><i class="feather-lock bg-warning text-white p-2 rounded-circle me-2"></i> Privacy policy</h6>
                            </div>
                            <div class="right ms-auto">
                                <span class="fw-bold m-0"><i class="feather-chevron-right h6 m-0"></i></span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-8 mb-3">
                <div class="rounded shadow-sm p-4 bg-white">
                    <h5 class="mb-4">My account</h5>
                    <div id="edit_profile">
                        <div>
                            <form action="/profile/update" method="POST">
                                <div class="form-group mb-3">
                                    <label class="pb-1">Full Name</label>
                                    <input type="text" name="fullname" class="form-control" value="<?= $_SESSION['user']['full_name'] ?? '' ?>">
                                </div>

                                <div class="form-group mb-3">
                                    <label class="pb-1">Mobile Number</label>
                                    <input type="number" class="form-control" value="<?= $_SESSION['user']['mobile_number'] ?>" disabled>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                                </div>
                            </form>
                        </div>
                        <div class="additional">
                            <div class="change_password my-3">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal" class="p-3 border rounded bg-white btn d-flex align-items-center">
                                    Change Password
                                    <i class="feather-arrow-right ms-auto"></i>
                                </a>
                            </div>
                            <div class="deactivate_account">
                                <a href="forgot_password.html" class="p-3 border rounded bg-white btn d-flex align-items-center">Deactivate Account
                                    <i class="feather-arrow-right ms-auto"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true" style="z-index: 9999;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/profile/change-password" method="POST">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="pb-1">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="pb-1">New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="pb-1">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-orange">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php
$this->insert('Layout/Footer');
$this->insert('Layout/Navigation');
$this->stop();
?>