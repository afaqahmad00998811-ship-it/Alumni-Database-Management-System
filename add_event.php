
<?php

include "connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $event_name = trim($_POST['event_name']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);

    $stmt = $conn->prepare(
        "INSERT INTO events
        (event_name, description, event_date, location)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $event_name,
        $description,
        $event_date,
        $location
    );

    if ($stmt->execute()) {

        $message = "Event added successfully!";

    } else {

        $message = "Error: " . $stmt->error;

    }

    $stmt->close();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add New Event</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body {
            background: #f4f6fc;
            font-family: Arial, sans-serif;
        }

        .event-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .event-container h1 {
            text-align: center;
            color: #243b80;
        }

        .event-container label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .event-container input,
        .event-container textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .event-container textarea {
            height: 100px;
            resize: vertical;
        }

        .event-container button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            background: #243b80;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .message {
            text-align: center;
            color: green;
        }

    </style>

</head>

<body>

<div class="event-container">

    <h1>Add New Event</h1>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Event Name</label>

        <input
            type="text"
            name="event_name"
            placeholder="Enter event name"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            placeholder="Enter event description"
        ></textarea>

        <label>Event Date</label>

        <input
            type="date"
            name="event_date"
            required
        >

        <label>Event Location</label>

        <input
            type="text"
            name="location"
            placeholder="Enter event location"
        >

        <button type="submit">
            Save Event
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
