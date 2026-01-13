<!DOCTYPE html>
<html>
<head>
<title>SCM KPI Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-dark text-white">

<?php
include 'db.php';

function status($v){
    if($v==0) return "<span class='badge bg-success'>OK</span>";
    else return "<span class='badge bg-danger'>ISSUE</span>";
}

$q=mysqli_query($conn,"SELECT * FROM kpi_data ORDER BY date DESC");

$weekly = mysqli_query($conn,"
SELECT 
DATE(date) as day,
SUM(safety) as safety,
SUM(quality) as quality,
SUM(productivity) as productivity,
SUM(cost) as cost,
SUM(delivery) as delivery,
SUM(moral) as moral
FROM kpi_data
WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
GROUP BY day
ORDER BY day
");

$days=[]; $safety=[]; $quality=[]; $productivity=[]; $cost=[]; $delivery=[]; $moral=[];

while($w=mysqli_fetch_assoc($weekly)){
    $days[]=$w['day'];
    $safety[]=$w['safety'];
    $quality[]=$w['quality'];
    $productivity[]=$w['productivity'];
    $cost[]=$w['cost'];
    $delivery[]=$w['delivery'];
    $moral[]=$w['moral'];
}
?>

<div class="container mt-4">

<h3 class="text-center mb-4">🏭 SCM Daily KPI Dashboard (DWM)</h3>

<div class="card shadow mb-4">
<div class="card-body">

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>Date</th>
<th>Safety</th>
<th>Quality</th>
<th>Productivity</th>
<th>Cost</th>
<th>Delivery</th>
<th>Moral</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo status($row['safety']); ?></td>
<td><?php echo status($row['quality']); ?></td>
<td><?php echo status($row['productivity']); ?></td>
<td><?php echo status($row['cost']); ?></td>
<td><?php echo status($row['delivery']); ?></td>
<td><?php echo status($row['moral']); ?></td>
</tr>
<?php } ?>

</table>

</div>
</div>

<div class="card shadow"><div class="card shadow mb-4">
<div class="card-body bg-light text-dark">

<h5>🔴 Open KPI Action Plans</h5>

<table class="table table-bordered">
<tr class="table-danger">
<th>KPI</th>
<th>Root Cause</th>
<th>Action Plan</th>
<th>Owner</th>
<th>Target Date</th>
<th>Status</th>
</tr>

<?php
$a = mysqli_query($conn,"SELECT * FROM kpi_actions WHERE status='Open'");
while($r = mysqli_fetch_assoc($a)){
echo "<tr>
<td>$r[kpi_type]</td>
<td>$r[root_cause]</td>
<td>$r[action_plan]</td>
<td>$r[owner]</td>
<td>$r[target_date]</td>
<td>$r[status]</td>
</tr>";
}
?>

</table>

<a href='action.php' class='btn btn-danger'>➕ Add New Action</a>

</div>
</div>

<div class="card-body bg-white">
<h5 class="text-center text-dark">📊 Weekly KPI Trend</h5>
<canvas id="kpiChart"></canvas>
</div>
</div>

</div>

<script>
const ctx = document.getElementById('kpiChart');

new Chart(ctx, {
type: 'line',
data: {
labels: <?php echo json_encode($days); ?>,
datasets: [
{ label:'Safety', data: <?php echo json_encode($safety); ?> },
{ label:'Quality', data: <?php echo json_encode($quality); ?> },
{ label:'Productivity', data: <?php echo json_encode($productivity); ?> },
{ label:'Cost', data: <?php echo json_encode($cost); ?> },
{ label:'Delivery', data: <?php echo json_encode($delivery); ?> },
{ label:'Moral', data: <?php echo json_encode($moral); ?> }
]
}
});
</script>

</body>
</html>
