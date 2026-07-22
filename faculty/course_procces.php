<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student selection</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<body>
    <?php

    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');

    function isStudentInGroup($studentId, $conn)
    {
        $query = "SELECT * FROM group_details WHERE student_id = '$studentId'";
        $result = $conn->query($query);
        return ($result && $result->num_rows > 0);
    }



    if (isset($_POST['academicID'])) {
        $academicId = $_POST['academicID'];
    } else {
        // Retrieve academic_id from the database based on the selected course, semester, and academic year
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $selectedCourse = $_POST["course"];
            $selectedSemester = $_POST["semester"];
            $selectedAcademicYear = $_POST["academic_year"];

            $checkquery = "SELECT academic_id FROM academic_year WHERE degree_id = '$selectedCourse' and semester_id = '$selectedSemester' and academic_year = '$selectedAcademicYear'";
            $result = $conn->query($checkquery);

            if ($result && $result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $academicId = $row['academic_id'];
                $_SESSION['academic_id'] = $academicId;
            } else {
                echo "No academic record found for the selected course, semester, and academic year.";
            }
        }
    }
    ?>
    <!--<canvas class="my-4 w-0" id="myChart" width="900" height="0"></canvas>-->
    <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Student Details</h2>

    <?php
    if (isset($academicId)) {
        $checkquery_student = "SELECT * FROM students WHERE academic_id ='$academicId'";
        $result_students = $conn->query($checkquery_student);

        if ($result_students) {
            $studentsExist = false;
            while ($row_student = $result_students->fetch_assoc()) {
                if (!isStudentInGroup($row_student['student_id'], $conn)) {
                    $studentsExist = true;
                    break;
                }
            }

            if ($studentsExist) {
                echo '
                <form action="/faculty/group_data.php" method="post" class="mb-5">
                    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>Guide</strong> can only be allocated after every student is in the group.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">Enrollment No.</th>
                                        <th scope="col">Name</th>
                                    </tr>
                                </thead>
                                <tbody>';
                $result_students->data_seek(0);
                while ($row_student = $result_students->fetch_assoc()) {
                    if (!isStudentInGroup($row_student['student_id'], $conn)) {
                        $srNo = 1;
                        echo "<input type='hidden' id='academicID' name='academicID' value='$academicId'>";
                        echo "<tr>";
                        echo "<td><input type='checkbox' name='selectedStudents[]' value='{$row_student['student_id']}'></td>";
                        echo "<td>{$row_student['enrollment']}</td>";
                        echo "<td>{$row_student['student_name']}</td>";
                        echo "</tr>";
                        $srNo++;
                    }
                }
                echo '
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between">
                            <input class="w-48 btn btn-primary btn-lg" type="submit" value="Create Group" style="background-color: blue;">
                        </div>
                   
                </form>';
            } else {

                echo '
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4 text-center">
        <form action="/faculty/allocate_guide.php" method="post" class="mb-5">
            <div class="table-responsive">';

                $TotalGroupCount = "SELECT COUNT(*) AS total_group FROM group_header";
                $TotalGroupCountResult = $conn->query($TotalGroupCount);

                if ($TotalGroupCountResult && $TotalGroupCountResult->num_rows > 0) {
                    $TotalGroupCountRow = $TotalGroupCountResult->fetch_assoc();
                    $totalgroups = $TotalGroupCountRow['total_group'];

                    // Store total group count in a hidden input field
                    echo '<input type="hidden" name="total_group" value="' . $totalgroups . '">';
                    echo '<p><b>Total Group Created:</b> ' . $totalgroups . '</p>';
                    echo '<p><b>Select Guide :</b></p>';

                    $guideQuery = "SELECT * FROM faculty WHERE role_id = 2";
                    $guideResult = $conn->query($guideQuery);

                    if ($guideResult && $guideResult->num_rows > 0) {
                        while ($guideData = $guideResult->fetch_assoc()) {
                            // Display a checkbox for each guide
                            echo '<input type="checkbox" id="' . $guideData["faculty_id"] . '" name="guideid[]" value="' . $guideData["faculty_id"] . '">';
                            echo '<label for="' . $guideData["faculty_id"] . '" class="form-label">';
                            echo $guideData["faculty_name"] . " ,";
                            echo '</label>';
                        }
                    } else {
                        echo "<p>No guides available</p>";
                    }
                } else {
                    echo "<p>No groups available</p>";
                }

                echo '
            </div>
            <div class="d-flex justify-content-center">
                <input class="w-48 btn btn-primary btn-lg" type="submit" value="Allocate Group" style="background-color: blue;">
            </div>
        </form>
    </div>';
            }
        } else {
            echo "Error executing student query: " . $conn->error;
        }
    } else {
        echo "<p class='text-center'>Academic ID is not set.</p>";
    }
    ?>

    <script src="/bootstraps/js/bootstrap.bundle.js"></script>
</body>

</html>