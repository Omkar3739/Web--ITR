<?php
session_start();

// Pre-fill car price if passed in URL
$carPrice = isset($_GET['price']) ? intval($_GET['price']) : '';
$defaultInterest = 9; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EMI Calculator - TrueStart Motors</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for back icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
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
<body class="bg-light">

<!-- Back Button -->
<a href="index.php" class="back-button">
  <i class="fas fa-arrow-left"></i> Back to Home
</a>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg rounded-3">
        <div class="card-body">
          <h3 class="card-title text-center mb-4">Finance & EMI Calculator</h3>
          
          <!-- Calculator Form -->
          <form id="emiForm">
            <div class="mb-3">
              <label class="form-label">Car Price (₹)</label>
              <input type="number" class="form-control" id="price" value="<?php echo $carPrice; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Down Payment (₹)</label>
              <input type="number" class="form-control" id="downPayment" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Loan Tenure</label>
              <select class="form-select" id="months" required>
                <option value="">-- Select Tenure --</option>
                <option value="12">12 months (1 year)</option>
                <option value="24">24 months (2 years)</option>
                <option value="36">36 months (3 years)</option>
                <option value="48">48 months (4 years)</option>
                <option value="60">60 months (5 years)</option>
              </select>
            </div>

            <!-- Hidden fixed interest rate -->
            <input type="hidden" id="interestRate" value="<?php echo $defaultInterest; ?>">

            <button type="button" class="btn btn-primary w-100" onclick="calculateEMI()">Calculate EMI</button>
          </form>

          <!-- Result -->
          <div id="result" class="alert alert-success mt-4 d-none"></div>
          <p class="text-muted mt-2 text-center">* Interest rate fixed at <?php echo $defaultInterest; ?>% p.a.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- EMI Calculation Script -->
<script>
function calculateEMI() {
    let price = parseFloat(document.getElementById("price").value);
    let downPayment = parseFloat(document.getElementById("downPayment").value);
    let interestRate = parseFloat(document.getElementById("interestRate").value);
    let months = parseInt(document.getElementById("months").value);

    if(isNaN(price) || isNaN(downPayment) || isNaN(interestRate) || isNaN(months)) {
        alert("Please fill all fields properly");
        return;
    }

    let loanAmount = price - downPayment;
    let monthlyInterest = (interestRate / 100) / 12;
    let emi = (loanAmount * monthlyInterest * Math.pow(1+monthlyInterest, months)) / (Math.pow(1+monthlyInterest, months) - 1);

    if(isNaN(emi) || emi <= 0) {
        alert("Invalid values entered");
        return;
    }

    document.getElementById("result").classList.remove("d-none");
    document.getElementById("result").innerHTML = 
      "<b>Car Price:</b> ₹" + price.toLocaleString() + "<br>" +
      "<b>Loan Amount:</b> ₹" + loanAmount.toLocaleString() + "<br>" +
      "<b>Interest Rate:</b> " + interestRate + "% p.a.<br>" +
      "<b>Monthly EMI:</b> ₹" + emi.toFixed(2).toLocaleString() + "<br>" +
      "<b>Total Payable:</b> ₹" + (emi * months).toFixed(2).toLocaleString();
}
</script>

</body>
</html>
