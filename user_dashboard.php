<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'member') {
    die("Access denied. Members only.");
}

$user_id = $_SESSION['user']['id'];

// Fetch user bookings
$stmt = $conn->prepare("
    SELECT b.id, b.status, b.booking_time, s.class_id, s.trainer_id, s.class_date, s.class_time
    FROM bookings b
    JOIN schedule s ON b.schedule_id = s.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 30px; background: #f5f5f5; }
        h2 { color: #2c3e50; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th { background: #2c3e50; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>

<h2>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></h2>
<h3>Your Bookings & Schedule</h3>

<?php if (count($bookings) > 0): ?>
<table>
    <tr>
        <th>Booking ID</th>
        <th>Status</th>
        <th>Booking Time</th>
        <th>Class ID</th>
        <th>Trainer ID</th>
        <th>Class Date</th>
        <th>Class Time</th>
    </tr>
    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?= $b['id'] ?></td>
        <td><?= ucfirst($b['status']) ?></td>
        <td><?= $b['booking_time'] ?></td>
        <td><?= $b['class_id'] ?></td>
        <td><?= $b['trainer_id'] ?></td>
        <td><?= $b['class_date'] ?></td>
        <td><?= $b['class_time'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
    <p>You have no bookings yet.</p>
<?php endif; ?>

</body>
</html>
