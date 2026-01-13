<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Редактиране на пост</div>
            <div class="card-body">
                <form action="/post/update" method="POST">
                    <?php $this->csrfField(); ?>
                    <input type="hidden" name="id" value="<?= $post['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Тема:
                            <?= htmlspecialchars($topic['title']) ?>
                        </label>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Съдържание</label>
                        <textarea name="content" id="content" class="form-control rich-text" rows="10"
                            required><?= htmlspecialchars($post['content']) ?></textarea>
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