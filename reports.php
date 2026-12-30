
<?php
include "connection.php";

// Total alumni
$totalAlumni = $conn->query(
    "SELECT COUNT(*) AS total FROM alumni"
)->fetch_assoc()['total'];

// Total employed alumni
$totalEmployed = $conn->query(
    "SELECT COUNT(DISTINCT alumni_id) AS total
     FROM employment
     WHERE currently_employed = 1"
)->fetch_assoc()['total'];

// Total events
$totalEvents = $conn->query(
    "SELECT COUNT(*) AS total FROM events"
)->fetch_assoc()['total'];

// Alumni report
$sql = "SELECT
            a.full_name,
            a.registration_no,
            a.email,
            a.phone,
            a.graduation_year,
            p.program_name,
            d.department_name,
            COALESCE(
                GROUP_CONCAT(DISTINCT e.company_name SEPARATOR ', '),
                'Not Available'
            ) AS companies
        FROM alumni a
        INNER JOIN programs p
            ON a.program_id = p.program_id
        INNER JOIN departments d
            ON p.department_id = d.department_id
        LEFT JOIN employment e
            ON a.alumni_id = e.alumni_id
        GROUP BY
            a.alumni_id,
            a.full_name,
            a.registration_no,
            a.email,
            a.phone,
            a.graduation_year,
            p.program_name,
            d.department_name
        ORDER BY a.full_name";

$result = $conn->query($sql);

if (!$result) {
    die("Report error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Alumni Reports</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4fa;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #263b80;
            text-align: center;
        }

        .stats {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin: 25px 0;
        }

        .card {
            flex: 1;
            min-width: 150px;
            background: #263b80;
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .card h2 {
            font-size: 30px;
            margin: 10px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #263b80;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f4fa;
        }

        .buttons {
            margin: 20px 0;
        }

        .buttons a,
        .buttons button {
            display: inline-block;
            padding: 10px 15px;
            background: #263b80;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            margin-right: 8px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
            }

            .buttons {
                display: none;
            }

            .card {
                background: white;
                color: black;
                border: 1px solid #333;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Alumni Database Management System</h1>

    <h2>Alumni Management Report</h2>

    <div class="stats">

        <div class="card">
            <h2><?php echo (int)$totalAlumni; ?></h2>
            <p>Total Alumni</p>
        </div>

        <div class="card">
            <h2><?php echo (int)$totalEmployed; ?></h2>
            <p>Currently Employed</p>
        </div>

        <div class="card">
            <h2><?php echo (int)$totalEvents; ?></h2>
            <p>Total Events</p>
        </div>

    </div>

    <div class="buttons">

        <a href="dashboard.php">Dashboard</a>

        <button onclick="window.print()">
            Print Report
        </button>

    </div>

    <h2>Alumni Details</h2>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Name</th>
                <th>Registration No.</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Graduation Year</th>
                <th>Program</th>
                <th>Department</th>
                <th>Company</th>
            </tr>

            <?php if ($result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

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
                            <?php echo htmlspecialchars($row['phone'] ?? ''); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['graduation_year']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['program_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['department_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['companies']); ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8">No alumni records found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>
