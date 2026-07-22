<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');
 // Start the session

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get faculty_id and the subject_ids from the POST request
    $faculty_id = $_POST['faculty_id'];
    $subject_ids = isset($_POST['subject_ids']) ? $_POST['subject_ids'] : []; // Safely handle case where no subjects are selected

    if (!empty($subject_ids)) {
        // Prepare the placeholders for the query
        $placeholders = implode(',', array_fill(0, count($subject_ids), '?'));

        // Prepare the SQL query to update the subject table
        $query = "UPDATE subject SET faculty_id = NULL WHERE subject_id IN ($placeholders)";
        $stmt = $conn->prepare($query);

        // Dynamically bind parameters based on the number of subjects selected
        $stmt->bind_param(str_repeat('i', count($subject_ids)), ...$subject_ids);

        // Execute the statement
        if ($stmt->execute()) {
            $_SESSION['message'] = "Subjects deassigned successfully!";
        } else {
            $_SESSION['message'] = "Error deassigning subjects: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        $_SESSION['message'] = "No subjects were selected.";
    }

    // Redirect back to faculty management page
    header("Location: /hod/faculty_management.php");
    exit();
}

// Close the database connection
$conn->close();
?>
