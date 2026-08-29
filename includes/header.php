<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
if (!defined('BASE_URL')) define('BASE_URL', '');
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDesc  = $pageDesc  ?? 'Buy and sell new & used books online. Best prices for college students.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
    <meta name="keywords" content="buy books online, sell used books, college books, second hand books, Kannada books">
    <title><?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?></title>

    <!--
        ANTI-FOUC: Apply saved theme BEFORE any CSS renders.
        This tiny inline script reads localStorage synchronously and adds
        'light-mode' to <body> before the browser paints, preventing flash.
    -->
    <script>
    (function(){
        try {
            if (localStorage.getItem('bk_theme') === 'light') {
                document.documentElement.style.background = '#f0f2f8';
                document.addEventListener('DOMContentLoaded', function() {
                    document.body.classList.add('light-mode');
                });
            }
        } catch(e) {}
    })();
    </script>

    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
