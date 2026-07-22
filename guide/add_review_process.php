<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student selection</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
  <link rel="stylesheet" href="/authentication/login.css">
</head>

<body class="text-center">
    <?php

    require_once(__DIR__ . '/../authentication/database.php');
    //require_once(__DIR__ . '/../users/faculty_dashboard.php');
   
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $ReviewDate = $_POST["review_date"];
        $ReviewComment = $_POST["review_comment"];
        $AttendanceOfStudent = $_POST["attendance"];
        $GroupHeaderId = $_POST["GroupHeaderID"];
        $ReviewHeaderId = $_POST["ReviewHeaderID"];

        $AcademicId = $_POST["AcademicID"];
        $_SESSION['academic_id'] = $AcademicId;


    

        $ReviewInsertQuery = "INSERT INTO review_header (group_header_id, review_date, review_comment) VALUES ('$GroupHeaderId','$ReviewDate', '$ReviewComment')";
        $ReviewDetailsResult = $conn->query($ReviewInsertQuery);

        $InsertedReviewHeaderId = $conn->insert_id;
    

        foreach ($AttendanceOfStudent as $studentId => $attendance) {

            $ReviewDetailInsertQuery = "INSERT INTO review_details (review_header_id, student_id, attendance) VALUES ('$InsertedReviewHeaderId', '$studentId', '$attendance')";
            $ReviewDetailResult = $conn->query($ReviewDetailInsertQuery);
    
            if (!$ReviewDetailResult) {
                echo "Error inserting review detail for student ID: $studentId";
            }
        }
    }
    echo '<div class="p-3 w-100 ">';
    echo '<h1 class="text-success"> Review Added Successfully </h1>';
    echo '<h6>You will Auto-redirect in 3 seconds</h1>';
        if (isset($_SESSION['academic_id'])) {
            $AcademicId = $_SESSION['academic_id'];

            echo '<form id="hiddenForm" action="/faculty/view_group.php" method="get">';
            echo '<input type="hidden" name="academicID" value="' . $AcademicId . '">';
            echo '</form>';
        }
    echo '</div>';

    ?>


   

    <script src="/bootstraps/js/bootstrap.bundle.js"></script>
</body>
<script>
    setTimeout(function() {
      document.getElementById('hiddenForm').submit();
    }, 3000);
  </script>
</html>
