// Toogle password

const togglePassword = document.getElementById("togglePassword");
const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");
const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirmPassword");

togglePassword.addEventListener("click", function () {
    const isPassword = passwordInput.getAttribute("type") === "password";
    passwordInput.setAttribute("type", isPassword ? "text" : "password");
    this.textContent = isPassword ? "Hide" : "Show";
});

toggleConfirmPassword.addEventListener("click", function () {
    const isConfirmPassword = confirmPasswordInput.getAttribute("type") === "password";
    confirmPasswordInput.setAttribute("type", isConfirmPassword ? "text" : "password");
    this.textContent = isConfirmPassword ? "Hide" : "Show";
});
