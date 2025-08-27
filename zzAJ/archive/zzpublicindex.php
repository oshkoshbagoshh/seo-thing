<?php

// Secure session cookie flags
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}
session_start();
require __DIR__ . '/../app/includes/db.php';
require __DIR__ . '/../app/includes/functions.php';






//$page = $_GET['page'] ?? 'home';

ob_start();

//switch ($page) {
//    case 'register':
//        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//            if (!validate_csrf()) {
//                http_response_code(400);
//                $error = "Invalid request token.";
//                include __DIR__ . '/../views/register.php';
//                break;
//            }
//            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
//            $password = $_POST['password'] ?? '';
//            if (!$email || strlen($password) < 6) {
//                $error = "Please enter a valid email and password (min 6 chars).";
//                include __DIR__ . '/../views/register.php';
//                break;
//            }
//            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
//            $stmt->execute([$email]);
//            if ($stmt->fetch()) {
//                $error = "Email already registered.";
//                include __DIR__ . '/../views/register.php';
//                break;
//            }
//            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
//            $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
//            $stmt->execute([$email, $passwordHash]);
//            flash('success', 'Registration successful. Please login.');
//            header('Location: ?page=login');
//            exit;
//        } else {
//            include __DIR__ . '/../views/register.php';
//        }
//        break;
//
//    case 'login':
//        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//            if (!validate_csrf()) {
//                http_response_code(400);
//                $error = "Invalid request token.";
//                include __DIR__ . '/../views/login.php';
//                break;
//            }
//            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
//            $password = $_POST['password'] ?? '';
//            if (!$email || !$password) {
//                $error = "Please enter email and password.";
//                include __DIR__ . '/../views/login.php';
//                break;
//            }
//            // Brute-force protection: limit 5 failed attempts per 10 minutes per email
//            $now = time();
//            $attempts = $_SESSION['login_attempts'][$email] ?? [];
//            // keep only last 10 minutes
//            $attempts = array_filter($attempts, function($ts) use ($now) { return ($now - $ts) < 600; });
//            if (count($attempts) >= 5) {
//                $error = "Too many login attempts. Please try again later.";
//                include __DIR__ . '/../views/login.php';
//                break;
//            }
//            $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
//            $stmt->execute([$email]);
//            $user = $stmt->fetch(PDO::FETCH_ASSOC);
//            if (!$user || !password_verify($password, $user['password_hash'])) {
//                $attempts[] = $now;
//                $_SESSION['login_attempts'][$email] = $attempts;
//                $error = "Invalid email or password.";
//                include __DIR__ . '/../views/login.php';
//                break;
//            }
//            // success
//            $_SESSION['user_id'] = $user['id'];
//            $_SESSION['login_attempts'][$email] = []; // reset on success
//            session_regenerate_id(true);
//            flash('success', 'Welcome back!');
//            header('Location: ?page=dashboard');
//            exit;
//        } else {
//            include __DIR__ . '/../views/login.php';
//        }
//        break;
//
//    case 'logout':
//        unset($_SESSION['user_id']);
//        session_regenerate_id(true);
//        flash('success', 'You have been logged out.');
//        header('Location: ?page=login');
//        exit;
//        break;
//
//    case 'dashboard':
//        if (!isLoggedIn()) {
//            header('Location: ?page=login');
//            exit;
//        }
//        $stmt = $pdo->prepare("SELECT * FROM websites WHERE user_id = ? ORDER BY created_at DESC");
//        $stmt->execute([currentUserId()]);
//        $websites = $stmt->fetchAll(PDO::FETCH_ASSOC);
//        foreach ($websites as &$website) {
//            $stmt2 = $pdo->prepare("SELECT * FROM audits WHERE website_id = ? ORDER BY created_at DESC");
//            $stmt2->execute([$website['id']]);
//            $website['audits'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
//        }
//        unset($website);
//        include __DIR__ . '/../views/dashboard.php';
//        break;
//
//    case 'audit':
//        if (!isLoggedIn()) {
//            header('Location: ?page=login');
//            exit;
//        }
//        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['url'])) {
//            if (!validate_csrf()) {
//                http_response_code(400);
//                $error = "Invalid request token.";
//                include __DIR__ . '/../views/audit_form.php';
//                break;
//            }
//            $rawUrl = trim($_POST['url']);
//            if (!isValidHttpUrl($rawUrl)) {
//                $error = "Please enter a valid http(s) URL.";
//                include __DIR__ . '/../views/audit_form.php';
//                break;
//            }
//            $url = $rawUrl;
//            // Rate limiting: max 5 audits per 10 minutes per session
//            $now = time();
//            $times = $_SESSION['audit_times'] ?? [];
//            $times = array_filter($times, function($ts) use ($now) { return ($now - $ts) < 600; });
//            if (count($times) >= 5) {
//                $error = "Rate limit exceeded. Please wait before running more audits.";
//                include __DIR__ . '/../views/audit_form.php';
//                break;
//            }
//            $times[] = $now;
//            $_SESSION['audit_times'] = $times;
//            // Save website if not exists
//            $stmt = $pdo->prepare("SELECT id FROM websites WHERE url = ? AND user_id = ?");
//            $stmt->execute([$url, currentUserId()]);
//            $website = $stmt->fetch(PDO::FETCH_ASSOC);
//            if (!$website) {
//                $stmt = $pdo->prepare("INSERT INTO websites (url, user_id) VALUES (?, ?)");
//                $stmt->execute([$url, currentUserId()]);
//                $websiteId = $pdo->lastInsertId();
//            } else {
//                $websiteId = $website['id'];
//            }
//            // Run SEO audit
//            $result = seoAudit($url);
//            // Save audit result
//            $stmt = $pdo->prepare("INSERT INTO audits (website_id, audit_type, score, report) VALUES (?, 'seo', ?, ?)");
//            $stmt->execute([$websiteId, $result['score'], $result['report']]);
//            include __DIR__ . '/../views/audit_result.php';
//        } else {
//            include __DIR__ . '/../views/audit_form.php';
//        }
//        break;
//
//    case 'home':
//    default:
//        include __DIR__ . '/../views/home.php';
//}

$content = ob_get_clean();

//include __DIR__ . '/../views/header.php';
//echo $content;
//include __DIR__ . '/../views/footer.php';
