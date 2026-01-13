<?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="text-primary mb-2">
                        <span class="material-symbols-outlined" style="font-size: 2rem;">group</span>
                    </div>
                    <h5 class="card-title text-muted mb-1">Потребители</h5>
                    <h2 class="display-5 fw-bold"><?= $stats['users'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="text-success mb-2">
                        <span class="material-symbols-outlined" style="font-size: 2rem;">topic</span>
                    </div>
                    <h5 class="card-title text-muted mb-1">Теми</h5>
                    <h2 class="display-5 fw-bold"><?= $stats['topics'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="text-info mb-2">
                        <span class="material-symbols-outlined" style="font-size: 2rem;">chat</span>
                    </div>
                    <h5 class="card-title text-muted mb-1">Постове</h5>
                    <h2 class="display-5 fw-bold"><?= $stats['posts'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <h3 class="card-title mb-3">Категории</h3>
                    <p class="card-text text-muted mb-4">Управление на структурата на форума.</p>
                    <a href="/admin/categories" class="btn btn-outline-primary px-4">Управление</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <h3 class="card-title mb-3">Потребители</h3>
                    <p class="card-text text-muted mb-4">Контрол на достъпа и роли.</p>
                    <a href="/admin/users" class="btn btn-outline-danger px-4">Управление</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <h3 class="card-title mb-3">Теми</h3>
                    <p class="card-text text-muted mb-4">Управление на всички теми.</p>
                    <a href="/admin/topics" class="btn btn-outline-success px-4">Управление</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <h3 class="card-title mb-3">
                        Докладвания
                        <?php if (($stats['reports'] ?? 0) > 0): ?>
                            <span class="badge bg-danger"><?= $stats['reports'] ?></span>
                        <?php endif; ?>
                    </h3>
                    <p class="card-text text-muted mb-4">Преглед на сигнали от потребители.</p>
                    <a href="/admin/reports" class="btn btn-outline-warning px-4">Управление</a>
                </div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>