<?php
session_start();
$pageTitle = 'Home - AirService';
require 'header.php';
?>

<h1>Welcome to AirService</h1>
<p>AirService is a simple PHP web application that includes a JSON web service and a live weather page.</p>

<?php if (isset($_SESSION['username'])): ?>
    <p>You are logged in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>.</p>
    <a class="btn" href="dashboard.php">Go to Dashboard</a>
    <a class="btn btn-secondary" href="weather.php">View Weather</a>
<?php else: ?>
    <p>You can register for an account to see extra weather details and features.</p>
    <a class="btn" href="register.php">Register</a>
    <a class="btn btn-secondary" href="login.php">Login</a>
<?php endif; ?>

<?php require 'footer.php'; ?>
