<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Review</title>
</head>

<body>
    <?php

    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $GroupHeaderId = $_POST["GroupHeaderID"];
        $ReviewHeaderId = $_POST["ReviewHeaderID"];
        
        $academicId = $_POST["academicId"];
        $_SESSION['academic_id'] = $academicId;

        $GroupDetailQuery = "SELECT * FROM group_details WHERE group_header_id='$GroupHeaderId'";
        $GroupResult = $conn->query($GroupDetailQuery);

        
        
    }

    ?>
    <!--<canvas class="my-4 w-0" id="myChart" width="900" height="0"></canvas>
-->
    <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Review Details</h2>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">

        <form class="needs-validation" action="/guide/add_review_process.php" method="post">
            <hr class="my-4">
            <div class="w-75 d-block mx-auto row g-3">


                <div class="d-block mx-auto col-md-5">
                    <label for="review_date" class="form-label h6">Review date</label>
                    <input type="date" class="form-control" id="review_date" name="review_date" required>
                    <div class="invalid-feedback">
                        Please select a valid date.
                    </div>
                </div>

                <div class="d-block mx-auto col-md-5">
                    <label for="review_comment" class="form-label h6">Review Comment</label>
                    <input type="textarea" class="form-control" id="review_comment" name="review_comment" placeholder="Enter a Comment">
                    <div class="invalid-feedback">
                        Please select a vald Review commment.
                    </div>
                </div>

                <div class="d-block mx-auto col-md-5">
                    <label for="review_comment" class="form-label h6">Attendence</label>
                    <?php
                      echo '<input type="hidden" name="GroupHeaderID" value="' . $GroupHeaderId . '">';
                      echo '<input type="hidden" name="ReviewHeaderID" value="' . $ReviewHeaderId . '">';
                      echo '<input type="hidden" name="AcademicID" value="' . $academicId . '">';
                    
                        if ($GroupResult->num_rows > 0) {
                            while ($studentrow =  $GroupResult->fetch_assoc()) {
                                $student_id = $studentrow['student_id'];
                                
                                $StudentDetailsQuery = "SELECT * FROM students WHERE student_id ='$student_id'";
                                $result_students = $conn->query($StudentDetailsQuery);

                                if ($result_students) {
                                    $student = $result_students->fetch_assoc();
                                    echo "<br>";
                                    echo $student['student_name'];
                                    $studentID = $student['student_id'];
                                    echo "&nbsp;&nbsp;&nbsp;";
                                    echo "<input type='radio' name='attendance[$studentID]' value='Absent' required> Absent ";
                                    echo "<input type='radio' name='attendance[$studentID]' value='Present' required> Present ";
                                    
                                }

                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>No students found.</td></tr>";
                        }
                    ?>
                    <div class="invalid-feedback">
                        Please select a student.
                    </div>
                </div>
                
                <input class="w-25 btn btn-primary btn-lg d-block mx-auto" type="submit" value="Submit">

            </div>
            <hr class="my-4">
        </form>
    </div>

</body>

</html>