<?php
namespace App\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Topic;
use App\Models\Post;
use App\Models\Report;

class AdminController extends BaseController
{

    private function ensureAdmin()
    {
        if (!$this->isAdmin()) {
            $this->redirect('/');
            exit;
        }
    }

    public function index()
    {
        $this->ensureAdmin();

        $userModel = new User();
        $topicModel = new Topic();
        $postModel = new Post();
        $reportModel = new Report();

        $stats = [
            'users' => $userModel->getTotalCount(),
            'topics' => $topicModel->getTotalCount(),
            'posts' => $postModel->getTotalCount(),
            'reports' => $reportModel->getPendingCount()
        ];

        $this->view('admin/dashboard', ['stats' => $stats]);
    }

    // --- Категории ---

    public function categories()
    {
        $this->ensureAdmin();
        $catModel = new Category();
        $this->view('admin/categories', ['categories' => $catModel->getAll()]);
    }

    public function editCategory()
    {
        $this->ensureAdmin();
        $id = $_GET['id'] ?? null;
        if (!$id)
            $this->redirect('/admin/categories');

        $catModel = new Category();
        $category = $catModel->getById($id);
        $this->view('admin/edit_category', ['category' => $category]);
    }

    public function updateCategory()
    {
        $this->ensureAdmin();
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $sortOrder = $_POST['sort_order'];

        $catModel = new Category();
        $catModel->update($id, $title, $description, $sortOrder);
        $this->redirect('/admin/categories');
    }

    public function storeCategory()
    {
        $this->ensureAdmin();
        $title = $_POST['title'];
        $description = $_POST['description'];
        $sortOrder = $_POST['sort_order'] ?? 0;

        $catModel = new Category();
        $catModel->create($title, $description, $sortOrder);
        $this->redirect('/admin/categories');
    }

    public function deleteCategory()
    {
        $this->ensureAdmin();
        $id = $_POST['id'];
        $catModel = new Category();
        $catModel->delete($id);
        $this->redirect('/admin/categories');
    }

    // --- Потребители ---

    public function users()
    {
        $this->ensureAdmin();
        $userModel = new User();
        $this->view('admin/users', ['users' => $userModel->getAll()]);
    }

    public function blockUser()
    {
        $this->ensureAdmin();
        $userId = $_POST['user_id'];
        $status = isset($_POST['unblock']) ? 0 : 1;
        $userModel = new User();
        $userModel->toggleBlock($userId, $status);
        $this->redirect('/admin/users');
    }

    public function changeRole()
    {
        $this->ensureAdmin();
        $userId = $_POST['user_id'];
        $role = $_POST['role'];

        if ($userId == $_SESSION['user_id']) {
            $this->redirect('/admin/users');
        }

        $userModel = new User();
        $userModel->changeRole($userId, $role);
        $this->redirect('/admin/users');
    }

    // --- Теми ---

    public function topics()
    {
        $this->ensureAdmin();
        $topicModel = new Topic();
        $this->view('admin/topics', ['topics' => $topicModel->getAllAdmin()]);
    }

    public function deleteTopic()
    {
        $this->ensureAdmin();
        $id = $_POST['id'];
        $topicModel = new Topic();
        $topicModel->delete($id);
        $this->redirect('/admin/topics');
    }

    public function pinTopic()
    {
        $this->ensureAdmin();
        $id = $_POST['id'];
        $topicModel = new Topic();
        $topicModel->pin($id);
        $this->redirect('/admin/topics');
    }

    public function unpinTopic()
    {
        $this->ensureAdmin();
        $id = $_POST['id'];
        $topicModel = new Topic();
        $topicModel->unpin($id);
        $this->redirect('/admin/topics');
    }

    public function reports()
    {
        $this->ensureAdmin();
        $reportModel = new Report();
        $this->view('admin/reports', ['reports' => $reportModel->getAll()]);
    }

    public function reviewReport()
    {
        $this->ensureAdmin();
        $id = $_POST['id'];
        $reportModel = new Report();
        $reportModel->updateStatus($id, 'reviewed');
        $this->redirect('/admin/reports');
    }

    public function dismissReport()
    {
        $this->ensureAdmin();
        $id = $_POST['id'];
        $reportModel = new Report();
        $reportModel->updateStatus($id, 'dismissed');
        $this->redirect('/admin/reports');
    }
}