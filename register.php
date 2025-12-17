<?php
session_start();
$pageTitle = 'Register - AirService';
require 'header.php';
?>

<h1>Create an account</h1>

<form method="post" action="register_process.php">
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

    <button class="btn" type="submit">Create account</button>
</form>

<p class="small-muted">Already have an account? <a href="login.php">Login here</a>.</p>

<?php require 'footer.php'; ?>
