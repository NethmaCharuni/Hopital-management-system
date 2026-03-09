<?php
    // login.php - simple patient login (session-based)
    session_start();
    require 'db.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo "Use POST to submit data.";
        exit;
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        echo "Email and password required.";
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, password_hash, full_name FROM patients WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['patient_id'] = $user['id'];
        $_SESSION['patient_name'] = $user['full_name'];
        echo "Login successful.";
    } else {
        echo "Invalid credentials.";
    }
    ?>