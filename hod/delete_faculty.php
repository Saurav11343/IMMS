<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
// Include the database connection
require_once(__DIR__ . '/../authentication/database.php');

// Check if the faculty_id is set in the URL
if (isset($_GET['id'])) {
    // Get the faculty_id from the URL
    $faculty_id = $_GET['id'];

    // Prepare the delete query to remove the faculty record from the faculty table
    $query = "DELETE FROM faculty WHERE faculty_id = ?";

    // Prepare and execute the statement
    if ($stmt = $conn->prepare($query)) {
        // Bind the faculty_id to the statement
        $stmt->bind_param("i", $faculty_id);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect back to the previous page after successful deletion
            header("Location: /hod/faculty_management.php");
            exit();
        } else {
            header("Location: /hod/faculty_management.php");
            exit();
        }

        // Close the statement
        $stmt->close();
    } else {
        header("Location: /hod/faculty_management.php");
        exit();
    }
} else {
    // If faculty_id is not set, redirect back
    header("Location: /hod/faculty_management.php");
    exit();
}

// Close the database connection
$conn->close();
?>
