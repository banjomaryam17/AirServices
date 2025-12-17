<?php
// Expect: session_start() already called in each page
$loggedIn = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle ?? 'AirService'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-brand">
        <a href="index.php">AirService</a>
    </div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="weather.php">Weather</a>
        <a href="api_docs.php">API Docs</a>

        <?php if ($loggedIn): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout (<?php echo htmlspecialchars($username); ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<main class="container">
