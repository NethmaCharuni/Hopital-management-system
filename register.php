  <?php
    // register.php - simple patient registration
    require 'db.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo "Use POST to submit data.";
        exit;
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$full_name || !$email || !$password) {
        echo "Name, email and password are required.";
        exit;
    }

    // Basic validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email.";
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert
    $stmt = $pdo->prepare('INSERT INTO patients (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)');
    try {
        $stmt->execute([$full_name, $email, $phone, $password_hash]);
        echo "Registered successfully.";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "Email already registered.";
        } else {
            echo "Database error: " . $e->getMessage();
        }
    }
    ?>