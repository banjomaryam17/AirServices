<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        die('Username and password are required. <a href="register.php">Back</a>');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (:u, :p)');
        $stmt->execute([
            ':u' => $username,
            ':p' => $passwordHash
        ]);
        echo "User created successfully. <a href='login.php'>Click here to login</a>.";
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') { // duplicate username
            echo "That username is already taken. <a href='register.php'>Try again</a>.";
        } else {
            echo "Error: " . htmlspecialchars($e->getMessage());
        }
    }
} else {
    header('Location: register.php');
    exit;
}
