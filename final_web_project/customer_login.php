<?php
session_start();

// Handle login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $password = trim($_POST['password']);

    if (!$email || empty($password)) {
        echo "<script>alert('Invalid credentials.');</script>";
        exit;
    }

    $conn = new mysqli("localhost", "root", "", "car_showroom");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT id, name, password FROM register_customer WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id']  = $id;
            $_SESSION['username'] = $name;
            $_SESSION['email']    = $email;

            // Redirect to homepage
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password.');</script>";
        }
    } else {
        echo "<script>alert('Email not found.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body { background: #1b1f3a; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .login-box { background: #fff; padding: 40px; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 8px 20px rgba(0,0,0,0.3);}
    .login-box h2 { text-align: center; color: #1b1f3a; margin-bottom: 25px; }
    .login-box input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: 1px solid #ccc; font-size: 16px; }
    .login-box button { width: 100%; background: #d62828; color: #fff; padding: 12px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: 0.3s; }
    .login-box button:hover { background: #a61c1c; }
    .back-button { position: absolute; top: 20px; left: 20px; background: #007BFF; color: #fff; padding: 10px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; }
    .back-button:hover { background-color: #0056b3; }
  </style>
</head>
<body>

<a href="index.php" class="back-button">← Back to Index</a>

<div class="login-box">
  <h2>Customer Login</h2>
  <form method="POST" action="">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</div>

</body>
</html>
