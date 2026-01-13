<?php
namespace App\Controllers;
use App\Models\User;

class AuthController extends BaseController
{
    public function login()
    {
        $this->view('auth/login');
    }

    public function handleLogin()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            if ($user['is_blocked']) {
                $this->view('auth/login', ['error' => 'Вашият акаунт е блокиран.']);
                return;
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $this->redirect('/');
        } else {
            $this->view('auth/login', ['error' => 'Грешен имейл или парола']);
        }
    }

    public function register()
    {
        $this->view('auth/register');
    }

    public function handleRegister()
    {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];

        if ($password !== $confirm) {
            $this->view('auth/register', ['error' => 'Паролите не съвпадат']);
            return;
        }

        $userModel = new User();
        try {
            $userModel->create($username, $email, $password);
            $this->redirect('/login');
        } catch (\Exception $e) {
            $this->view('auth/register', ['error' => 'Имейлът или името вече са заети']);
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/');
    }
}