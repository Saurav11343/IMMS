<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Details</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <style>
        .exam-group {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
        }

        .exam-header {
            background-color: #f1f1f1;
            padding: 10px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
        }

        .table th,
        .table td {
            width: 50%; /* Set the width for table columns */
        }

        .table th.subject-name,
        .table td.subject-name {
            width: 60%; /* Fixed width for Subject Name column */
        }

        .table th.subject-code,
        .table td.subject-code {
            width: 20%; /* Fixed width for Subject Code column */
        }

        .table th.actions,
        .table td.actions {
            width: 20%; /* Fixed width for Actions column */
        }
    </style>
</head>

<body>
    <?php
    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');
    ?>

    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2>Exam Details</h2>

        <?php
        // Query to fetch grouped exam details
        $query = "
            SELECT ay.academic_year, d.degree_name, sem.semester_number, s.subject_name, s.subject_code
            FROM academic_year ay
            JOIN degrees d ON ay.degree_id = d.degree_id
            JOIN semesters sem ON ay.semester_id = sem.semester_id
            JOIN subject s ON ay.academic_id = s.academic_id
            ORDER BY ay.academic_year, d.degree_name, sem.semester_number, s.subject_name";

        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $currentAcademicYear = '';
            $currentDegree = '';
            $currentSemester = '';

            while ($row = $result->fetch_assoc()) {
                // Group by Academic Year, Course, and Semester
                if ($currentAcademicYear != $row['academic_year'] || $currentDegree != $row['degree_name'] || $currentSemester != $row['semester_number']) {
                    if ($currentAcademicYear != '') {
                        // Close previous group
                        echo '</tbody></table></div>';
                    }
                    $currentAcademicYear = $row['academic_year'];
                    $currentDegree = $row['degree_name'];
                    $currentSemester = $row['semester_number'];

                    // Display Academic Year, Course, and Semester in a single row
                    echo "<div class='exam-group'>
                            <div class='exam-header'>
                                <span>Academic Year: {$row['academic_year']}</span>
                                <span>Course: {$row['degree_name']}</span>
                                <span>Semester: {$row['semester_number']}</span>
                            </div>";

                    // Create table header for subjects
                    echo '<table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th class="subject-name">Subject Name</th>
                                    <th class="subject-code">Subject Code</th>
                                    <th class="actions">Actions</th>
                                </tr>
                            </thead>
                            <tbody>';
                }

                // Display subject details in table rows
                echo "<tr>
                        <td class='subject-name'>{$row['subject_name']}</td>
                        <td class='subject-code'>{$row['subject_code']}</td>
                        <td class='actions'>
                            <a href='/exam_crood/exam_subject_result_pdf.php?subject_code={$row['subject_code']}' class='btn btn-primary'>Get Result</a>
                        </td>
                      </tr>";
            }

            // Close the last table
            echo '</tbody></table></div>';
        } else {
            echo "<p>No exam details found.</p>";
        }

        $conn->close();
        ?>
    </div>
</body>

</html>
