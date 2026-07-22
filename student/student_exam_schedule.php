<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');

// Check if student_id is set in session
if (isset($_SESSION['student_id'])) {
    $student_id = $_SESSION['student_id'];

    // Get the current date
    $current_date = date('Y-m-d');

    // Query to fetch exams for subjects the student is enrolled in
    $query = "
        SELECT s.subject_name, es.exam_id, es.exam_name, es.exam_date, 
        CASE 
            WHEN es.exam_date > ? THEN 'upcoming'
            WHEN es.exam_date <= ? AND es.exam_date >= ? THEN 'ongoing'
            ELSE 'completed' 
        END AS exam_status
        FROM exam_schedules es
        JOIN subject s ON es.subject_id = s.subject_id
        JOIN enrolled_subject e ON s.subject_id = e.subject_id
        WHERE e.student_id = ?
        ORDER BY es.exam_date ASC
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $current_date, $current_date, $current_date, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Organize exams into an associative array grouped by status and then by subject
    $exams_grouped = [
        'upcoming' => [],
        'ongoing' => [],
        'completed' => []
    ];

    while ($row = $result->fetch_assoc()) {
        $exam_status = $row['exam_status'];
        $subject_name = $row['subject_name'];

        // Initialize subject array if not set
        if (!isset($exams_grouped[$exam_status][$subject_name])) {
            $exams_grouped[$exam_status][$subject_name] = [];
        }

        // Add exam to the respective subject under the exam status
        $exams_grouped[$exam_status][$subject_name][] = $row;
    }
} else {
    die("Student ID not set. Please log in.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Schedule</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <style>
        .completed-exam {
            background-color: rgba(255, 0, 0, 0.1); /* Light red background */
            border: 1px solid red; /* Red border */
        }
        .ongoing-exam {
            background-color: rgba(0, 255, 0, 0.1); /* Light green background */
            border: 1px solid green; /* Green border */
        }
        .upcoming-exam {
            background-color: rgba(255, 255, 0, 0.1); /* Light yellow background */
            border: 1px solid orange; /* Orange border */
        }
        .status-section {
            border: 2px solid #007bff; /* Blue border for each status section */
            padding: 15px; /* Padding inside the section */
            margin-bottom: 20px; /* Space below each status section */
            border-radius: 5px; /* Slight rounding for corners */
            background-color: #f8f9fa; /* Light background for the status section */
        }
        .completed-section {
            border: 2px solid red; /* Red border for completed section */
            padding: 15px; /* Padding inside the completed section */
            margin-bottom: 20px; /* Space below completed section */
            border-radius: 5px; /* Slight rounding for corners */
            background-color: rgba(255, 0, 0, 0.1); /* Light red background */
        }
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
        <h2 class="text-center">Exam Schedule</h2>

        <hr>

        <?php foreach ($exams_grouped as $status => $subjects) : ?>
            <div class="status-section <?php echo $status === 'completed' ? 'completed-section' : ''; ?>">
                <h3><?php echo ucfirst($status); ?> Exams</h3>
                <?php if (empty($subjects)) : ?>
                    <p class="text-center">No <?php echo $status; ?> exams.</p>
                <?php else : ?>
                    <?php foreach ($subjects as $subject => $exams) : ?>
                        <div class="subject-header">
                            <h4><?php echo htmlspecialchars($subject); ?></h4>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Exam ID</th>
                                        <th>Exam Name</th>
                                        <th>Exam Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($exams as $exam) : ?>
                                        <tr class="<?php echo $status; ?>-exam">
                                            <td><?php echo htmlspecialchars($exam['exam_id']); ?></td>
                                            <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                                            <td><?php echo htmlspecialchars($exam['exam_date']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        
    </div>

</body>

</html>

<?php
// Close the database connection
$conn->close();
?>
