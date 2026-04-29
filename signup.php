<?php
require 'db.php'; // This should create $conn (MySQLi connection)

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email already exists.']);
        exit;
    }

    // Store password as plain text (NOT RECOMMENDED for production)
    $plainPassword = $password;
    $role = 'user';
    $createdAt = date('Y-m-d H:i:s');

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $plainPassword, $role, $createdAt);
    $success = $stmt->execute();

    if ($success) {
        echo json_encode(['status' => 'success', 'message' => 'Signup successful!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Signup failed.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
