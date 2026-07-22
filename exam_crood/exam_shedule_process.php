<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
// Include the database connection file
require_once(__DIR__ . '/../authentication/database.php');
session_start(); // Ensure session is started

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the submitted form data
    $subject = $_POST["subject"];
    $examName = $_POST["exam_name"]; // Add this line to retrieve exam name
    $examDate = $_POST["exam_date"];
    $examStartTime = $_POST["exam_stime"];
    $examEndTime = $_POST["exam_etime"];
    $course = $_POST["course"];
    $semester = $_POST["semester"];
    $academicId = $_POST["academic_id"];

    // Validate required fields are not empty
    if (!empty($subject) && !empty($examName) && !empty($examDate) && !empty($examStartTime) && !empty($examEndTime) && !empty($academicId)) {
        
        // Prepare SQL query to insert exam schedule data
        $insertQuery = "INSERT INTO exam_schedules (academic_id, subject_id, exam_name, exam_date, exam_start_time, exam_end_time, degree_id, semester_id) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);

        // Bind the parameters to the SQL query
        $stmt->bind_param("iissssii", $academicId, $subject, $examName, $examDate, $examStartTime, $examEndTime, $course, $semester);

        // Execute the query and check for success
        if ($stmt->execute()) {
            header("Location: /exam_crood/exam_crood_home.php");
            exit();
        } else {
            header("Location: /exam_crood/exam_crood_home.php");
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Please ensure all required fields are filled in.";
    }
}

// Close the database connection
$conn->close();
?>
