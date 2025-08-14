-- Replace the hash below with a real hash from password_hash('password', PASSWORD_DEFAULT)
INSERT INTO users (email, password_hash)
VALUES (
           'testuser@example.com',
           '$2y$10$eImG6vG7h2W9rj3P8p1uOeYkzQnPzQ2qO8gYkzQnPzQ2qO8gYkzQnPzQ2qO8gYkzQnPzQ2'
       );

INSERT INTO websites (user_id, url)
VALUES (1, 'https://example.com');

INSERT INTO audits (website_id, audit_type, score, report)
VALUES (1, 'seo', 85, 'Title Tag: 10/10\nMeta Description: 10/10\n...');
