CREATE DATABASE forum_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE forum_db;

CREATE TABLE users
(
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM ('user', 'admin') DEFAULT 'user',
    avatar     VARCHAR(255)           DEFAULT NULL,
    created_at TIMESTAMP              DEFAULT CURRENT_TIMESTAMP,
    is_blocked TINYINT(1) DEFAULT 0
);

CREATE TABLE categories
(
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    sort_order  INT DEFAULT 0
);

CREATE TABLE topics
(
    id          INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT          NOT NULL,
    user_id     INT          NOT NULL,
    title       VARCHAR(150) NOT NULL,
    is_locked   BOOLEAN   DEFAULT FALSE,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE posts
(
    id         INT AUTO_INCREMENT PRIMARY KEY,
    topic_id   INT  NOT NULL,
    user_id    INT  NOT NULL,
    content    TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (topic_id) REFERENCES topics (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);


INSERT INTO categories (title, description, sort_order)
VALUES ('Общи дискусии', 'Място за всичко, което не попада другаде', 1),
       ('Програмиране', 'PHP, JS, SQL и други', 2),
       ('Новини', 'Актуални събития от света на технологиите', 3);

INSERT INTO users (username, email, password, role)
VALUES
    ('Admin', 'admin@forum.com', '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW', 'admin'),
    ('Ivan', 'ivan@test.com', '$2y$10$Zj/FolQfg4VD41LYi7WqSekaqPXLo9v5bRB0V6RnUiiAspcojJXcW', 'user');


INSERT INTO topics (category_id, user_id, title)
VALUES (1, 1, 'Добре дошли във форума! Правила.');


INSERT INTO topics (category_id, user_id, title)
VALUES (2, 2, 'Помощ с инсталацията на XAMPP');


INSERT INTO posts (topic_id, user_id, content)
VALUES (1, 1, 'Здравейте! Това е първата тема във форума. Моля спазвайте добрия тон.');

INSERT INTO posts (topic_id, user_id, content)
VALUES (2, 2, 'Някой може ли да ми каже защо Apache не тръгва? Пише, че порт 80 е зает.');

INSERT INTO posts (topic_id, user_id, content)
VALUES (2, 1, 'Здравей, Иван! Най-вероятно MySQL ти заема порта. Опитай да го спреш.');