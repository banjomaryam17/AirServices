<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$pageTitle = 'Dashboard - AirService';
require 'header.php';
?>

<h1>Dashboard</h1>

<p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>

<p>This is your dashboard. From here you can:</p>
<ul>
    <li>View the <a href="weather.php">detailed weekly weather forecast</a>.</li>
    <li>Check the <a href="api/info.php" target="_blank">AirService JSON API</a>.</li>
</ul>

<div class="alert">
    As a logged-in user, you get access to the full week forecast and extra weather links from around the world.
</div>

<?php require 'footer.php'; ?>
