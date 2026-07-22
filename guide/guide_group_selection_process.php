<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Selection</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<body>
    <?php
    require_once(__DIR__ . '/../authentication/database.php');
    session_start(); // Ensure session is started

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $selectedCourse = $_POST["course"];
        $selectedSemester = $_POST["semester"];
        $selectedAcademicYear = $_POST["academic_year"];

        // Prepare and execute query to get academic_id
        $checkquery = "SELECT academic_id FROM academic_year 
                       WHERE degree_id = ? AND semester_id = ? AND academic_year = ?";
        $stmt = $conn->prepare($checkquery);
        $stmt->bind_param("iis", $selectedCourse, $selectedSemester, $selectedAcademicYear);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $academicId = $row['academic_id'];
            $_SESSION['academic_id'] = $academicId;

            // Prepare and execute query to get subjects
            $subjectquery = "SELECT subject.subject_id, subject.subject_name 
                             FROM subject 
                             JOIN academic_year ON subject.academic_id = academic_year.academic_id 
                             WHERE academic_year.degree_id = ? 
                             AND academic_year.semester_id = ? 
                             AND academic_year.academic_year = ?";
            $stmt = $conn->prepare($subjectquery);
            $stmt->bind_param("iis", $selectedCourse, $selectedSemester, $selectedAcademicYear);
            $stmt->execute();
            $subjectresult = $stmt->get_result();

            echo '
            <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Select Subject</h2>
            <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <hr class="my-4">
                <form class="needs-validation" id="subjectForm" action="/guide/faculty_home.php" method="post">
                    <div class="w-75 d-block mx-auto row g-3">
                        <div class="d-block mx-auto col-md-5">
                            <label for="subject" class="form-label h6">Subject</label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="">Choose Subject</option>';

            if ($subjectresult && $subjectresult->num_rows > 0) {
                while ($subjectdata = $subjectresult->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($subjectdata['subject_id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($subjectdata['subject_name'], ENT_QUOTES, 'UTF-8') . "</option>";
                }
            }

            echo '
                            </select>
                            <div class="invalid-feedback">
                                Please select a valid subject.
                            </div>
                        </div>
                        <input type="hidden" name="academic_id" value="' . htmlspecialchars($academicId, ENT_QUOTES, 'UTF-8') . '">
                       
                        <input class="w-25 btn btn-primary btn-lg d-block mx-auto" type="submit" value="Submit">
                    </div>
                    <hr class="my-4">
                </form>
            </div>';

        } else {
            echo "No academic record found for the selected course, semester, and academic year.";
        }
    }
    ?>

    <script src="/bootstraps/js/bootstrap.bundle.js"></script>
</body>

</html>
