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
            <div class="px-5 col-10 mx-auto mb-4">
                <h2 class="mb-3">Verify your phone number</h2>
                <h6 class="text-black-50">Enter your OTP code here</h6>

                <form class="mb-4" action="/otp/otp" method="post" id="otpForm">
                    <div class="row my-5 mx-0 otp">
                        <div class="col pe-1 ps-0">
                            <input type="text" class="form-control form-control-lg otp-input text-center" maxlength="1" inputmode="numeric" autocomplete="off">
                        </div>
                        <div class="col px-2">
                            <input type="text" class="form-control form-control-lg otp-input text-center" maxlength="1" inputmode="numeric" autocomplete="off">
                        </div>
                        <div class="col px-2">
                            <input type="text" class="form-control form-control-lg otp-input text-center" maxlength="1" inputmode="numeric" autocomplete="off">
                        </div>
                        <div class="col ps-1 pe-0">
                            <input type="text" class="form-control form-control-lg otp-input text-center" maxlength="1" inputmode="numeric" autocomplete="off">
                        </div>
                    </div>

                    <input type="hidden" name="otp" id="otp">

                    <button class="btn btn-lg btn-primary w-100">Verify Now</button>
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

<script>
    const otpInputs = document.querySelectorAll('.otp-input');
    const otpHidden = document.getElementById('otp');
    const otpForm = document.getElementById('otpForm');

    otpInputs.forEach((input, index) => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');

            if (this.value.length === 1 && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }

            updateHiddenOtp();
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '' && index > 0) {
                otpInputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');
            const numbers = pastedData.replace(/[^0-9]/g, '').slice(0, 4);

            otpInputs.forEach((field, i) => {
                field.value = numbers[i] || '';
            });

            const nextIndex = Math.min(numbers.length, otpInputs.length - 1);
            otpInputs[nextIndex].focus();

            updateHiddenOtp();
        });
    });

    function updateHiddenOtp() {
        otpHidden.value = Array.from(otpInputs).map(input => input.value).join('');
    }

    otpForm.addEventListener('submit', function() {
        updateHiddenOtp();
    });
</script>

<?php
$this->stop();
?>