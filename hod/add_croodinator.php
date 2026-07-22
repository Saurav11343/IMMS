<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
ob_start(); 
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty_id = $_POST['faculty_id'];

    // Insert new coordinator into the project_coordinator table
    $query = "INSERT INTO project_coordinator (faculty_id, role_id) VALUES (?, 4)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $faculty_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Coordinator added successfully!";
    } else {
        $_SESSION['message'] = "Error adding coordinator: " . $stmt->error;
    }

    $stmt->close();
    header("Location: /hod/faculty_management.php"); // Redirect to the faculty management page
    exit();
    ob_end_flush();
}

// Query to fetch available faculty members who are not coordinators
$query = "SELECT f.faculty_id, f.faculty_name 
          FROM faculty f 
          LEFT JOIN project_coordinator pc ON f.faculty_id = pc.faculty_id 
          WHERE pc.faculty_id IS NULL"; // Only those who are not coordinators
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Coordinator</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<body>
<div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2>Add Coordinator</h2>

        <!-- Display success message if available -->
        <?php if (isset($_SESSION['message'])) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="faculty_id" class="form-label">Select Faculty Member</label>
                <select name="faculty_id" id="faculty_id" class="form-select" required>
                    <option value="">Select a Faculty Member</option>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['faculty_id']}'>{$row['faculty_name']}</option>";
                        }
                    } else {
                        echo "<option value='' disabled>No available faculty members</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Coordinator</button>
            <a href="/hod/faculty_management.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>

<?php
// Close the database connection
$conn->close();
?>
