CREATE DATABASE IF NOT EXISTS seo_platform;
USE seo_platform;

-- Users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  is_verified BOOLEAN DEFAULT FALSE,
  marketing_opt_in BOOLEAN DEFAULT FALSE,
  INDEX idx_email (email)
);

-- Websites table
CREATE TABLE websites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  domain VARCHAR(255) NOT NULL,
  display_name VARCHAR(255) NOT NULL,
  status ENUM('active', 'paused', 'archived') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_domain (domain)
);

-- Subscriptions table
CREATE TABLE subscriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  website_id INT NOT NULL,
  plan ENUM('free', 'basic', 'pro', 'enterprise') DEFAULT 'free',
  provider VARCHAR(50) DEFAULT 'square',
  provider_sub_id VARCHAR(255) NULL,
  status ENUM('active', 'past_due', 'canceled', 'incomplete') DEFAULT 'active',
  current_period_end TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (website_id) REFERENCES websites(id) ON DELETE CASCADE,
  INDEX idx_website_id (website_id),
  INDEX idx_provider_sub_id (provider_sub_id)
);

-- Entitlements table (materialized from plan features)
CREATE TABLE entitlements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  website_id INT NOT NULL,
  feature_key VARCHAR(100) NOT NULL,
  value JSON NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (website_id) REFERENCES websites(id) ON DELETE CASCADE,
  UNIQUE KEY unique_website_feature (website_id, feature_key)
);

-- Audits table
CREATE TABLE audits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  website_id INT NULL,
  url TEXT NOT NULL,
  audit_type ENUM('single_page', 'site_crawl', 'template_sample') NOT NULL,
  started_at TIMESTAMP NULL,
  finished_at TIMESTAMP NULL,
  status ENUM('pending', 'running', 'completed', 'failed') DEFAULT 'pending',
  engine_version VARCHAR(50) NOT NULL DEFAULT '1.0',
  cohort_key VARCHAR(100) NULL,
  metadata JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (website_id) REFERENCES websites(id) ON DELETE CASCADE,
  INDEX idx_website_status (website_id, status),
  INDEX idx_audit_type_created (audit_type, created_at)
);

-- Metrics table
CREATE TABLE metrics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  audit_id INT NOT NULL,
  url TEXT NOT NULL,
  metric_key VARCHAR(100) NOT NULL,
  value_numeric DECIMAL(10,4) NULL,
  unit VARCHAR(20) NULL,
  score_component TINYINT UNSIGNED NOT NULL,
  details_json JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (audit_id) REFERENCES audits(id) ON DELETE CASCADE,
  INDEX idx_audit_metric (audit_id, metric_key),
  INDEX idx_metric_value (metric_key, value_numeric)
);

-- Percentile stats table
CREATE TABLE percentile_stats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  metric_key VARCHAR(100) NOT NULL,
  cohort_key VARCHAR(100) NULL,
  p1 DECIMAL(10,4) NOT NULL,
  p5 DECIMAL(10,4) NOT NULL,
  p10 DECIMAL(10,4) NOT NULL,
  p25 DECIMAL(10,4) NOT NULL,
  p40 DECIMAL(10,4) NOT NULL,
  p50 DECIMAL(10,4) NOT NULL,
  p60 DECIMAL(10,4) NOT NULL,
  p75 DECIMAL(10,4) NOT NULL,
  p90 DECIMAL(10,4) NOT NULL,
  p95 DECIMAL(10,4) NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_metric_cohort (metric_key, cohort_key)
);

-- Events table (for audit trail)
CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(100) NOT NULL,
  payload JSON NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_type_created (type, created_at)
);

-- Reports table
CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  website_id INT NOT NULL,
  audit_id INT NOT NULL,
  report_type ENUM('pdf', 'csv') NOT NULL,
  file_path VARCHAR(500) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (website_id) REFERENCES websites(id) ON DELETE CASCADE,
  FOREIGN KEY (audit_id) REFERENCES audits(id) ON DELETE CASCADE,
  INDEX idx_website_created (website_id, created_at)
);
