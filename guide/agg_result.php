<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <style>
        .upcoming-exams {
            border: 2px solid yellow;
            background-color: #fffacd; /* Light yellow */
            padding: 15px;
            margin-bottom: 20px;
        }
        .ongoing-exams {
            border: 2px solid green;
            background-color: #e6ffe6; /* Light green */
            padding: 15px;
            margin-bottom: 20px;
        }
        .completed-exams {
            border: 2px solid red;
            background-color: #ffe6e6; /* Light red */
            padding: 15px;
            margin-bottom: 20px;
        }
        .low-mark {
            color: red; /* Highlight low marks in red */
            font-weight: bold; /* Make text bold */
            border: 2px solid red; /* Red border */
            background-color: #ffcccc; /* Reddish tint */
            padding: 5px; /* Add some padding */
        }
    </style>
</head>

<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');
?>

<body>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Student Exam Results</h2>

    <?php
    // Fetch faculty ID from session
    if (isset($_SESSION['faculty_id'])) {
        $faculty_id = $_SESSION['faculty_id'];

        // Check if academic_id and subject_id are set in session
        if (isset($_SESSION['academic_id']) && isset($_SESSION['subject_id'])) {
            $academic_id = $_SESSION['academic_id'];
            $subject_id = $_SESSION['subject_id'];

            // Query to fetch students and their internal marks
            $studentMarksQuery = "
                SELECT s.student_id, s.student_name, s.enrollment, 
                       im.internal_mark1, im.internal_mark2, im.internal_mark3, 
                       im.internal_mark4, im.internal_mark5
                FROM students s
                LEFT JOIN internal_marks im ON s.student_id = im.student_id 
                WHERE im.subject_id = ? AND im.academic_id = ?
                ORDER BY s.student_name";

            $stmt = $conn->prepare($studentMarksQuery);
            $stmt->bind_param("ii", $subject_id, $academic_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                echo '
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Enrollment No.</th>
                                <th>Name</th>
                                <th>Internal Mark 1</th>
                                <th>Internal Mark 2</th>
                                <th>Internal Mark 3</th>
                                <th>Internal Mark 4</th>
                                <th>Internal Mark 5</th>
                            </tr>
                        </thead>
                        <tbody>';

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['enrollment']}</td>
                        <td>{$row['student_name']}</td>
                        <td class='" . ($row['internal_mark1'] < 33 ? 'low-mark' : '') . "'>" . htmlspecialchars($row['internal_mark1'], ENT_QUOTES, 'UTF-8') . "</td>
                        <td class='" . ($row['internal_mark2'] < 33 ? 'low-mark' : '') . "'>" . htmlspecialchars($row['internal_mark2'], ENT_QUOTES, 'UTF-8') . "</td>
                        <td class='" . ($row['internal_mark3'] < 33 ? 'low-mark' : '') . "'>" . htmlspecialchars($row['internal_mark3'], ENT_QUOTES, 'UTF-8') . "</td>
                        <td class='" . ($row['internal_mark4'] < 33 ? 'low-mark' : '') . "'>" . htmlspecialchars($row['internal_mark4'], ENT_QUOTES, 'UTF-8') . "</td>
                        <td class='" . ($row['internal_mark5'] < 33 ? 'low-mark' : '') . "'>" . htmlspecialchars($row['internal_mark5'], ENT_QUOTES, 'UTF-8') . "</td>
                    </tr>";
                }

                echo '
                        </tbody>
                    </table>
                </div>';

                // Add "Get Result" button at the bottom
                echo '<form action="/guide/result_pdf.php" method="post" class="mt-3">
                        <input type="hidden" name="academic_id" value="' . htmlspecialchars($academic_id, ENT_QUOTES, 'UTF-8') . '">
                        <input type="hidden" name="subject_id" value="' . htmlspecialchars($subject_id, ENT_QUOTES, 'UTF-8') . '">
                        <button class="btn btn-primary" type="submit">Get Result</button>
                      </form>';
            } else {
                echo "<h6>No students found for the selected subject and academic year.</h6>";
            }

            $stmt->close();
        } else {
            echo "<h6>Please ensure that academic year and subject are selected.</h6>";
        }
    } else {
        echo "<h6>Session data not available. Please log in again.</h6>";
    }
    ?>
</main>
</body>

</html>
