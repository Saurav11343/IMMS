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

            // Prepare to check for existing internal marks for each subject
            $internalMarksBySubject = [];
            if ($subjectresult && $subjectresult->num_rows > 0) {
                // Fetch all subjects into an array
                $subjects = [];
                while ($subjectdata = $subjectresult->fetch_assoc()) {
                    $subjects[] = $subjectdata; // Store all subjects
                }

                // Prepare to check for existing internal marks
                $internalMarksCheckQuery = "SELECT subject_id, exam_name FROM exam_schedules WHERE subject_id IN (" . implode(',', array_column($subjects, 'subject_id')) . ")";
                $stmt = $conn->prepare($internalMarksCheckQuery);
                $stmt->execute();
                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) {
                    $internalMarksBySubject[$row['subject_id']][] = $row['exam_name'];
                }
                $stmt->close();
            }

            // HTML output
            echo '
            <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Select Subject, Date, and Time</h2>
            <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <hr class="my-4">
                <form class="needs-validation" id="subjectForm" action="/exam_crood/exam_shedule_process.php" method="post" novalidate>
                    <div class="w-75 d-block mx-auto row g-3">
                        <div class="d-block mx-auto col-md-5">
                            <label for="subject" class="form-label h6">Subject</label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="">Choose Subject</option>';

            foreach ($subjects as $subject) {
                echo "<option value='" . htmlspecialchars($subject['subject_id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($subject['subject_name'], ENT_QUOTES, 'UTF-8') . "</option>";
            }

            echo '
                            </select>
                            <div class="invalid-feedback">
                                Please select a valid subject.
                            </div>
                        </div>
                        
                        <!-- Exam Date Field -->
                        <div class="d-block mx-auto col-md-5">
                            <label for="exam_date" class="form-label h6">Exam Date</label>
                            <input type="date" class="form-control" id="exam_date" name="exam_date" required>
                            <div class="invalid-feedback">
                                Please select an exam date.
                            </div>
                        </div>

                        <!-- Internal Marks Field -->
                        <div class="d-block mx-auto col-md-5">
                            <label for="exam_name" class="form-label h6">Select Internal Marks</label>
                            <select class="form-select" id="exam_name" name="exam_name" required>
                                <option value="">Choose Internal Marks</option>';

            $internalMarks = ['internal_mark1', 'internal_mark2', 'internal_mark3', 'internal_mark4', 'internal_mark5'];

            foreach ($internalMarks as $mark) {
                $disabled = '';
                echo "<option value='$mark' $disabled>" . ucfirst(str_replace('_', ' ', $mark)) . "</option>";
            }

            echo '
                            </select>
                            <div class="invalid-feedback">
                                Please select valid internal marks.
                            </div>
                        </div>

                        <!-- Exam Start Time Field -->
                        <div class="d-block mx-auto col-md-5">
                            <label for="exam_stime" class="form-label h6">Exam Start Time</label>
                            <input type="time" class="form-control" id="exam_stime" name="exam_stime" required>
                            <div class="invalid-feedback">
                                Please select an exam start time.
                            </div>
                        </div>

                        <!-- Exam End Time Field -->
                        <div class="d-block mx-auto col-md-5">
                            <label for="exam_etime" class="form-label h6">Exam End Time</label>
                            <input type="time" class="form-control" id="exam_etime" name="exam_etime" required>
                            <div class="invalid-feedback">
                                Please select an exam end time.
                            </div>
                        </div>

                        <!-- Hidden Fields for Course, Semester, and Academic ID -->
                        <input type="hidden" name="course" value="' . htmlspecialchars($selectedCourse, ENT_QUOTES, 'UTF-8') . '">
                        <input type="hidden" name="semester" value="' . htmlspecialchars($selectedSemester, ENT_QUOTES, 'UTF-8') . '">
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const subjectSelect = document.getElementById('subject');
            const internalMarksSelect = document.getElementById('exam_name');
            const internalMarksData = <?php echo json_encode($internalMarksBySubject); ?>;

            subjectSelect.addEventListener('change', function () {
                const selectedSubjectId = this.value;

                // Enable all options initially
                Array.from(internalMarksSelect.options).forEach(option => {
                    option.disabled = false; // Reset all to enabled
                });

                // Disable options based on the selected subject
                if (internalMarksData[selectedSubjectId]) {
                    internalMarksData[selectedSubjectId].forEach(mark => {
                        Array.from(internalMarksSelect.options).forEach(option => {
                            if (option.value === mark) {
                                option.disabled = true; // Disable the specific option
                            }
                        });
                    });
                }
            });
        });

        // Example JavaScript for form validation
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
</body>

</html>
