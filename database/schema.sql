-- USERS
CREATE TABLE users (
                       id SERIAL PRIMARY KEY,
                       email VARCHAR(255) UNIQUE NOT NULL,
                       password_hash VARCHAR(255) NOT NULL,
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- WEBSITES
CREATE TABLE websites (
                          id SERIAL PRIMARY KEY,
                          user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                          url VARCHAR(255) NOT NULL,
                          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- AUDITS
CREATE TABLE audits (
                        id SERIAL PRIMARY KEY,
                        website_id INTEGER NOT NULL REFERENCES websites(id) ON DELETE CASCADE,
                        audit_type VARCHAR(32) NOT NULL DEFAULT 'seo',
                        score INTEGER NOT NULL,
                        report TEXT,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
