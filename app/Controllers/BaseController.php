<?php
namespace App\Controllers;

class BaseController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->verifyCsrf();
    }

    protected function csrfField()
    {
        echo '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
    }

    protected function verifyCsrf()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                die('CSRF validation failed. Моля, презаредете страницата и опитайте отново.');
            }
        }
    }

    protected function view($viewName, $data = [])
    {
        if ($this->isLoggedIn()) {
            $notificationModel = new \App\Models\Notification();
            $data['unreadNotificationsCount'] = $notificationModel->getUnreadCount($_SESSION['user_id']);
        }

        extract($data);
        require_once __DIR__ . '/../Views/' . $viewName . '.php';
    }

    protected function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }

    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin()
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    protected function input($key, $default = null)
    {
        return $_REQUEST[$key] ?? $default;
    }

    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}