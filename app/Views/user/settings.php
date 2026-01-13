<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-cog me-2"></i>Настройки на профила
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success">
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <form action="/profile/update" method="POST">
                    <?php $this->csrfField(); ?>
                    <div class="mb-4">
                        <h5 class="text-primary border-bottom pb-2">Лична информация</h5>

                        <div class="mb-3">
                            <label class="form-label">Потребителско име</label>
                            <input type="text" name="username" class="form-control"
                                value="<?= htmlspecialchars($user['username']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Имейл</label>
                            <input type="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Подпис (ще се показва под постовете ви)</label>
                            <textarea name="signature" class="form-control" rows="3" maxlength="255"
                                placeholder="Вашият подпис..."><?= htmlspecialchars($user['signature'] ?? '') ?></textarea>
                            <div class="form-text">Максимум 255 символа.</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary border-bottom pb-2">Сигурност</h5>
                        <p class="text-muted small">Попълнете само ако искате да смените паролата си.</p>

                        <div class="mb-3">
                            <label class="form-label">Нова парола</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Потвърди нова парола</label>
                            <input type="password" name="confirm_password" class="form-control">
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/profile?id=<?= $user['id'] ?>" class="btn btn-outline-secondary me-md-2">Отказ</a>
                        <button type="submit" class="btn btn-primary px-4">Запази промените</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>