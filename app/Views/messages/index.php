<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="list-group shadow-sm mb-4">
            <a href="/messages"
                class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= $view === 'inbox' ? 'active' : '' ?>">
                <span class="material-symbols-outlined">inbox</span>
                Входящи
            </a>
            <a href="/messages/sent"
                class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= $view === 'sent' ? 'active' : '' ?>">
                <span class="material-symbols-outlined">send</span>
                Изходящи
            </a>
            <a href="/messages/create"
                class="list-group-item list-group-item-action text-primary d-flex align-items-center gap-2">
                <span class="material-symbols-outlined">add</span>
                Ново съобщение
            </a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">
                        <?= $view === 'inbox' ? 'inbox' : 'send' ?>
                    </span>
                    <?= $view === 'inbox' ? 'Входящи съобщения' : 'Изходящи съобщения' ?>
                </h5>
            </div>

            <?php if (empty($messages)): ?>
                <div class="card-body">
                    <div class="alert alert-info d-flex align-items-center gap-2 mb-0">
                        <span class="material-symbols-outlined">info</span>
                        Нямате съобщения.
                    </div>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($messages as $msg): ?>
                        <a href="/messages/show?id=<?= $msg['id'] ?>"
                            class="list-group-item list-group-item-action <?= ($view === 'inbox' && !$msg['is_read']) ? 'bg-light fw-bold' : '' ?>">
                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 text-primary d-flex align-items-center gap-2">
                                    <?php if ($view === 'inbox' && !$msg['is_read']): ?>
                                        <span class="material-symbols-outlined text-primary"
                                            style="font-size: 18px;">mark_email_unread</span>
                                    <?php else: ?>
                                        <span class="material-symbols-outlined text-muted" style="font-size: 18px;">mail</span>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($msg['subject']) ?>
                                </h6>
                                <small class="text-muted d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined" style="font-size: 16px;">schedule</span>
                                    <?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?>
                                </small>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <span class="material-symbols-outlined" style="font-size: 16px;">person</span>
                                <?= $view === 'inbox' ? 'От: ' . htmlspecialchars($msg['sender_name']) : 'До: ' . htmlspecialchars($msg['receiver_name']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>