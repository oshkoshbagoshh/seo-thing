# Improvement Tasks Checklist

Note: Check off items as they are completed. Tasks are ordered to minimize risk and maximize delivery flow: stabilize architecture and security first, then API/domain, UX, testing/CI, tooling, perf/observability, docs, and backlog.

1. [ ] Architecture: Document current runtime flow (entry points, routing, services, middleware)
2. [ ] Architecture: Introduce a lightweight Router in public/index.php and centralize route definitions
3. [ ] Architecture: Define module boundaries for app/ (Controllers, Services, Models, Middleware, Jobs)
4. [ ] Architecture: Standardize request/response helpers (JSON, error handling) and remove duplicates
5. [ ] Architecture: Centralize configuration loading (.env) and validation (required keys, types)
6. [ ] Architecture: Define dependency injection pattern (simple container or factories) for Services
7. [ ] Data Layer: Decide on persistence layer and add migrations directory and scripts (PHP or SQL)
8. [ ] Data Layer: Implement Database connection factory with prepared statements by default
9. [ ] Data Layer: Create repositories for Users, Websites, Audits to decouple from controllers
10. [ ] Security: Enforce prepared statements across all DB calls (audit includes/*)
11. [ ] Security: Sanitize all user input and escape output (review e(), validation, templates)
12. [ ] Security: Strengthen CSRF strategy (double-submit or header token for JSON APIs)
13. [ ] Security: Harden session handling (regenerate on login, cookie flags, SameSite, secure)
14. [ ] Security: Implement authentication tokens (JWT or opaque tokens) for API endpoints
15. [ ] Security: Add rate limits per route (reuse App\Middleware\RateLimiter with per-key config)
16. [ ] Security: Add brute-force protection to login (incremental backoff, IP+account key)
17. [ ] API: Create /public/api/ directory and bootstrap
18. [ ] API: Implement API routing and middleware pipeline
19. [ ] API: Standardize JSON response format ({ success, data, error, meta })
20. [ ] API: Validate all incoming payloads (URLs, email, pagination params)
21. [ ] API: Implement endpoint: POST /api/register
22. [ ] API: Implement endpoint: POST /api/login
23. [ ] API: Implement endpoint: POST /api/password-reset (request + confirm)
24. [ ] API: Implement endpoint: GET /api/user (auth required)
25. [ ] API: Implement endpoints: /api/websites (GET/POST/PUT/DELETE)
26. [ ] API: Implement endpoints: /api/audits (GET/POST/DELETE)
27. [ ] API: Implement endpoint: POST /api/audits/run (rate-limited)
28. [ ] API: Add versioning support (e.g., /api/v1)
29. [ ] Domain: Add password reset flow (tokens, expiry, MailService integration)
30. [ ] Domain: Add email verification flow after registration
31. [ ] Domain: Add user profile management (change password, update email)
32. [ ] Domain: Add deletion flows for websites and audits (soft delete or hard delete)
33. [ ] Domain: Add audit types (accessibility, performance, security) extensible via Strategy pattern
34. [ ] Services: Enhance HttpClient (timeouts, retries, user-agent, error mapping)
35. [ ] Services: Extend SecurityService for password hashing and timing-safe comparisons
36. [ ] Services: Add PdfService or integrate Dompdf for report export
37. [ ] Services: Add Queue/Jobs interface and a basic file/redis-backed queue for audits
38. [ ] Middleware: Implement Auth middleware for API (token extraction, validation)
39. [ ] Middleware: Add CORS middleware with configurable origins
40. [ ] UX: Add pagination on dashboard for websites/audits
41. [ ] UX: Add delete actions with CSRF and confirmation modals
42. [ ] UX: Improve styling (Tailwind config, dark mode toggle)
43. [ ] UX: Add loading indicators during audits and disable buttons while running
44. [ ] SEO Audit: Check robots.txt and sitemap.xml presence
45. [ ] SEO Audit: Detect broken links (internal/external) with sanity limit and caching
46. [ ] SEO Audit: Check missing/duplicate meta tags (title, description)
47. [ ] SEO Audit: Analyze image alt attributes and sizes
48. [ ] SEO Audit: Check mobile-friendliness (viewport meta, responsive hints)
49. [ ] SEO Audit: Integrate PageSpeed Insights (external API) with HttpClient
50. [ ] Testing: Configure PHPUnit bootstrap and base TestCase
51. [ ] Testing: Unit tests for registration, login, and audit engine
52. [ ] Testing: Integration tests for API auth flows and audit workflows
53. [ ] Testing: Add smoke tests for public/index.php routes
54. [ ] Tooling: Add PHPStan config and baseline; fix high-priority issues
55. [ ] Tooling: Add Rector config for code style and safe refactors
56. [ ] Tooling: Add PHP-CS-Fixer or phpcs rules aligned with phpcs.xml
57. [ ] CI/CD: GitHub Actions workflow (lint, tests, static analysis, artifact)
58. [ ] CI/CD: Add Dockerfiles and docker-compose for local dev (web, php-fpm, db)
59. [ ] CI/CD: Add .env.example and secrets management guidance
60. [ ] CI/CD: Add database migration runner in CI for integration tests
61. [ ] Observability: Integrate Monolog via LoggerFactory with rotating files
62. [ ] Observability: Add request/response logging (redact sensitive fields)
63. [ ] Observability: Add audit job logs and performance timings
64. [ ] Performance: Add caching layer (Redis or filesystem) for crawl results and rate limits
65. [ ] Performance: Add pagination and index hints to DB queries where applicable
66. [ ] Performance: Batch HTTP requests where safe; set sane concurrency limits
67. [ ] Data Model: Add migration scripts for users/websites/audits/metrics tables
68. [ ] Data Model: Add reports table and storage layout (public/uploads)
69. [ ] Data Model: Add events/audit trail for admin actions
70. [ ] Security Reviews: Periodic dependency audit (composer audit) and updates
71. [ ] Documentation: Update README with full setup, run, and deployment steps
72. [ ] Documentation: Add API docs (OpenAPI/Swagger or Markdown) with examples
73. [ ] Documentation: Provide Postman/Insomnia collection (docs/postman_collection.json)
74. [ ] Documentation: Add architecture diagram and component responsibilities
75. [ ] Admin: Create admin panel for managing users and audits (RBAC)
76. [ ] Admin: Add admin action logs with immutable storage
77. [ ] Emails: Integrate MailService with provider (SMTP or API) and templates
78. [ ] Emails: Send notifications (audit results, registration, password reset)
79. [ ] Exports: Allow users to export audit reports as PDF and CSV (CsvService)
80. [ ] Internationalization: Add i18n scaffolding and message catalogs
81. [ ] API Hardening: Add rate-limit headers and standardized error codes
82. [ ] API Hardening: Add input size limits and reject overly large payloads
83. [ ] API Hardening: Add request ID propagation and correlation in logs
84. [ ] DX: Add Makefile or composer scripts for common tasks (serve, test, lint, stan)
85. [ ] DX: Add pre-commit hooks for lint/test
86. [ ] Maintenance: Define engine_version and cohort_key strategy in audit metadata
87. [ ] Maintenance: Periodically recompute percentile baselines; store in metrics table
88. [ ] Backlog: OAuth/social login (Google, GitHub)
89. [ ] Backlog: Multi-language support (i18n)
90. [ ] Backlog: CORS support for external API consumers (if public)
