<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Редактиране на тема</div>
            <div class="card-body">
                <form action="/topic/update" method="POST">
                    <?php $this->csrfField(); ?>
                    <input type="hidden" name="id" value="<?= $topic['id'] ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Заглавие</label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="<?= htmlspecialchars($topic['title']) ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/topic?id=<?= $topic['id'] ?>" class="btn btn-secondary">Отказ</a>
                        <button type="submit" class="btn btn-primary">Запази промените</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>