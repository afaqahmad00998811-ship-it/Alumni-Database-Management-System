
<?php

include "connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $alumni_id = (int)$_POST['alumni_id'];
    $company_name = trim($_POST['company_name']);
    $job_title = trim($_POST['job_title']);
    $employment_type = $_POST['employment_type'];
    $location = trim($_POST['location']);
    $start_date = $_POST['start_date'];
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : NULL;
    $currently_employed = isset($_POST['currently_employed']) ? 1 : 0;

    if ($currently_employed == 1) {
        $end_date = NULL;
    }

    $stmt = $conn->prepare(
        "INSERT INTO employment
        (alumni_id, company_name, job_title, employment_type,
         location, start_date, end_date, currently_employed)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "issssssi",
        $alumni_id,
        $company_name,
        $job_title,
        $employment_type,
        $location,
        $start_date,
        $end_date,
        $currently_employed
    );

    if ($stmt->execute()) {
        $message = "Employment information added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Get alumni for dropdown
$alumniList = $conn->query(
    "SELECT alumni_id, full_name, registration_no
     FROM alumni
     ORDER BY full_name"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Employment</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .employment-container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .employment-container h1 {
            color: #243b80;
            text-align: center;
        }

        .employment-container label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .employment-container input,
        .employment-container select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .employment-container button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            background: #243b80;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .employment-message {
            color: green;
            text-align: center;
        }

    </style>

</head>

<body>

<div class="employment-container">

    <h1>Add Employment Information</h1>

    <p class="employment-message">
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


        <label>Company Name</label>

        <input type="text" name="company_name" required>


        <label>Job Title</label>

        <input type="text" name="job_title">


        <label>Employment Type</label>

        <select name="employment_type" required>

            <option value="">Select Type</option>
            <option value="Full-time">Full-time</option>
            <option value="Part-time">Part-time</option>
            <option value="Self-employed">Self-employed</option>
            <option value="Internship">Internship</option>

        </select>


        <label>Location</label>

        <input type="text" name="location">


        <label>Start Date</label>

        <input type="date" name="start_date" required>


        <label>End Date</label>

        <input type="date" name="end_date">


        <label>
            <input
                type="checkbox"
                name="currently_employed"
                value="1"
                style="width:auto;"
            >
            Currently Employed
        </label>


        <button type="submit">
            Save Employment Information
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
