<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($pageTitle ?? 'AgriConnect SL') ?> | AgriConnect SL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="auth-background">
        <div class="floating-leaf leaf-1"><i class="bi bi-flower1"></i></div>
        <div class="floating-leaf leaf-2"><i class="bi bi-tree"></i></div>
        <div class="floating-leaf leaf-3"><i class="bi bi-flower2"></i></div>
        <div class="floating-leaf leaf-4"><i class="bi bi-flower3"></i></div>
        <div class="floating-leaf leaf-5"><i class="bi bi-sun"></i></div>
    </div>

    <div class="auth-logo">
        <a href="index.php" class="text-decoration-none">
            <i class="bi bi-flower1 display-4 text-success"></i>
            <span class="fw-bold text-dark ms-2">AgriConnect SL</span>
        </a>
    </div>

    <main class="auth-content">
