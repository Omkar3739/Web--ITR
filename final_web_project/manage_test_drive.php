<?php
// File: manage_test_drive.php

// Database connection
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "car_showroom";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

// Handle status update
if (isset($_POST['update_status'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    $allowed_status = ['Pending', 'Approved', 'Rejected'];
    if (!in_array($status, $allowed_status)) {
        $message = "❌ Invalid status selected!";
    } else {
        $stmt = $conn->prepare("SELECT user_id FROM test_drive WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $user_id = $row['user_id'];

            $stmt_update = $conn->prepare("UPDATE test_drive SET status=? WHERE id=?");
            $stmt_update->bind_param("si", $status, $id);

            if ($stmt_update->execute()) {
                // Create notification
                $notif_message = "Your Test Drive request (ID: $id) is now $status.";
                $stmt_notif = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
                $stmt_notif->bind_param("is", $user_id, $notif_message);
                $stmt_notif->execute();
                $stmt_notif->close();

                $message = "✅ Status updated successfully for Request ID: $id<br>💬 Notification created for customer.";
            } else {
                $message = "❌ Error updating status: " . $stmt_update->error;
            }
            $stmt_update->close();
        } else {
            $message = "❌ Test Drive request not found!";
        }
        $stmt->close();
    }
}

// Handle delete request
if (isset($_POST['delete_request'])) {
    $delete_id = intval($_POST['delete_request']);
    $stmt_del = $conn->prepare("DELETE FROM test_drive WHERE id=?");
    $stmt_del->bind_param("i", $delete_id);

    if ($stmt_del->execute()) {
        $message = "✅ Test Drive request ID $delete_id deleted successfully!";
    } else {
        $message = "❌ Failed to delete request: " . $stmt_del->error;
    }
    $stmt_del->close();
}

// Fetch all test drive requests
$query = "SELECT td.*, c.name AS car_name 
          FROM test_drive td 
          JOIN cars c ON td.car_id = c.id 
          ORDER BY td.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Test Drive Requests</title>
<style>
    body { font-family: Arial, sans-serif; }
    .message { margin: 15px 0; padding: 10px; background: #e7f7e7; border: 1px solid #4CAF50; color: #2e7d32; width: 50%; }
    .error { background: #fdecea; border: 1px solid #f44336; color: #c62828; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background: #f4f4f4; }
    select, button { padding: 5px 10px; }
    .back-button {
        top: 20px; left: 20px; background-color: #007BFF; color: white; padding: 10px 16px;
        border-radius: 5px; text-decoration: none; font-weight: bold;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 999; margin-bottom: 20px;
        transition: background-color 0.3s;
    }
    .back-button:hover { background-color: #0056b3; }
    .delete-btn { background-color: #d9534f; color: white; border: none; cursor: pointer; border-radius: 3px; }
</style>
</head>
<body>

<a href="admin_dashboard.php" class="back-button">← Back to Dashboard</a>

<h2>Test Drive Booking Requests</h2>

<?php if ($message != "") { ?>
    <div class="message <?php echo (strpos($message,'Error')!==false || strpos($message,'❌')!==false) ? 'error' : ''; ?>">
        <?php echo $message; ?>
    </div>
<?php } ?>

<table>
    <tr>
        <th>ID</th>
        <th>User ID</th>
        <th>Car</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Preferred Date</th>
        <th>Created At</th>
        <th>Status</th>
        <th>Update</th>
        <th>Delete</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['car_name']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['contact']; ?></td>
            <td><?php echo $row['preferred_date']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <select name="status">
                        <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Approved" <?php if($row['status']=='Approved') echo 'selected'; ?>>Approved</option>
                        <option value="Rejected" <?php if($row['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                    </select>
                    <button type="submit" name="update_status">Update</button>
                </form>
            </td>
            <td>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this request?');">
                    <input type="hidden" name="delete_request" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
