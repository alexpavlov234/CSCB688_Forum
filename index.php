<?php
session_start();

require __DIR__ . '/app/autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\TopicController;
use App\Controllers\UserController;
use App\Controllers\AdminController; // <--- ВАЖНО: Добави това

$router = new Router();

// Дефиниране на маршрути
$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'handleLogin']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'handleRegister']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/profile', [UserController::class, 'profile']);
$router->get('/profile/edit', [UserController::class, 'edit']);
$router->post('/profile/update', [UserController::class, 'update']);

$router->get('/category', [TopicController::class, 'index']);
$router->get('/topic', [TopicController::class, 'show']);
$router->get('/topic/create', [TopicController::class, 'create']);
$router->post('/topic/create', [TopicController::class, 'store']);
$router->post('/topic/reply', [TopicController::class, 'storeReply']);
$router->post('/topic/lock', [TopicController::class, 'lock']);

// Редактиране на тема
$router->get('/topic/edit', [TopicController::class, 'edit']);
$router->post('/topic/update', [TopicController::class, 'update']);

// Постове
$router->get('/post/edit', [TopicController::class, 'editPost']);
$router->post('/post/update', [TopicController::class, 'updatePost']);
$router->post('/post/delete', [TopicController::class, 'deletePost']);

// --- АДМИН ПАНЕЛ МАРШРУТИ ---
$router->get('/admin', [AdminController::class, 'index']);

// Категории
$router->get('/admin/categories', [AdminController::class, 'categories']);
$router->get('/admin/category/edit', [AdminController::class, 'editCategory']);
$router->post('/admin/category/update', [AdminController::class, 'updateCategory']);
$router->post('/admin/category/create', [AdminController::class, 'storeCategory']);
$router->post('/admin/category/delete', [AdminController::class, 'deleteCategory']);

// Потребители
$router->get('/admin/users', [AdminController::class, 'users']);
$router->post('/admin/user/block', [AdminController::class, 'blockUser']);
$router->post('/admin/user/role', [AdminController::class, 'changeRole']);

// Теми
$router->get('/admin/topics', [AdminController::class, 'topics']);
$router->post('/admin/topic/delete', [AdminController::class, 'deleteTopic']);
$router->post('/admin/topic/pin', [AdminController::class, 'pinTopic']);
$router->post('/admin/topic/unpin', [AdminController::class, 'unpinTopic']);

// Post likes
$router->post('/post/like', [TopicController::class, 'likePost']);
$router->post('/post/unlike', [TopicController::class, 'unlikePost']);

// Reports
$router->post('/post/report', [TopicController::class, 'reportPost']);
$router->get('/admin/reports', [AdminController::class, 'reports']);
$router->post('/admin/report/review', [AdminController::class, 'reviewReport']);
$router->post('/admin/report/dismiss', [AdminController::class, 'dismissReport']);

// Notifications
$router->get('/notifications', [App\Controllers\NotificationController::class, 'index']);

// Messages
$router->get('/messages', [App\Controllers\MessageController::class, 'index']);
$router->get('/messages/sent', [App\Controllers\MessageController::class, 'sent']);
$router->get('/messages/create', [App\Controllers\MessageController::class, 'create']);
$router->post('/messages/store', [App\Controllers\MessageController::class, 'store']);
$router->get('/messages/show', [App\Controllers\MessageController::class, 'show']);

$router->resolve();