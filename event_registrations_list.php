
<?php
include "connection.php";

// Search functionality
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Fetch event registrations
$sql = "SELECT
            er.registration_id,
            er.registration_date,
            er.attendance_status,
            a.full_name,
            a.registration_no,
            e.event_name,
            e.event_date
        FROM event_registration er
        INNER JOIN alumni a
            ON er.alumni_id = a.alumni_id
        INNER JOIN events e
            ON er.event_id = e.event_id
        WHERE a.full_name LIKE ?
           OR a.registration_no LIKE ?
           OR e.event_name LIKE ?
        ORDER BY er.registration_id DESC";

$stmt = $conn->prepare($sql);

$searchValue = "%" . $search . "%";

$stmt->bind_param(
    "sss",
    $searchValue,
    $searchValue,
    $searchValue
);

$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Event Registrations</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 95%;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h1 {
            color: #263b80;
            text-align: center;
        }

        .links {
            margin-bottom: 20px;
        }

        .links a {
            text-decoration: none;
            background: #263b80;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin-right: 8px;
            display: inline-block;
        }

        .search-form {
            margin-bottom: 20px;
        }

        .search-form input {
            padding: 10px;
            width: 250px;
            max-width: 90%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 9px 14px;
            background: #263b80;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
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

        select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .update-form {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .no-records {
            text-align: center;
            color: #777;
        }

        @media (max-width: 700px) {
            .container {
                width: auto;
                padding: 12px;
            }

            .update-form {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Event Registrations</h1>

    <div class="links">
        <a href="dashboard.php">Dashboard</a>

        <a href="register_event.php">
            Register Alumni for Event
        </a>
    </div>

    <!-- Search Form -->

    <form method="GET"
          action="event_registrations_list.php"
          class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search alumni or event..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

        <a href="event_registrations_list.php">
            Show All
        </a>

    </form>

    <!-- Registration Table -->

    <div class="table-wrapper">

        <table>

            <tr>
                <th>ID</th>
                <th>Alumni Name</th>
                <th>Registration No.</th>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Registration Date</th>
                <th>Attendance Status</th>
                <th>Update Status</th>
            </tr>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo (int)$row['registration_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['registration_no']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['event_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['event_date']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['registration_date']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['attendance_status']); ?>
                        </td>

                        <td>

                            <form
                                method="POST"
                                action="update_attendance.php"
                                class="update-form"
                            >

                                <input
                                    type="hidden"
                                    name="registration_id"
                                    value="<?php echo (int)$row['registration_id']; ?>"
                                >

                                <select name="attendance_status" required>

                                    <option value="Registered"
                                        <?php
                                        if ($row['attendance_status'] == 'Registered') {
                                            echo 'selected';
                                        }
                                        ?>>
                                        Registered
                                    </option>

                                    <option value="Attended"
                                        <?php
                                        if ($row['attendance_status'] == 'Attended') {
                                            echo 'selected';
                                        }
                                        ?>>
                                        Attended
                                    </option>

                                    <option value="Absent"
                                        <?php
                                        if ($row['attendance_status'] == 'Absent') {
                                            echo 'selected';
                                        }
                                        ?>>
                                        Absent
                                    </option>

                                </select>

                                <button type="submit">
                                    Update
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" class="no-records">
                        No event registrations found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>

</html>

<?php
$stmt->close();
$conn->close();
?>
