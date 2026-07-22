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
    <!--<canvas class="my-4 w-0" id="myChart" width="900" height="0"></canvas>
-->
    <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Select Course and Semester</h2>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">

        <form class="needs-validation" action="/guide/guide_group_selection_process.php" method="post">
            <hr class="my-4">
            <div class="w-75 d-block mx-auto row g-3">
                <div class="d-block mx-auto col-md-5 ">
                    <label for="Course" class="form-label h6">Course</label>
                    <select class="form-select" id="course" name="course" required>
                        <option value="">Choose Course</option>
                        <option value="1">BSC.CS</option>
                        <option value="2">BCA</option>
                        <option value="3">MSC.IT</option>
                        <option value="4">MCA</option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a valid course.
                    </div>
                </div>
                <div class="d-block mx-auto col-md-5">
                    <label for="Semester" class="form-label h6s">Semester</label>
                    <select class="form-select" id="semester" name="semester" required>
                        <option value="">Choose Semester</option>
                        <option value="1">I</option>
                        <option value="2">II</option>
                        <option value="3">III</option>
                        <option value="4">IV</option>
                        <option value="5">V</option>
                        <option value="6">VI</option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a valid Semester.
                    </div>
                </div>

                <div class="d-block mx-auto col-md-5">
                    <label for="acadmin" class="form-label h6">Acadmin Year</label>
                    <input type="text" class="form-select" id="acadmic" name="academic_year" placeholder="20XX-20XX" required>
                    <div class="invalid-feedback">
                        Please select a valid acadmin year.
                    </div>
                </div>

                <input class="w-25 btn btn-primary btn-lg d-block mx-auto" type="submit" value="Submit">

            </div>
            <hr class="my-4">
        </form>
    </div>

</body>

</html>