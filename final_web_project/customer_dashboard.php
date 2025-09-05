<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Customer Dashboard</title>
  <!-- Google Fonts for a sleek look -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* Body */
    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background: linear-gradient(to bottom, #f8f9fa, #e6f0ff);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 40px 20px;
    }

    /* Header */
    h1 {
      color: #1b1f3a;
      font-size: 36px;
      margin-bottom: 50px;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
    }

    /* Card container */
    .button-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      max-width: 900px;
      width: 100%;
    }

    /* Card buttons */
    .admin-button {
      background: linear-gradient(135deg, #1b1f3a, #2e3c70);
      color: white;
      border-radius: 12px;
      padding: 25px 40px;
      font-size: 18px;
      border: none;
      cursor: pointer;
      transition: transform 0.3s, box-shadow 0.3s;
      width: 250px;
      height: 120px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .admin-button i {
      font-size: 32px;
      margin-bottom: 10px;
      color: #ffcc00;
    }

    .admin-button:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
      background: linear-gradient(135deg, #2e3c70, #1b1f3a);
    }

    /* Logout button */
    .logout {
      margin-top: 1px;
      margin-left : 1050px;
      margin-bottom : 30px;
      display: inline-block;
      padding: 10px 30px;
      font-size: 16px;
      background-color: #d62828;
      color: white;
      text-decoration: none;
      border-radius: 10px;
      transition: background-color 0.3s, transform 0.2s;
    }

    .logout:hover {
      background-color: #a61c1c;
      transform: scale(1.05);
    }

    /* Responsive */
    @media (max-width: 600px) {
      .admin-button {
        width: 100%;
      }
    }
    .back-button {
      position: absolute;
      top: 10px;
      left: 10px;
      padding: 8px 14px;
      font-size: 14px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.3s ease;
    }
    .back-button:hover {
      background-color: #0056b3;
      color: #fff;
    }
  </style>
</head>
<body>

    <a href="index.php" class="back-button">
    <i class="fas fa-arrow-left"></i> Back to Home
    </a>
    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>

  <h1>Welcome, Customer!</h1>

  <div class="button-container">

  <button class="admin-button" onclick="location.href='car_collection.php'">
      <i class="fas fa-car"></i>
      Browse Cars
    </button>
    
    <button class="admin-button" onclick="location.href='drive_request.php'">
      <i class="fas fa-car-side"></i>
      Check Test Drive Status
    </button>

  <div>

</body>
</html>
