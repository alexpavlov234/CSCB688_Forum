<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Администраторски панел</a></li>
        <li class="breadcrumb-item active">Докладвания</li>
    </ol>
</nav>

<?php if (empty($reports)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <p class="text-muted mb-0">Няма докладвания.</p>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Списък с докладвания</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Докладвано от</th>
                            <th>Съдържание</th>
                            <th>Причина</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th class="text-end pe-4">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td class="ps-4">
                                    <?= htmlspecialchars($report['reporter_name']) ?>
                                </td>
                                <td>
                                    <?php if ($report['post_content']): ?>
                                        <a href="/topic?id=<?= $report['topic_id'] ?>">
                                            <?= htmlspecialchars(mb_substr($report['post_content'], 0, 50)) ?>...
                                        </a>
                                    <?php elseif ($report['reported_user_name']): ?>
                                        Потребител:
                                        <?= htmlspecialchars($report['reported_user_name']) ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($report['reason']) ?>
                                </td>
                                <td>
                                    <?= date('d.m.Y H:i', strtotime($report['created_at'])) ?>
                                </td>
                                <td>
                                    <?php if ($report['status'] === 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Чакащо</span>
                                    <?php elseif ($report['status'] === 'reviewed'): ?>
                                        <span class="badge bg-success">Прегледано</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Отхвърлено</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if ($report['status'] === 'pending'): ?>
                                        <div class="d-flex justify-content-end gap-2">
                                            <form action="/admin/report/review" method="POST" class="d-inline">
                                                <?php $this->csrfField(); ?>
                                                <input type="hidden" name="id" value="<?= $report['id'] ?>">
                                                <button type="submit" class="btn btn-outline-success btn-sm">✓ Одобри</button>
                                            </form>
                                            <form action="/admin/report/dismiss" method="POST" class="d-inline">
                                                <?php $this->csrfField(); ?>
                                                <input type="hidden" name="id" value="<?= $report['id'] ?>">
                                                <button type="submit" class="btn btn-outline-secondary btn-sm">✗ Отхвърли</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>