<?php
namespace App\Controllers;
use App\Models\Category;

class HomeController extends BaseController {
    public function index() {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $this->view('home/index', ['categories' => $categories]);
    }
}