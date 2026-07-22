<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Exams</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css"> 
    <style>
        .completed-exams {
            border: 2px solid #ccc; /* Light gray border */
            background-color: #f9f9f9; /* Light gray background */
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
        <h2></h2>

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
            $faculty_id = $_SESSION['faculty_id'];

            // Check for subject_id in GET, POST, and then session
            if (isset($_GET['subject_id']) && !empty($_GET['subject_id'])) {
                $subject_id = $_GET['subject_id'];
                $_SESSION['subject_id'] = $subject_id; // Store subject_id in session
            } elseif (isset($_POST['subject_id']) && !empty($_POST['subject_id'])) {
                $subject_id = $_POST['subject_id'];
                $_SESSION['subject_id'] = $subject_id; // Store subject_id in session
            } elseif (isset($_SESSION['subject_id'])) {
                $subject_id = $_SESSION['subject_id']; // Use subject_id from session
            } else {
                die("Subject ID not set. Please select a subject.");
            }

            // Query to fetch completed exams taught by the faculty for a specific subject
            $examQuery = "
            SELECT 
                es.exam_id, 
                es.exam_name, 
                es.exam_date, 
                es.exam_start_time, 
                es.exam_end_time, 
                s.subject_name
            FROM 
                exam_schedules es
            INNER JOIN 
                subject s ON es.subject_id = s.subject_id 
            WHERE 
                s.subject_id = ? 
                AND s.faculty_id = ? 
                AND (es.exam_date < CURDATE() 
                OR (es.exam_date = CURDATE() AND es.exam_end_time < CURTIME()))
            ORDER BY 
                es.exam_date DESC, 
                es.exam_start_time ASC";

            // Prepare and execute the statement
            $stmt = $conn->prepare($examQuery);
            $stmt->bind_param("ii", $subject_id, $faculty_id);
            $stmt->execute();
            $examResult = $stmt->get_result();

            // Function to display completed exams
            function displayCompletedExams($exams, $subject_id)
            {
                if (!empty($exams)) {
                    echo "<div class='completed-exams'>";
                    echo "<h3>Completed Exams</h3>";
                    echo "<div class='table-responsive'><table class='table table-striped'>";
                    echo "<thead><tr><th>Exam Name</th><th>Subject</th><th>Date</th><th>Start Time</th><th>End Time</th><th>Action</th></tr></thead><tbody>";

                    foreach ($exams as $exam) {
                        echo "<tr>
                            <td>{$exam['exam_name']}</td>
                            <td>{$exam['subject_name']}</td>
                            <td>{$exam['exam_date']}</td>
                            <td>{$exam['exam_start_time']}</td>
                            <td>{$exam['exam_end_time']}</td>
                            <td>
                                <form action='/guide/student_marking.php' method='post'>
                                    <input type='hidden' name='exam_id' value='{$exam['exam_id']}'>
                                    <input type='hidden' name='exam_name' value='{$exam['exam_name']}'>
                                    <input type='hidden' name='subject_id' value='$subject_id'>
                                    <input class='btn btn-primary btn-sm' type='submit' value='Grade'>
                                </form>
                            </td>
                          </tr>";
                    }
                    echo "</tbody></table></div>";
                    echo "</div>"; // Close the section div
                } else {
                    echo "<h5>No Completed Exams found.</h5>";
                }
            }

            // Display the completed exams
            displayCompletedExams($examResult->fetch_all(MYSQLI_ASSOC), $subject_id);

            $stmt->close();
        } else {
            echo "<h6>Session data not available. Please log in again.</h6>";
        }
        ?>
    </main>
</body>

</html>
