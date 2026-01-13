<!DOCTYPE html>
<html>
<head>
<title>KPI Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow p-4">
<h4 class="text-center mb-3">KPI System Login</h4>

<form method="post">
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button name="login" class="btn btn-primary w-100">Login</button>
</form>

<?php
session_start();
include 'db.php';
if(isset($_POST['login'])){
$email=$_POST['email'];
$pass=$_POST['password'];
$q=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
if(mysqli_num_rows($q)>0){
$row=mysqli_fetch_assoc($q);
$_SESSION['user_id']=$row['id'];
header("Location: dashboard.php");
}else{
echo "<p class='text-danger mt-3'>Invalid Login</p>";
}
}
?>

</div>
</div>
</div>
</div>

</body>
</html>
