<?php
require_once 'models/User.php';

class AuthController {
    
    public function login() {
        $error = '';
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = new User();
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if($user->login($email, $password)) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_name'] = $user->name;
                $_SESSION['user_role'] = $user->role;
                
                if($user->role === 'admin') {
                    header("Location: ?action=dashboard");
                } else {
                    header("Location: ?action=home");
                }
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        }
        require 'views/auth/login.php';
    }

    public function register() {
        $error = '';
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = new User();
            $user->name = $_POST['name'] ?? '';
            $user->email = $_POST['email'] ?? '';
            $user->password = $_POST['password'] ?? '';
            
            if(!empty($user->name) && !empty($user->email) && !empty($user->password)) {
                if($user->create()) {
                    header("Location: ?action=login&success=registered");
                    exit;
                } else {
                    $error = "Registration failed. Email might already exist.";
                }
            } else {
                $error = "Please fill all fields.";
            }
        }
        require 'views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header("Location: ?action=home");
        exit;
    }
}
?>
