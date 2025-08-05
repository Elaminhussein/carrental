<?php
session_start();
include('includes/config.php');

if (isset($_POST['submit'])) {
  // Sanitize input
  $car_name = trim($_POST['car_name']);
  $from_date = trim($_POST['from_date']);
  $to_date = trim($_POST['to_date']);

  // Calculate number of days
  $start_date = new DateTime($from_date);
  $end_date = new DateTime($to_date);
  $interval = $start_date->diff($end_date);
  $days = $interval->days;
  if ($days == 0) $days = 1;

  // Fetch price per day from DB
  $sql = "SELECT PricePerDay FROM tblvehicles WHERE VehiclesTitle = :car_name LIMIT 1";
  $stmt = $dbh->prepare($sql);
  $stmt->bindParam(':car_name', $car_name, PDO::PARAM_STR);
  $stmt->execute();

  if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $price_per_day = $row['PricePerDay'];
    $amount = $days * $price_per_day;
  } else {
    die("Error: Car not found or price not set in database.");
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Confirm Payment</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
    }
    .container {
      width: 400px;
      margin: 50px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
    }
    input[type="text"], input[type="tel"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type="submit"] {
      background-color: green;
      color: white;
      padding: 10px;
      border: none;
      width: 100%;
      border-radius: 5px;
      cursor: pointer;
    }
    h2 {
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Payment Form</h2>
    <form action="stk_push.php" method="post">
      <p><strong>Car:</strong> <?php echo htmlentities($car_name); ?></p>
      <p><strong>From:</strong> <?php echo htmlentities($from_date); ?></p>
      <p><strong>To:</strong> <?php echo htmlentities($to_date); ?></p>
      <p><strong>Days:</strong> <?php echo $days; ?></p>
      <p><strong>Price/Day:</strong> KES <?php echo number_format($price_per_day); ?></p>
      <p><strong>Total Amount:</strong> <span style="color:blue; font-weight:bold;">KES <?php echo number_format($amount); ?></span></p>

      <!-- Hidden fields to pass data -->
      <input type="hidden" name="amount" value="<?php echo $amount; ?>">
      <input type="hidden" name="car_name" value="<?php echo htmlentities($car_name); ?>">
      <input type="hidden" name="from_date" value="<?php echo htmlentities($from_date); ?>">
      <input type="hidden" name="to_date" value="<?php echo htmlentities($to_date); ?>">

      <!-- Phone input -->
      <label>Enter M-Pesa Phone Number:</label>
      <input type="tel" name="phone" placeholder="2547XXXXXXXX" pattern="2547[0-9]{8}" required>

      <input type="submit" value="Confirm & Pay Now">
    </form>
  </div>
</body>
</html>
