<?php
$conn = new mysqli("localhost", "root", "", "car_showroom");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$msg = "";
$csv_msg = "";

// ----- Single Car Upload -----
if (isset($_POST['upload_single'])) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $rating = $_POST['rating'];

  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  move_uploaded_file($tmp, "uploads/" . $image);

  $stmt = $conn->prepare("INSERT INTO cars (name, price, rating, image) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sdis", $name, $price, $rating, $image);
  if ($stmt->execute()) {
    $msg = "Car uploaded successfully!";
  } else {
    $msg = "Error: " . $conn->error;
  }
}

// ----- CSV Bulk Upload -----
if (isset($_POST['upload_csv'])) {
  if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
    $file = $_FILES['csv_file']['tmp_name'];
    $handle = fopen($file, "r");

    $count = 0;
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
      // CSV columns: name, price, rating, image_file_name
      $name = $conn->real_escape_string($data[0]);
      $price = floatval($data[1]);
      $rating = intval($data[2]);
      $image_name = $conn->real_escape_string($data[3]);

      // Move image from a temp folder (optional)
      // If images are uploaded separately to 'uploads/', skip this
      // move_uploaded_file(...);

      $stmt = $conn->prepare("INSERT INTO cars (name, price, rating, image) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("sdis", $name, $price, $rating, $image_name);
      if ($stmt->execute()) {
        $count++;
      }
    }
    fclose($handle);
    $csv_msg = "$count cars uploaded successfully from CSV!";
  } else {
    $csv_msg = "Error uploading CSV file.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Upload Car</title>
<style>
body {
  font-family: Arial, sans-serif;
  padding: 20px;
}
form {
  max-width: 500px;
  margin: 30px auto;
  background: #fff;
  padding: 20px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
input, select {
  width: 100%;
  margin: 10px 0;
  padding: 10px;
}
button {
  background-color: #2a9d8f;
  color: white;
  padding: 10px;
  border: none;
  cursor: pointer;
}
.msg {
  text-align: center;
  color: green;
}
.back-button {
  position: fixed;
  top: 20px;
  left: 20px;
  background-color: #007BFF;
  color: white;
  padding: 10px 16px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: bold;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  transition: background-color 0.3s;
}
.back-button:hover { background-color: #0056b3; }
h2 { text-align:center; }
</style>
</head>
<body>

<a href="admin_dashboard.php" class="back-button">← Back to Dashboard</a>

<!-- Single Car Upload -->
<form method="POST" enctype="multipart/form-data">
  <h2>Upload Single Car</h2>
  <input type="text" name="name" placeholder="Car Name" required>
  <input type="number" name="price" placeholder="Price" required>
  <select name="rating" required>
    <option value="">Select Rating</option>
    <option value="5">★★★★★</option>
    <option value="4">★★★★☆</option>
    <option value="3">★★★☆☆</option>
    <option value="2">★★☆☆☆</option>
    <option value="1">★☆☆☆☆</option>
  </select>
  <input type="file" name="image" required>
  <button type="submit" name="upload_single">Upload Car</button>
  <div class="msg"><?php echo $msg; ?></div>
</form>

<!-- CSV Bulk Upload -->
<form method="POST" enctype="multipart/form-data">
  <h2>Upload Cars via CSV</h2>
  <input type="file" name="csv_file" accept=".csv" required>
  <button type="submit" name="upload_csv">Upload CSV</button>
  <div class="msg"><?php echo $csv_msg; ?></div>
  <p>CSV Format: <strong>name,price,rating,image_file_name</strong></p>
  <p>Images must already exist in the <strong>uploads/</strong> folder for CSV entries.</p>
</form>

</body>
</html>
