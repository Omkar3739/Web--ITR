<?php
session_start();

// Only admin should access
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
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

// Handle status update
if (isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    $update = "UPDATE test_drive_requests SET status='$status' WHERE id='$request_id'";
    if (mysqli_query($conn, $update)) {
        $msg = "✅ Status updated successfully!";
    } else {
        $msg = "❌ Error updating status: " . mysqli_error($conn);
    }
}

// Fetch all test drive requests
$query = "SELECT t.id, t.name, t.contact, t.date, t.status, t.created_at, 
                 c.name AS car_name, u.username AS customer_name
          FROM test_drive_requests t
          JOIN register_customer u ON t.user_id = u.id
          JOIN cars c ON t.car_id = c.id
          ORDER BY t.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Test Drive Requests</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="mb-4">🚗 Test Drive Requests</h2>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-info"><?php echo $msg; ?></div>
  <?php endif; ?>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Car</th>
        <th>Contact</th>
        <th>Preferred Date</th>
        <th>Status</th>
        <th>Requested At</th>
        <th>Update</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($row['car_name']); ?></td>
        <td><?php echo htmlspecialchars($row['contact']); ?></td>
        <td><?php echo $row['date']; ?></td>
        <td>
          <span class="badge 
            <?php echo ($row['status']=='Approved')?'bg-success':(($row['status']=='Rejected')?'bg-danger':'bg-warning'); ?>">
            <?php echo $row['status']; ?>
          </span>
        </td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
          <form method="POST" class="d-flex">
            <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
            <select name="status" class="form-select form-select-sm me-2">
              <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
              <option value="Approved" <?php if($row['status']=='Approved') echo 'selected'; ?>>Approved</option>
              <option value="Rejected" <?php if($row['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
            </select>
            <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
