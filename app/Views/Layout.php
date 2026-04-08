<?php

if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($_ENV['APP_DESCRIPTION'] ?? '') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($_ENV['APP_KEYWORDS'] ?? '') ?>">
    <meta name="author" content="<?= htmlspecialchars($_ENV['APP_AUTHOR'] ?? '') ?>">

    <link rel="shortcut icon" href="<?= htmlspecialchars($_ENV['APP_ICON'] ?? '') ?>">

    <!-- Slick Slider -->
    <link rel="stylesheet" href="<?= assets("vendor/slick/slick/slick.css") ?>">
    <link rel="stylesheet" href="<?= assets("vendor/slick/slick/slick-theme.css") ?>">
    <!-- Feather Icon-->
    <link rel="stylesheet" href="<?= assets("vendor/icons/feather.css") ?>">
    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="<?= assets("vendor/bootstrap/css/bootstrap.min.css") ?>">
    <!-- Custom styles for this template -->
    <link rel="stylesheet" href="<?= assets("css/style.css") ?>">
    <!-- Sidebar CSS -->
    <link rel="stylesheet" href="<?= assets("vendor/sidebar/demo.css") ?>">

    <title><?= isset($title) && !empty($title) ? $this->e($title) : htmlspecialchars($_ENV['APP_NAME'] ?? '') ?></title>
</head>

<body>

    <main>
        <?= $this->section('mainContent') ?>
    </main>

    <script src="<?= assets("js/Toasts.js") ?>"></script>
    <script src="<?= assets("js/custom.js") ?>"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="<?= assets("vendor/jquery/jquery.min.js") ?>"></script>
    <script src="<?= assets("vendor/bootstrap/js/bootstrap.bundle.min.js") ?>"></script>
    <!-- Slick Slider JS-->
    <script src="<?= assets("vendor/slick/slick/slick.min.js") ?>"></script>
    <!-- Sidebar JS-->
    <script src="<?= assets("vendor/sidebar/hc-offcanvas-nav.js") ?>"></script>
    <!-- Custom scripts for all pages-->
    <script src="<?= assets("js/osahan.js") ?>"></script>

</body>

</html>