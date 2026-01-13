<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Ново съобщение</div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form action="/messages/store" method="POST">
                    <?php $this->csrfField(); ?>
                    <div class="mb-3">
                        <label class="form-label">Получател (Потребителско име)</label>
                        <input type="text" name="username" class="form-control"
                            value="<?= htmlspecialchars($receiverName ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Тема</label>
                        <input type="text" name="subject" class="form-control"
                            value="<?= htmlspecialchars($subject ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Съобщение</label>
                        <textarea name="content" class="form-control rich-text" rows="8"
                            required><?= htmlspecialchars($content ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Изпрати</button>
                    <a href="/messages" class="btn btn-secondary">Отказ</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>