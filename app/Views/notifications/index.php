<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4">Известия</h2>

        <?php if (empty($notifications)): ?>
            <div class="alert alert-info">Нямате нови известия.</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($notifications as $notification): ?>
                    <a href="#" class="list-group-item list-group-item-action <?= !$notification['is_read'] ? 'active' : '' ?>"
                        aria-current="true">
                        <div class="d-flex w-100 justify-content-between">
                            <small>
                                <?= date('d.m.Y H:i', strtotime($notification['created_at'])) ?>
                            </small>
                        </div>
                        <p class="mb-1">
                            <?= match ($notification['type']) {
                                'reply', 'like' => '<a href="/topic?id=' . $notification['reference_id'] . '" class="text-decoration-none ' . (!$notification['is_read'] ? 'text-white' : 'text-dark') . '">' . htmlspecialchars($notification['message']) . '</a>',
                                default => htmlspecialchars($notification['message'])
                            } ?>
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>