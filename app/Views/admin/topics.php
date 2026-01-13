<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Администраторски панел</a></li>
        <li class="breadcrumb-item active">Теми</li>
    </ol>
</nav>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Управление на теми</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Заглавие</th>
                        <th>Категория</th>
                        <th>Автор</th>
                        <th class="text-center">Отговори</th>
                        <th>Статус</th>
                        <th class="text-end pe-4">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topics as $topic): ?>
                        <tr>
                            <td class="ps-4 text-muted">
                                <?= $topic['id'] ?>
                            </td>
                            <td>
                                <?php if (!empty($topic['is_pinned'])): ?>
                                    <span class="badge bg-secondary d-inline-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">push_pin</span>
                                    </span>
                                <?php endif; ?>
                                <?php if ($topic['is_locked']): ?>
                                    <span class="badge bg-dark d-inline-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">lock</span>
                                    </span>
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
                            <td class="text-center">
                                <?= $topic['reply_count'] ?>
                            </td>
                            <td>
                                <?= !empty($topic['is_pinned']) ? '<span class="badge bg-secondary">Закачена</span>' : '' ?>
                                <?= $topic['is_locked'] ? '<span class="badge bg-dark">Заключена</span>' : '<span class="badge bg-light text-dark border">Активна</span>' ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    
                                    <?php if (!empty($topic['is_pinned'])): ?>
                                        <form action="/admin/topic/unpin" method="POST" class="d-inline">
                                            <?php $this->csrfField(); ?>
                                            <input type="hidden" name="id" value="<?= $topic['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-secondary d-inline-flex align-items-center gap-1" title="Откачи">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">push_pin</span> Откачи
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form action="/admin/topic/pin" method="POST" class="d-inline">
                                            <?php $this->csrfField(); ?>
                                            <input type="hidden" name="id" value="<?= $topic['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" title="Закачи">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">push_pin</span> Закачи
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    
                                    <form action="/admin/topic/delete" method="POST" class="d-inline"
                                        onsubmit="return confirm('Сигурни ли сте, че искате да изтриете тази тема?')">
                                        <?php $this->csrfField(); ?>
                                        <input type="hidden" name="id" value="<?= $topic['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center" title="Изтрий">
                                            <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                        </button>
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

<?php if (empty($topics)): ?>
    <p class="text-muted text-center">Няма теми.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>