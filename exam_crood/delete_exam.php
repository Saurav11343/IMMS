<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');

// Check if exam_id is set
if (isset($_POST['exam_id'])) {
    $exam_id = $_POST['exam_id'];

    // Prepare and execute the delete statement
    $deleteQuery = "DELETE FROM exam_schedules WHERE exam_id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $exam_id);

    if ($stmt->execute()) {
        // Deletion successful
        header("Location: /exam_crood/exam_history.php");
        exit;
    } else {
        // Deletion failed
        header("Location: /exam_crood/exam_history.php");
        exit;
    }
} else {
    // If exam_id is not set, redirect back
    header("Location: exam_results.php");
    exit;
}
