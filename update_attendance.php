
<?php
include "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $registration_id = (int) $_POST['registration_id'];
    $attendance_status = $_POST['attendance_status'];

    // Allow only these three statuses
    $allowed_statuses = ["Registered", "Attended", "Absent"];

    if (!in_array($attendance_status, $allowed_statuses, true)) {
        die("Invalid attendance status.");
    }

    $stmt = $conn->prepare(
        "UPDATE event_registration
         SET attendance_status = ?
         WHERE registration_id = ?"
    );

    $stmt->bind_param(
        "si",
        $attendance_status,
        $registration_id
    );

    if ($stmt->execute()) {
        header("Location: event_registrations_list.php?message=updated");
        exit;
    } else {
        echo "Error updating attendance: " . $stmt->error;
    }

    $stmt->close();

} else {
    header("Location: event_registrations_list.php");
    exit;
}

$conn->close();
?>
