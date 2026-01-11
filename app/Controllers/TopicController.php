<?php
namespace App\Controllers;
use App\Models\Topic;
use App\Models\Category;
use App\Models\Post;

class TopicController extends BaseController {

    public function index() {
        $categoryId = $_GET['id'] ?? null;
        if (!$categoryId) $this->redirect('/');

        $categoryModel = new Category();
        $topicModel = new Topic();

        $category = $categoryModel->getById($categoryId);
        $topics = $topicModel->getByCategoryId($categoryId);

        $this->view('topic/index', ['category' => $category, 'topics' => $topics]);
    }

    public function show() {
        $topicId = $_GET['id'] ?? null;
        if (!$topicId) $this->redirect('/');

        $topicModel = new Topic();
        $postModel = new Post();

        $topic = $topicModel->getById($topicId);
        $posts = $postModel->getByTopicId($topicId);

        $this->view('topic/show', ['topic' => $topic, 'posts' => $posts]);
    }

    public function create() {
        if (!$this->isLoggedIn()) $this->redirect('/login');

        $categoryId = $_GET['category_id'] ?? null;
        $this->view('topic/create', ['category_id' => $categoryId]);
    }

    public function store() {
        if (!$this->isLoggedIn()) $this->redirect('/login');

        $categoryId = $_POST['category_id'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        $userId = $_SESSION['user_id'];

        $topicModel = new Topic();
        $postModel = new Post();

        // 1. Създай тема
        $topicId = $topicModel->create($categoryId, $userId, $title);
        // 2. Създай първия пост
        $postModel->create($topicId, $userId, $content);

        $this->redirect('/topic?id=' . $topicId);
    }

    public function storeReply() {
        if (!$this->isLoggedIn()) $this->redirect('/login');

        $topicId = $_POST['topic_id'];
        $content = $_POST['content'];
        $userId = $_SESSION['user_id'];

        // Проверка дали темата е заключена
        $topicModel = new Topic();
        $topic = $topicModel->getById($topicId);

        if ($topic['is_locked']) {
            die('Темата е заключена.');
        }

        $postModel = new Post();
        $postModel->create($topicId, $userId, $content);

        $this->redirect('/topic?id=' . $topicId);
    }

    public function lock() {
        if (!$this->isAdmin()) die('Нямате права.');
        $topicId = $_POST['topic_id'];

        $topicModel = new Topic();
        $topicModel->lock($topicId);
        $this->redirect('/topic?id=' . $topicId);
    }
}