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

    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');

    $GroupHeaderId = $_GET['GroupHeaderId'];

    $academicId = $_SESSION['academic_id'];


    $GroupDetailQuery = "SELECT * FROM group_header WHERE  academic_id='$academicId' and group_header_id='$GroupHeaderId'";
    $GroupResult = $conn->query($GroupDetailQuery);


    $query = "SELECT ay.academic_id, d.degree_name, s.semester_number FROM group_header gh INNER JOIN academic_year ay ON gh.academic_id = ay.academic_id INNER JOIN degrees d ON ay.degree_id = d.degree_id INNER JOIN semesters s ON ay.semester_id = s.semester_id WHERE gh.group_header_id = $GroupHeaderId";
    $result = $conn->query($query);


    $studentQuery = "SELECT * FROM students s INNER JOIN group_details gd ON s.student_id = gd.student_id WHERE gd.group_header_id = '$GroupHeaderId'";
    $studentResult = $conn->query($studentQuery);

    ?>
    <!--<canvas class="my-4 w-0" id="myChart" width="900" height="0"></canvas>
-->


    <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Group Detail</h2>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="table-responsive">

            <table class="table table-striped table-sm">
                <tbody>
                    <?php
                    if ($GroupResult->num_rows == 1) {
                        $groupData = $GroupResult->fetch_assoc();


                        echo "<tr>";
                        echo "<th>Project Title:</th>";
                        echo "<td>$groupData[project_title]</td>";
                        echo "<th>Project Group No:</th>";
                        echo "<td>$groupData[group_header_id]</td>";
                        echo "</tr>";

                        if ($result->num_rows == 1) {
                            $row = $result->fetch_assoc();
                            echo "<tr>";
                            echo "<th>Course:</th>";
                            echo "<td>$row[degree_name]</td>";
                            echo "<th>Semester:</th>";
                            echo "<td>$row[semester_number]</td>";
                            echo "</tr>";
                        }

                        echo "<tr>";
                        echo "<th>Group Name:</th>";
                        echo "<td>$groupData[groupname]</td>";
                        echo "<th>Internal Guide:</th>";
                        echo "<td>";
                        $guideid = $groupData['guide_id'];
                        $FacultyQuery = "SELECT * FROM faculty WHERE faculty_id = '$guideid'";
                        $FacultyResult = $conn->query($FacultyQuery);

                        if ($FacultyResult && $FacultyResult->num_rows == 1) {
                            $facultyData = $FacultyResult->fetch_assoc(); 
                            echo $facultyData['faculty_name']; 
                        } else {
                            echo "Not allocated"; 
                        }
                        echo "</td>";

                        echo "</tr>";


                        echo "<tr>";
                        echo "<th>Front End:</th>";
                        echo "<td>$groupData[frontend]</td>";
                        echo "<th>Back End:</th>";
                        echo "<td>$groupData[backend]</td>";
                        echo "</tr>";
                    }
                    ?>

                </tbody>
            </table>
            <?php
            echo "<a href='/faculty/delete_group.php?GroupHeaderId=$GroupHeaderId' class='btn btn-danger'>Delete Group</a>"
            ?>
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th class="col">Student Name</th>
                        <th class="col">Enrollment Number</th>
                        <th class="col">Roll No.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($studentResult->num_rows > 0) {
                        while ($studentrow = $studentResult->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>{$studentrow['student_name']}</td>";
                            echo "<td>{$studentrow['enrollment']}</td>";
                            echo "<td>{$studentrow['enrollment']}</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>No students found for this group header.</td></tr>";
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>

</body>

</html>