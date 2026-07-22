<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <link rel="stylesheet" href="/authentication/login.css">
</head>

<body class="text-center">
    <div class="p-3 w-100 ">
        <?php
       
        require_once(__DIR__ . '/../authentication/database.php');


        $GroupHeaderId = $_GET['GroupHeaderId'];

        $deleteGroupHeaderQuery = "DELETE FROM group_header WHERE group_header_id = '$GroupHeaderId'";

        if ($conn->query($deleteGroupHeaderQuery) === TRUE) {
            echo '<h1 class="text-success">Group Deleted Successfully</h1>';
            echo '<h6>You will Auto-redirect in 3 seconds</h1>';
            header("Refresh: 3; URL=/faculty/view_group.php");
        } else {
            echo '<h1 class="text-danger">Something went wrong!</h1>';
            echo '<h6>You will Auto-redirect in 3 seconds</h1>';
            header("Refresh: 3; URL=/faculty/view_group_detail.php?GroupHeaderId=$GroupHeaderId");
        }
        ?>
    </div>
</body>

</html>