DROP DATABASE IF EXISTS forum_db;

CREATE DATABASE forum_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE forum_db;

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

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    sort_order INT DEFAULT 0
);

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

CREATE TABLE post_likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (post_id, user_id),
    FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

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
    );

INSERT INTO
    users (
        username,
        email,
        password,
        role
    )
VALUES (
        'Admin',
        'admin@forum.com',
        '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW',
        'admin'
    ),
    (
        'Ivan',
        'ivan@test.com',
        '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW',
        'user'
    );

INSERT INTO
    topics (
        category_id,
        user_id,
        title,
        is_pinned
    )
VALUES (
        1,
        1,
        'Добре дошли във форума! Правила.',
        TRUE
    );

INSERT INTO
    topics (category_id, user_id, title)
VALUES (
        2,
        2,
        'Помощ с инсталацията на XAMPP'
    );

INSERT INTO
    posts (topic_id, user_id, content)
VALUES (
        1,
        1,
        'Здравейте! Това е първата тема във форума. Моля спазвайте добрия тон.'
    );

INSERT INTO
    posts (topic_id, user_id, content)
VALUES (
        2,
        2,
        'Някой може ли да ми каже защо Apache не тръгва? Пише, че порт 80 е зает.'
    );

INSERT INTO
    posts (topic_id, user_id, content)
        'Здравей, Иван! Най-вероятно MySQL ти заема порта. Опитай да го спреш.'
    );

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(50) NOT NULL, -- 'reply', 'like', 'system'
    reference_id INT DEFAULT NULL, -- post_id, topic_id etc.
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS messages (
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