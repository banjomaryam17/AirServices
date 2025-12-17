<?php
session_start();
$pageTitle = 'Login - AirService';
require 'header.php';
?>

<h1>Login</h1>

<form method="post" action="login_process.php">
    <div class="form-group">
        <label>
            Username:
            <input type="text" name="username" required>
        </label>
    </div>

    <div class="form-group">
        <label>
            Password:
            <input type="password" name="password" required>
        </label>
    </div>

    <button class="btn" type="submit">Login</button>
</form>

<p class="small-muted">Don’t have an account? <a href="register.php">Register here</a>.</p>

<?php require 'footer.php'; ?>
