<?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <h2>Създаване на нова тема</h2>
    <form action="/topic/create" method="POST">
        <input type="hidden" name="category_id" value="<?= $_GET['category_id'] ?>">
        <div class="mb-3">
            <label>Заглавие</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Първо съобщение</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Публикувай</button>
    </form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>