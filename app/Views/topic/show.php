<?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Начало</a></li>
            <li class="breadcrumb-item"><a href="/category?id=<?= $topic['category_id'] ?>"><?= htmlspecialchars($topic['category_name']) ?></a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($topic['title']) ?></li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between mb-3">
        <h3>
            <?php if($topic['is_locked']): ?>🔒 [Заключена] <?php endif; ?>
            <?= htmlspecialchars($topic['title']) ?>
        </h3>
        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <form action="/topic/lock" method="POST">
                <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Заключи тема</button>
            </form>
        <?php endif; ?>
    </div>

<?php foreach ($posts as $post): ?>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>
                <strong><?= htmlspecialchars($post['username']) ?></strong>
                <span class="badge bg-secondary"><?= $post['role'] ?></span>
            </span>
            <span class="text-muted"><?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></span>
        </div>
        <div class="card-body">
            <p class="card-text"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
        </div>
    </div>
<?php endforeach; ?>

<?php if(!$topic['is_locked'] && isset($_SESSION['user_id'])): ?>
    <div class="card mt-4">
        <div class="card-header">Добави отговор</div>
        <div class="card-body">
            <form action="/topic/reply" method="POST">
                <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                <div class="mb-3">
                    <textarea name="content" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Изпрати</button>
            </form>
        </div>
    </div>
<?php elseif($topic['is_locked']): ?>
    <div class="alert alert-warning">Тази тема е заключена за нови отговори.</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>