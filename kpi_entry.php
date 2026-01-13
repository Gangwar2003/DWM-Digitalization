<!DOCTYPE html>
<html>
<head>
<title>Daily KPI Entry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php
session_start();

if($_SESSION['role'] != 'supervisor'){
    die("<h4 class='text-danger text-center mt-5'>Access Denied. Only authorized supervisors can enter KPI.</h4>");
}

include 'db.php';
?>


<div class="container mt-4">
<div class="card shadow p-4">

<h3 class="text-center mb-4">📋 Daily SCM KPI Entry</h3>

<form method="post">
<div class="row">

<div class="col-md-4 mb-3">
<label>Date</label>
<input type="date" name="date" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Safety (0=OK,1=Issue)</label>
<input type="number" name="safety" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Quality</label>
<input type="number" name="quality" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Productivity</label>
<input type="number" name="productivity" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Cost</label>
<input type="number" name="cost" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Delivery</label>
<input type="number" name="delivery" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Moral</label>
<input type="number" name="moral" class="form-control" required>
</div>

</div>

<button name="save" class="btn btn-success w-100 mt-3">Submit KPI</button>

</form>

<?php 
if(isset($_POST['save'])){
$uid=$_SESSION['user_id'];

mysqli_query($conn,"INSERT INTO kpi_data(user_id,date,safety,quality,productivity,cost,delivery,moral)
VALUES('$uid','$_POST[date]','$_POST[safety]','$_POST[quality]','$_POST[productivity]','$_POST[cost]','$_POST[delivery]','$_POST[moral]')");

echo "<div class='alert alert-success mt-3'>KPI Saved Successfully</div>";
}
?>

</div>
</div>

</body>
</html>
