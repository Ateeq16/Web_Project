<?php
require 'db.php'; // Your existing DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userEmail = $_POST['email'];
    $classType = $_POST['class'];
    $trainer = $_POST['trainer'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Get user ID
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    if (!$user_id) {
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
        exit;
    }

    // Get class ID
    $stmt = $conn->prepare("SELECT id FROM classes WHERE name = ?");
    $stmt->bind_param("s", $classType);
    $stmt->execute();
    $stmt->bind_result($class_id);
    $stmt->fetch();
    $stmt->close();

    if (!$class_id) {
        echo json_encode(['status' => 'error', 'message' => 'Class not found']);
        exit;
    }

    // Get trainer ID
    $stmt = $conn->prepare("SELECT id FROM trainers WHERE name = ?");
    $stmt->bind_param("s", $trainer);
    $stmt->execute();
    $stmt->bind_result($trainer_id);
    $stmt->fetch();
    $stmt->close();

    if (!$trainer_id) {
        echo json_encode(['status' => 'error', 'message' => 'Trainer not found']);
        exit;
    }

    // Check for existing schedule or create it
    $stmt = $conn->prepare("SELECT id FROM schedule WHERE class_id = ? AND trainer_id = ? AND class_date = ? AND class_time = ?");
    $stmt->bind_param("iiss", $class_id, $trainer_id, $date, $time);
    $stmt->execute();
    $stmt->bind_result($schedule_id);
    $stmt->fetch();
    $stmt->close();

    if (!$schedule_id) {
        $stmt = $conn->prepare("INSERT INTO schedule (class_id, trainer_id, class_date, class_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $class_id, $trainer_id, $date, $time);
        $stmt->execute();
        $schedule_id = $stmt->insert_id;
        $stmt->close();
    }

    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, schedule_id, status) VALUES (?, ?, 'confirmed')");
    $stmt->bind_param("ii", $user_id, $schedule_id);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['status' => 'success', 'message' => 'Booking saved']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
