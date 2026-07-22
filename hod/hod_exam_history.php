<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Schedule</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <style>
        .exam-group {
            margin-bottom: 20px;
            padding: 10px;
        }

        .exam-header {
            padding: 10px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
        }

        /* Specific styles for each exam category */
        .upcoming-exams {
            border: 2px solid orange; /* Border color for upcoming exams */
            background-color: #fff3cd; /* Light yellow background */
        }

        .ongoing-exams {
            border: 2px solid green; /* Border color for ongoing exams */
            background-color: #d4edda; /* Light green background */
        }

        .completed-exams {
            border: 2px solid red; /* Border color for completed exams */
            background-color: #f8d7da; /* Light red background */
        }

        .subject-group {
            border: 1px solid #ccc; /* Border around subject groups */
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px; /* Rounded corners for the subject group */
        }

        .table th,
        .table td {
            width: 50%; /* Set the width for table columns */
        }

        .table th.subject-name,
        .table td.subject-name {
            width: 50%; /* Fixed width for Subject Name column */
        }

        .table th.exam-name,
        .table td.exam-name {
            width: 30%; /* Fixed width for Exam Name column */
        }

        .table th.exam-date,
        .table td.exam-date {
            width: 20%; /* Fixed width for Exam Date column */
        }
    </style>
</head>

<body>
    <?php
    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');
    ?>

    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <?php
        // Get the current date for comparison
        $currentDate = date('Y-m-d');

        // Query to fetch exam schedules
        $query = "
            SELECT es.exam_id, es.exam_name, es.exam_date, d.degree_name, sem.semester_number, s.subject_name
            FROM exam_schedules es
            JOIN degrees d ON es.degree_id = d.degree_id
            JOIN semesters sem ON es.semester_id = sem.semester_id
            JOIN subject s ON es.subject_id = s.subject_id
            ORDER BY es.exam_date, d.degree_name, sem.semester_number, s.subject_name";

        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $groupedExams = [
                'upcoming' => [],
                'ongoing' => [],
                'completed' => [],
            ];

            while ($row = $result->fetch_assoc()) {
                if ($row['exam_date'] > $currentDate) {
                    $groupedExams['upcoming'][$row['subject_name']][] = $row;
                } elseif ($row['exam_date'] == $currentDate) {
                    $groupedExams['ongoing'][$row['subject_name']][] = $row;
                } else {
                    $groupedExams['completed'][$row['subject_name']][] = $row;
                }
            }

            // Function to display grouped exams
            function displayGroupedExams($groupedExams, $title, $class) {
                if (count($groupedExams) > 0) {
                    echo "<div class='exam-group $class'>"; // Add class for styling
                    echo "<div class='exam-header'><span>{$title}</span></div>";

                    foreach ($groupedExams as $subject => $exams) {
                        echo "<div class='subject-group'>";
                        echo "<h5>{$subject}</h5>"; // Display subject name
                        echo '<table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="exam-name">Exam Name</th>
                                        <th class="exam-date">Exam Date</th>
                                    </tr>
                                </thead>
                                <tbody>';

                        foreach ($exams as $exam) {
                            echo "<tr>
                                    <td class='exam-name'>{$exam['exam_name']}</td>
                                    <td class='exam-date'>{$exam['exam_date']}</td>
                                  </tr>";
                        }

                        echo '</tbody></table></div>'; // Close subject table
                    }

                    echo '</div>'; // Close exam-group div
                }
            }

            // Display exams by categories
            echo "<h2>Exam Schedule</h2>"; // Title for the section
            displayGroupedExams($groupedExams['upcoming'], 'Upcoming Exams', 'upcoming-exams'); // Add class for upcoming exams
            displayGroupedExams($groupedExams['ongoing'], 'Ongoing Exams', 'ongoing-exams'); // Add class for ongoing exams
            displayGroupedExams($groupedExams['completed'], 'Completed Exams', 'completed-exams'); // Add class for completed exams

        } else {
            echo "<p>No exam schedules found.</p>";
        }

        $conn->close();
        ?>
    </div>
</body>

</html>
