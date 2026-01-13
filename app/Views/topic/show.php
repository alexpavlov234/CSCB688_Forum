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
        <?php if (!empty($topic['is_pinned'])): ?>
            <span class="badge bg-warning text-dark d-inline-flex align-items-center gap-1 me-2">
                <span class="material-symbols-outlined" style="font-size: 18px;">push_pin</span> Закачена
            </span>
        <?php endif; ?>
        <?php if ($topic['is_locked']): ?>
            <span class="badge bg-dark d-inline-flex align-items-center gap-1 me-2">
                <span class="material-symbols-outlined" style="font-size: 18px;">lock</span> Заключена
            </span>
        <?php endif; ?>
        <?= htmlspecialchars($topic['title']) ?>
    </h3>
    <div class="d-flex gap-2">
        <?php if ((isset($_SESSION['user_id']) && $_SESSION['user_id'] == $topic['user_id']) || (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin')): ?>
            <a href="/topic/edit?id=<?= $topic['id'] ?>" class="btn btn-outline-primary btn-sm">Редактирай тема</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <form action="/topic/lock" method="POST">
                <?php $this->csrfField(); ?>
                <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                <button type="submit"
                    class="btn btn-danger btn-sm"><?= $topic['is_locked'] ? 'Отключи' : 'Заключи' ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>

<p class="text-muted small mb-3 d-flex align-items-center gap-1">
    <span class="material-symbols-outlined" style="font-size: 18px;">visibility</span>
    <?= number_format($topic['view_count'] ?? 0) ?> преглеждания
</p>

<?php foreach ($posts as $post): ?>
    <?php $isLiked = in_array($post['id'], $likedPostIds ?? []); ?>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center"
                    style="width: 40px; height: 40px; font-size: 1.2rem; color: white; font-weight: 600;">
                    <?= mb_strtoupper(mb_substr($post['username'], 0, 1, 'UTF-8'), 'UTF-8') ?>
                </div>
                <div>
                    <strong><a
                            href="/profile?id=<?= $post['user_id'] ?>"><?= htmlspecialchars($post['username']) ?></a></strong>
                    <span class="badge bg-secondary"><?= $post['role'] === 'admin' ? 'Администратор' : 'Потребител' ?></span>
                </div>
            </span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted"><?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></span>
                <?php if (!empty($post['updated_at'])): ?>
                    <span class="badge bg-info text-dark d-inline-flex align-items-center gap-1"
                        title="Редактирано на <?= date('d.m.Y H:i', strtotime($post['updated_at'])) ?>">
                        <span class="material-symbols-outlined" style="font-size: 14px;">edit</span> Редактирано
                    </span>
                <?php endif; ?>
                <?php if ((isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']) || (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin')): ?>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown">Още</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/post/edit?id=<?= $post['id'] ?>">Редактирай</a></li>
                            <li>
                                <form action="/post/delete" method="POST" onsubmit="return confirm('Сигурни ли сте?')">
                                    <?php $this->csrfField(); ?>
                                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                    <button type="submit" class="dropdown-item text-danger">Изтрий</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $post['user_id']): ?>
                    <button type="button" class="btn btn-sm btn-outline-danger d-flex align-items-center" data-bs-toggle="modal"
                        data-bs-target="#reportModal<?= $post['id'] ?>">
                        <span class="material-symbols-outlined" style="font-size: 18px;">flag</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <div class="message-content">
                <?= $post['content'] ?>
            </div>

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
                        <?php $this->csrfField(); ?>
                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                        <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                        <button type="submit" class="btn btn-primary btn-sm">
                            👍 <?= $post['like_count'] ?>
                        </button>
                    </form>
                <?php else: ?>
                    <form action="/post/like" method="POST" class="d-inline">
                        <?php $this->csrfField(); ?>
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

            <?php if (isset($_SESSION['user_id']) && !$topic['is_locked']): ?>
                <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1"
                    onclick="quotePost('<?= htmlspecialchars($post['username'], ENT_QUOTES) ?>', '<?= htmlspecialchars(addslashes($post['content']), ENT_QUOTES) ?>')">
                    <span class="material-symbols-outlined" style="font-size: 16px;">format_quote</span> Цитирай
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Report Modal -->
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $post['user_id']): ?>
        <div class="modal fade" id="reportModal<?= $post['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="/post/report" method="POST">
                        <?php $this->csrfField(); ?>
                        <div class="modal-header">
                            <h5 class="modal-title">Докладвай пост</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                            <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                            <div class="mb-3">
                                <label class="form-label">Причина за докладване</label>
                                <textarea name="reason" class="form-control" rows="3" required
                                    placeholder="Опишете защо докладвате този пост..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отказ</button>
                            <button type="submit" class="btn btn-danger">Докладвай</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<?php if ($totalPages > 1): ?>
    <nav class="mt-4 mb-4">
        <ul class="pagination justify-content-center">
            <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="/topic?id=<?= $topic['id'] ?>&page=<?= $currentPage - 1 ?>">«</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="/topic?id=<?= $topic['id'] ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="/topic?id=<?= $topic['id'] ?>&page=<?= $currentPage + 1 ?>">»</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php if (!$topic['is_locked'] && isset($_SESSION['user_id'])): ?>
    <div class="card mt-4">
        <div class="card-header">Добави отговор</div>
        <div class="card-body">
            <form action="/topic/reply" method="POST">
                <?php $this->csrfField(); ?>
                <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                <div class="mb-3">
                    <textarea name="content" id="replyContent" class="form-control rich-text" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Изпрати</button>
            </form>
        </div>
    </div>
<?php elseif ($topic['is_locked']): ?>
    <div class="alert alert-warning">Тази тема е заключена за нови отговори.</div>
<?php endif; ?>

<script>
    function quotePost(username, content) {
        const editor = $('#replyContent');
        if (editor.length) {
            // Strip HTML tags from content for cleaner quote
            const cleanContent = content.replace(/<[^>]*>/g, '');
            const quote = '<blockquote><strong>' + username + ' написа:</strong><br>' + cleanContent + '</blockquote><p><br></p>';
            
            // Use Summernote API to insert content
            editor.summernote('code', quote + editor.summernote('code'));
            
            // Scroll to editor
            $('html, body').animate({
                scrollTop: editor.closest('.card').offset().top - 100
            }, 500);
        }
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>