<?php
namespace App\Controllers;
use App\Models\Category;

class HomeController extends BaseController {
    public function index() {
        $search = $_GET['search'] ?? null;
        
        if ($search) {
            $topicModel = new \App\Models\Topic();
            $topics = $topicModel->search($search);
            $this->view('topic/search_results', ['topics' => $topics, 'query' => $search]);
            return;
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $this->view('home/index', ['categories' => $categories]);
    }
}