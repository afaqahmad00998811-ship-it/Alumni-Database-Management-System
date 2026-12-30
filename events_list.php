
<?php

include "connection.php";

// Get all events from database

$sql = "SELECT *
        FROM events
        ORDER BY event_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>All Events</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body {
            background: #f4f6fc;
            font-family: Arial, sans-serif;
        }

        .events-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .events-container h1 {
            color: #243b80;
            text-align: center;
        }

        .events-container table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .events-container th {
            background: #243b80;
            color: white;
            padding: 13px;
            text-align: left;
        }

        .events-container td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .events-container tr:hover {
            background: #f2f5ff;
        }

        .add-event {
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

<div class="events-container">

    <h1>All University Events</h1>

    <p>Alumni Database Management System</p>

    <br>

    <a href="add_event.php" class="add-event">
        + Add New Event
    </a>

    <br><br>

    <table>

        <tr>

            <th>Event ID</th>
            <th>Event Name</th>
            <th>Description</th>
            <th>Event Date</th>
            <th>Location</th>

        </tr>

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row['event_id']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['event_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['event_date']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['location'] ?? ''); ?>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>

                <td colspan="5">
                    No events found.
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
