<?php
declare(strict_types=1);

// Ensure errors are visible in local dev


if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-CONTENT-TYPE-OPTIONS: nosniff');
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

// --------- Simple API Router and Helpers


$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

//var_dump($uri);

session_start();

// Basic rate limiting for API routes
if (str_starts_with($uri, '/api')) {
    $limit = (int) (getenv('RATE_LIMIT_PER_MIN') ?: 120);
    $window = 60;
    try {
        $limiter = new \App\Middleware\RateLimiter($limit, $window);
        $key = \App\Middleware\RateLimiter::clientKey();
        if (!$limiter->allow($key)) {
            header('Retry-After: 30');
            header('Content-Type: application/json');
            http_response_code(429);
            echo json_encode(['error' => 'Too Many Requests'], JSON_THROW_ON_ERROR);
            exit;
        }
    } catch (Throwable $e) {
        // ignore limiting failure
    }
}

// Log basic request
try {
    $logger = \App\Services\LoggerFactory::getLogger();
    $logger->info('HTTP request', [
        'uri' => $uri,
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
} catch (Throwable $e) {
    // TODO: ignore
}

switch ($uri) {
    case '/health':
        header('Content-Type: application/json');
        try {
            echo json_encode(['status' => 'ok'], JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            // TODO: ignore

        }
        break;
    case '/api/register':
        try {
            ensureMethod('POST');
            $data = readJsonBody();
            $email = strtolower(trim((string) ($data['email'] ?? '')));
            $password = (string) ($data['password'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                json(['error' => 'Invalid email'], 422);
            }
            if (strlen($password) < 8) {
                json(['error' => 'Password must be at least 8 characters'], 422);
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn = db();
            $stmt = $conn->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
            if (!$stmt) {
                json(['error' => 'Failed to prepare statement'], 500);
            }
            $stmt->bind_param('ss', $email, $hash);
            if (!$stmt->execute()) {
                if ($conn->errno === 1062) {
                    json(['error' => 'Email already registered'], 409);
                }
                json(['error' => 'DB error'], 500);
            }
            json(['id' => $stmt->insert_id, 'email' => $email], 201);
        } catch (Throwable $e) {
            json(['error' => 'Server error'], 500);
        } catch (JsonException $e) {
        }
        break;
    case '/api/login':
        try {
            ensureMethod('POST');
            $data = readJsonBody();
            $email = strtolower(trim((string) ($data['email'] ?? '')));
            $password = (string) ($data['password'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                json(['error' => 'Invalid credentials'], 401);
            }
            $conn = db();
            $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE email = ?");
            if (!$stmt) {
                json(['error' => 'Server error'], 500);
            }
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            if (!$row || !password_verify($password, $row['password_hash'])) {
                json(['error' => 'Invalid credentials'], 401);
            }
            $_SESSION['user_id'] = (int) $row['id'];
            $csrf = issueCsrfToken();
            json(['ok' => true, 'csrf_token' => $csrf]);
        } catch (Throwable $e) {
            json(['error' => 'Server error'], 500);
        }
        break;
    case '/api/logout':
        ensureMethod('POST');
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        json(['ok' => true]);
        break;
    case '/api/websites':
        if (strcasecmp($_SERVER['REQUEST_METHOD'] ?? 'GET', 'GET') === 0) {
            $userId = requireAuth();
            try {
                $conn = db();
                $stmt = $conn->prepare("SELECT id, domain, display_name, created_at FROM websites WHERE user_id = ? ORDER BY id DESC");
                if (!$stmt) {
                    json(['error' => 'Server error'], 500);
                }
                $stmt->bind_param('i', $userId);
                $stmt->execute();
                $res = $stmt->get_result();
                $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
                json(['items' => $rows]);
            } catch (Throwable $e) {
                json(['error' => 'Server error'], 500);
            }
        } elseif (strcasecmp($_SERVER['REQUEST_METHOD'] ?? 'GET', 'POST') === 0) {
            $userId = requireAuth();
            requireCsrf();
            try {
                $data = readJsonBody();
                $url = trim((string) ($data['url'] ?? ''));
                if (!validateUrl($url)) {
                    json(['error' => 'Invalid URL'], 422);
                }
                $domain = parse_url($url, PHP_URL_HOST) ?: $url;
                $display = $domain;
                $conn = db();
                $stmt = $conn->prepare("INSERT INTO websites (user_id, domain, display_name) VALUES (?, ?, ?)");
                if (!$stmt) {
                    json(['error' => 'Server error'], 500);
                }
                $stmt->bind_param('iss', $userId, $domain, $display);
                if (!$stmt->execute()) {
                    json(['error' => 'DB error'], 500);
                }
                json(['id' => $stmt->insert_id, 'domain' => $domain, 'display_name' => $display], 201);
            } catch (Throwable $e) {
                json(['error' => 'Server error'], 500);
            }
        } elseif (strcasecmp($_SERVER['REQUEST_METHOD'] ?? 'GET', 'GET') === 0 && isset($_GET['export']) && $_GET['export'] === 'csv') {
            $userId = requireAuth();
            try {
                $conn = db();
                $stmt = $conn->prepare("SELECT id, domain, display_name, created_at FROM websites WHERE user_id = ? ORDER BY id DESC");
                if (!$stmt) {
                    json(['error' => 'Server error'], 500);
                }
                $stmt->bind_param('i', $userId);
                $stmt->execute();
                $res = $stmt->get_result();
                $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
                $csvRows = [];
                foreach ($rows as $r) {
                    $csvRows[] = [$r['id'], $r['domain'], $r['display_name'], $r['created_at']];
                }
                $file = dirname(__DIR__) . '/public/uploads/websites_' . $userId . '.csv';
                \App\Services\CsvService::write($file, $csvRows, ['ID', 'Domain', 'Display Name', 'Created At']);
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="websites.csv"');
                readfile($file);
                exit;
            } catch (Throwable $e) {
                json(['error' => 'Server error'], 500);
            }
        } else {
            header('Allow: GET, POST');
            json(['error' => 'Method Not Allowed'], 405);
        }
        break;
    default:
        // Example: render a simple page or hand off to your app
        echo '<h1>SEO Thing</h1><p>App is up. Build your routing here</p>';
        break;

}


/**
 * @throws JsonException
 */

function json(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    exit;

}


/**
 * @throws JsonException
 */


function readJsonBody(): array
{
    $raw = file_get_contents('php://input') ?: '';
    $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    return is_array($data) ? $data : [];

}


function ensureMethod(string $method): void
{
    if (strcasecmp($_SERVER['REQUEST_METHOD'] ?? 'GET', $method) !== 0) {
        header('Allow: ' . $method);
        json(['error' => 'Method Not Allowed'], 405);
    }
}

function issueCsrfToken(): string
{
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    return $token;


}

function requireCsrf(): void
{
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!$sent || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        json(['error' => 'Invalid CSRF token'], 400);
    }
}


function authUserId(): ?int
{
    // Very basic session-based auth placeholder
    // TODO: Replace with JWT of personal access tokens as you progress.
    return $_SESSION['user_id'] ?? null;

}

function requireAuth(): int
{
    $id = authUserId();
    if (!$id) {
        json(['error' => 'Unauthorized'], 401);
    }
    return (int) $id;
}


function validateUrl(string $url): bool
{
    if (!preg_match('~^https?://~i', $url)) {
        return false;
    }

    return (bool) filter_var($url, FILTER_VALIDATE_URL);

}


// Route: /api/* only
if (str_starts_with($uri, '/api')) {

    // CSRF seed endpoint - call this once on page load to get a token
    if ($uri === '/api/csrf') {
        ensureMethod('GET');
        $token = $_SESSION['csrf_token'] ?? issueCsrfToken();
        json(['csrfToken' => $token]);
    }

    // Auth: Register
    if ($uri === '/api/register') {
        ensureMethod('POST');
        requireCsrf();
        $input = readJsonBody();
        $email = isset($input['email']) ? filter_var(trim($input['email']), FILTER_VALIDATE_EMAIL) : null;
        $password = $input['password'] ?? '';
        if (!$email || strlen($password) < 6) {
            json(['message' => 'Invalid email or password to short'], 422);
        }
        // TODO: Insert user into DB with password_hash (or bcrypt, etc )
        // example success:
        json(['message' => 'Registered'], 201);

    }

    // Auth: Login
    if ($uri === '/api/login') {
        ensureMethod('POST');
        requireCsrf();
        try {
            $input = readJsonBody();
        } catch (JsonException $e) {

        }
        $email = isset($input['email']) ?? filter_var(trim($input['email']));
        $password = $input['password'] ?? '';

        if (!$email || $password === '') {
            json(['error' => 'Email and password required'], 422);

        }
        // ------------- TODO:      TODO: verify password, set session (password reset / forgot password, etc
        $_SESSION['user_id'] = 1; // placeholder
        session_regenerate_id(true);
        json(['message' => 'Logged in']);
    }


    // Auth: Current user
    if ($uri === '/api/user') {
        ensureMethod('GET');
        $uid = requireAuth();
        // TODO: fetch user from DB
        json(['id' => $uid, 'email' => 'user@example.com']);
    }

    // password Reset request (simplified placeholder)
    if ($uri === '/api/password-reset') {
        ensureMethod('POST');
        requireCsrf();
        $input = readJsonBody();
        $email = isset($input['email']) ? filter_var(trim($input['email']), FILTER_VALIDATE_EMAIL) : null;
        if (!$email) {
            json(['error' => 'Valid email required'], 422);

        }

        // TODO: create token, email link
        json(['message' => 'If that email exists, a reset link has been sent.']);

    }

    // =====================================

    // Admin: Generate API key (dev/use only)
    if ($uri === '/api/admin/generate-key') {
        ensureMethod('POST');
        requireCsrf();
        $key = \App\Services\SecurityService::generateApiKey();
        json(['api_key' => $key]);
    }


    // #bookmark

    // =====================

    // Websites CRUD

    // Websites CRUD
    if ($uri === '/api/websites') {
        $uid = requireAuth();
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($method === 'GET') {
            // TODO: fetch list from DB by $uid
            json([
                'data' => [
                    ['id' => 1, 'url' => 'https://example.com'],
                ]
            ]);
        } elseif ($method === 'POST') {
            requireCsrf();
            $input = readJsonBody();
            $url = isset($input['url']) ? trim($input['url']) : '';
            if (!$url || !validateUrl($url)) {
                json(['error' => 'Valid http(s) URL required'], 422);
            }
            // TODO: insert website for $uid
            json(['message' => 'Website created', 'id' => 2], 201);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            requireCsrf();
            // For simplicity, expect ?id= param
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            if ($id <= 0) {
                json(['error' => 'Website id required'], 422);
            }
            $input = readJsonBody();
            $url = isset($input['url']) ? trim($input['url']) : '';
            if ($url && !validateUrl($url)) {
                json(['error' => 'Valid http(s) URL required'], 422);
            }
            // TODO: update website where id and user_id = $uid
            json(['message' => 'Website updated']);
        } elseif ($method === 'DELETE') {
            requireCsrf();
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            if ($id <= 0) {
                json(['error' => 'Website id required'], 422);
            }
            // TODO: delete website where id and user_id = $uid
            json(['message' => 'Website deleted']);
        } else {
            json(['error' => 'Method Not Allowed'], 405);
        }
    }

    // Audits list and deletion
    if ($uri === '/api/audits') {
        $uid = requireAuth();
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($method === 'GET') {
            // Optional: ?website_id=
            $websiteId = isset($_GET['website_id']) ? (int) $_GET['website_id'] : null;
            // TODO: fetch audits by user (and optionally website)
            json([
                'data' => [
                    ['id' => 10, 'website_id' => 1, 'audit_type' => 'seo', 'score' => 92, 'created_at' => date('c')],
                ]
            ]);
        } elseif ($method === 'DELETE') {
            requireCsrf();
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            if ($id <= 0) {
                json(['error' => 'Audit id required'], 422);
            }
            // TODO: delete audit where id belongs to user
            json(['message' => 'Audit deleted']);
        } else {
            json(['error' => 'Method Not Allowed'], 405);
        }
    }

    // ===============
    // TODO: Run SEO audit (use job or quque or launch service, etc
    //
    // Run SEO audit
    if ($uri === '/api/audits/run') {
        ensureMethod('POST');
        $uid = requireAuth();
        requireCsrf();
        $input = readJsonBody();
        $url = isset($input['url']) ? trim($input['url']) : '';
        if (!$url || !validateUrl($url)) {
            json(['error' => 'Valid http(s) URL required'], 422);
        }
        // TODO: rate limit, save website if needed, run audit, persist result
        $result = [
            'score' => 90,
            'report' => 'Sample report details here...',
        ];
        json(['message' => 'Audit started', 'result' => $result], 202);
    }

    // Fallback for unknown /api routes
    json(['error' => 'Not Found'], 404);

}
// Non - API routes here:
switch ($uri) {
    case '/health':
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ok']);
        break;
    default:
        // minimal landing page with hooks to JS/CSS
        ?>
        <!doctype html>
        <html lang="en">

        <head>
            <meta charset="utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <title>SEO Thing</title>
            <link rel="stylesheet" href="./assets/css/base.css" />
            <script src="https://code.jquery.com/jquery-3.7.1.min.js"
                integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNb3fEN3z0s=" crossorigin="anonymous"></script>
            <script src="assets/js/app.js" defer></script>
        </head>

        <body>
            <header class="site-header">
                <h1>SEO Thing</h1>
                <nav>
                    <a href="#" class="js-show-login">Login</a>
                    <a href="#" class="js-show-register">Register</a>
                </nav>
            </header>

            <main class="container">
                <section class="card">
                    <h2>Run Audit</h2>
                    <form id="audit-form">
                        <label>
                            URL
                            <input type="url" name="url" placeholder="https://example.com" required>
                        </label>
                        <button type="submit">Run</button>
                    </form>
                    <pre id="audit-result" class="pre"></pre>
                </section>

                <section class="card">
                    <h2>Websites</h2>
                    <button id="btn-load-websites">Load websites</button>
                    <ul id="websites-list"></ul>
                </section>

                <section class="card">
                    <h2>Auth</h2>
                    <form id="login-form">
                        <label>Email <input type="email" name="email" required></label>
                        <label>Password <input type="password" name="password" required></label>
                        <button type="submit">Login</button>
                    </form>

                    <form id="register-form">
                        <label>Email <input type="email" name="email" required></label>
                        <label>Password <input type="password" name="password" required></label>
                        <button type="submit">Register</button>
                    </form>
                    <button id="btn-whoami">Who am I?</button>
                    <pre id="auth-output" class="pre"></pre>
                </section>
            </main>
        </body>

        </html>
        <?php
        break;

}