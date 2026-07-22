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
<h2 class="ms-sm-auto col-lg-10 px-md-4 text-center"></h2>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <form class="needs-validation" action="/exam_crood/exam_shedule_form.php" method="post">

            <hr class="my-4">
            
            <div class="w-75 d-block mx-auto">
                <div class="row g-3">
                    <!-- Card 1 -->
                    
                    <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_shedule.png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Exam Creation</h5>
                                <p class="card-text">create new exam schedules by selecting the course, date and time</p>
                                <a href="/exam_crood/exam_shedule_form.php" class="btn btn-primary">Create</a>
                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_cal.png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Exam Calander</h5>
                                <p class="card-text">Check Upcoming Exam and can update or delete</p>
                                <a href="/exam_crood/exam_history.php" class="btn btn-primary">schedule</a>
                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Card 3 -->
                    <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_grade.png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Exam Result</h5>
                                <p class="card-text">Check Exam result individual exam and aggregated result</p>
                                <a href="/exam_crood/exam_crood_agg_result_home.php" class="btn btn-primary">Result</a>
                            </div>
                        </div>
                    </div>
                </div>
                

            </div>
            <hr class="my-4">
        </form>
    </div>

</body>

</html>