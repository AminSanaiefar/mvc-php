<?php
class UsersController {
    private $userModel;
    public function __construct() {
        $this->userModel = new User();
    }

    public function showRegisterForm() {
        if (!AuthMiddleware::isAuthenticated()) {
            render('users/register');
        } else {
            redirect('/admin/dashboard');
        }
    }
    public function register() {
        if (!AuthMiddleware::isAuthenticated()) {
            $user = new User();
            $user->username = $_POST['username'];
            $user->password = $_POST['password'];
            $user->email = $_POST['email'];

            if($user->store()){
                redirect('/');
            } else {
                echo 'there was an error creating your account';
            }
        } else {
            redirect('/admin/dashboard');
        }
    }

    public function showLoginForm() {
        if (!AuthMiddleware::isAuthenticated()) {
            render('users/login');
        } else {
            redirect('/admin/dashboard');
        }
    }

    public function login() {
        if (!AuthMiddleware::isAuthenticated()) {
            $this->userModel->email = $_POST['email'];
            $this->userModel->password = $_POST['password'];

            if ($this->userModel->login()) {
                $_SESSION['user_id'] = $this->userModel->id;
                $_SESSION['username'] = $this->userModel->username;
                $_SESSION['email'] = $this->userModel->email;
                $_SESSION['first_name'] = $this->userModel->first_name;
                $_SESSION['last_name'] = $this->userModel->last_name;
                redirect('/admin/dashboard');
            } else {
                echo 'invalid username or password';
            }
        } else {
            redirect('/admin/dashboard');
        }
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        redirect('/');
    }

    public function showProfile() {
        AuthMiddleware::requiredLogin();
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->getUserById($userId);
        if ($user) {
            $data = [
                'title' => 'Profile',
                'user' => $user,
                'scripts' => [
                    "plugins/toastr/toastr.min.js",
                ],
                'styles' => [
                    'plugins/toastr/toastr.min.css',
                ]
            ];
            render('admin/users/profile', $data,'layouts/admin_layout');
        } else {
            echo 'No User Was Found!';
        }
    }

    public function updateProfile() {
        $userId = $_SESSION['user_id'];
        $userData = [
            'first_name' => sanitize($_POST['FirstName'] ?? ''),
            'last_name' => sanitize($_POST['LastName'] ?? ''),
            'email' => sanitize($_POST['Email'] ?? ''),
            'phone' => sanitize($_POST['Phone'] ?? ''),
            'birthday' => sanitize($_POST['Birthday'] ?? ''),
            'organization' => sanitize($_POST['Organization'] ?? ''),
            'location' => sanitize($_POST['Location'] ?? ''),
        ];
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
            $imagePath = $this->userModel->handleImageUpload($_FILES['profile_image']);
            if ($imagePath && str_contains($imagePath, 'error') === false) {
                $userData['profile_image'] = $imagePath;
            } else {
                setSessionMessage('error', 'Failed to upload image: '.$imagePath);
                $_SESSION['active_tab'] = '#settings';
                redirect('/admin/user/profile');
            }
        }
        if ($this->userModel->update($userId, $userData)) {
            setSessionMessage('success', 'Your profile has been updated');
        } else {
            setSessionMessage('error', 'Failed to update profile');
        }
        $_SESSION['active_tab'] = '#settings';
        redirect('/admin/user/profile');
    }

    public function updatePassword() {
        $userId = $_SESSION['user_id'];
        $newPassword = sanitize($_POST['NewPassword'] ?? null);
        $confirmPassword = sanitize($_POST['ConfirmNewPassword'] ?? null);
        if ($newPassword && $confirmPassword) {
            if ($newPassword === $confirmPassword) {
                if ($this->userModel->updatePassword($userId, $newPassword)) {
                    setSessionMessage('success', 'Password updated successfully');
                    redirect('/admin/user/profile');
                }
                setSessionMessage('error', 'Failed to update password');
                redirect('/admin/user/profile');
            }
            setSessionMessage('error', 'password and its confirmation do not match');
            redirect('/admin/user/profile');
        }
        setSessionMessage('error', 'Please enter a value for new password');
        $_SESSION['active_tab'] = '#password';
        redirect('/admin/user/profile');
    }

    public function getUser($userId)
    {
        AuthMiddleware::requiredLogin();
        $user = $this->userModel->getUserById($userId);
        if ($user) {
            echo '<pre>';
            print_r($user);
            echo '</pre>';
        } else {
            echo 'No User Was Found!';
        }
    }
}