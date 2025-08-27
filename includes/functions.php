<?php

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUserId()
{
    return $_SESSION['user_id'] ?? null;
}

// Escape helper for output
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    $token = csrf_token();
    return '<input type="hidden" name="_token" value="' . e($token) . '">';
}

function validate_csrf(): bool
{
    $token = $_POST['_token'] ?? '';
    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// ---------- Flash Messages ----------
function flash(string $type, string $message): void
{
    $_SESSION['flashes'][$type][] = $message;
}

function get_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

// ---------- Validation ----------
function isValidHttpUrl(string $url): bool
{
    $url = trim($url);
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $parts = parse_url($url);
    if (!$parts) {
        return false;
    }
    $scheme = strtolower($parts['scheme'] ?? '');
    if (!in_array($scheme, ['http', 'https'], true)) {
        return false;
    }
    if (empty($parts['host'])) {
        return false;
    }
    return true;
}

// Basic SEO audit function
function seoAudit($url): array
{
    $start = microtime(true);
    $context = stream_context_create(['http' => ['timeout' => 10]]);
    $html = @file_get_contents($url, false, $context);
    $loadTime = microtime(true) - $start;

    if (!$html) {
        return ['score' => 0, 'report' => 'Failed to fetch page content.'];
    }

    $dom = new DOMDocument();
    @$dom->loadHTML($html);

    $score = 0;

    // Title tag
    $titles = $dom->getElementsByTagName('title');
    $titleScore = ($titles->length > 0 && strlen($titles->item(0)->textContent) >= 10 && strlen($titles->item(0)->textContent) <= 70) ? 10 : 0;

    // Meta description
    $metaDescScore = 0;
    foreach ($dom->getElementsByTagName('meta') as $meta) {
        if (strtolower($meta->getAttribute('name')) === 'description' && strlen($meta->getAttribute('content')) >= 50) {
            $metaDescScore = 10;
            break;
        }
    }

    // H1 tag
    $h1Score = ($dom->getElementsByTagName('h1')->length === 1) ? 10 : 0;

    // HTTPS check
    $httpsScore = (parse_url($url, PHP_URL_SCHEME) === 'https') ? 10 : 0;

    // Load time score (fast <2s full 15 pts)
    $loadTimeScore = max(0, 15 - ($loadTime * 5));
    $loadTimeScore = min(15, $loadTimeScore);

    // Canonical tag
    $canonicalScore = 0;
    foreach ($dom->getElementsByTagName('link') as $link) {
        if (strtolower($link->getAttribute('rel')) === 'canonical') {
            $canonicalScore = 10;
            break;
        }
    }

    // Structured data (check for JSON-LD)
    $structuredDataScore = 0;
    foreach ($dom->getElementsByTagName('script') as $script) {
        if ($script->getAttribute('type') === 'application/ld+json') {
            $structuredDataScore = 15;
            break;
        }
    }

    // Broken links score placeholder
    $brokenLinksScore = 10;

    $score = $titleScore + $metaDescScore + $h1Score + $httpsScore + $loadTimeScore + $brokenLinksScore + $canonicalScore + $structuredDataScore;

    $report = <<<REPORT
Title Tag: $titleScore/10
Meta Description: $metaDescScore/10
H1 Tag: $h1Score/10
HTTPS: $httpsScore/10
Load Time: {$loadTimeScore}/15
Broken Links: $brokenLinksScore/10
Canonical Tag: $canonicalScore/10
Structured Data: $structuredDataScore/15
Total Score: {$score}/100
REPORT;

    return [
        'score' => round($score),
        'report' => $report,
    ];
}
