<?php
namespace App\Controllers;

use App\Models\Category;
use App\Models\User;

class AdminController extends BaseController {

    // Помощен метод за проверка на правата
    private function ensureAdmin() {
        if (!$this->isAdmin()) {
            $this->redirect('/');
            exit; // Спираме изпълнението, ако не е админ
        }
    }

    public function index() {
        $this->ensureAdmin();
        $this->view('admin/dashboard');
    }

    public function categories() {
        $this->ensureAdmin();
        $catModel = new Category();
        $this->view('admin/categories', ['categories' => $catModel->getAll()]);
    }

    public function storeCategory() {
        $this->ensureAdmin();

        $title = $_POST['title'];
        $description = $_POST['description'];
        $sortOrder = $_POST['sort_order'] ?? 0;

        $catModel = new Category();
        $catModel->create($title, $description, $sortOrder);

        $this->redirect('/admin/categories');
    }

    public function deleteCategory() {
        $this->ensureAdmin();

        $id = $_POST['id'];
        $catModel = new Category();
        $catModel->delete($id);

        $this->redirect('/admin/categories');
    }

    // --- Управление на Потребители ---

    public function users() {
        $this->ensureAdmin();
        $userModel = new User();
        $this->view('admin/users', ['users' => $userModel->getAll()]);
    }

    public function blockUser() {
        $this->ensureAdmin();

        $userId = $_POST['user_id'];
        // Ако има POST поле 'unblock', значи отблокираме (status 0), иначе блокираме (status 1)
        $status = isset($_POST['unblock']) ? 0 : 1;

        $userModel = new User();
        $userModel->toggleBlock($userId, $status);

        $this->redirect('/admin/users');
    }
}