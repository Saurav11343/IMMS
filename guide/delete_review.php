<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
  <link rel="stylesheet" href="/authentication/login.css">
    <title>Delete Review</title>
</head>

<body class="text-center">
<div class="p-3 w-100 ">
<?php

require_once(__DIR__ . '/../authentication/database.php');
if (isset($_POST['reviewheaderID'])) {
    
    $GroupHeaderId = $_POST['GroupHeaderID'];
    $reviewId = $_POST['reviewheaderID'];
    $academicId = $_POST['AcademicID'];
     
    $deleteReviewQuery = "DELETE FROM review_header WHERE review_header_id = $reviewId";
    if ($conn->query($deleteReviewQuery) === TRUE) {
        echo "<h1 class='text-success'>Review deleted successfully.<h1>";
        echo '<h6>You will Auto-redirect in 3 seconds</h1>';

        echo '<form id="hiddenForm" action="/faculty/view_group_detail.php" method="get">';
        echo '<input type="hidden" name="GroupHeaderId" value="' . (int) $GroupHeaderId . '">';
        echo '</form>';
    } else {   
        echo "<h1 class='text-danger'>Error deleting review: </h1>" . $conn->error;
        echo '<h6>You will Auto-redirect in 3 seconds</h1>';

        echo '<form id="hiddenForm" action="/faculty/view_group_detail.php" method="get">';
        echo '<input type="hidden" name="GroupHeaderId" value="' . (int) $GroupHeaderId . '">';
        echo '</form>';
    }
    $conn->close();
} else {
    echo "Review ID not provided.";
}
?>
</div>
</body>
<script>
    setTimeout(function() {
      document.getElementById('hiddenForm').submit();
    }, 3000);
  </script>
</html>
