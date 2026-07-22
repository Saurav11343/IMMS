<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selection</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<body>
    <?php
    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');
    ?>

    

    <main class="table-responsive col-md-9 mx-auto">
        <form class="needs-validation" action="/exam_crood/exam_shedule_form.php" method="post">
            <hr class="my-4">

            <div class="w-75 d-block mx-auto">
                <div class="row g-3">
                    <!-- Card 1 -->
                    <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_cal.png" class="card-img-top" alt="Exam Calendar">
                            <div class="card-body">
                                <h5 class="card-title">Exam Calendar</h5>
                                <p class="card-text">Check upcoming exams and manage scheduling.</p>
                                <a href="/student/student_exam_schedule.php" class="btn btn-primary">View Schedule</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_grade.png" class="card-img-top" alt="Exam Result">
                            <div class="card-body">
                                <h5 class="card-title">Exam Results</h5>
                                <p class="card-text">Check results for individual exams and aggregated results.</p>
                                <a href="/student/student_result.php" class="btn btn-primary">View Results</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4">
        </form>
    </main>

   
</body>

</html>
