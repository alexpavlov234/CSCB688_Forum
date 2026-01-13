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
        $categoryId = $this->input('id');
        if (!$categoryId)
            $this->redirect('/');

        $page = max(1, (int) ($this->input('page', 1)));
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
        $topicId = $this->input('id');
        if (!$topicId)
            $this->redirect('/');

        $page = max(1, (int) ($this->input('page', 1)));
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

        $categoryId = $this->input('category_id');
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

        $categoryId = $this->input('category_id');
        $title = $this->input('title');
        $content = $this->input('content');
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

        $topicId = $this->input('topic_id');
        $content = $this->input('content');
        $userId = $_SESSION['user_id'];

        // Проверка дали темата е заключена
        $topicModel = new Topic();
        $topic = $topicModel->getById($topicId);

        if ($topic['is_locked']) {
            die('Темата е заключена.');
        }

        $postModel = new Post();
        $postId = $postModel->create($topicId, $userId, $content);

        // Notify topic owner if it's not the same user
        if ($topic['user_id'] != $userId) {
            $notificationModel = new \App\Models\Notification();
            $notificationModel->create(
                $topic['user_id'],
                'reply',
                $topicId,
                $_SESSION['username'] . ' отговори на вашата тема "' . mb_substr($topic['title'], 0, 30) . '..."'
            );
        }

        $this->redirect('/topic?id=' . $topicId);
    }

    public function lock()
    {
        if (!$this->isAdmin())
            die('Нямате права.');
        $topicId = $this->input('topic_id');

        $topicModel = new Topic();
        $topicModel->lock($topicId);
        $this->redirect('/topic?id=' . $topicId);
    }

    public function editPost()
    {
        $id = $this->input('id');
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
        $id = $this->input('id');
        $content = $this->input('content', '');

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
        $id = $this->input('id');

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
        $id = $this->input('id');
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
        $id = $this->input('id');
        $title = $this->input('title', '');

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

        $postId = $this->input('post_id');
        $topicId = $this->input('topic_id');

        if ($postId) {
            $postModel = new Post();
            if ($postModel->like($postId, $_SESSION['user_id'])) {
                // Get post owner to notify
                $post = $postModel->getById($postId);
                if ($post && $post['user_id'] != $_SESSION['user_id']) {
                    $notificationModel = new \App\Models\Notification();
                    $notificationModel->create(
                        $post['user_id'],
                        'like',
                        $topicId,
                        $_SESSION['username'] . ' хареса вашия пост.'
                    );
                }
            }
        }

        $this->redirect('/topic?id=' . $topicId);
    }

    public function unlikePost()
    {
        if (!$this->isLoggedIn())
            $this->redirect('/login');

        $postId = $this->input('post_id');
        $topicId = $this->input('topic_id');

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

        $postId = $this->input('post_id');
        $topicId = $this->input('topic_id');
        $reason = $this->input('reason', '');

        if ($postId && $reason) {
            $reportModel = new Report();
            $reportModel->create($_SESSION['user_id'], $postId, null, $reason);
        }

        $this->redirect('/topic?id=' . $topicId);
    }
}