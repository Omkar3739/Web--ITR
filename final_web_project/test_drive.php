<?php
session_start();

// Database configuration
$host = "localhost";   // XAMPP default
$user = "root";        // XAMPP default MySQL user
$pass = "";            // XAMPP default MySQL password (empty unless you set one)
$db   = "car_showroom"; // Your database name

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: customer_login.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $preferred_date = mysqli_real_escape_string($conn, $_POST['preferred_date']);
    $car_id = mysqli_real_escape_string($conn, $_POST['car_id']);
    $user_id = $_SESSION['user_id'];

    // Corrected: table = test_drive, column = preferred_date
    $query = "INSERT INTO test_drive (user_id, car_id, name, contact, preferred_date, created_at) 
              VALUES ('$user_id', '$car_id', '$name', '$contact', '$preferred_date', NOW())";
    
    if (mysqli_query($conn, $query)) {
        $success = "✅ Test drive request submitted successfully!";
    } else {
        $error = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book a Test Drive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    .container {
      max-width: 600px;
      margin-top: 50px;
    }
    .back-button {
      position: absolute;
      top: 10px;
      left: 10px;
      padding: 8px 14px;
      font-size: 14px;
      background-color: #007bff;
      color: white;
      border-radius: 6px;
      text-decoration: none;
    }
    .back-button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<a href="car_collection.php" class="back-button"><i class="fas fa-arrow-left"></i> Back to car collection</a>

<div class="container">
  <h2 class="text-center mb-4">Book a Test Drive</h2>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
  <?php elseif (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Your Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Contact Number</label>
      <input type="text" name="contact" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Preferred Date</label>
      <input type="date" name="preferred_date" class="form-control" required>
    </div>

    <!-- Car ID passed as hidden -->
    <input type="hidden" name="car_id" value="<?php echo isset($_GET['car_id']) ? $_GET['car_id'] : ''; ?>">

    <button type="submit" class="btn btn-success w-100">Submit Request</button>
  </form>
</div>

</body>
</html>
