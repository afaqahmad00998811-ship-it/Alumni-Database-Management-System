
<?php

include "connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $father_name = trim($_POST['father_name']);
    $registration_no = trim($_POST['registration_no']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $graduation_year = $_POST['graduation_year'];
    $program_id = $_POST['program_id'];

    $stmt = $conn->prepare(
        "INSERT INTO alumni
        (full_name, father_name, registration_no,
        email, phone, gender, graduation_year, program_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssii",
        $full_name,
        $father_name,
        $registration_no,
        $email,
        $phone,
        $gender,
        $graduation_year,
        $program_id
    );

    if ($stmt->execute()) {
        $message = "Alumni added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$programs = $conn->query(
    "SELECT program_id, program_name FROM programs"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h1>Add New Alumni</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" action="">

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Father Name</label>
        <input type="text" name="father_name">

        <label>Registration Number</label>
        <input type="text" name="registration_no" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="phone">

        <label>Gender</label>
        <select name="gender">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label>Graduation Year</label>
        <input type="number" name="graduation_year"
               min="1901" max="2155" required>

        <label>Degree Program</label>
        <select name="program_id" required>
            <option value="">Select Program</option>

            <?php while ($row = $programs->fetch_assoc()) { ?>
                <option value="<?php echo $row['program_id']; ?>">
                    <?php echo htmlspecialchars($row['program_name']); ?>
                </option>
            <?php } ?>

        </select>

        <button type="submit">Save Alumni</button>

    </form>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
