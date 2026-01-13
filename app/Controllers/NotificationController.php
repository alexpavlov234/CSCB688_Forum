<?php
namespace App\Controllers;
use App\Models\Notification;

class NotificationController extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $userId = $_SESSION['user_id'];
        $notificationModel = new Notification();
        $notifications = $notificationModel->getUserNotifications($userId);

        // Mark all as read when viewing
        $notificationModel->markAllAsRead($userId);

        $this->view('notifications/index', ['notifications' => $notifications]);
    }
}
