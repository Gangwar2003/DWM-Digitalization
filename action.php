<!DOCTYPE html>
<html>
<head>
<title>KPI Action Plan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<div class="card shadow p-4">

<h4>🔴 KPI Root Cause & Action</h4>

<form method="post">
<select name="kpi_type" class="form-control mb-2" required>
<option>Safety</option>
<option>Quality</option>
<option>Productivity</option>
<option>Cost</option>
<option>Delivery</option>
<option>Moral</option>
</select>

<input type="date" name="action_date" class="form-control mb-2" required>
<textarea name="root_cause" class="form-control mb-2" placeholder="Root Cause" required></textarea>
<textarea name="action_plan" class="form-control mb-2" placeholder="Action Plan" required></textarea>
<input type="text" name="owner" class="form-control mb-2" placeholder="Owner" required>
<input type="date" name="target_date" class="form-control mb-2" required>

<button name="save" class="btn btn-danger w-100">Save Action</button>
</form>

<?php
include 'db.php';
if(isset($_POST['save'])){
mysqli_query($conn,"INSERT INTO kpi_actions(kpi_type,action_date,root_cause,action_plan,owner,target_date)
VALUES('$_POST[kpi_type]','$_POST[action_date]','$_POST[root_cause]','$_POST[action_plan]','$_POST[owner]','$_POST[target_date]')");
echo "<div class='alert alert-success mt-2'>Action Added</div>";
}
?>

</div>
</div>

</body>
</html>
