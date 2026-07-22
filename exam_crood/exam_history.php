<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <style>
        .upcoming-exams {
            border: 2px solid yellow;
            background-color: #fffacd; /* Light yellow */
            padding: 15px;
            margin-bottom: 20px;
        }
        .ongoing-exams {
            border: 2px solid green;
            background-color: #e6ffe6; /* Light green */
            padding: 15px;
            margin-bottom: 20px;
        }
        .completed-exams {
            border: 2px solid red;
            background-color: #ffe6e6; /* Light red */
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>

<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');
?>

<body>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Exam Results</h2>

    <?php
    // Check for academic ID in session or POST
    if (isset($_SESSION['academic_id'])) {
        $academic_id = $_SESSION['academic_id'];
    } else {
        if (isset($_POST['academic_id'])) {
            $academic_id = $_POST['academic_id'];
            $_SESSION['academic_id'] = $academic_id;
        }
    }

    // Fetch faculty ID from session
    if (isset($_SESSION['faculty_id'])) {
        $Faculty_id = $_SESSION['faculty_id'];

        // Get the current date and time
        $currentDateTime = date('Y-m-d H:i:s');

        // Query to fetch all exams along with degree name
        $examQuery = "
            SELECT es.*, s.subject_name, d.degree_name 
            FROM exam_schedules es
            JOIN subject s ON es.subject_id = s.subject_id 
            JOIN academic_year ay ON es.academic_id = ay.academic_id
            JOIN degrees d ON ay.degree_id = d.degree_id
            ORDER BY es.exam_date, es.exam_start_time";

        // Prepare and execute the statement
        $stmt = $conn->prepare($examQuery);
        $stmt->execute();
        $examResult = $stmt->get_result();

        // Arrays to hold exams categorized into upcoming, ongoing, and completed
        $upcomingExams = [];
        $ongoingExams = [];
        $completedExams = [];

        // Loop through the result set to categorize exams
        while ($exam = $examResult->fetch_assoc()) {
            $examDateTimeStart = $exam['exam_date'] . ' ' . $exam['exam_start_time'];
            $examDateTimeEnd = $exam['exam_date'] . ' ' . $exam['exam_end_time'];

            if ($examDateTimeStart > $currentDateTime) {
                $upcomingExams[] = $exam; // Upcoming exam
            } elseif ($examDateTimeStart <= $currentDateTime && $examDateTimeEnd >= $currentDateTime) {
                $ongoingExams[] = $exam; // Ongoing exam
            } else {
                $completedExams[] = $exam; // Completed exam
            }
        }

        // Function to display upcoming exams with delete option
        function displayUpcomingExams($exams) {
            if (!empty($exams)) {
                echo "<div class='upcoming-exams'>";
                echo "<h3>Upcoming Exams</h3>";
                echo "<div class='table-responsive'><table class='table table-striped'>";
                echo "<thead><tr><th>Exam Name</th><th>Subject</th><th>Degree Name</th><th>Date</th><th>Start Time</th><th>End Time</th><th>Delete</th></tr></thead><tbody>";
                
                foreach ($exams as $exam) {
                    echo "<tr>
                            <td>{$exam['exam_name']}</td>
                            <td>{$exam['subject_name']}</td>
                            <td>{$exam['degree_name']}</td>
                            <td>{$exam['exam_date']}</td>
                            <td>{$exam['exam_start_time']}</td>
                            <td>{$exam['exam_end_time']}</td>
                            <td>
                                <form action='delete_exam.php' method='post' onsubmit='return confirm(\"Are you sure you want to delete this exam?\");'>
                                    <input type='hidden' name='exam_id' value='{$exam['exam_id']}'>
                                    <input class='btn btn-danger btn-sm' type='submit' value='Delete'>
                                </form>
                              </td>
                          </tr>";
                }
                echo "</tbody></table></div>";
                echo "</div>"; // Close the section div
            } else {
                echo "<h5>No Upcoming Exams found.</h5>";
            }
        }

        // Function to display ongoing exams without action buttons
        function displayOngoingExams($exams) {
            if (!empty($exams)) {
                echo "<div class='ongoing-exams'>";
                echo "<h3>Ongoing Exams</h3>";
                echo "<div class='table-responsive'><table class='table table-striped'>";
                echo "<thead><tr><th>Exam Name</th><th>Subject</th><th>Degree Name</th><th>Date</th><th>Start Time</th><th>End Time</th></tr></thead><tbody>";
                
                foreach ($exams as $exam) {
                    echo "<tr>
                            <td>{$exam['exam_name']}</td>
                            <td>{$exam['subject_name']}</td>
                            <td>{$exam['degree_name']}</td>
                            <td>{$exam['exam_date']}</td>
                            <td>{$exam['exam_start_time']}</td>
                            <td>{$exam['exam_end_time']}</td>
                          </tr>";
                }
                echo "</tbody></table></div>";
                echo "</div>"; // Close the section div
            } else {
                echo "<h5>No Ongoing Exams found.</h5>";
            }
        }

        // Function to display completed exams without action buttons
        function displayCompletedExams($exams) {
            if (!empty($exams)) {
                echo "<div class='completed-exams'>";
                echo "<h3>Completed Exams</h3>";
                echo "<div class='table-responsive'><table class='table table-striped'>";
                echo "<thead><tr><th>Exam Name</th><th>Subject</th><th>Degree Name</th><th>Date</th><th>Start Time</th><th>End Time</th></tr></thead><tbody>";
                
                foreach ($exams as $exam) {
                    echo "<tr>
                            <td>{$exam['exam_name']}</td>
                            <td>{$exam['subject_name']}</td>
                            <td>{$exam['degree_name']}</td>
                            <td>{$exam['exam_date']}</td>
                            <td>{$exam['exam_start_time']}</td>
                            <td>{$exam['exam_end_time']}</td>
                          </tr>";
                }
                echo "</tbody></table></div>";
                echo "</div>"; // Close the section div
            } else {
                echo "<h5>No Completed Exams found.</h5>";
            }
        }

        // Display the exams in three sections
        displayUpcomingExams($upcomingExams);
        displayOngoingExams($ongoingExams);
        displayCompletedExams($completedExams);

        $stmt->close();
    } else {
        echo "<h6>Session data not available. Please log in again.</h6>";
    }
    ?>
</main>
</body>

</html>
