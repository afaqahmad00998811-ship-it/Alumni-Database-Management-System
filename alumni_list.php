
<?php
include "connection.php";

// Search functionality
$search = trim($_GET['search'] ?? '');

$sql = "SELECT
            alumni.alumni_id,
            alumni.full_name,
            alumni.registration_no,
            alumni.email,
            alumni.phone,
            programs.program_name
        FROM alumni
        INNER JOIN programs
        ON alumni.program_id = programs.program_id
        WHERE alumni.full_name LIKE ?
        OR alumni.registration_no LIKE ?
        ORDER BY alumni.alumni_id DESC";

$stmt = $conn->prepare($sql);

$searchValue = "%" . $search . "%";

$stmt->bind_param("ss", $searchValue, $searchValue);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alumni List</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="list-container">

    <h1>All Registered Alumni</h1>

    <p>Alumni Database Management System</p>

    <!-- Search Form -->
    <form method="GET" action="alumni_list.php" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search by name or registration number..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

        <a href="alumni_list.php">Show All</a>

    </form>

    <br>

    <!-- Alumni Table -->
    <table>

        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Registration No</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Program</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row['alumni_id']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['full_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['registration_no']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['phone'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['program_name']); ?>
                    </td>

                    <td>

                        <a href="edit.php?id=<?php echo (int)$row['alumni_id']; ?>">
                            Edit
                        </a>

                        |

                        <form
                            method="POST"
                            action="delete.php"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this alumni record?');"
                        >
                            <input
                                type="hidden"
                                name="alumni_id"
                                value="<?php echo (int)$row['alumni_id']; ?>"
                            >

                            <button type="submit">Delete</button>
                        </form>

                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="7">No alumni records found.</td>
            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="add_alumni.php">+ Add New Alumni</a>

    <br><br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>

<?php
$stmt->close();
?>
