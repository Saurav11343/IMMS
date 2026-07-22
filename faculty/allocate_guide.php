<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Allocation</title>
    <link rel="stylesheet" href="/authentication/login.css">
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>
<body class="text-center">
    
<?php

// Start the session
session_start();

require_once(__DIR__ . '/../authentication/database.php');

function assignGuidesToGroups($selectedTeachers, $conn)
{
    // Validate input
    if (empty($selectedTeachers)) {
        echo "<p>No teachers selected.</p>";
        return;
    }

    // Shuffle the array of selected teachers to distribute groups evenly
    shuffle($selectedTeachers);

    // Retrieve groups data
    $groupsQuery = "SELECT * FROM group_header";
    $groupsResult = $conn->query($groupsQuery);

    if ($groupsResult && $groupsResult->num_rows > 0) {
        $teacherIndex = 0;
        while ($groupData = $groupsResult->fetch_assoc()) {
            // Retrieve teacher ID
            $teacherId = $selectedTeachers[$teacherIndex % count($selectedTeachers)];
            
            // Update group with assigned guide ID
            $groupHeaderId = $groupData['group_header_id'];
            $updateQuery = "UPDATE group_header SET guide_id = '$teacherId' WHERE group_header_id = '$groupHeaderId'";
            
            // Check for errors in the query execution
            if ($conn->query($updateQuery) !== TRUE) {
                echo "Error updating record: " . $conn->error;
            }
            
            // Increment teacher index for next group
            $teacherIndex++;
        }
        echo '<h1 class="text-success">Guide Successfully Assigned</h1>';
        echo '<h6>You will be auto-redirected in 3 seconds</h6>';
        echo '<form id="hiddenForm" action="/faculty/view_group.php" method="post">';
        echo '<input type="hidden" name="academicID" value="' . $_SESSION['academic_id'] . '">';
        echo '</form>';
    } else {
        echo "<h1>No groups available.</h1>";
        echo '<h6>You will be auto-redirected in 3 seconds</h6>';
        echo '<form id="hiddenForm" action="/faculty/view_group.php" method="post">';
        echo '<input type="hidden" name="academicID" value="' . $_SESSION['academic_id'] . '">';
        echo '</form>';
    }
    
    // Redirect after 3 seconds
    
}

// Retrieve selected teachers from previous page
if (isset($_POST['guideid'])) {
    $selectedTeachers = $_POST['guideid'];
} else {
    // Handle case where no teachers are selected
    echo "<p>No teachers selected.</p>";
    exit();
}

// Call the function to assign selected teachers to groups


?>

<div class="p-3 w-100 ">
    <?php
        assignGuidesToGroups($selectedTeachers, $conn);
    ?>
</div>
<script>
    setTimeout(function() {
      document.getElementById('hiddenForm').submit();
    }, 3000);
  </script>
</body>
</html>
