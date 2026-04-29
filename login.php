<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && $password === $user['password']) {
    // ✅ Store session data
    $_SESSION['user'] = [
        'id'    => $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role']
    ];

    echo json_encode([
        'status' => 'success',
        'message' => 'Login successful!',
        'user' => $_SESSION['user'],
        'redirect' => ($user['role'] === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php'
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email or password.']);
}
