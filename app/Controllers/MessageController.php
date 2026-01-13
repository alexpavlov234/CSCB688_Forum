<?php
namespace App\Controllers;

use App\Models\Message;
use App\Models\User;

class MessageController extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $messageModel = new Message();
        $messages = $messageModel->getInbox($_SESSION['user_id']);

        $this->view('messages/index', ['messages' => $messages, 'view' => 'inbox']);
    }

    public function sent()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $messageModel = new Message();
        $messages = $messageModel->getSent($_SESSION['user_id']);

        $this->view('messages/index', ['messages' => $messages, 'view' => 'sent']);
    }

    public function create()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $receiverId = $this->input('receiver_id');
        $receiverName = null;

        if ($receiverId) {
            $userModel = new User();
            $receiver = $userModel->getById($receiverId);
            if ($receiver) {
                $receiverName = $receiver['username'];
            }
        }

        $this->view('messages/create', ['receiverName' => $receiverName]);
    }

    public function store()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $username = $this->input('username');
        $subject = $this->input('subject');
        $content = $this->input('content');
        $senderId = $_SESSION['user_id'];

        $userModel = new User();
        $receiver = $userModel->findByUsername($username);

        if (!$receiver) {
            $this->view('messages/create', ['error' => 'Потребителят не е намерен.', 'receiverName' => $username, 'subject' => $subject, 'content' => $content]);
            return;
        }

        if ($receiver['id'] == $senderId) {
            $this->view('messages/create', ['error' => 'Не можете да изпращате съобщения на себе си.', 'receiverName' => $username, 'subject' => $subject, 'content' => $content]);
            return;
        }

        $messageModel = new Message();
        $messageModel->send($senderId, $receiver['id'], $subject, $content);

        // Notify receiver
        $notificationModel = new \App\Models\Notification();
        $notificationModel->create($receiver['id'], 'system', 0, 'Имате ново лично съобщение от ' . $_SESSION['username']);

        $this->redirect('/messages');
    }

    public function show()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $id = $this->input('id');
        $messageModel = new Message();
        $message = $messageModel->getById($id);

        if (!$message || ($message['receiver_id'] != $_SESSION['user_id'] && $message['sender_id'] != $_SESSION['user_id'])) {
            $this->redirect('/messages');
            return;
        }

        if ($message['receiver_id'] == $_SESSION['user_id']) {
            $messageModel->markAsRead($id);
        }

        $this->view('messages/show', ['message' => $message]);
    }
}
