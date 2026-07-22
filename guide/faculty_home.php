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

    // Check if faculty ID is set
    if (isset($_SESSION['faculty_id'])) {
        $faculty_id = $_SESSION['faculty_id'];

        // Check if subject is set in POST or SESSION
        if (isset($_POST['subject']) && !empty($_POST['subject'])) {
            $subject_id = $_POST['subject'];
            $_SESSION['subject_id'] = $subject_id; // Store subject_id in session
        } elseif (isset($_SESSION['subject_id'])) {
            $subject_id = $_SESSION['subject_id'];
        } else {
            die("Subject ID not set. Please go back and select a subject.");
        }
    } else {
        die("Faculty ID not set. Please log in again.");
    }
    ?>

    <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center"></h2>
    
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <form class="needs-validation" action="/exam_crood/exam_shedule_form.php" method="post">
            <input type="hidden" name="subject_id" value="<?php echo htmlspecialchars($subject_id, ENT_QUOTES, 'UTF-8'); ?>">
            
            <hr class="my-4">
            
            <div class="w-75 d-block mx-auto">
                <div class="row g-3">
                    <!-- Card 1 -->
                    <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_grade.png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Exam Grade</h5>
                                <p class="card-text">Allow faculty to grade for individual exam</p>
                                <a href="/guide/faculty_exam_history.php?subject_id=<?php echo urlencode($subject_id); ?>" class="btn btn-primary">Grading</a>
                            </div>
                        </div>
                    </div>


                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_agg_result.png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Exam Aggegate</h5>
                                <p class="card-text">Allow faculty to grade for individual exam</p>
                                <a href="/guide/agg_result.php" class="btn btn-primary">Results</a>
                            </div>
                        </div>
                    </div>


                     <!-- Card 2 -->
                     <div class="col-md-4">
                        <div class="card" style="width: 18rem;">
                            <img src="/images/exam_shedule.png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Exam schedule</h5>
                                <p class="card-text">Allow faculty to grade for individual exam</p>
                                <a href="/guide/faculty_exam_schedule.php" class="btn btn-primary">Schedule</a>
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
