<?php

namespace app\Controllers;

use config\DBConnection;
use app\Models\UsersModel;
use app\Validator;

class UsersController
{
    private $UsersModel;

    public function __construct()
    {
        $db = new DBConnection();
        $this->UsersModel = new UsersModel($db);
    }

    public function signin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validate = new Validator($_POST);

            $validate->rule('required', 'mobile_number')
                ->rule('length', 'mobile_number', 11)
                ->rule('numeric', 'mobile_number')
                ->rule('required', 'password');

            if ($validate->fails()) {
                $_SESSION['danger'] = $validate->errors();
                header("Location: /signin");
                exit;
            } else {
                $mobileNumber = $_POST['mobile_number'];
                $password = md5($_POST['password']);

                $user = $this->UsersModel->findByMobileNumber($mobileNumber);

                if (!$user) {
                    $_SESSION['danger'][] = "Invalid mobile number or password.";
                    header("Location: /signin");
                    exit;
                }
                if ($user['password'] !== $password) {
                    $_SESSION['danger'][] = "Invalid mobile number or password.";
                    header("Location: /signin");
                    exit;
                }
                if ((int)$user['is_verified'] === 0) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['mobile_number'] = $user['mobile_number'];
                    $_SESSION['info'][] = "Your mobile number has not been verified. We sent an OTP code to your registered mobile number";
                    header("Location: /otp");
                    exit;
                }

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'full_name' => $user['full_name'],
                    'mobile_number' => $user['mobile_number'],
                ];

                $_SESSION['success'][] = "Welcome back, {$user['full_name']}!";
                header("Location: /");
                exit;
            }
        }
    }

    public function signup()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validate = new Validator($_POST);
            $validate->rule('required', 'full_name')
                ->rule('required', 'mobile_number')
                ->rule('length', 'mobile_number', 11)
                ->rule('numeric', 'mobile_number')
                ->rule('required', 'password')
                ->rule('confirmed', 'password');

            if ($validate->fails()) {
                $_SESSION['danger'] = $validate->errors();
                header("Location: /signup");
                exit;
            } else {
                $fullName = $_POST['full_name'];
                $mobileNumber = $_POST['mobile_number'];
                $password = md5($_POST['password']);
                $otp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

                $existingUser = $this->UsersModel->findByMobileNumber($mobileNumber);

                if ($existingUser) {
                    $_SESSION['danger'][] = "The mobile number is already taken.";
                    header("Location: /signup");
                    exit;
                }

                $this->UsersModel->signup($fullName, $mobileNumber, $password, $otp);

                $_SESSION['success'][] = "Your account has been created successfully. We sent an OTP code to your registered mobile number.";
                header("Location: /signin");
                exit;
            }
        }
    }

    public function verifyOtp()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validate = new Validator($_POST);

            $validate->rule('required', 'otp')
                ->rule('length', 'otp', 4)
                ->rule('numeric', 'otp');

            if ($validate->fails()) {
                $_SESSION['danger'] = $validate->errors();
                header("Location: /otp");
                exit;
            }

            if (!isset($_SESSION['mobile_number'])) {
                $_SESSION['danger'][] = "Session expired. Please sign in again.";
                header("Location: /signin");
                exit;
            }

            $mobileNumber = $_SESSION['mobile_number'];
            $enteredOtp = $_POST['otp'];

            $user = $this->UsersModel->findByMobileNumber($mobileNumber);

            if (!$user) {
                $_SESSION['danger'][] = "User not found.";
                header("Location: /signin");
                exit;
            }

            if ((string)$user['otp'] !== (string)$enteredOtp) {
                $_SESSION['danger'][] = "Invalid OTP code.";
                header("Location: /otp");
                exit;
            }

            $this->UsersModel->verifyUser($mobileNumber);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'mobile_number' => $user['mobile_number'],
            ];

            unset($_SESSION['mobile_number']);
            unset($_SESSION['user_id']);

            $_SESSION['success'][] = "Your account has been verified successfully.";
            header("Location: /");
            exit;
        }
    }

    public function updateProfile()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validate = new Validator($_POST);

            // Validation rules
            $validate->rule('required', 'fullname')
                ->rule('lengthMin', 'fullname', 3);

            if ($validate->fails()) {
                $_SESSION['danger'] = $validate->errors();
                header("Location: /profile");
                exit;
            }

            $newName = $_POST['fullname'];
            $userId = $_SESSION['user']['id'];

            // Call the model to update the DB
            $success = $this->UsersModel->updateFullName($userId, $newName);

            if ($success) {
                // Update the session so the UI shows the new name immediately
                $_SESSION['user']['full_name'] = $newName;
                $_SESSION['success'][] = "Profile updated successfully!";
            } else {
                $_SESSION['danger'][] = "Failed to update profile.";
            }

            header("Location: /profile");
            exit;
        }
    }
    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPw = $_POST['current_password'];
            $newPw = $_POST['new_password'];
            $confirmPw = $_POST['confirm_password'];
            $userId = $_SESSION['user']['id'];

            // 1. Get user data from DB to check current password
            $user = $this->UsersModel->findByMobileNumber($_SESSION['user']['mobile_number']);

            // 2. Verify current password (MD5 check)
            if (md5($currentPw) !== $user['password']) {
                $_SESSION['danger'][] = "Current password is incorrect.";
                header("Location: /profile");
                exit;
            }

            // 3. Check if new passwords match
            if ($newPw !== $confirmPw) {
                $_SESSION['danger'][] = "New passwords do not match.";
                header("Location: /profile");
                exit;
            }

            // 4. Update
            if ($this->UsersModel->updatePassword($userId, md5($newPw))) {
                $_SESSION['success'][] = "Password changed successfully!";
            } else {
                $_SESSION['danger'][] = "Failed to update password.";
            }

            header("Location: /profile");
            exit;
        }
    }



    public function logout()
    {
        session_start();

        unset($_SESSION['user']);

        $_SESSION['success'][] = "You have been logged out successfully.";

        header("Location: /signin");
        exit;
    }
}
