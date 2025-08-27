-- Users table
CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       email VARCHAR(255) UNIQUE NOT NULL,
                       password_hash VARCHAR(255) NOT NULL,
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Websites submitted by users
CREATE TABLE websites (
                          id INT AUTO_INCREMENT PRIMARY KEY,
                          user_id INT NOT NULL,
                          url VARCHAR(255) NOT NULL,
                          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                          FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Audits linked to websites
CREATE TABLE audits (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        website_id INT NOT NULL,
                        audit_type ENUM('seo') NOT NULL DEFAULT 'seo',
                        score INT NOT NULL,
                        report TEXT,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        FOREIGN KEY (website_id) REFERENCES websites(id) ON DELETE CASCADE
);
