
<?php

include "connection.php";

// Get all employment records with alumni names

$sql = "SELECT
            employment.employment_id,
            alumni.full_name,
            alumni.registration_no,
            employment.company_name,
            employment.job_title,
            employment.employment_type,
            employment.location,
            employment.start_date,
            employment.end_date,
            employment.currently_employed
        FROM employment
        INNER JOIN alumni
        ON employment.alumni_id = alumni.alumni_id
        ORDER BY employment.employment_id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employment Records</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body {
            background: #f4f6fc;
            font-family: Arial, sans-serif;
        }

        .employment-list {
            max-width: 1200px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .employment-list h1 {
            color: #243b80;
            text-align: center;
        }

        .employment-list table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .employment-list th {
            background: #243b80;
            color: white;
            padding: 12px;
            text-align: left;
        }

        .employment-list td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .employment-list tr:hover {
            background: #f2f5ff;
        }

        .status {
            color: green;
            font-weight: bold;
        }

        .add-button {
            display: inline-block;
            padding: 11px 18px;
            background: #5145cd;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #243b80;
            text-decoration: none;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="employment-list">

    <h1>All Employment Records</h1>

    <p>Alumni Database Management System</p>

    <br>

    <a href="add_employment.php" class="add-button">
        + Add Employment
    </a>

    <br><br>

    <table>

        <tr>

            <th>ID</th>
            <th>Alumni Name</th>
            <th>Registration No</th>
            <th>Company</th>
            <th>Job Title</th>
            <th>Employment Type</th>
            <th>Location</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>

        </tr>

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row['employment_id']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['full_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['registration_no']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['company_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['job_title'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['employment_type'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['location'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['start_date'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['end_date'] ?? 'Not specified'); ?>
                    </td>

                    <td class="status">

                        <?php
                        echo $row['currently_employed']
                            ? "Currently Employed"
                            : "Not Currently Employed";
                        ?>

                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="10">
                    No employment records found.
                </td>
            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="dashboard.php" class="back-link">
        Back to Dashboard
    </a>

</div>

</body>

</html>

<?php
$conn->close();
?>
