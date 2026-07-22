<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');
session_start(); // Start the session

// Check if faculty_id is provided
if (isset($_GET['id'])) {
    $faculty_id = $_GET['id'];

    // Prepare the SQL statement to delete the coordinator
    $query = "DELETE FROM project_coordinator WHERE faculty_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $faculty_id);

    // Execute the statement and check if successful
    if ($stmt->execute()) {
        $_SESSION['message'] = "Exam coordinator deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting exam coordinator: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
} else {
    $_SESSION['message'] = "Invalid request. No faculty ID provided.";
}

// Redirect back to the faculty management page//
header("Location: faculty_management.php");
exit();

// Close the database connection
$conn->close();
?>
