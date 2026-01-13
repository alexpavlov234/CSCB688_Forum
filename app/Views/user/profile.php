<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <?php if ($user['avatar']): ?>
                    <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="rounded-circle img-fluid mb-3"
                        style="width: 150px; height: 150px; object-fit: cover;">
                <?php else: ?>
                    <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center mx-auto mb-3"
                        style="width: 150px; height: 150px; font-size: 3rem; color: white;">
                        <?= strtoupper(substr($user['username'], 0, 1)) ?>
                    </div>
                <?php endif; ?>

                <h3 class="card-title">
                    <?= htmlspecialchars($user['username']) ?>
                </h3>
                <p class="text-muted">
                    <?= $user['role'] === 'admin' ? 'Администратор' : 'Потребител' ?>
                </p>

                <?php if ($user['signature']): ?>
                    <p class="card-text border-top pt-2 mt-2">
                        <small class="text-muted">Подпис:</small><br>
                        <em>
                            <?= htmlspecialchars($user['signature']) ?>
                        </em>
                    </p>
                <?php endif; ?>
            </div>
            <div class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Теми
                    <span class="badge bg-primary rounded-pill">
                        <?= $stats['topics_count'] ?>
                    </span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Постове
                    <span class="badge bg-primary rounded-pill">
                        <?= $stats['posts_count'] ?>
                    </span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Регистриран
                    <span>
                        <?= date('d.m.Y', strtotime($user['created_at'])) ?>
                    </span>
                </li>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <h4 class="mb-3">Последна активност</h4>

        <?php if (empty($recentPosts)): ?>
            <div class="alert alert-info">Потребителят все още няма публикации.</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($recentPosts as $post): ?>
                    <a href="/topic?id=<?= $post['topic_id'] ?>#post-<?= $post['id'] ?>"
                        class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1">
                                <?= htmlspecialchars($post['topic_title']) ?>
                            </h5>
                            <small class="text-muted">
                                <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
                            </small>
                        </div>
                        <p class="mb-1 text-truncate" style="max-height: 50px; overflow: hidden;">
                            <?= htmlspecialchars(strip_tags($post['content'])) ?>
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>