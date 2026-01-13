<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary">notifications</span>
                <h5 class="mb-0">Известия</h5>
            </div>

            <?php if (empty($notifications)): ?>
                <div class="card-body">
                    <div class="alert alert-info d-flex align-items-center gap-2 mb-0">
                        <span class="material-symbols-outlined">info</span>
                        Нямате нови известия.
                    </div>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($notifications as $notification): ?>
                        <?php
                        $icon = match ($notification['type']) {
                            'reply' => 'reply',
                            'like' => 'thumb_up',
                            'system' => 'info',
                            default => 'notifications'
                        };
                        $iconColor = match ($notification['type']) {
                            'reply' => 'text-primary',
                            'like' => 'text-success',
                            'system' => 'text-warning',
                            default => 'text-muted'
                        };
                        ?>
                        <a href="#"
                            class="list-group-item list-group-item-action d-flex gap-3 align-items-start <?= !$notification['is_read'] ? 'bg-light' : '' ?>"
                            aria-current="true">
                            <span class="material-symbols-outlined mt-1 <?= $iconColor ?>"><?= $icon ?></span>
                            <div class="w-100">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <h6 class="mb-1">
                                        <?= match ($notification['type']) {
                                            'reply', 'like' => '<a href="/topic?id=' . $notification['reference_id'] . '" class="text-decoration-none text-dark fw-bold">' . htmlspecialchars($notification['message']) . '</a>',
                                            default => htmlspecialchars($notification['message'])
                                        } ?>
                                    </h6>
                                    <small class="text-muted d-flex align-items-center gap-1"
                                        style="min-width: 120px; justify-content: flex-end;">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">schedule</span>
                                        <?= date('d.m.Y H:i', strtotime($notification['created_at'])) ?>
                                    </small>
                                </div>
                                <?php if (!$notification['is_read']): ?>
                                    <span class="badge bg-primary rounded-pill mt-1">Ново</span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>