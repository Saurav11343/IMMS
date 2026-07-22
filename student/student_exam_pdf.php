<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start(); // Start output buffering

require_once(__DIR__ . '/../vendor/autoload.php'); // Include TCPDF library
require_once(__DIR__ . '/../authentication/database.php'); // Include your database connection

if (isset($_GET['subject_id'])) {
    $subject_id = intval($_GET['subject_id']); // Sanitize the input

    // Query to get students and their internal marks for the specified subject
    $query = "
        SELECT s.student_name, s.enrollment, 
               im.internal_mark1, im.internal_mark2, im.internal_mark3, 
               im.internal_mark4, im.internal_mark5
        FROM students s
        JOIN internal_marks im ON s.student_id = im.student_id
        WHERE im.subject_id = $subject_id"; // Use subject_id directly in the query

    $result = $conn->query($query);

    // Check if any results are returned
    if ($result && $result->num_rows > 0) {
        // Initialize PDF
        $pdf = new TCPDF();
        $pdf->SetTitle('Student Results');
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 12); // Set font size

        // Create table header
        $html = '<h2 style="font-size: 14px;">Student Results for Subject ID: ' . htmlspecialchars($subject_id, ENT_QUOTES, 'UTF-8') . '</h2>
                 <table border="1" cellspacing="0" cellpadding="2" style="border-collapse: collapse;"> 
                 <thead>
                     <tr>
                         <th style="width: 67px;">Enrollment No.</th>
                         <th style="width: 67px;">Name</th>
                         <th style="width: 68px;">Internal Mark 1</th> 
                         <th style="width: 67px;">Internal Mark 2</th> 
                         <th style="width: 67px;">Internal Mark 3</th> 
                         <th style="width: 67px;">Internal Mark 4</th> 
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
                        <td>{$row['enrollment']}</td>
                        <td>{$row['student_name']}</td>
                        <td>" . htmlspecialchars($row['internal_mark1'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td>" . htmlspecialchars($row['internal_mark2'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td>" . htmlspecialchars($row['internal_mark3'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td>" . htmlspecialchars($row['internal_mark4'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td>" . htmlspecialchars($row['internal_mark5'], ENT_QUOTES, 'UTF-8') . "</td> 
                        <td>" . number_format($final_marks, 2) . "</td>
                       </tr>";
        }

        $html .= '</tbody></table>';
        $pdf->writeHTML($html, true, false, true, false, '');

        ob_end_clean(); // Clear output buffer before generating PDF
        $pdf->Output('student_results.pdf', 'D'); // Download the PDF
    } else {
        echo "No results found for the specified subject.";
    }

    $conn->close();
} else {
    echo "No subject ID specified.";
}
?>
