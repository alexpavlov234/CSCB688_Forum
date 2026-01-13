<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Начало</a></li>
        <li class="breadcrumb-item"><a
                href="/category?id=<?= $category['id'] ?>"><?= htmlspecialchars($category['title']) ?></a></li>
        <li class="breadcrumb-item active">Нова тема</li>
    </ol>
</nav>

<h2>Създаване на нова тема в "<?= htmlspecialchars($category['title']) ?>"</h2>
<form action="/topic/create" method="POST">
    <?php $this->csrfField(); ?>
    <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
    <div class="mb-3">
        <label>Заглавие</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Съдържание</label>
        <textarea class="form-control rich-text" id="content" name="content" rows="10" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Публикувай</button>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>