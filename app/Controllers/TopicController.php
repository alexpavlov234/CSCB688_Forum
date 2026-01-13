<?php
namespace App\Controllers;
use App\Models\Topic;
use App\Models\Category;
use App\Models\Post;
use App\Models\Report;

class TopicController extends BaseController
{

    public function index()
    {
        $categoryId = $_GET['id'] ?? null;
        if (!$categoryId)
            $this->redirect('/');

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        $categoryModel = new Category();
        $topicModel = new Topic();

        $category = $categoryModel->getById($categoryId);
        $topics = $topicModel->getByCategoryIdPaginated($categoryId, $page, $perPage);
        $totalTopics = $topicModel->getCountByCategoryId($categoryId);
        $totalPages = ceil($totalTopics / $perPage);

        $this->view('topic/index', [
            'category' => $category,
            'topics' => $topics,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    public function show()
    {
        $topicId = $_GET['id'] ?? null;
        if (!$topicId)
            $this->redirect('/');

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;

        $topicModel = new Topic();
        $postModel = new Post();

        $topicModel->incrementViewCount($topicId);

        $topic = $topicModel->getById($topicId);
        $posts = $postModel->getByTopicIdPaginated($topicId, $page, $perPage);
        $totalPosts = $postModel->getCountByTopicId($topicId);
        $totalPages = ceil($totalPosts / $perPage);

        $likedPostIds = [];
        if ($this->isLoggedIn()) {
            $likedPostIds = $postModel->getLikedPostIds($topicId, $_SESSION['user_id']);
        }

        $this->view('topic/show', [
            'topic' => $topic,
            'posts' => $posts,
            'likedPostIds' => $likedPostIds,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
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

    public function reportPost()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $postId = $_POST['post_id'] ?? null;
        $topicId = $_POST['topic_id'] ?? null;
        $reason = $_POST['reason'] ?? '';

        if ($postId && $reason) {
            $reportModel = new Report();
            $reportModel->create($_SESSION['user_id'], $postId, null, $reason);
        }

        $this->redirect('/topic?id=' . $topicId);
    }
}