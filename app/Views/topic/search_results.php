<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Начало</a></li>
                <li class="breadcrumb-item active">Търсене: "
                    <?= htmlspecialchars($query) ?>"
                </li>
            </ol>
        </nav>

        <h2 class="mb-4">Резултати от търсенето</h2>

        <?php if (empty($topics)): ?>
            <div class="alert alert-info">
                Няма намерени теми, отговарящи на вашето търсене.
            </div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($topics as $topic): ?>
                    <a href="/topic?id=<?= $topic['id'] ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1">
                                <?php if ($topic['is_pinned']): ?>
                                    <i class="fas fa-thumbtack text-danger" title="Важна тема"></i>
                                <?php endif; ?>
                                <?= htmlspecialchars($topic['title']) ?>
                            </h5>
                            <small class="text-muted">Отговори:
                                <?= $topic['reply_count'] ?>
                            </small>
                        </div>
                        <p class="mb-1 text-muted">Категория:
                            <?= htmlspecialchars($topic['category_name']) ?>
                        </p>
                        <small class="text-muted">Автор:
                            <?= htmlspecialchars($topic['username']) ?>
                        </small>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>