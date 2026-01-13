<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Начало</a></li>
        <li class="breadcrumb-item active"><?= htmlspecialchars($category['title']) ?></li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Теми в "<?= htmlspecialchars($category['title']) ?>"</h2>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/topic/create?category_id=<?= $category['id'] ?>" class="btn btn-primary">Нова тема</a>
    <?php endif; ?>
</div>

<div class="list-group">
    <?php if (empty($topics)): ?>
        <p class="text-muted">Все още няма теми в тази категория.</p>
    <?php else: ?>
        <?php foreach ($topics as $topic): ?>
            <a href="/topic?id=<?= $topic['id'] ?>"
                class="list-group-item list-group-item-action<?= !empty($topic['is_pinned']) ? ' list-group-item-warning' : '' ?>">
                <div class="d-flex w-100 justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1 d-flex align-items-center gap-2">
                            <?php if (!empty($topic['is_pinned'])): ?>
                                <span class="material-symbols-outlined text-warning" style="font-size: 18px;">push_pin</span>
                            <?php endif; ?>
                            <?php if ($topic['is_locked']): ?>
                                <span class="material-symbols-outlined text-muted" style="font-size: 18px;">lock</span>
                            <?php endif; ?>
                            <?= htmlspecialchars($topic['title']) ?>
                        </h5>
                        <p class="mb-1 text-muted small d-flex align-items-center gap-1">
                            Автор: <strong><?= htmlspecialchars($topic['username']) ?></strong>
                            &middot; Отговори: <?= $topic['reply_count'] ?>
                            &middot; <span class="material-symbols-outlined" style="font-size: 14px;">visibility</span> <?= number_format($topic['view_count'] ?? 0) ?>
                        </p>
                    </div>
                    <small class="text-muted">Последно:
                        <?= date('d.m.Y H:i', strtotime($topic['last_activity'] ?? $topic['created_at'])) ?></small>
                </div>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if ($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="/category?id=<?= $category['id'] ?>&page=<?= $currentPage - 1 ?>">«</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="/category?id=<?= $category['id'] ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="/category?id=<?= $category['id'] ?>&page=<?= $currentPage + 1 ?>">»</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>