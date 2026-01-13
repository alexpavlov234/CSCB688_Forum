<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Докладвания</h2>
    <a href="/admin" class="btn btn-outline-secondary">← Назад</a>
</div>

<?php if (empty($reports)): ?>
    <div class="alert alert-info">Няма докладвания.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Докладвано от</th>
                    <th>Съдържание</th>
                    <th>Причина</th>
                    <th>Дата</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr class="<?= $report['status'] === 'pending' ? 'table-warning' : '' ?>">
                        <td>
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
                        <td>
                            <?php if ($report['status'] === 'pending'): ?>
                                <form action="/admin/report/review" method="POST" class="d-inline">
                                    <?php $this->csrfField(); ?>
                                    <input type="hidden" name="id" value="<?= $report['id'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm">✓</button>
                                </form>
                                <form action="/admin/report/dismiss" method="POST" class="d-inline">
                                    <?php $this->csrfField(); ?>
                                    <input type="hidden" name="id" value="<?= $report['id'] ?>">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">✗</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>