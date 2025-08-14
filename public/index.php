<?php
session_start();
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/functions.php';

$page = $_GET['page'] ?? 'home';

ob_start();

switch ($page) {
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            if (!$email || strlen($password) < 6) {
                $error = "Please enter a valid email and password (min 6 chars).";
                include __DIR__ . '/../views/register.php';
                break;
            }
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email already registered.";
                include __DIR__ . '/../views/register.php';
                break;
            }
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
            $stmt->execute([$email, $passwordHash]);
            header('Location: ?page=login');
            exit;
        } else {
            include __DIR__ . '/../views/register.php';
        }
        break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            if (!$email || !$password) {
                $error = "Please enter email and password.";
                include __DIR__ . '/../views/login.php';
                break;
            }
            $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = "Invalid email or password.";
                include __DIR__ . '/../views/login.php';
                break;
            }
            $_SESSION['user_id'] = $user['id'];
            header('Location: ?page=dashboard');
            exit;
        } else {
            include __DIR__ . '/../views/login.php';
        }
        break;

    case 'logout':
        session_destroy();
        header('Location: ?page=login');
        exit;
        break;

    case 'dashboard':
        if (!isLoggedIn()) {
            header('Location: ?page=login');
            exit;
        }
        $stmt = $pdo->prepare("SELECT * FROM websites WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([currentUserId()]);
        $websites = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($websites as &$website) {
            $stmt2 = $pdo->prepare("SELECT * FROM audits WHERE website_id = ? ORDER BY created_at DESC");
            $stmt2->execute([$website['id']]);
            $website['audits'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        }
        unset($website);
        include __DIR__ . '/../views/dashboard.php';
        break;

    case 'audit':
        if (!isLoggedIn()) {
            header('Location: ?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['url'])) {
            $url = filter_var(trim($_POST['url']), FILTER_VALIDATE_URL);
            if ($url === false) {
                $error = "Invalid URL.";
                include __DIR__ . '/../views/audit_form.php';
                break;
            }
            // Save website if not exists
            $stmt = $pdo->prepare("SELECT id FROM websites WHERE url = ? AND user_id = ?");
            $stmt->execute([$url, currentUserId()]);
            $website = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$website) {
                $stmt = $pdo->prepare("INSERT INTO websites (url, user_id) VALUES (?, ?)");
                $stmt->execute([$url, currentUserId()]);
                $websiteId = $pdo->lastInsertId();
            } else {
                $websiteId = $website['id'];
            }
            // Run SEO audit
            $result = seoAudit($url);
            // Save audit result
            $stmt = $pdo->prepare("INSERT INTO audits (website_id, audit_type, score, report) VALUES (?, 'seo', ?, ?)");
            $stmt->execute([$websiteId, $result['score'], $result['report']]);
            include __DIR__ . '/../views/audit_result.php';
        } else {
            include __DIR__ . '/../views/audit_form.php';
        }
        break;

    case 'home':
    default:
        include __DIR__ . '/../views/home.php';
}

$content = ob_get_clean();

include __DIR__ . '/../views/header.php';
echo $content;
include __DIR__ . '/../views/footer.php';
