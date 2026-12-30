
<?php

include "connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $alumni_id = (int)$_POST['alumni_id'];
    $event_id = (int)$_POST['event_id'];
    $registration_date = date("Y-m-d");
    $attendance_status = "Registered";

    $stmt = $conn->prepare(
        "INSERT INTO event_registration
        (alumni_id, event_id, registration_date, attendance_status)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iiss",
        $alumni_id,
        $event_id,
        $registration_date,
        $attendance_status
    );

    if ($stmt->execute()) {

        $message = "Alumni registered for event successfully!";

    } else {

        if ($stmt->errno == 1062) {
            $message = "This alumnus is already registered for this event.";
        } else {
            $message = "Error: " . $stmt->error;
        }

    }

    $stmt->close();

}


// Get alumni records

$alumniList = $conn->query(
    "SELECT alumni_id, full_name, registration_no
     FROM alumni
     ORDER BY full_name"
);


// Get events

$eventList = $conn->query(
    "SELECT event_id, event_name, event_date
     FROM events
     ORDER BY event_date"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Alumni for Event</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body {
            background: #f4f6fc;
            font-family: Arial, sans-serif;
        }

        .registration-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .registration-container h1 {
            text-align: center;
            color: #243b80;
        }

        .registration-container label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        .registration-container select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .registration-container button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #243b80;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .message {
            text-align: center;
            color: green;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="registration-container">

    <h1>Alumni Event Registration</h1>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Select Alumni</label>

        <select name="alumni_id" required>

            <option value="">Choose Alumni</option>

            <?php while ($person = $alumniList->fetch_assoc()) { ?>

                <option value="<?php echo $person['alumni_id']; ?>">

                    <?php
                    echo htmlspecialchars(
                        $person['full_name'] .
                        " (" . $person['registration_no'] . ")"
                    );
                    ?>

                </option>

            <?php } ?>

        </select>


        <label>Select Event</label>

        <select name="event_id" required>

            <option value="">Choose Event</option>

            <?php while ($event = $eventList->fetch_assoc()) { ?>

                <option value="<?php echo $event['event_id']; ?>">

                    <?php
                    echo htmlspecialchars(
                        $event['event_name'] .
                        " - " . $event['event_date']
                    );
                    ?>

                </option>

            <?php } ?>

        </select>


        <button type="submit">
            Register for Event
        </button>

    </form>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>

</html>

<?php
$conn->close();
?>
