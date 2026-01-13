<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Начало</a></li>
        <li class="breadcrumb-item"><a
                href="/category?id=<?= $topic['category_id'] ?>"><?= htmlspecialchars($topic['category_name']) ?></a>
        </li>
        <li class="breadcrumb-item active"><?= htmlspecialchars($topic['title']) ?></li>
    </ol>
</nav>

<div class="d-flex justify-content-between mb-3">
    <h3>
        <?php if (!empty($topic['is_pinned'])): ?><span class="badge bg-warning text-dark me-2">📌
                Закачена</span><?php endif; ?>
        <?php if ($topic['is_locked']): ?>🔒 [Заключена] <?php endif; ?>
        <?= htmlspecialchars($topic['title']) ?>
    </h3>
    <div class="d-flex gap-2">
        <?php if ((isset($_SESSION['user_id']) && $_SESSION['user_id'] == $topic['user_id']) || (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin')): ?>
            <a href="/topic/edit?id=<?= $topic['id'] ?>" class="btn btn-outline-primary btn-sm">Редактирай тема</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <form action="/topic/lock" method="POST">
                <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                <button type="submit"
                    class="btn btn-danger btn-sm"><?= $topic['is_locked'] ? 'Отключи' : 'Заключи' ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- View Count -->
<p class="text-muted small mb-3">
    👁️ <?= number_format($topic['view_count'] ?? 0) ?> преглеждания
</p>

<?php foreach ($posts as $post): ?>
    <?php $isLiked = in_array($post['id'], $likedPostIds ?? []); ?>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>
                <strong><a
                        href="/profile?id=<?= $post['user_id'] ?>"><?= htmlspecialchars($post['username']) ?></a></strong>
                <span class="badge bg-secondary"><?= $post['role'] === 'admin' ? 'Администратор' : 'Потребител' ?></span>
            </span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted"><?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></span>
                <?php if (!empty($post['updated_at'])): ?>
                    <span class="badge bg-info text-dark"
                        title="Редактирано на <?= date('d.m.Y H:i', strtotime($post['updated_at'])) ?>">✏️ Редактирано</span>
                <?php endif; ?>
                <?php if ((isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']) || (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin')): ?>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown">Още</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/post/edit?id=<?= $post['id'] ?>">Редактирай</a></li>
                            <li>
                                <form action="/post/delete" method="POST" onsubmit="return confirm('Сигурни ли сте?')">
                                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                    <button type="submit" class="dropdown-item text-danger">Изтрий</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <p class="card-text"><?= nl2br(htmlspecialchars($post['content'])) ?></p>

            <!-- User Signature -->
            <?php if (!empty($post['signature'])): ?>
                <hr>
                <p class="text-muted small fst-italic mb-0"><?= htmlspecialchars($post['signature']) ?></p>
            <?php endif; ?>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <!-- Like Button -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($isLiked): ?>
                    <form action="/post/unlike" method="POST" class="d-inline">
                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                        <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                        <button type="submit" class="btn btn-primary btn-sm">
                            👍 <?= $post['like_count'] ?>
                        </button>
                    </form>
                <?php else: ?>
                    <form action="/post/like" method="POST" class="d-inline">
                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                        <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            👍 <?= $post['like_count'] ?>
                        </button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <span class="text-muted small">👍 <?= $post['like_count'] ?></span>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php if (!$topic['is_locked'] && isset($_SESSION['user_id'])): ?>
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
<?php elseif ($topic['is_locked']): ?>
    <div class="alert alert-warning">Тази тема е заключена за нови отговори.</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>