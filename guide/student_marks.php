<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Details</title>
</head>

<body>
    <?php
    ob_start();

    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');

    $StudentId = $_POST['StudentId'];
    $academicId = $_POST['AcademicID'];
    $SubjectID = $_POST['SubjectID'];
    $IM1 = $_POST["IM1"];
    $IM2 = $_POST["IM2"];


    $_SESSION['academic_id'] = $academicId;


    $checkQuery = "SELECT * FROM internal_marks WHERE student_id = '$StudentId' AND subject_id = '$SubjectID'AND academic_id = '$academicId'";
    $result = $conn->query($checkQuery);
    
    if ($result && $result->num_rows > 0) {
        // If record exists, use UPDATE query
        $updateQuery = "UPDATE internal_marks 
                        SET internal_mark1 = '$IM1', internal_mark2 = '$IM2' 
                        WHERE student_id = '$StudentId' AND subject_id = '$SubjectID' AND academic_id = '$academicId'";
        
        if ($conn->query($updateQuery) === TRUE) {
            header("Location: /guide/subject_student.php");
        } else {
            header("Location: /guide/subject_student.php");
        }
    } else {
        // If no record exists, use INSERT query
        $insertQuery = "INSERT INTO internal_marks (student_id, subject_id, internal_mark1, internal_mark2, academic_id) 
                        VALUES ('$StudentId', '$SubjectID', '$IM1','$IM2','$academicId')";
        
        if ($conn->query($insertQuery) === TRUE) {
            header("Location: /guide/subject_student.php");
        } else {
            header("Location: /guide/subject_student.php");
        }
    }
    ob_end_flush();
    ?>
</html>