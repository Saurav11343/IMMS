<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');

// Check if faculty_id is provided
if (!isset($_GET['id'])) {
    header("Location: faculty_management.php");
    exit();
}

$faculty_id = $_GET['id'];

// Fetch faculty details
$query = "SELECT faculty_name FROM faculty WHERE faculty_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Faculty not found!";
    exit();
}

$faculty = $result->fetch_assoc();
$faculty_name = $faculty['faculty_name'];

// Fetch assigned subjects
$query = "SELECT subject_id, subject_name FROM subject WHERE faculty_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$subjects = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deassign Subject - <?php echo htmlspecialchars($faculty_name); ?></title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
<div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2>Deassign Subjects for <?php echo htmlspecialchars($faculty_name); ?></h2>
        
        <form method="POST" action="/hod/deassign_subject_process.php">
            <input type="hidden" name="faculty_id" value="<?php echo $faculty_id; ?>">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Select</th>
                        <th>Subject ID</th>
                        <th>Subject Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($subjects->num_rows > 0): ?>
                        <?php while ($subject = $subjects->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="subject_ids[]" value="<?php echo $subject['subject_id']; ?>">
                                </td>
                                <td><?php echo $subject['subject_id']; ?></td>
                                <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">No assigned subjects found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-danger">Deassign Selected Subjects</button>
            <a href="faculty_management.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script>
        $(document).ready(function () {
            setTimeout(function () {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
</body>

</html>

<?php
$conn->close(); // Close the database connection
?>
