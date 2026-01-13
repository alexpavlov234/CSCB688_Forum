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
                        <label class="form-label d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">person</span>
                            Получател (Потребителско име)
                        </label>
                        <input type="text" name="username" class="form-control"
                            value="<?= htmlspecialchars($receiverName ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">subject</span>
                            Тема
                        </label>
                        <input type="text" name="subject" class="form-control"
                            value="<?= htmlspecialchars($subject ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">notes</span>
                            Съобщение
                        </label>
                        <textarea name="content" class="form-control rich-text" rows="8"
                            required><?= htmlspecialchars($content ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">send</span> Изпрати
                    </button>
                    <a href="/messages" class="btn btn-secondary d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">cancel</span> Отказ
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>