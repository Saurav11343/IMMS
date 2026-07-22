<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selection</title>
</head>

<body>
    <?php
   
    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');
    ?>
    <!--<canvas class="my-4 w-0" id="myChart" width="900" height="0"></canvas>-->
    <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Group Details</h2>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">

        <?php
        $status_student = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["selectedStudents"])) {
            $selectedStudents = $_POST["selectedStudents"];
            $academicId = $_POST["academicID"];
        } else {
            $status_student = "No student selected";
        }

        ?>

        <form action="/faculty/group_procces.php" method="post">
            <hr class="my-4">
            <input type="hidden" name="academic_id" value="<?php echo $academicId; ?>">";
            <div class="d-block mx-auto col-md-5 h6">
                <label for="group_name" class="form-label"> Group Name </label>
                <input type="text" class="form-control" id="group_name" name="group_name" placeholder="ex.. Learner" required>
                <label for="project_title" class="form-label"> Project Title </label>
                <input type="text" class="form-control" id="ptitle" name="ptitle" placeholder="ex.. any manage system.." required>
                <p>Front End </p>
                <input type='checkbox' id="html" name='frontend[]' value='Html' checked>
                <label for="html" class="form-label">HTML</label>
                <input type='checkbox' id="css" name='frontend[]' value='Css' checked>
                <label for="css" class="form-label">CSS</label>
                <input type='checkbox' id="java" name='frontend[]' value='JavaScript' checked>
                <label for="java" class="form-label">JAVASCRIPT</label>
                <p>Back End </p>
                <input type='checkbox' id="php" name='backend[]' value='Php' checked>
                <label for="php" class="form-label">PHP</label>
            </div>
            <div class="d-block mx-auto col-md-5 ">
                <span class="h6">Selected Student</span>
                <?php
                if (isset($selectedStudents) && !empty($selectedStudents)) {
                    echo "<ul>";
                    foreach ($selectedStudents as $studentId) {
                        // Fetch and display student information based on $studentId
                        $studentQuery = "SELECT * FROM students WHERE student_id = '$studentId'";
                        $studentResult = $conn->query($studentQuery);

                        if ($studentResult && $studentResult->num_rows > 0) {
                            $studentData = $studentResult->fetch_assoc();
                            echo "<li>{$studentData['student_name']} </li>";
                            echo "<input type='hidden' name='selectedStudents[]' value='$studentId'>";
                        }
                    }
                    echo "</ul>";
                } else {
                    echo "<br>", $status_student;
                }
                ?>
            </div>

         <!--   <div class="d-block mx-auto col-md-5 ">
                <label for="guide" class="form-label h6">Guide</label>
                <select class="form-select" id="guide" name="guide" required>
                    <option value="">Choose Guide</option>
                    
                    <?php
                    /*
                    $guideQuery = "SELECT * FROM faculty where role_id = 2";
                    $guideResult = $conn->query($guideQuery);
                    
                    if ($guideResult && $guideResult->num_rows > 0) {
                        while ($guideData = $guideResult->fetch_assoc()) {
                            echo "<option value='{$guideData['faculty_id']}'>{$guideData['faculty_short_name']}({$guideData['faculty_name']})</option>";
                        }
                    } else {
                        echo "<option value='' disabled>No guides available</option>";
                    }
                    */
                    ?>
                    
                </select>
            </div>
                -->

            <input class="w-25 btn btn-primary btn-lg d-block mx-auto mt-3" type="submit" value="Submit">
        </form> <!-- Move the closing form tag here -->
        <hr class="my-4">
    </div>

</body>

</html>