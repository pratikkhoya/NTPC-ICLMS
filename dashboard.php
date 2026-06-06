<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>ICLMS Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div style="margin-left: 260px; padding: 20px;">

    <h3>Welcome, <?php echo $_SESSION['name']; ?></h3>

    <!-- ================= KPI CARDS ================= -->
    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Total Mines</h5>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM mines");
                    $row = mysqli_fetch_assoc($res);
                    echo "<h3>".$row['total']."</h3>";
                    ?>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Land Records</h5>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM land_acquisition");
                    $row = mysqli_fetch_assoc($res);
                    echo "<h3>".$row['total']."</h3>";
                    ?>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Environment</h5>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM environmental_clearances");
                    $row = mysqli_fetch_assoc($res);
                    echo "<h3>".$row['total']."</h3>";
                    ?>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5>Contractors</h5>
                    <?php
                    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM contractors");
                    $row = mysqli_fetch_assoc($res);
                    echo "<h3>".$row['total']."</h3>";
                    ?>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= MINE CHART ================= -->
    <div class="mt-5">
        <h4>Mine Production Overview</h4>
        <canvas id="productionChart"></canvas>
    </div>

    <!-- ================= LAND CHART ================= -->
    <div class="mt-5">
        <h4>Land Acquisition Overview</h4>
        <canvas id="landChart"></canvas>
    </div>

    <!-- ================= PRODUCTION LOGS CHART (NEW FIXED ONE) ================= -->
    <div class="mt-5">
        <h4>Production Overview (From Production Logs)</h4>
        <canvas id="prodChart"></canvas>
    </div>

</div>

<?php
// ================= MINE DATA =================
$mineResult = mysqli_query($conn, "SELECT mine_name, production_target, current_output FROM mines");

$mineNames = [];
$targets = [];
$outputs = [];

while($row = mysqli_fetch_assoc($mineResult)){
    $mineNames[] = $row['mine_name'];
    $targets[] = (int)$row['production_target'];
    $outputs[] = (int)$row['current_output'];
}

// ================= LAND DATA =================
$landResult = mysqli_query($conn, "
SELECT l.*, m.mine_name 
FROM land_acquisition l
JOIN mines m ON l.mine_id = m.id
");

$labels = [];
$totalLand = [];
$acquiredLand = [];

while($row = mysqli_fetch_assoc($landResult)){
    $labels[] = $row['mine_name'] . " - " . $row['village_name'];
    $totalLand[] = (float)$row['total_land'];
    $acquiredLand[] = (float)$row['acquired_land'];
}

// ================= PRODUCTION LOGS DATA (REAL CONNECTION TO add_production) =================
$prodResult = mysqli_query($conn, "
SELECT 
    m.mine_name,
    SUM(p.target_output) AS total_target,
    SUM(p.actual_output) AS total_actual
FROM production_logs p
JOIN mines m ON p.mine_id = m.id
GROUP BY p.mine_id
");

$prodNames = [];
$prodTargets = [];
$prodActuals = [];

while($row = mysqli_fetch_assoc($prodResult)){
    $prodNames[] = $row['mine_name'];
    $prodTargets[] = (int)$row['total_target'];
    $prodActuals[] = (int)$row['total_actual'];
}
?>

<!-- ================= CHART JS ================= -->
<script>

// ===== MINE CHART =====
new Chart(document.getElementById('productionChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($mineNames) ?>,
        datasets: [
            {
                label: 'Target Production',
                data: <?= json_encode($targets) ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.5)'
            },
            {
                label: 'Actual Output',
                data: <?= json_encode($outputs) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.5)'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// ===== LAND CHART =====
new Chart(document.getElementById('landChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {
                label: 'Total Land',
                data: <?= json_encode($totalLand) ?>,
                backgroundColor: 'rgba(255, 206, 86, 0.5)'
            },
            {
                label: 'Acquired Land',
                data: <?= json_encode($acquiredLand) ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.5)'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// ===== PRODUCTION LOGS CHART (FIXED CONNECTION) =====
new Chart(document.getElementById('prodChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($prodNames) ?>,
        datasets: [
            {
                label: 'Target Output',
                data: <?= json_encode($prodTargets) ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.5)'
            },
            {
                label: 'Actual Output',
                data: <?= json_encode($prodActuals) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.5)'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>

</body>
</html>