<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $academic_id = $_POST['academic_id'];
   // $subject_id = $_POST['subject_id'];
    
    // Check if subject_id is set in POST or SESSION
if (isset($_POST['subject_id']) && !empty($_POST['subject_id'])) {
    $subject_id = $_POST['subject_id'];
    $_SESSION['subject_id'] = $subject_id; // Store subject_id in session
} elseif (isset($_SESSION['subject_id'])) {
    // Use the subject_id from the session
    $subject_id = $_SESSION['subject_id'];
} else {
    die("Subject ID not set. Please go back and select a subject.");
}



    $student_ids = $_POST['student_id'];
    $exam_names = $_POST['exam_name'];
    $marks = $_POST['marks'];

    $success = true; // Track success

    // Loop through each student and their marks
    for ($i = 0; $i < count($student_ids); $i++) {
        $student_id = $student_ids[$i];
        $exam_name = $exam_names[$i];
        $markValue = $marks[$i];

        // Prepare to check if the record already exists
        $checkMarksQuery = "
            SELECT * FROM internal_marks 
            WHERE student_id = ? AND subject_id = ? AND academic_id = ?";
        $checkMarksStmt = $conn->prepare($checkMarksQuery);
        $checkMarksStmt->bind_param("iii", $student_id, $subject_id, $academic_id);
        $checkMarksStmt->execute();
        $checkMarksResult = $checkMarksStmt->get_result();

        if ($checkMarksResult && $checkMarksResult->num_rows > 0) {
            // Record exists, prepare to update
            $updateQuery = "
                UPDATE internal_marks 
                SET $exam_name = ? 
                WHERE student_id = ? AND subject_id = ? AND academic_id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param("iiii", $markValue, $student_id, $subject_id, $academic_id);
            if (!$updateStmt->execute()) {
                $success = false; // Mark as failed if update fails
            }
        } else {
            // Record does not exist, prepare to insert
            $insertQuery = "
                INSERT INTO internal_marks (student_id, subject_id, academic_id, $exam_name) 
                VALUES (?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->bind_param("iiis", $student_id, $subject_id, $academic_id, $markValue);
            if (!$insertStmt->execute()) {
                $success = false; // Mark as failed if insert fails
            }
        }
    }

    // Redirect or show success message
    if ($success) {
        header("Location: /guide/faculty_exam_history.php"); // Change to your success page
        exit(); // Terminate the script after the redirect
    } else {
        header("Location: /guide/faculty_exam_history.php"); // Change to your success page
        exit(); // Terminate the script after the redirect
    }
}
?>
