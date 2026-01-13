<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форум система</title>
    <link rel="stylesheet" href="/css/style.css">
    <!-- Google Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    
    <!-- jQuery (Required for Summernote) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Summernote CSS/JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('.rich-text').summernote({
                placeholder: 'Напишете нещо...',
                tabsize: 2,
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                <span class="material-symbols-outlined">forum</span>
                Моят форум
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex mx-auto" action="/" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <span class="material-symbols-outlined" style="font-size: 20px;">search</span>
                        </span>
                        <input class="form-control border-start-0 ps-0" type="search" name="search" placeholder="Търси тема..." aria-label="Search">
                    </div>
                </form>
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning fw-bold d-flex align-items-center gap-1" href="/admin">
                                <span class="material-symbols-outlined">admin_panel_settings</span>
                                Админ
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user_id'])): ?>
                         <li class="nav-item">
                            <a class="nav-link d-flex align-items-center gap-1" href="/messages">
                                <span class="material-symbols-outlined">mail</span>
                                Съобщения
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center gap-1 position-relative" href="/notifications">
                                <span class="material-symbols-outlined">notifications</span>
                                Известия
                                <?php if (!empty($unreadNotificationsCount) && $unreadNotificationsCount > 0): ?>
                                    <span class="position-absolute start-100 translate-middle badge rounded-pill bg-danger" style="top: 10px; font-size: 0.6rem;">
                                        <?= $unreadNotificationsCount ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-1" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="material-symbols-outlined">person</span>
                                <?= htmlspecialchars($_SESSION['username']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="/profile?id=<?= $_SESSION['user_id'] ?>">
                                        <span class="material-symbols-outlined">account_circle</span> Профил
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="/profile/edit">
                                        <span class="material-symbols-outlined">settings</span> Настройки
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="/logout" method="POST" class="d-inline w-100">
                                        <?php $this->csrfField(); ?>
                                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                            <span class="material-symbols-outlined">logout</span> Изход
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center gap-1" href="/login">
                                <span class="material-symbols-outlined">login</span> Вход
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center gap-1" href="/register">
                                <span class="material-symbols-outlined">person_add</span> Регистрация
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container main-content">