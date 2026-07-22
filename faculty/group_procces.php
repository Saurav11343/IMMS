<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proccess</title>
</head>

<body>
    <?php
  
    require_once(__DIR__ . '/../authentication/database.php');

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $groupName = $_POST["group_name"];
        $projectTitle = $_POST["ptitle"];

        $academic_id = $_POST["academic_id"];

        $frontend = isset($_POST["frontend"]) ? implode(', ', $_POST["frontend"]) : '';
        $backend = isset($_POST["backend"]) ? implode(', ', $_POST["backend"]) : '';
        echo $academic_id;

        $insertHeaderQuery = "INSERT INTO group_header (groupname, project_title, frontend, backend, academic_id)VALUES ('$groupName', '$projectTitle', '$frontend', '$backend','$academic_id')";
        $conn->query($insertHeaderQuery);

        $groupHeaderId = $conn->insert_id;

        if (isset($_POST["selectedStudents"])) {
            $selectedStudents = $_POST["selectedStudents"];

            foreach ($selectedStudents as $studentId) {
                $insertDetailsQuery = "INSERT INTO group_details (group_header_id, student_id) VALUES ('$groupHeaderId', '$studentId')";
                $conn->query($insertDetailsQuery);
            }
        }


        header("Location: /faculty/confirmation.php?success=true");
        exit();
    } else {

        //header("Location: groups.php");
        exit();
    }
    ?>



</body>

</html>