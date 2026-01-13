<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">mail</span>
                    <?= htmlspecialchars($message['subject']) ?>
                </h5>
                <small class="text-muted d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined" style="font-size: 16px;">schedule</span>
                    <?= date('d.m.Y H:i', strtotime($message['created_at'])) ?>
                </small>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3 p-3 bg-light rounded text-muted border">
                    <span class="material-symbols-outlined">person</span>
                    <?php if ($message['sender_id'] == $_SESSION['user_id']): ?>
                        <strong>До: </strong> (Изходящо)
                    <?php else: ?>
                        <strong>От: </strong>
                        <a href="/profile?id=<?= $message['sender_id'] ?>" class="text-decoration-none fw-bold">
                            Потребител #<?= $message['sender_id'] ?>
                        </a>
                    <?php endif; ?>
                </div>
                <hr>
                <div class="message-content px-2">
                    <?= $message['content'] ?>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between">
                <a href="/messages" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">arrow_back</span> Назад
                </a>
                <?php if ($message['sender_id'] != $_SESSION['user_id']): ?>
                    <a href="/messages/create?receiver_id=<?= $message['sender_id'] ?>&subject=Re: <?= urlencode($message['subject']) ?>"
                        class="btn btn-primary d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">reply</span> Отговори
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>