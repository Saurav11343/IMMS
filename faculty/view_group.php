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
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2>Groups Details</h2>


        <?php
        $academicId = $_SESSION['academic_id'];
        $ViewgroupQuery = "SELECT * FROM group_header WHERE  academic_id='$academicId'";
        $ViewgroupResult = $conn->query($ViewgroupQuery);




        if ($ViewgroupResult && $ViewgroupResult->num_rows > 0) {
            echo "<div class='container px-4 py-5' id='featured-3'>";
            echo "<div class='row g-4 py-5 row-cols-1 row-cols-lg-3'>";

            while ($groupData = $ViewgroupResult->fetch_assoc()) {

                $GroupHeaderId=$groupData['group_header_id'];
                echo "<div class='feature col'>";
                echo "<div class='feature-icon bg-light text-dark bg-gradient'>";
                echo "<h2>{$groupData['groupname']}</h2>";
                echo "<p><b>Project Title :</b> {$groupData['project_title']}</p>";
                echo "<p><b>Front End :</b> {$groupData['frontend']}</p>";
                echo "<p><b>back End :</b> {$groupData['backend']}</p>";

                $guideid = $groupData['guide_id'];
                $guidenameQuery = "SELECT faculty_name FROM faculty WHERE faculty_id='$guideid'";
                $guidenameResult = $conn->query($guidenameQuery);

                if ($guidenameResult &&  $guidenameResult->num_rows == 1) {
                    $guidenameData = $guidenameResult->fetch_assoc();
                    echo "<p><b>Guide Name : </b>{$guidenameData['faculty_name']}</p>";
                }
                echo "<a href='/faculty/view_group_detail.php?GroupHeaderId=$GroupHeaderId' class='btn btn-primary'>View Group</a>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<h6>NO group in current academic year</h6>";
        }
        ?>
    </main>

</body>

</html>