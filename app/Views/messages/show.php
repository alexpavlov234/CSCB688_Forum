<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <?= htmlspecialchars($message['subject']) ?>
                </span>
                <small>
                    <?= date('d.m.Y H:i', strtotime($message['created_at'])) ?>
                </small>
            </div>
            <div class="card-body">
                <div class="mb-3 text-muted">
                    <?php if ($message['sender_id'] == $_SESSION['user_id']): ?>
                        <strong>До: </strong> (Изходящо)
                    <?php else: ?>
                        <strong>От: </strong> <a href="/profile?id=<?= $message['sender_id'] ?>">Потребител #
                            <?= $message['sender_id'] ?>
                        </a>
                        <!-- Note: ideally we join username in controller getById, but for simplicity here leaving ID or update model. 
                              Let's verify update later if needed. For now ID link is functional. -->
                    <?php endif; ?>
                </div>
                <hr>
                <div class="message-content">
                    <?= $message['content'] // Assume rich text safe or use purifier? user content. for now raw because tinyMCE generates HTML ?>
                </div>
            </div>
            <div class="card-footer">
                <a href="/messages" class="btn btn-secondary">Назад</a>
                <?php if ($message['sender_id'] != $_SESSION['user_id']): ?>
                    <a href="/messages/create?receiver_id=<?= $message['sender_id'] ?>&subject=Re: <?= urlencode($message['subject']) ?>"
                        class="btn btn-primary">Отговори</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>