DROP DATABASE IF EXISTS forum_db;

CREATE DATABASE forum_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE forum_db;

-- 1. Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL,
    signature VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_blocked TINYINT(1) DEFAULT 0
);

-- 2. Categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    sort_order INT DEFAULT 0
);

-- 3. Topics
CREATE TABLE topics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    is_locked BOOLEAN DEFAULT FALSE,
    is_pinned BOOLEAN DEFAULT FALSE,
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- 4. Posts
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    topic_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (topic_id) REFERENCES topics (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- 5. Post Likes
CREATE TABLE post_likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (post_id, user_id),
    FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- 6. Reports
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT NOT NULL,
    post_id INT DEFAULT NULL,
    reported_user_id INT DEFAULT NULL,
    reason TEXT NOT NULL,
    status ENUM(
        'pending',
        'reviewed',
        'dismissed'
    ) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
    FOREIGN KEY (reported_user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- 7. Notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(50) NOT NULL, -- 'reply', 'like', 'system'
    reference_id INT DEFAULT NULL, -- post_id, topic_id etc.
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- 8. Messages
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    subject VARCHAR(255),
    content TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users (id) ON DELETE CASCADE
);

-- Seed Data: Users
-- Password is '123456' for all users ($2y$10$...) or similar hash used previously
INSERT INTO
    users (
        username,
        email,
        password,
        role,
        signature
    )
VALUES (
        'Admin',
        'admin@forum.com',
        '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW',
        'admin',
        'Администратор на форума'
    ),
    (
        'Ivan',
        'ivan@test.com',
        '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW',
        'user',
        'Just a regular user'
    ),
    (
        'Alice',
        'alice@test.com',
        '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW',
        'user',
        'I love coding!'
    ),
    (
        'Bob',
        'bob@test.com',
        '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW',
        'user',
        'Movie buff'
    );

-- Seed Data: Categories
INSERT INTO
    categories (
        title,
        description,
        sort_order
    )
VALUES (
        'Общи дискусии',
        'Място за всичко, което не попада другаде',
        1
    ),
    (
        'Програмиране',
        'PHP, JS, SQL и други',
        2
    ),
    (
        'Новини',
        'Актуални събития от света на технологиите',
        3
    ),
    (
        'Спорт',
        'Футбол, тенис, волейбол и други',
        4
    ),
    (
        'Кино и Музика',
        'Дискусии за филми, сериали и музика',
        5
    );

-- Seed Data: Topics
INSERT INTO
    topics (
        category_id,
        user_id,
        title,
        is_pinned,
        view_count
    )
VALUES (
        1,
        1,
        'Добре дошли във форума! Правила.',
        TRUE,
        150
    ),
    (
        2,
        2,
        'Помощ с инсталацията на XAMPP',
        FALSE,
        45
    ),
    (
        2,
        3,
        'Какъв е най-добрия PHP framework?',
        FALSE,
        89
    ),
    (
        5,
        4,
        'Любими филми за 2025',
        FALSE,
        23
    ),
    (
        4,
        3,
        'Шампионска лига - Прогнози',
        FALSE,
        67
    );

-- Seed Data: Posts
INSERT INTO
    posts (topic_id, user_id, content)
VALUES
    -- Topic 1: Welcome
    (
        1,
        1,
        'Здравейте! Това е първата тема във форума. Моля спазвайте добрия тон.'
    ),
    (
        1,
        2,
        'Благодаря за правилата!'
    ),
    (1, 3, 'Здравейте всички!'),

-- Topic 2: XAMPP Help
(
    2,
    2,
    'Някой може ли да ми каже защо Apache не тръгва? Пише, че порт 80 е зает.'
),
(
    2,
    1,
    'Здравей, Иван! Най-вероятно Skype или друг сървър (IIS) заема порта. Опитай да спреш "World Wide Web Publishing Service".'
),
(2, 2, 'Мерси, стана!'),

-- Topic 3: PHP Frameworks
(
    3,
    3,
    'Според мен Laravel е номер 1. Вие какво мислите?'
),
(
    3,
    2,
    'Аз харесвам Symfony заради строгата му структура.'
),
(
    3,
    4,
    'За малки проекти и чист PHP е супер, както този форум!'
),

-- Topic 4: Movies
(
    4,
    4,
    'Гледахте ли новия Dune? Страхотен е!'
),
(
    4,
    1,
    'Да, визуално е шедьовър.'
),

-- Topic 5: Sports
(
    5,
    3,
    'Кой мислите, че ще вземе купата тази година?'
),
(
    5,
    2,
    'Надявам се да е моят отбор!'
);

-- Seed Data: Notifications
INSERT INTO
    notifications (
        user_id,
        type,
        reference_id,
        message,
        is_read
    )
VALUES (
        2,
        'reply',
        2,
        'Admin отговори на вашата тема "Помощ с инсталацията на XAMPP..."',
        0
    ),
    (
        3,
        'like',
        6,
        'Ivan хареса вашия пост.',
        1
    );

-- Seed Data: Messages
INSERT INTO
    messages (
        sender_id,
        receiver_id,
        subject,
        content,
        created_at
    )
VALUES (
        1,
        2,
        'Добре дошъл',
        'Здравей Иване, добре дошъл в екипа!',
        NOW()
    ),
    (
        2,
        1,
        'Re: Добре дошъл',
        'Благодаря, админ!',
        NOW()
    );