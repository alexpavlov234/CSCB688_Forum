<?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Категории</h1>
            <div class="list-group">
                <?php foreach ($categories as $cat): ?>
                    <a href="/category?id=<?= $cat['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><?= htmlspecialchars($cat['title']) ?></h5>
                            <p class="mb-1 text-muted"><?= htmlspecialchars($cat['description']) ?></p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-secondary rounded-pill"><?= $cat['topic_count'] ?> теми</span>
                            <br>
                            <small class="text-muted" style="font-size: 0.8rem;">
                                Последно: <?= $cat['last_post_date'] ? date('d.m.Y H:i', strtotime($cat['last_post_date'])) : '-' ?>
                            </small>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>