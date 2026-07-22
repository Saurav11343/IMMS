<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Groups</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');

?>

<body>

<main >
        <h2>Guide Groups</h2>

        <?php
        if (isset($_SESSION['academic_id'])) {
            $academic_id =$_SESSION['academic_id']; 
        } 
        else {
            if (isset($_POST['academic_id'])) {
                $academic_id = $_POST['academic_id'];
                $_SESSION['academic_id'] = $academic_id;
            }
        }

        
        if (($_SESSION['faculty_id'])) {
            $Faculty_id = $_SESSION['faculty_id'];
            if (isset($_POST['subject'])) { 
                $subject_id = $_POST['subject']; 
            } else {
                die("Subject ID not set. Please go back and select a subject.");
            }
            $selectstudentQuery = "SELECT students.*, enrolled_subject.subject_id,subject.subject_name
                       FROM students
                       JOIN enrolled_subject ON students.student_id = enrolled_subject.student_id
                       JOIN subject ON enrolled_subject.subject_id = subject.subject_id
                       WHERE subject.faculty_id = '$Faculty_id' 
                       AND subject.academic_id = '$academic_id'
                       AND subject.subject_id = $subject_id";

            $SelectStudentpResult = $conn->query($selectstudentQuery);

         if ($SelectStudentpResult && $SelectStudentpResult->num_rows > 0) {
                $sr=1;
                echo '
                <form action="/guide/student_marks.php" method="post" class="mb-5">
                    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">Enrollment No.</th>
                                        <th scope="col">Name</th>
                                        
                                        <th>Internal-1 Marks</th>
                                        <th>Internal-2 Marks</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>';
                                $heading=0;
                while ($studentData = $SelectStudentpResult->fetch_assoc()) {
                    $StudentId = $studentData['student_id'];
                    
                    if ($heading == 0){
                        $subjectName = htmlspecialchars($studentData['subject_name'], ENT_QUOTES, 'UTF-8');
                        echo "<h2>Subject Name : $subjectName</h2>";
                        $heading+=1;
                    }
                    echo "<tr>";
                        echo "<td>$sr</td>";
                        echo "<td>{$studentData['enrollment']}</td>";
                        echo "<td>{$studentData['student_name']}</td>";


                        $student_id = $conn->real_escape_string($studentData['student_id']);
                        $subject_id = $conn->real_escape_string($studentData['subject_id']);
                        $academic_id = $conn->real_escape_string($academic_id);


                        $checkMarksQuery = "SELECT * FROM internal_marks 
                                WHERE student_id = '$student_id' 
                                AND subject_id = '$subject_id' 
                                AND academic_id = '$academic_id'";
                        $checkMarksResult = $conn->query($checkMarksQuery);

                        echo '<form id="hiddenForm" action="/guide/student_marks.php" method="post">';

                        if ($checkMarksResult && $checkMarksResult->num_rows > 0) {
                            while ($markData = $checkMarksResult->fetch_assoc()) {
                                echo "<td><input type='number' name='IM1' value='" . htmlspecialchars($markData['internal_mark1'], ENT_QUOTES, 'UTF-8') . "'></td>";
                                echo "<td><input type='number' name='IM2' value='" . htmlspecialchars($markData['internal_mark2'], ENT_QUOTES, 'UTF-8') . "'></td>";
                            }
                            

                        } else {
                            echo '<td><input type="number" name="IM1"></td>';
                            
                            echo '<td><input type="number" name="IM2"></td>';
                        }

                       
                           
                            echo "<td>";
                            echo '<input type="hidden" name="StudentId" value="' . $StudentId . '">';
                            echo '<input type="hidden" name="AcademicID" value="' . $academic_id . '">';
                            echo '<input type="hidden" name="SubjectID" value="' . $studentData['subject_id'] . '">';
                            echo '<input class="btn btn-primary" type="submit" value="submit">';
                            echo '</form>';
                            echo "</td>";
                        echo "</td>";
                        echo "</tr>";


                

                    $sr++;

                }
                echo '
                </tbody>
            </table>
        </div>
   
</form>';
            } else {
                echo "<h6>No groups in the current academic year</h6>";
            }
        } else {
            echo "<h6>Session data not available. Please log in again.</h6>";
        }
        ?>
    </main>
</body>

</html>
