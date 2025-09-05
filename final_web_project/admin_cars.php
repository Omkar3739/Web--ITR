<?php
session_start();

$conn = new mysqli("localhost", "root", "", "car_showroom");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Approve car
if (isset($_GET['approve']) && is_numeric($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE seller_cars SET status = 'approved' WHERE id = $id");
}

// Reject car
if (isset($_GET['reject']) && is_numeric($_GET['reject'])) {
    $id = $_GET['reject'];
    $conn->query("UPDATE seller_cars SET status = 'rejected' WHERE id = $id");
}

// Delete car
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];

    // Delete image file if exists
    $img_sql = "SELECT image FROM seller_cars WHERE id = $id";
    $img_result = $conn->query($img_sql);
    if ($img_result->num_rows > 0) {
        $img_row = $img_result->fetch_assoc();
        $image_path = $img_row['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Delete car from DB
    $conn->query("DELETE FROM seller_cars WHERE id = $id");
}

// Fetch seller cars
$sql = "SELECT * FROM seller_cars ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Manage Seller Cars</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      padding: 20px;
    }

    h2 {
      text-align: center;
      color: #444;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
      background-color: #fff;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: center;
    }

    th {
      background-color: #333;
      color: white;
    }

    img {
      width: 100px;
      height: auto;
    }

    .button {
      padding: 6px 10px;
      border-radius: 5px;
      text-decoration: none;
      color: white;
      margin: 2px;
      display: inline-block;
    }

    .approve {
      background-color: #28a745;
    }

    .reject {
      background-color: #dc3545;
    }

    .delete {
      background-color: #6c757d;
    }

    .status {
      font-weight: bold;
      text-transform: capitalize;
    }
  </style>
</head>
<body>

<h2>Manage Seller Uploaded Cars</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Car Name</th>
    <th>Price</th>
    <th>Rating</th>
    <th>Image</th>
    <th>Seller ID</th>
    <th>Status</th>
    <th>Actions</th>
  </tr>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td>₹<?= number_format($row['price']) ?></td>
        <td><?= $row['rating'] ?>/5</td>
        <td><img src="<?= $row['image'] ?>" alt="Car Image"></td>
        <td><?= $row['seller_id'] ?></td>
        <td class="status"><?= $row['status'] ?></td>
        <td>
          <?php if ($row['status'] == 'pending'): ?>
            <a href="?approve=<?= $row['id'] ?>" class="button approve">Approve</a>
            <a href="?reject=<?= $row['id'] ?>" class="button reject">Reject</a>
          <?php elseif ($row['status'] == 'approved'): ?>
            <span style="color: green;">Approved</span>
          <?php elseif ($row['status'] == 'rejected'): ?>
            <span style="color: red;">Rejected</span>
          <?php endif; ?>
          <br>
          <a href="?delete=<?= $row['id'] ?>" class="button delete" onclick="return confirm('Are you sure you want to delete this car?');">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr>
      <td colspan="8">No seller cars found.</td>
    </tr>
  <?php endif; ?>
</table>

</body>
</html>
