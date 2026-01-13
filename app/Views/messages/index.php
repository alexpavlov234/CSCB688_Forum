<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="/messages"
                class="list-group-item list-group-item-action <?= $view === 'inbox' ? 'active' : '' ?>">Входящи</a>
            <a href="/messages/sent"
                class="list-group-item list-group-item-action <?= $view === 'sent' ? 'active' : '' ?>">Изходящи</a>
            <a href="/messages/create" class="list-group-item list-group-item-action text-primary">+ НоVo съобщение</a>
        </div>
    </div>
    <div class="col-md-9">
        <h2>
            <?= $view === 'inbox' ? 'Входящи съобщения' : 'Изходящи съобщения' ?>
        </h2>

        <?php if (empty($messages)): ?>
            <div class="alert alert-info">Нямате съобщения.</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($messages as $msg): ?>
                    <a href="/messages/show?id=<?= $msg['id'] ?>"
                        class="list-group-item list-group-item-action <?= ($view === 'inbox' && !$msg['is_read']) ? 'fw-bold' : '' ?>">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1">
                                <?= htmlspecialchars($msg['subject']) ?>
                            </h5>
                            <small>
                                <?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?>
                            </small>
                        </div>
                        <p class="mb-1">
                            <?= $view === 'inbox' ? 'От: ' . htmlspecialchars($msg['sender_name']) : 'До: ' . htmlspecialchars($msg['receiver_name']) ?>
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>