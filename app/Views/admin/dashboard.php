<?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="row">
        <div class="col-12 mb-4">
            <h1>Административен Панел</h1>
            <hr>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <h3 class="card-title mb-3">Категории</h3>
                    <p class="card-text text-muted mb-4">Управление на структурата на форума - създаване и подреждане.</p>
                    <a href="/admin/categories" class="btn btn-outline-primary px-4">Управление</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <h3 class="card-title mb-3">Потребители</h3>
                    <p class="card-text text-muted mb-4">Контрол на достъпа, блокиране и преглед на потребителските профили.</p>
                    <a href="/admin/users" class="btn btn-outline-danger px-4">Управление</a>
                </div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>