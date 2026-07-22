<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
// Include the database connection file
require_once(__DIR__ . '/../authentication/database.php');

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the form data
    $faculty_name = $_POST['faculty_name'];
    $faculty_short_name = $_POST['faculty_short_name'];
    $f_username = $_POST['f_username'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    // Insert query to add data into the faculty table
    $sql = "INSERT INTO faculty (faculty_name, faculty_short_name, f_username, password, role_id) 
            VALUES (?, ?, ?, ?, ?)";

    // Prepare and execute the statement
    if ($stmt = $conn->prepare($sql)) {
        // Bind the form values to the SQL statement
        $stmt->bind_param("ssssi", $faculty_name, $faculty_short_name, $f_username, $password, $role_id);

        // Execute the query and check if the insertion was successful
        if ($stmt->execute()) {
            // Redirect back to the previous page after successful insertion
            header("Location: /hod/faculty_management.php");
            exit();
        } else {
            // If an error occurs, display an error message
            header("Location: /hod/faculty_management.php");
            exit();
        }

        // Close the statement
        $stmt->close();
    } else {
        // If an error occurs while preparing the statement, display an error message
        header("Location: /hod/faculty_management.php");
        exit();
    }
}

// Close the database connection
$conn->close();
?>
