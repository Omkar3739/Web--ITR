<?php
session_start();

// Ensure customer is logged in
if (!isset($_SESSION['username'])) {
    header("Location: customer_login.php");
    exit();
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "car_showroom";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Use numeric user_id if available, else fallback to username
$user_id = $_SESSION['user_id'] ?? null;   // numeric ID
$username = $_SESSION['username'];         // string username

if ($user_id) {
    // Fetch notifications by numeric ID
    $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
} else {
    // Fetch notifications by username
    $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
    $stmt->bind_param("s", $username);
}

$stmt->execute();
$result = $stmt->get_result();

// Optional: mark all unread notifications as read
if ($result->num_rows > 0) {
    if ($user_id) {
        $conn->query("UPDATE notifications SET is_read=1 WHERE user_id='$user_id' AND is_read=0");
    } else {
        $conn->query("UPDATE notifications SET is_read=1 WHERE user_id='$username' AND is_read=0");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Test Drive Notifications</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
h2 { margin-bottom: 15px; color: #001f3f; }
.notification { padding: 12px; border: 1px solid #ccc; margin-bottom: 10px; border-radius: 5px; background: #fff; }
.unread { font-weight: bold; background-color: #e0f7ff; }
.read { color: #555; }
.back-button {
    display: inline-block; margin-bottom: 20px; padding: 10px 16px; background-color: #007BFF;
    color: #fff; border-radius: 5px; text-decoration: none; font-weight: bold;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: background-color 0.3s;
}
.back-button:hover { background-color: #0056b3; }
</style>
</head>
<body>

<a href="customer_dashboard.php" class="back-button">← Back </a>

<h2>My Test Drive Notifications</h2>

<?php if ($result->num_rows > 0): ?>
    <?php while ($notif = $result->fetch_assoc()): ?>
        <div class="notification <?php echo $notif['is_read'] ? 'read' : 'unread'; ?>">
            <?php echo htmlspecialchars($notif['message']); ?>
            <br>
            <small><?php echo $notif['created_at']; ?></small>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No notifications yet.</p>
<?php endif; ?>

</body>
</html>
