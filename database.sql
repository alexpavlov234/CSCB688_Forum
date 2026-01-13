DROP DATABASE IF EXISTS forum_db;
CREATE DATABASE forum_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE forum_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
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
    content LONGTEXT NOT NULL,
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
    status ENUM('pending', 'reviewed', 'dismissed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
    FOREIGN KEY (reported_user_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    reference_id INT DEFAULT NULL,
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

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

INSERT INTO users (username, email, password, role, signature) VALUES 
('admin', 'admin@forum.bg', '$2y$10$kErmutj93kJGsek2AXPpH.93GQy5Hzhr2dIVVZit8qOttGlxYE25.', 'admin', 'Главен администратор'), 
('ivan', 'ivan@test.bg', '$2y$10$kErmutj93kJGsek2AXPpH.93GQy5Hzhr2dIVVZit8qOttGlxYE25.', 'user', 'Любител на технологиите'), 
('maria', 'maria@test.bg', '$2y$10$kErmutj93kJGsek2AXPpH.93GQy5Hzhr2dIVVZit8qOttGlxYE25.', 'user', 'Обичам да пътувам'), 
('georgi', 'georgi@test.bg', '$2y$10$kErmutj93kJGsek2AXPpH.93GQy5Hzhr2dIVVZit8qOttGlxYE25.', 'user', 'Спортен ентусиаст'),
('petar', 'petar@test.bg', '$2y$10$kErmutj93kJGsek2AXPpH.93GQy5Hzhr2dIVVZit8qOttGlxYE25.', 'user', 'Киноман и геймър'),
('elena', 'elena@test.bg', '$2y$10$kErmutj93kJGsek2AXPpH.93GQy5Hzhr2dIVVZit8qOttGlxYE25.', 'user', 'Фотография и изкуство');

INSERT INTO categories (title, description, sort_order) VALUES 
('Общи дискусии', 'Място за всичко останало', 1), 
('Програмиране', 'PHP, JavaScript и нови технологии', 2), 
('Авто-Мото', 'Всичко за автомобилите и поддръжката им', 3), 
('Спорт и Здраве', 'Съвети за активен начин на живот', 4);

INSERT INTO topics (category_id, user_id, title, is_pinned, view_count) VALUES 
(1, 1, 'Добре дошли в нашия форум!', TRUE, 250), 
(2, 2, 'PHP vs Node.js през 2026', FALSE, 145), 
(4, 4, 'Как да започнем да бягаме сутрин?', FALSE, 89), 
(3, 3, 'Кога е време за смяна на летни гуми?', FALSE, 112),
(2, 5, 'Най-добрият IDE за уеб разработка?', FALSE, 67),
(1, 6, 'Любими дестинации в България', FALSE, 203);

INSERT INTO posts (topic_id, user_id, content) VALUES 
(1, 1, 'Здравейте всички! Радваме се да ви видим тук. Моля, спазвайте добрия тон.'), 
(1, 2, 'Благодаря за топлото посрещане! Форумът изглежда страхотно.'), 
(2, 2, 'Според мен PHP все още е лидер заради екосистемата си, но Node.js настига.'), 
(2, 1, 'Зависи от проекта. За бързи API-та Node е супер, но за CMS PHP е незаменим.'), 
(3, 4, 'Най-важното е да имате удобни обувки и да не прекалявате в началото.'), 
(4, 3, 'Обикновено при температури над 7 градуса е безопасно да се върнат летните гуми.'),
(5, 5, 'Напоследък ползвам VS Code, но много колеги хвалят PHPStorm. Какво мислите?'),
(5, 2, 'PHPStorm е незаменим за големи проекти, но VS Code е по-лек и гъвкав.'),
(6, 6, 'Препоръчвам горещо Родопите през пролетта, невероятно е!'),
(6, 3, 'Аз пък обичам морето, но не през най-натоварения сезон.'),
(1, 5, 'Хайде напред към нови успехи!');

INSERT INTO notifications (user_id, type, reference_id, message, is_read) VALUES 
(2, 'reply', 1, 'admin отговори на вашия коментар.', 0),
(5, 'reply', 5, 'ivan отговори в темата за IDE.', 0);

INSERT INTO messages (sender_id, receiver_id, subject, content) VALUES 
(1, 2, 'Добре дошъл', 'Здравей, ivan! Радваме се, че се присъедини към нас.'),
(5, 2, 'Въпрос за VS Code', 'Здрасти, кои плъгини ползваш за PHP?');

INSERT INTO reports (reporter_id, post_id, reported_user_id, reason, status) VALUES
(2, 6, NULL, 'Некоректна информация за гумите.', 'pending'),
(3, NULL, 5, 'Потребителят спами в други теми.', 'reviewed'),
(1, 8, NULL, 'Реклама на платен софтуер.', 'dismissed');