
<?php

include "connection.php";

$message = "";

// Get alumni ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid alumni ID.");
}

$id = (int) $_GET['id'];

// Update record
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $father_name = trim($_POST['father_name']);
    $registration_no = trim($_POST['registration_no']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $graduation_year = (int) $_POST['graduation_year'];
    $program_id = (int) $_POST['program_id'];

    $stmt = $conn->prepare(
        "UPDATE alumni SET
        full_name = ?,
        father_name = ?,
        registration_no = ?,
        email = ?,
        phone = ?,
        gender = ?,
        graduation_year = ?,
        program_id = ?
        WHERE alumni_id = ?"
    );

    $stmt->bind_param(
        "ssssssiii",
        $full_name,
        $father_name,
        $registration_no,
        $email,
        $phone,
        $gender,
        $graduation_year,
        $program_id,
        $id
    );

    if ($stmt->execute()) {
        header("Location: alumni_list.php");
        exit;
    } else {
        $message = "Update failed: " . $stmt->error;
    }

    $stmt->close();
}

// Get existing alumni details
$stmt = $conn->prepare(
    "SELECT * FROM alumni WHERE alumni_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$alumni = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$alumni) {
    die("Alumni record not found.");
}

// Get programs
$programs = $conn->query(
    "SELECT * FROM programs"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Alumni</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h1>Edit Alumni Information</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="full_name"
        value="<?php echo htmlspecialchars($alumni['full_name']); ?>"
        required>

        <label>Father Name</label>
        <input type="text" name="father_name"
        value="<?php echo htmlspecialchars($alumni['father_name'] ?? ''); ?>">

        <label>Registration Number</label>
        <input type="text" name="registration_no"
        value="<?php echo htmlspecialchars($alumni['registration_no']); ?>"
        required>

        <label>Email</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($alumni['email']); ?>"
        required>

        <label>Phone</label>
        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($alumni['phone'] ?? ''); ?>">

        <label>Gender</label>
        <select name="gender">

            <option value="Male"
            <?php if ($alumni['gender'] == 'Male') echo 'selected'; ?>>
                Male
            </option>

            <option value="Female"
            <?php if ($alumni['gender'] == 'Female') echo 'selected'; ?>>
                Female
            </option>

            <option value="Other"
            <?php if ($alumni['gender'] == 'Other') echo 'selected'; ?>>
                Other
            </option>

        </select>

        <label>Graduation Year</label>
        <input type="number" name="graduation_year"
        value="<?php echo htmlspecialchars($alumni['graduation_year']); ?>"
        min="1901" max="2155" required>

        <label>Degree Program</label>

        <select name="program_id" required>

            <?php while ($program = $programs->fetch_assoc()) { ?>

                <option value="<?php echo $program['program_id']; ?>"
                <?php if ($alumni['program_id'] == $program['program_id']) echo 'selected'; ?>>

                    <?php echo htmlspecialchars($program['program_name']); ?>

                </option>

            <?php } ?>

        </select>

        <button type="submit">Update Alumni</button>

    </form>

    <br>

    <a href="alumni_list.php">Back to Alumni List</a>

</div>

</body>
</html>
