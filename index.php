
<?php
include 'connection.php';

$message = "";
$messageType = "";

$full_name = "";
$father_name = "";
$registration_no = "";
$email = "";
$phone = "";
$gender = "";
$graduation_year = "";
$program_id = "";

// Get programs for dropdown
$programs = $conn->query(
    "SELECT program_id, program_name FROM programs"
);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $father_name = trim($_POST['father_name'] ?? '');
    $registration_no = trim($_POST['registration_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $graduation_year = (int)($_POST['graduation_year'] ?? 0);
    $program_id = (int)($_POST['program_id'] ?? 0);

    // Check required fields
    if (
        $full_name == "" ||
        $registration_no == "" ||
        $email == "" ||
        $graduation_year <= 0 ||
        $program_id <= 0
    ) {
        $message = "Please fill in all required fields.";
        $messageType = "error";
    }

    // Check email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";
    }

    else {

        try {

            // Check duplicate registration number or email
            $check = $conn->prepare(
                "SELECT alumni_id FROM alumni
                 WHERE registration_no = ? OR email = ?"
            );

            $check->bind_param(
                "ss",
                $registration_no,
                $email
            );

            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {

                $message = "This registration number or email already exists. Please use different information.";
                $messageType = "error";

            } else {

                // Insert new alumni
                $sql = "INSERT INTO alumni
                (full_name, father_name, registration_no,
                 email, phone, gender, graduation_year, program_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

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

                $stmt->execute();

                $message = "Alumni record added successfully!";
                $messageType = "success";

                // Clear form after successful insertion
                $full_name = "";
                $father_name = "";
                $registration_no = "";
                $email = "";
                $phone = "";
                $gender = "";
                $graduation_year = "";
                $program_id = "";
            }

            $check->close();

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $message = "Duplicate registration number or email. Please enter unique information.";
            } else {
                $message = "Database error. Please check your information and try again.";
            }

            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Alumni</title>

<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f2f5fb;
        margin: 0;
        padding: 30px 15px;
    }

    .container {
        max-width: 650px;
        margin: auto;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px #00000015;
    }

    h2 {
        text-align: center;
        color: #243c7a;
        margin-bottom: 25px;
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: #333;
    }

    input, select {
        width: 100%;
        padding: 12px;
        margin-top: 7px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
    }

    button {
        width: 100%;
        margin-top: 25px;
        padding: 14px;
        background: #243c7a;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 17px;
        cursor: pointer;
    }

    button:hover {
        background: #172d61;
    }

    .message {
        padding: 13px;
        margin-bottom: 20px;
        border-radius: 6px;
        text-align: center;
    }

    .success {
        background: #d4edda;
        color: #155724;
    }

    .error {
        background: #f8d7da;
        color: #721c24;
    }

    .back {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #243c7a;
        text-decoration: none;
    }
</style>
</head>

<body>

<div class="container">

    <h2>Add New Alumni</h2>

    <?php if ($message != ""): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Full Name *</label>
        <input type="text" name="full_name"
        value="<?php echo htmlspecialchars($full_name); ?>"
        required>

        <label>Father Name</label>
        <input type="text" name="father_name"
        value="<?php echo htmlspecialchars($father_name); ?>">

        <label>Registration Number *</label>
        <input type="text" name="registration_no"
        value="<?php echo htmlspecialchars($registration_no); ?>"
        required>

        <label>Email *</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($email); ?>"
        required>

        <label>Phone Number</label>
        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($phone); ?>">

        <label>Gender</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male"
            <?php if ($gender == "Male") echo "selected"; ?>>
                Male
            </option>
            <option value="Female"
            <?php if ($gender == "Female") echo "selected"; ?>>
                Female
            </option>
        </select>

        <label>Graduation Year *</label>
        <input type="number" name="graduation_year"
        value="<?php echo htmlspecialchars((string)$graduation_year); ?>"
        min="1900" max="2100" required>

        <label>Program *</label>
        <select name="program_id" required>

            <option value="">Select Program</option>

            <?php if ($programs): ?>
                <?php while ($row = $programs->fetch_assoc()): ?>

                    <option value="<?php echo $row['program_id']; ?>"
                    <?php
                    if ($program_id == $row['program_id']) {
                        echo "selected";
                    }
                    ?>>
                        <?php echo htmlspecialchars($row['program_name']); ?>
                    </option>

                <?php endwhile; ?>
            <?php endif; ?>

        </select>

        <button type="submit">Add Alumni</button>

    </form>

<a href="/AlumniManagement/index.php" class="back">
        Back to Dashboard
    </a>

</div>

</body>
</html>
