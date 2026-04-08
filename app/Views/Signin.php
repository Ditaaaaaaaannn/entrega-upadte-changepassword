<?php
$this->layout('Layout', ['mainContent' => $this->fetch('Layout')]);
$this->start('mainContent');
$this->insert('Errors/Toasts');
?>

<div class="login-page vh-100">
    <video loop autoplay muted id="vid">
        <source src="<?= assets("video/bg.mp4") ?>" type="video/mp4">
        <source src="<?= assets("video/bg.mp4") ?>" type="video/ogg">
        Your browser does not support the video tag.
    </video>
    <div class="d-flex align-items-center justify-content-center flex-column vh-100">
        <div class="px-5 col-md-6 ms-sm-auto">
            <div class="px-5 col-10 mx-auto">
                <h2 class="text-dark my-0">Welcome Back</h2>
                <p class="text-50">Sign in to continue</p>
                <form class="mt-5 mb-4" action="/signin/signin" method="post">
                    <div class="form-group mb-3">
                        <label class="text-dark pb-1">Mobile Number</label>
                        <input type="text" class="form-control py-1" name="mobile_number" placeholder="Enter Mobile Number">
                    </div>
                    <div class="form-group mb-3">
                        <label class="text-dark pb-1">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" class="form-control py-1" name="password" placeholder="Enter Password">
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">Show</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">SIGN IN</button>
                </form>
                <a href="forgot_password.html" class="text-decoration-none">
                    <p class="text-center">Forgot your password?</p>
                </a>
                <div class="d-flex align-items-center justify-content-center">
                    <a href="/signup" class="text-decoration-none">
                        <p class="text-center m-0">Don't have an account? Sign up</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->stop();
?>