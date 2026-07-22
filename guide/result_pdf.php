<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start(); // Start output buffering

require_once(__DIR__ . '/../vendor/autoload.php'); // Adjust the path as needed
require_once(__DIR__ . '/../authentication/database.php'); // Include your database connection

if (isset($_POST['academic_id']) && isset($_POST['subject_id'])) {
    $academic_id = $_POST['academic_id'];
    $subject_id = $_POST['subject_id'];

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
    
    if (!$stmt) {
        die("Query preparation failed: " . $conn->error);
    }
    
    $stmt->bind_param("ii", $subject_id, $academic_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are results
    if ($result->num_rows > 0) {
        // Initialize PDF
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 12); // Decrease font size to 12px

        // Create table header
        $html = '<h2 style="font-size: 14px;">Student Exam Results</h2>
                 <table border="1" cellspacing="0" cellpadding="2" style="border-collapse: collapse; border: 1px solid black;"> 
                 <thead>
                     <tr>
                         <th style="width: 67px;">Enrollment No.</th>
                         <th style="width: 68px;">Name</th>
                         <th style="width: 67px;">Internal Mark 1</th> 
                         <th style="width: 67px;">Internal Mark 2</th> 
                         <th style="width: 67px;">Internal Mark 3</th> 
                         <th style="width: 68px;">Internal Mark 4</th> 
                         <th style="width: 67px;">Internal Mark 5</th> 
                         <th style="width: 68px;">Final Marks</th>
                     </tr>
                 </thead>
                 <tbody>';

        while ($row = $result->fetch_assoc()) {
            $marks = [
                $row['internal_mark1'],
                $row['internal_mark2'],
                $row['internal_mark3'],
                $row['internal_mark4'],
                $row['internal_mark5']
            ];

            // Calculate final marks by taking the best 3
            sort($marks);
            $final_marks = array_sum(array_slice($marks, 2)) / 3; // Average of the best three marks

            $html .= "<tr>
                        <td style='width: 60px;'>{$row['enrollment']}</td>
                        <td style='width: 60px;'>{$row['student_name']}</td>
                        <td style='width: 60px;'>" . htmlspecialchars($row['internal_mark1'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td style='width: 60px;'>" . htmlspecialchars($row['internal_mark2'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td style='width: 60px;'>" . htmlspecialchars($row['internal_mark3'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td style='width: 60px;'>" . htmlspecialchars($row['internal_mark4'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td style='width: 60px;'>" . htmlspecialchars($row['internal_mark5'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td style='width: 60px;'>" . number_format($final_marks, 2) . "</td>
                       </tr>";
        }

        $html .= '</tbody></table>';
        $pdf->writeHTML($html, true, false, true, false, '');
        
        ob_end_clean(); // Clear output buffer before generating PDF
        $pdf->Output('student_results.pdf', 'D'); // Download the PDF
    } else {
        echo "No results found for the specified academic year and subject.";
    }

    $stmt->close();
} else {
    echo "Invalid parameters.";
}
?>