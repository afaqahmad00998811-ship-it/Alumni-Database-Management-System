
<?php

include "connection.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: alumni_list.php");
    exit;
}

if (!isset($_POST["alumni_id"]) ||
    !ctype_digit($_POST["alumni_id"])) {
    die("Invalid Alumni ID.");
}

$alumni_id = (int) $_POST["alumni_id"];

$stmt = $conn->prepare(
    "DELETE FROM alumni WHERE alumni_id = ?"
);

$stmt->bind_param("i", $alumni_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        header("Location: alumni_list.php?message=deleted");
        exit;
    } else {
        echo "Alumni record not found.";
    }
} else {
    echo "Unable to delete this record. It may be linked to other tables.";
}

$stmt->close();
$conn->close();

?>
