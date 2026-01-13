<?php
namespace App\Controllers;
use App\Models\Topic;
use App\Models\Category;
use App\Models\Post;

class TopicController extends BaseController
{

    public function index()
    {
        $categoryId = $_GET['id'] ?? null;
        if (!$categoryId)
            $this->redirect('/');

        $categoryModel = new Category();
        $topicModel = new Topic();

        $category = $categoryModel->getById($categoryId);
        $topics = $topicModel->getByCategoryId($categoryId);

        $this->view('topic/index', ['category' => $category, 'topics' => $topics]);
    }

    public function show()
    {
        $topicId = $_GET['id'] ?? null;
        if (!$topicId)
            $this->redirect('/');

        $topicModel = new Topic();
        $postModel = new Post();

        // Increment view count
        $topicModel->incrementViewCount($topicId);

        $topic = $topicModel->getById($topicId);
        $posts = $postModel->getByTopicId($topicId);

        // Get liked post IDs for current user
        $likedPostIds = [];
        if ($this->isLoggedIn()) {
            $likedPostIds = $postModel->getLikedPostIds($topicId, $_SESSION['user_id']);
        }

        $this->view('topic/show', ['topic' => $topic, 'posts' => $posts, 'likedPostIds' => $likedPostIds]);
    }

    public function create()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $categoryId = $_GET['category_id'] ?? null;
        if (!$categoryId)
            $this->redirect('/');

        $categoryModel = new Category();
        $category = $categoryModel->getById($categoryId);

        $this->view('topic/create', ['category' => $category]);
    }

    public function store()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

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

    public function storeReply()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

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

    public function lock()
    {
        if (!$this->isAdmin())
            die('Нямате права.');
        $topicId = $_POST['topic_id'];

        $topicModel = new Topic();
        $topicModel->lock($topicId);
        $this->redirect('/topic?id=' . $topicId);
    }

    public function editPost()
    {
        $id = $_GET['id'] ?? null;
        if (!$id)
            $this->redirect('/');

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || ($post['user_id'] != $_SESSION['user_id'] && !$this->isAdmin())) {
            die('Нямате права или постът не съществува.');
        }

        $topicModel = new Topic();
        $topic = $topicModel->getById($post['topic_id']);

        $this->view('topic/edit_post', ['post' => $post, 'topic' => $topic]);
    }

    public function updatePost()
    {
        $id = $_POST['id'] ?? null;
        $content = $_POST['content'] ?? '';

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || ($post['user_id'] != $_SESSION['user_id'] && !$this->isAdmin())) {
            die('Нямате права.');
        }

        $postModel->update($id, $content);
        $this->redirect('/topic?id=' . $post['topic_id']);
    }

    public function deletePost()
    {
        $id = $_POST['id'] ?? null;

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || ($post['user_id'] != $_SESSION['user_id'] && !$this->isAdmin())) {
            die('Нямате права.');
        }

        $postModel->delete($id);

        // Ако е бил единственият пост в темата, темата ще е празна. 
        // В реална система може да искаме да изтрием темата.
        $this->redirect('/topic?id=' . $post['topic_id']);
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id)
            $this->redirect('/');

        $topicModel = new Topic();
        $topic = $topicModel->getById($id);

        if (!$topic || ($topic['user_id'] != $_SESSION['user_id'] && !$this->isAdmin())) {
            die('Нямате права.');
        }

        $this->view('topic/edit', ['topic' => $topic]);
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        $title = $_POST['title'] ?? '';

        $topicModel = new Topic();
        $topic = $topicModel->getById($id);

        if (!$topic || ($topic['user_id'] != $_SESSION['user_id'] && !$this->isAdmin())) {
            die('Нямате права.');
        }

        $topicModel->update($id, $title);
        $this->redirect('/topic?id=' . $id);
    }

    // === POST LIKES ===

    public function likePost()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $postId = $_POST['post_id'] ?? null;
        $topicId = $_POST['topic_id'] ?? null;

        if ($postId) {
            $postModel = new Post();
            $postModel->like($postId, $_SESSION['user_id']);
        }

        $this->redirect('/topic?id=' . $topicId);
    }

    public function unlikePost()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $postId = $_POST['post_id'] ?? null;
        $topicId = $_POST['topic_id'] ?? null;

        if ($postId) {
            $postModel = new Post();
            $postModel->unlike($postId, $_SESSION['user_id']);
        }

        $this->redirect('/topic?id=' . $topicId);
    }
}