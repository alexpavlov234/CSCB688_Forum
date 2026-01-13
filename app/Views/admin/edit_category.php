<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-light border-bottom">Редактиране на категория</div>
            <div class="card-body">
                <form action="/admin/category/update" method="POST">
                    <?php $this->csrfField(); ?>
                    <input type="hidden" name="id" value="<?= $category['id'] ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Заглавие</label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="<?= htmlspecialchars($category['title']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea name="description" id="description" class="form-control"
                            rows="3"><?= htmlspecialchars($category['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Пореден номер (сортиране)</label>
                        <input type="number" name="sort_order" id="sort_order" class="form-control"
                            value="<?= $category['sort_order'] ?? 0 ?>">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/admin/categories" class="btn btn-secondary">Отказ</a>
                        <button type="submit" class="btn btn-primary">Запази промените</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>