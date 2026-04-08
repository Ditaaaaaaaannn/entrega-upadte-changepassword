<?php
$this->layout('Layout', ['mainContent' => $this->fetch('Layout')]);
$this->start('mainContent');
$this->insert('Errors/Toasts');
?>

<div class="osahan-signup login-page">
    <video loop autoplay muted id="vid">
        <source src="<?= assets("video/bg.mp4") ?>" type="video/mp4">
        <source src="<?= assets("video/bg.mp4") ?>" type="video/ogg">
        Your browser does not support the video tag.
    </video>
    <div class="d-flex align-items-center justify-content-center flex-column vh-100">
        <div class="px-5 col-md-6 ms-sm-auto">
            <div class="px-5 col-10 mx-auto">
                <h2 class="text-dark my-0">Hello There.</h2>
                <p class="text-50">Sign up to continue</p>
                <form class="mt-5 mb-4" action="/signup/signup" method="post">
                    <div class="form-group">
                        <label class="text-dark pb-1">Full Name</label>
                        <input type="text" class="form-control py-1" name="full_name" placeholder="Enter Full Name">
                    </div>
                    <div class="form-group">
                        <label class="text-dark pb-1">Mobile Number</label>
                        <input type="number" class="form-control py-1" name="mobile_number" placeholder="Enter Mobile Number">
                    </div>
                    <div class="form-group">
                        <label class="text-dark pb-1">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" class="form-control py-1" name="password" placeholder="Enter Password">
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">Show</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="text-dark pb-1">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" id="confirmPassword" class="form-control py-1" name="password_confirmation" placeholder="Enter Confirm Password">
                            <button type="button" class="btn btn-outline-secondary" id="toggleConfirmPassword">Show</button>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-lg w-100">
                        SIGN UP
                    </button>
                </form>
            </div>
            <div class="new-acc d-flex align-items-center justify-content-center">
                <a href="/signin">
                    <p class="text-center m-0">Already an account? Sign in</p>
                </a>
            </div>
        </div>
    </div>
</div>

<?php
$this->stop();
?>