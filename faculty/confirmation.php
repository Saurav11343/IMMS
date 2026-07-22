<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmation</title>
  <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
  <link rel="stylesheet" href="/authentication/login.css">
</head>
<?php
session_start();
?>

<body class="text-center">
  <div class="p-3 w-100 ">
    <?php
    if (isset($_GET['success']) && $_GET['success'] === 'true') {
      echo '<h1 class="text-success">Group Entered Successfully</h1>';
      echo '<h6>You will Auto-redirect in 3 seconds</h1>';
      if (isset($_SESSION['academic_id'])) {
        $academicId = $_SESSION['academic_id'];


        echo '<form id="hiddenForm" action="/faculty/course_procces.php" method="post">';
        echo '<input type="hidden" name="academicID" value="' . $academicId . '">';
        echo '</form>';
      }
    } else {
      echo '<h1 class="text-danger">Something went wrong!</h1>';
      echo '<h6>You will Auto-redirect in 3 seconds</h1>';
      if (isset($_SESSION['academic_id'])) {
        $academicId = $_SESSION['academic_id'];

        echo '<form id="hiddenForm" action="/faculty/course_procces.php" method="post">';
        echo '<input type="hidden" name="academicID" value="' . $academicId . '">';
        echo '</form>';
      }
    }
    ?>
  </div>
  <script>
    setTimeout(function() {
      document.getElementById('hiddenForm').submit();
    }, 3000);
  </script>
</body>

</html>