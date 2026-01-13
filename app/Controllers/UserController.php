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
}
