<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Администраторски панел</a></li>
        <li class="breadcrumb-item active">Категории</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Създаване на категория</h5>
            </div>
            <div class="card-body">
                <form action="/admin/category/create" method="POST">
                    <?php $this->csrfField(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Заглавие</label>
                        <input type="text" name="title" class="form-control" placeholder="Име на категорията" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Описание</label>
                        <textarea name="description" class="form-control" rows="2"
                            placeholder="Кратко описание..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Поредност</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Създай категория</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Списък с категории</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Име и описание</th>
                            <th class="text-center">Ред</th>
                            <th class="text-end pe-4">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $cat['id'] ?></td>
                                <td>
                                    <div class="fw-bold text-primary"><?= htmlspecialchars($cat['title']) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($cat['description']) ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border"><?= $cat['sort_order'] ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="/admin/category/edit?id=<?= $cat['id'] ?>"
                                            class="btn btn-sm btn-outline-primary">Редактирай</a>
                                        <form action="/admin/category/delete" method="POST"
                                            onsubmit="return confirm('Сигурни ли сте? Всички теми в категорията ще бъдат изтрити!');">
                                            <?php $this->csrfField(); ?>
                                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Изтрий</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>