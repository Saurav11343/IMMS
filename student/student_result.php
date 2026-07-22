<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');

// Check if student_id is set in session
if (isset($_SESSION['student_id'])) {
    $student_id = $_SESSION['student_id'];

    // Query to fetch all subjects the student is enrolled in
    $subject_query = "
        SELECT s.subject_name, s.subject_id 
        FROM enrolled_subject e
        JOIN subject s ON e.subject_id = s.subject_id
        WHERE e.student_id = ?
    ";
    $subject_stmt = $conn->prepare($subject_query);
    $subject_stmt->bind_param("i", $student_id);
    $subject_stmt->execute();
    $subject_result = $subject_stmt->get_result();
} else {
    die("Student ID not set. Please log in.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrolled Subjects</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <style>
        .subject-header {
            border: 1px solid #000; /* Black border for subject header */
            padding: 10px; /* Padding for better spacing */
            margin: 10px 0; /* Space around subject header */
            background-color: #e9ecef; /* Light background for subject header */
        }
    </style>
</head>

<body>
<div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="text-center">Enrolled Subjects</h2>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Subject Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($subject_row = $subject_result->fetch_assoc()) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subject_row['subject_name']); ?></td>
                            <td>
                                <form action="/student/student_exam_pdf.php" method="get" style="display:inline;">
                                    <input type="hidden" name="subject_id" value="<?php echo $subject_row['subject_id']; ?>">
                                    <button type="submit" class="btn btn-primary">PDF</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>

<?php
// Close the database connection
$conn->close();
?>
