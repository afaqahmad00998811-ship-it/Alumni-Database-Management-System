
<?php
include "connection.php";

// 1. Dashboard statistics
$totalAlumni = $conn->query(
    "SELECT COUNT(*) AS total FROM alumni"
)->fetch_assoc()['total'];

$totalDepartments = $conn->query(
    "SELECT COUNT(*) AS total FROM departments"
)->fetch_assoc()['total'];

$totalPrograms = $conn->query(
    "SELECT COUNT(*) AS total FROM programs"
)->fetch_assoc()['total'];

$totalEvents = $conn->query(
    "SELECT COUNT(*) AS total FROM events"
)->fetch_assoc()['total'];

// 2. Recent alumni
$recentAlumni = $conn->query("
    SELECT a.full_name,
           a.registration_no,
           a.email,
           p.program_name
    FROM alumni a
    INNER JOIN programs p
        ON a.program_id = p.program_id
    ORDER BY a.alumni_id DESC
    LIMIT 5
");

// 3. Alumni by department chart
$departmentQuery = $conn->query("
    SELECT
        d.department_name,
        COUNT(a.alumni_id) AS total
    FROM departments d
    LEFT JOIN programs p
        ON d.department_id = p.department_id
    LEFT JOIN alumni a
        ON p.program_id = a.program_id
    GROUP BY d.department_id, d.department_name
    ORDER BY d.department_name
");

$departmentLabels = [];
$departmentTotals = [];

while ($row = $departmentQuery->fetch_assoc()) {
    $departmentLabels[] = $row['department_name'];
    $departmentTotals[] = (int)$row['total'];
}

// 4. Employment statistics
$employmentQuery = $conn->query("
    SELECT COUNT(DISTINCT alumni_id) AS total
    FROM employment
    WHERE currently_employed = 1
");

$totalEmployed = (int)$employmentQuery->fetch_assoc()['total'];

$totalNotEmployed = max(
    0,
    (int)$totalAlumni - $totalEmployed
);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Alumni Management Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f3f8;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #202d62;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            overflow-y: auto;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 21px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin: 7px 0;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #40549b;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #263b80;
            margin-bottom: 8px;
        }

        .header p {
            color: #666;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
            border-left: 5px solid #5268c9;
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .card h2 {
            color: #263b80;
            font-size: 30px;
        }

        .section {
            background: white;
            padding: 22px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        }

        .section h2 {
            color: #263b80;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #263b80;
            color: white;
        }

        tr:hover {
            background: #f5f6fb;
        }

        .charts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
        }

        .chart-box {
            background: white;
            padding: 22px;
            border-radius: 10px;
            min-width: 0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        }

        .chart-box h2 {
            color: #263b80;
            font-size: 19px;
            margin-bottom: 20px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .view-link {
            display: inline-block;
            background: #263b80;
            color: white;
            padding: 9px 14px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .charts {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>Alumni System</h2>

    <a href="dashboard.php">Dashboard</a>

  <a href="index.php">Home</a>

    <a href="add_alumni.php">Add Alumni</a>

    <a href="alumni_list.php">Alumni List</a>

    <a href="employment_list.php">Employment</a>

    <a href="events_list.php">Events</a>

    <a href="register_event.php">Register for Event</a>

    <a href="event_registrations_list.php">
        Event Registrations
    </a>

    <a href="reports.php">Reports</a>

</div>

<!-- MAIN CONTENT -->

<div class="main">

    <div class="header">

        <h1>Dashboard</h1>

        <p>
            Welcome to Alumni Database Management System.
        </p>

    </div>

    <!-- STATISTICS -->

    <div class="stats">

        <div class="card">
            <h3>Total Alumni</h3>
            <h2><?php echo (int)$totalAlumni; ?></h2>
        </div>

        <div class="card">
            <h3>Departments</h3>
            <h2><?php echo (int)$totalDepartments; ?></h2>
        </div>

        <div class="card">
            <h3>Programs</h3>
            <h2><?php echo (int)$totalPrograms; ?></h2>
        </div>

        <div class="card">
            <h3>Events</h3>
            <h2><?php echo (int)$totalEvents; ?></h2>
        </div>

    </div>

    <!-- RECENT ALUMNI -->

    <div class="section">

        <h2>Recent Alumni</h2>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>Name</th>
                    <th>Registration No.</th>
                    <th>Email</th>
                    <th>Program</th>
                </tr>

                <?php if ($recentAlumni && $recentAlumni->num_rows > 0) { ?>

                    <?php while ($row = $recentAlumni->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row['full_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['registration_no']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['program_name']); ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="4">No alumni records found.</td>
                    </tr>

                <?php } ?>

            </table>

        </div>

        <a href="alumni_list.php" class="view-link">
            View All Alumni
        </a>

    </div>

    <!-- CHARTS -->

    <div class="charts">

        <div class="chart-box">

            <h2>Alumni by Department</h2>

            <div class="chart-container">
                <canvas id="departmentChart"></canvas>
            </div>

        </div>

        <div class="chart-box">

            <h2>Employment Status</h2>

            <div class="chart-container">
                <canvas id="employmentChart"></canvas>
            </div>

        </div>

    </div>

</div>

<!-- CHART JAVASCRIPT -->

<script>

const departmentLabels =
    <?php echo json_encode($departmentLabels); ?>;

const departmentTotals =
    <?php echo json_encode($departmentTotals); ?>;

// Department bar chart

new Chart(document.getElementById('departmentChart'), {

    type: 'bar',

    data: {

        labels: departmentLabels,

        datasets: [{

            label: 'Number of Alumni',

            data: departmentTotals,

            backgroundColor: '#5268c9',

            borderRadius: 6

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {

                beginAtZero: true,

                ticks: {
                    precision: 0
                }

            }

        }

    }

});

// Employment doughnut chart

new Chart(document.getElementById('employmentChart'), {

    type: 'doughnut',

    data: {

        labels: ['Employed', 'Not Employed'],

        datasets: [{

            data: [
                <?php echo $totalEmployed; ?>,
                <?php echo $totalNotEmployed; ?>
            ],

            backgroundColor: [
                '#36a879',
                '#e6a23c'
            ]

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false

    }

});

</script>

</body>

</html>
