<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || strtolower($_SESSION['user']['role']) !== 'admin') {
    die("Access denied. Admins only.");
}

// === Trainer CRUD ===
if (isset($_GET['delete_trainer'])) {
    $id = intval($_GET['delete_trainer']);
    $stmt = $conn->prepare("DELETE FROM trainers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_POST['add_trainer'])) {
    $stmt = $conn->prepare("INSERT INTO trainers (name, specialty, photo) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['name'], $_POST['specialty'], $_POST['photo']);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_POST['update_trainer'])) {
    $stmt = $conn->prepare("UPDATE trainers SET name = ?, specialty = ?, photo = ? WHERE id = ?");
    $stmt->bind_param("sssi", $_POST['name'], $_POST['specialty'], $_POST['photo'], $_POST['id']);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

// === Booking Update/Delete ===
if (isset($_POST['update_booking'])) {
    $stmt = $conn->prepare("UPDATE bookings SET user_id = ?, schedule_id = ?, status = ? WHERE id = ?");
    $stmt->bind_param("iisi", $_POST['user_id'], $_POST['schedule_id'], $_POST['status'], $_POST['id']);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_GET['delete_booking'])) {
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete_booking']);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

// === User Role Update/Delete ===
if (isset($_POST['update_user'])) {
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $_POST['role'], $_POST['id']);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_GET['delete_user'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete_user']);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

// === FETCH DATA ===
$trainers = $conn->query("SELECT * FROM trainers ORDER BY id ASC");
$bookings = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
$users    = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard – Full Control</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f4f7f9; }
        h2,h3 { color: #2c3e50; margin-top: 40px; }
        form { margin-bottom: 20px; }
        input, select {
            padding: 6px;
            margin: 4px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 180px;
        }
        button {
            padding: 6px 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background: #3498db; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th { background: #34495e; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        a { color: red; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>Trainer Management</h2>
<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="specialty" placeholder="Specialty" required>
    <input type="url" name="photo" placeholder="Photo URL">
    <button name="add_trainer">Add Trainer</button>
</form>

<table>
    <tr><th>ID</th><th>Name</th><th>Specialty</th><th>Photo</th><th>Actions</th></tr>
    <?php while ($t = $trainers->fetch_assoc()): ?>
    <tr>
        <form method="post">
            <td><?= $t['id'] ?></td>
            <td><input name="name" value="<?= htmlspecialchars($t['name']) ?>"></td>
            <td><input name="specialty" value="<?= htmlspecialchars($t['specialty']) ?>"></td>
            <td><input name="photo" value="<?= htmlspecialchars($t['photo']) ?>"></td>
            <td>
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <button name="update_trainer">Update</button>
                <a href="?delete_trainer=<?= $t['id'] ?>" onclick="return confirm('Delete trainer?')">Delete</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>

<h3>Bookings</h3>
<table>
    <tr><th>ID</th><th>User ID</th><th>Schedule ID</th><th>Status</th><th>Booking Time</th><th>Actions</th></tr>
    <?php while ($b = $bookings->fetch_assoc()): ?>
    <tr>
        <form method="post">
            <td><?= $b['id'] ?></td>
            <td><input name="user_id" value="<?= $b['user_id'] ?>"></td>
            <td><input name="schedule_id" value="<?= $b['schedule_id'] ?>"></td>
            <td>
                <select name="status">
                    <option <?= $b['status']=='pending' ? 'selected' : '' ?>>pending</option>
                    <option <?= $b['status']=='confirmed' ? 'selected' : '' ?>>confirmed</option>
                    <option <?= $b['status']=='cancelled' ? 'selected' : '' ?>>cancelled</option>
                </select>
            </td>
            <td><?= $b['booking_time'] ?></td>
            <td>
                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                <button name="update_booking">Update</button>
                <a href="?delete_booking=<?= $b['id'] ?>" onclick="return confirm('Delete booking?')">Delete</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>

<h3>Users</h3>
<table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
    <?php while ($u = $users->fetch_assoc()): ?>
    <tr>
        <form method="post">
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
                <select name="role">
                    <option <?= $u['role']=='member' ? 'selected' : '' ?>>member</option>
                    <option <?= $u['role']=='admin' ? 'selected' : '' ?>>admin</option>
                </select>
            </td>
            <td>
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button name="update_user">Update</button>
                <a href="?delete_user=<?= $u['id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
