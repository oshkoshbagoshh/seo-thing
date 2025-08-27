USE seo_platform;

-- Seed a demo user
INSERT INTO users (email, password_hash, is_verified)
VALUES ('demo@example.com', '$2y$10$abcdefghijklmnopqrstuv/8H8H8H8H8H8H8H8H8H8H8H8H8H8', TRUE)
ON DUPLICATE KEY UPDATE email = email;

-- Seed a demo website for the user (id 1 assumed for demo) if not exists
INSERT INTO websites (user_id, domain, display_name)
SELECT 1, 'example.com', 'Example'
WHERE NOT EXISTS (SELECT 1 FROM websites WHERE user_id = 1 AND domain = 'example.com');

-- Seed percentile baselines (global) for a few metrics
INSERT INTO percentile_stats (metric_key, cohort_key, p1, p5, p10, p25, p40, p50, p60, p75, p90, p95)
VALUES
  ('ttfb_ms', NULL, 50, 80, 100, 200, 300, 400, 500, 800, 1200, 1600),
  ('fcp_ms', NULL, 200, 400, 600, 900, 1200, 1500, 1800, 2300, 3000, 3600),
  ('cls', NULL, 0.01, 0.02, 0.03, 0.05, 0.07, 0.1, 0.12, 0.2, 0.3, 0.4)
ON DUPLICATE KEY UPDATE metric_key = metric_key;