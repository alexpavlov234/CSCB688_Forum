<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Управление на теми</h2>
    <a href="/admin" class="btn btn-secondary">← Назад</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Заглавие</th>
            <th>Категория</th>
            <th>Автор</th>
            <th>Отговори</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($topics as $topic): ?>
            <tr>
                <td>
                    <?= $topic['id'] ?>
                </td>
                <td>
                    <?php if (!empty($topic['is_pinned'])): ?><span class="badge bg-warning text-dark">📌</span>
                    <?php endif; ?>
                    <?php if ($topic['is_locked']): ?><span class="badge bg-secondary">🔒</span>
                    <?php endif; ?>
                    <a href="/topic?id=<?= $topic['id'] ?>">
                        <?= htmlspecialchars($topic['title']) ?>
                    </a>
                </td>
                <td>
                    <?= htmlspecialchars($topic['category_name']) ?>
                </td>
                <td>
                    <?= htmlspecialchars($topic['username']) ?>
                </td>
                <td>
                    <?= $topic['reply_count'] ?>
                </td>
                <td>
                    <?= !empty($topic['is_pinned']) ? '<span class="badge bg-warning text-dark">Закачена</span>' : '' ?>
                    <?= $topic['is_locked'] ? '<span class="badge bg-danger">Заключена</span>' : '<span class="badge bg-success">Активна</span>' ?>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <!-- Pin/Unpin -->
                        <?php if (!empty($topic['is_pinned'])): ?>
                            <form action="/admin/topic/unpin" method="POST" class="d-inline">
                                <?php $this->csrfField(); ?>
                                <input type="hidden" name="id" value="<?= $topic['id'] ?>">
                                <button type="submit" class="btn btn-outline-warning" title="Откачи">📌 Откачи</button>
                            </form>
                        <?php else: ?>
                            <form action="/admin/topic/pin" method="POST" class="d-inline">
                                <?php $this->csrfField(); ?>
                                <input type="hidden" name="id" value="<?= $topic['id'] ?>">
                                <button type="submit" class="btn btn-outline-secondary" title="Закачи">📌 Закачи</button>
                            </form>
                        <?php endif; ?>

                        <!-- Delete -->
                        <form action="/admin/topic/delete" method="POST" class="d-inline"
                            onsubmit="return confirm('Сигурни ли сте, че искате да изтриете тази тема?')">
                            <?php $this->csrfField(); ?>
                            <input type="hidden" name="id" value="<?= $topic['id'] ?>">
                            <button type="submit" class="btn btn-outline-danger" title="Изтрий">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if (empty($topics)): ?>
    <p class="text-muted text-center">Няма теми.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>