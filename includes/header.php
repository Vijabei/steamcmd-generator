<?php
require_once __DIR__ . '/https.php';
require_once 'config.php';
redirect_to_https();

// Stelle sicher, dass die Session sicher gestartet wird
if (session_status() === PHP_SESSION_NONE) {
    $session_opts = array(
        'cookie_httponly' => true,
        'cookie_secure' => true,
        'cookie_samesite' => 'Strict'
    );
    session_start($session_opts);
}

header('X-Frame-Options: SAMEORIGIN');
header("Content-Security-Policy: default-src 'self';");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Release content (versions, banner, links) - one file drives them all
require_once __DIR__ . '/content/loader.php';

// The teaser is only for a release that is not out yet
$showTeaser = isset($release['teaser'])
    && release_compare_versions($release['app_version'], $release['teaser']['version']) < 0;

// Christmas dress, up to and including the given day
$festive = isset($release['festive_until'])
    && (new DateTime('now', new DateTimeZone('Europe/Berlin')))->format('Y-m-d') <= $release['festive_until'];

$banner = $showTeaser ? $release['teaser'] : $release['banner'];
$imagePath = ($isSubDirectory ? '..' : '.') . '/includes/images';

// Canonical URL (base comes from the deployment config)
$canonicalUrl = BASE_URL . strtok($_SERVER['REQUEST_URI'], '?');

// Page-specific title/description: pages may define PAGE_TITLE and
// PAGE_DESCRIPTION before including this header; otherwise the site
// defaults from the config are used.
$pageTitle = defined('PAGE_TITLE') ? PAGE_TITLE . ' - ' . SITE_TITLE : SITE_TITLE;
$pageDescription = defined('PAGE_DESCRIPTION') ? PAGE_DESCRIPTION : SITE_DESCRIPTION;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">

    <!-- Open Graph / social embeds (Discord, Reddit, etc.) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars(SITE_NAME); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars(BASE_URL); ?>/og-image.png">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="stylesheet" href="<?php echo $cssPath; ?>/style.css">
    <link rel="stylesheet" href="<?php echo $cssPath; ?>/layout.css">
    <link rel="stylesheet" href="<?php echo $cssPath; ?>/components.css">
    <link rel="stylesheet" href="<?php echo $cssPath; ?>/themes/dark.css">
    <link rel="stylesheet" href="<?php echo $cssPath; ?>/themes/steam.css">
<?php if ($festive): ?>
    <link rel="stylesheet" href="<?php echo $cssPath; ?>/components/festive.css">
<?php endif; ?>
    <link rel="icon" href="<?php echo $isSubDirectory ? '..' : '.'; ?>/favicon.ico" sizes="16x16 32x32 48x48">
    <link rel="icon" href="<?php echo $faviconPath; ?>" type="image/png" sizes="192x192">
    <link rel="apple-touch-icon" href="<?php echo $isSubDirectory ? '..' : '.'; ?>/apple-touch-icon.png">
    <script src="<?php echo $jsPath; ?>/theme.js"></script>
</head>
<body>
    <?php include 'navigation.php'; ?>
    <main class="container">
    <div class="warning<?php echo $festive ? ' festive' : ''; ?>">
<?php if ($festive): ?>
      <img class="festive-hat" src="<?php echo $imagePath; ?>/santa-hat.svg" width="66" height="55" alt="">
<?php endif; ?>
      <div class="warning-header">
<?php if ($festive): ?>
        <img class="festive-gift" src="<?php echo $imagePath; ?>/christmas-gift.svg" width="64" height="64" alt="">
<?php endif; ?>
        <strong><?php echo ($festive ? '' : '&#127881; ') . $banner['title']; ?></strong>
        <button class="collapse-toggle" aria-expanded="true" aria-controls="warning-content">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="chevron-icon">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
        </button>
      </div>
<div class="warning-content" id="warning-content">
    <p><?php echo $banner['intro']; ?></p>
    <ul class="warning-list">
<?php foreach ($banner['items'] as $item): ?>
        <li><?php echo $item; ?></li>
<?php endforeach; ?>
    </ul>
</div>
    </div>
