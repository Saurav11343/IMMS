<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Groups</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');
?>

<body>

<main>
    <h2></h2>

    <?php
    if (isset($_SESSION['faculty_id'])) {
        $faculty_id = $_SESSION['faculty_id'];

        // Check if subject is set in POST or SESSION
        if (isset($_POST['subject_id']) && !empty($_POST['subject_id'])) {
            $subject_id = $_POST['subject_id'];
            $_SESSION['subject_id'] = $subject_id; // Store subject_id in session
        } elseif (isset($_SESSION['subject_id'])) {
            $subject_id = $_SESSION['subject_id'];
        } else {
            die("Subject ID not set. Please go back and select a subject.");
        }

        // Check if academic_id is set in POST or SESSION
        if (isset($_SESSION['academic_id'])) {
            $academic_id = $_SESSION['academic_id'];
        } else {
            if (isset($_POST['academic_id'])) {
                $academic_id = $_POST['academic_id'];
                $_SESSION['academic_id'] = $academic_id;
            } else {
                die("Academic ID not set. Please select an academic year.");
            }
        }

        // Get exam name from POST or SESSION
        $exam_name = $_POST['exam_name'] ?? ($_SESSION['exam_name'] ?? '');
        if (empty($exam_name)) {
            die("Exam details not set. Please select an exam.");
        }

        // Fetch students enrolled in the selected subject and academic year
        $selectStudentQuery = "
            SELECT students.*, enrolled_subject.subject_id
            FROM students
            JOIN enrolled_subject ON students.student_id = enrolled_subject.student_id
            JOIN subject ON enrolled_subject.subject_id = subject.subject_id
            WHERE subject.faculty_id = ? 
            AND subject.academic_id = ?
            AND subject.subject_id = ?";

        $stmt = $conn->prepare($selectStudentQuery);
        $stmt->bind_param("iii", $faculty_id, $academic_id, $subject_id);
        $stmt->execute();
        $selectStudentResult = $stmt->get_result();

        if ($selectStudentResult && $selectStudentResult->num_rows > 0) {
            echo '
            <form action="/guide/student_marking_process.php" method="post" class="mb-5">
                <input type="hidden" name="academic_id" value="' . htmlspecialchars($academic_id, ENT_QUOTES, 'UTF-8') . '">
                <input type="hidden" name="subject_id" value="' . htmlspecialchars($subject_id, ENT_QUOTES, 'UTF-8') . '">
                <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">Enrollment No.</th>
                                <th scope="col">Name</th>
                                <th scope="col">' . htmlspecialchars($exam_name, ENT_QUOTES, 'UTF-8') . '</th>
                            </tr>
                        </thead>
                        <tbody>';

            $sr = 1;
            while ($studentData = $selectStudentResult->fetch_assoc()) {
                $student_id = $studentData['student_id'];
                echo "<tr>";
                echo "<td>$sr</td>";
                echo "<td>{$studentData['enrollment']}</td>";
                echo "<td>{$studentData['student_name']}</td>";
            
                // Fetch existing marks for the specific student, subject, and academic year
                $checkMarksQuery = "
                    SELECT * FROM internal_marks 
                    WHERE student_id = ? AND subject_id = ? AND academic_id = ?";
            
                $checkMarksStmt = $conn->prepare($checkMarksQuery);
                $checkMarksStmt->bind_param("iii", $student_id, $subject_id, $academic_id);
                $checkMarksStmt->execute();
                $checkMarksResult = $checkMarksStmt->get_result();
            
                // Initialize mark value to empty
                $markValue = '';
                if ($checkMarksResult && $checkMarksResult->num_rows > 0) {
                    $markData = $checkMarksResult->fetch_assoc();
                    // Fetch the specific mark based on the exam name
                    $markValue = isset($markData[$exam_name]) ? htmlspecialchars($markData[$exam_name], ENT_QUOTES, 'UTF-8') : '';
                }
            
                // Create input fields
                echo "<td>
                        <input type='hidden' name='student_id[]' value='$student_id'>
                        <input type='hidden' name='exam_name[]' value='" . htmlspecialchars($exam_name, ENT_QUOTES, 'UTF-8') . "'>
                        <input type='number' name='marks[]' value='$markValue' min='0' max='100'>  <!-- Set min and max as necessary -->
                      </td>";
                echo "</tr>";
                $sr++;
            }
            echo '
            </tbody>
            </table>
            <button class="btn btn-primary" type="submit">Submit All Marks</button>
            </div>
            </form>';
        } else {
            echo "<h6>No students in the current academic year for the selected subject.</h6>";
        }
    } else {
        echo "<h6>Session data not available. Please log in again.</h6>";
    }
    ?>
</main>
</body>

</html>
