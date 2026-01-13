<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Администраторски панел</a></li>
        <li class="breadcrumb-item active">Потребители</li>
    </ol>
</nav>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Списък с потребители</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Потребител</th>
                        <th>Имейл</th>
                        <th>Роля</th>
                        <th>Статус</th>
                        <th class="text-end pe-4">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr class="<?= $user['is_blocked'] ? 'table-light text-muted' : '' ?>">
                            <td class="ps-4"><?= $user['id'] ?></td>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($user['username']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span
                                    class="badge rounded-pill bg-<?= $user['role'] === 'admin' ? 'dark' : 'secondary' ?> px-3">
                                    <?= $user['role'] === 'admin' ? 'Администратор' : 'Потребител' ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['is_blocked']): ?>
                                    <span class="badge bg-dark">Блокиран</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border">Активен</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <form action="/admin/user/role" method="POST" class="d-inline">
                                            <?php $this->csrfField(); ?>
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <select name="role" class="form-select form-select-sm d-inline-block w-auto"
                                                onchange="this.form.submit()">
                                                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Потребител
                                                </option>
                                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                                                    Администратор</option>
                                            </select>
                                        </form>

                                        <form action="/admin/user/block" method="POST" class="d-inline">
                                            <?php $this->csrfField(); ?>
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <?php if ($user['is_blocked']): ?>
                                                <input type="hidden" name="unblock" value="1">
                                                <button class="btn btn-sm btn-outline-secondary">Отблокирай</button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-dark">Блокирай</button>
                                            <?php endif; ?>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Ти (ти си админ)</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>