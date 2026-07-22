<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');

// Check if subject_id is set
if (isset($_SESSION['subject_id'])) {
    $subject_id = $_SESSION['subject_id'];

    // Get the current date
    $current_date = date('Y-m-d');

    // Query to fetch the subject name and the exams
    $query = "
        SELECT s.subject_name, es.exam_id, es.exam_name, es.exam_date, 
        CASE 
            WHEN es.exam_date > ? THEN 'upcoming'
            WHEN es.exam_date <= ? AND es.exam_date >= ? THEN 'ongoing'
            ELSE 'completed' 
        END AS exam_status
        FROM exam_schedules es
        JOIN subject s ON es.subject_id = s.subject_id
        WHERE es.subject_id = ?
        ORDER BY es.exam_date ASC
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $current_date, $current_date, $current_date, $subject_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Organize exams into sections
    $upcoming_exams = [];
    $ongoing_exams = [];
    $completed_exams = [];

    while ($row = $result->fetch_assoc()) {
        switch ($row['exam_status']) {
            case 'upcoming':
                $upcoming_exams[] = $row;
                break;
            case 'ongoing':
                $ongoing_exams[] = $row;
                break;
            case 'completed':
                $completed_exams[] = $row;
                break;
        }
    }

    // Fetch the subject name (if there are exams available)
    $subject_name = !empty($upcoming_exams) ? htmlspecialchars($upcoming_exams[0]['subject_name']) : 
                  (!empty($ongoing_exams) ? htmlspecialchars($ongoing_exams[0]['subject_name']) : 
                  (!empty($completed_exams) ? htmlspecialchars($completed_exams[0]['subject_name']) : 
                  'Unknown Subject'));
} else {
    die("Subject ID not set. Please select a subject.");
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
    </style>
</head>

<body>
<div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="text-center">Exam Schedule for Subject: <?php echo $subject_name; ?></h2>

        <hr>

        <!-- Upcoming Exams Section -->
        <h3>Upcoming Exams</h3>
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
                    <?php if (empty($upcoming_exams)) : ?>
                        <tr><td colspan="3" class="text-center">No upcoming exams.</td></tr>
                    <?php else : ?>
                        <?php foreach ($upcoming_exams as $exam) : ?>
                            <tr class="upcoming-exam">
                                <td><?php echo htmlspecialchars($exam['exam_id']); ?></td>
                                <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                                <td><?php echo htmlspecialchars($exam['exam_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Ongoing Exams Section -->
        <h3>Ongoing Exams</h3>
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
                    <?php if (empty($ongoing_exams)) : ?>
                        <tr><td colspan="3" class="text-center">No ongoing exams.</td></tr>
                    <?php else : ?>
                        <?php foreach ($ongoing_exams as $exam) : ?>
                            <tr class="ongoing-exam">
                                <td><?php echo htmlspecialchars($exam['exam_id']); ?></td>
                                <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                                <td><?php echo htmlspecialchars($exam['exam_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Completed Exams Section -->
        <h3>Completed Exams</h3>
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
                    <?php if (empty($completed_exams)) : ?>
                        <tr><td colspan="3" class="text-center">No completed exams.</td></tr>
                    <?php else : ?>
                        <?php foreach ($completed_exams as $exam) : ?>
                            <tr class="completed-exam">
                                <td><?php echo htmlspecialchars($exam['exam_id']); ?></td>
                                <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                                <td><?php echo htmlspecialchars($exam['exam_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
