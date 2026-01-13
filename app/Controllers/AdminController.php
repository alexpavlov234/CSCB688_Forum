<?php
namespace App\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Topic;
use App\Models\Post;
use App\Models\Report;

class AdminController extends BaseController
{

    public function __construct()
    {
        parent::__construct();
        $this->ensureAdmin();
    }

    private function ensureAdmin()
    {
        if (!$this->isAdmin()) {
            $this->redirect('/');
            exit;
        }
    }

    public function index()
    {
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
        $catModel = new Category();
        $this->view('admin/categories', ['categories' => $catModel->getAll()]);
    }

    public function editCategory()
    {
        $id = $this->input('id');
        if (!$id)
            $this->redirect('/admin/categories');

        $catModel = new Category();
        $category = $catModel->getById($id);
        $this->view('admin/edit_category', ['category' => $category]);
    }

    public function updateCategory()
    {
        $id = $this->input('id');
        $title = $this->input('title');
        $description = $this->input('description');
        $sortOrder = $this->input('sort_order');

        $catModel = new Category();
        $catModel->update($id, $title, $description, $sortOrder);
        $this->redirect('/admin/categories');
    }

    public function storeCategory()
    {
        $title = $this->input('title');
        $description = $this->input('description');
        $sortOrder = $this->input('sort_order', 0);

        $catModel = new Category();
        $catModel->create($title, $description, $sortOrder);
        $this->redirect('/admin/categories');
    }

    public function deleteCategory()
    {
        $id = $this->input('id');
        $catModel = new Category();
        $catModel->delete($id);
        $this->redirect('/admin/categories');
    }

    // --- Потребители ---

    public function users()
    {
        $userModel = new User();
        $this->view('admin/users', ['users' => $userModel->getAll()]);
    }

    public function blockUser()
    {
        $userId = $this->input('user_id');
        $unblock = $this->input('unblock');
        $status = isset($unblock) ? 0 : 1;
        $userModel = new User();
        $userModel->toggleBlock($userId, $status);
        $this->redirect('/admin/users');
    }

    public function changeRole()
    {
        $userId = $this->input('user_id');
        $role = $this->input('role');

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
        $topicModel = new Topic();
        $this->view('admin/topics', ['topics' => $topicModel->getAllAdmin()]);
    }

    public function deleteTopic()
    {
        $id = $this->input('id');
        $topicModel = new Topic();
        $topicModel->delete($id);
        $this->redirect('/admin/topics');
    }

    public function pinTopic()
    {
        $id = $this->input('id');
        $topicModel = new Topic();
        $topicModel->pin($id);
        $this->redirect('/admin/topics');
    }

    public function unpinTopic()
    {
        $id = $this->input('id');
        $topicModel = new Topic();
        $topicModel->unpin($id);
        $this->redirect('/admin/topics');
    }

    public function reports()
    {
        $reportModel = new Report();
        $this->view('admin/reports', ['reports' => $reportModel->getAll()]);
    }

    public function reviewReport()
    {
        $id = $this->input('id');
        $reportModel = new Report();
        $reportModel->updateStatus($id, 'reviewed');
        $this->redirect('/admin/reports');
    }

    public function dismissReport()
    {
        $id = $this->input('id');
        $reportModel = new Report();
        $reportModel->updateStatus($id, 'dismissed');
        $this->redirect('/admin/reports');
    }
}