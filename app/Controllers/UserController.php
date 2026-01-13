<?php
namespace App\Controllers;
use App\Models\User;

class UserController extends BaseController
{
    public function profile()
    {
        if (!isset($_GET['id'])) {
            $this->redirect('/');
            return;
        }

        $userId = $_GET['id'];
        $userModel = new User();
        $user = $userModel->getById($userId);

        if (!$user) {
            $this->redirect('/');
            return;
        }

        $stats = $userModel->getUserStats($userId);
        $recentPosts = $userModel->getRecentPosts($userId, 5);

        $this->view('user/profile', [
            'user' => $user,
            'stats' => $stats,
            'recentPosts' => $recentPosts
        ]);
    }

    public function edit()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $userModel = new User();
        $user = $userModel->getById($userId);

        $this->view('user/settings', ['user' => $user]);
    }

    public function update()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $signature = $_POST['signature'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $userModel = new User();

        // Basic validation
        if (empty($username) || empty($email)) {
            $user = $userModel->getById($userId);
            $this->view('user/settings', ['user' => $user, 'error' => 'Полетата Потребителско име и Имейл са задължителни.']);
            return;
        }

        // Handle password update
        if (!empty($password)) {
            if ($password !== $confirmPassword) {
                $user = $userModel->getById($userId);
                $this->view('user/settings', ['user' => $user, 'error' => 'Паролите не съвпадат.']);
                return;
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $userModel->updatePassword($userId, $hash);
        }

        // Update profile info
        try {
            $userModel->updateProfile($userId, $username, $email, $signature);
            // Update session if username changed
            $_SESSION['username'] = $username;

            $user = $userModel->getById($userId);
            $this->view('user/settings', ['user' => $user, 'success' => 'Профилът е обновен успешно!']);
        } catch (\Exception $e) {
            $user = $userModel->getById($userId);
            $this->view('user/settings', ['user' => $user, 'error' => 'Грешка при обновяване. Може би имейлът или името са заети.']);
        }
    }
}
