<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
ob_start(); 
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');

// Get faculty ID from URL
$faculty_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch faculty details
$faculty_query = "SELECT faculty_name FROM faculty WHERE faculty_id = $faculty_id";
$faculty_result = $conn->query($faculty_query);

if ($faculty_result->num_rows == 0) {
    echo "Invalid faculty ID.";
    exit;
}

$faculty = $faculty_result->fetch_assoc();

// Fetch unassigned subjects
$unassigned_subjects_query = "SELECT subject_id, subject_name FROM subject WHERE faculty_id IS NULL OR faculty_id = 0";
$unassigned_subjects_result = $conn->query($unassigned_subjects_query);

// Fetch available academic years
$academic_years_query = "SELECT academic_id, academic_year FROM academic_year";
$academic_years_result = $conn->query($academic_years_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;
    $new_subject_name = isset($_POST['new_subject_name']) ? trim($_POST['new_subject_name']) : '';
    $subject_code = isset($_POST['subject_code']) ? trim($_POST['subject_code']) : '';
    $academic_id = isset($_POST['academic_id']) ? intval($_POST['academic_id']) : 0;

    if ($subject_id > 0) {
        // Assign existing subject to faculty
        $assign_query = "UPDATE subject SET faculty_id = $faculty_id WHERE subject_id = $subject_id";
        if ($conn->query($assign_query)) {
            $_SESSION['message'] = "Subject assigned successfully.";
            header('Location: /hod/faculty_management.php');
            exit();
        } else {
            echo "<p class='alert alert-danger'>Error assigning subject: " . $conn->error . "</p>";
        }
    } elseif (!empty($new_subject_name) && !empty($subject_code) && $academic_id > 0) {
        // Insert new subject and assign it to faculty
        $insert_query = "INSERT INTO subject (subject_name, subject_code, academic_id, faculty_id) 
                         VALUES ('$new_subject_name', '$subject_code', $academic_id, $faculty_id)";
        if ($conn->query($insert_query)) {
            $_SESSION['message'] = "New subject added and assigned successfully.";
            header('Location: /hod/faculty_management.php');
            exit();
        } else {
            echo "<p class='alert alert-danger'>Error adding new subject: " . $conn->error . "</p>";
        }
    } else {
        echo "<p class='alert alert-warning'>Please fill all fields or select a subject.</p>";
    }
}
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Subject</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<body>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2>Assign Subject to <?php echo htmlspecialchars($faculty['faculty_name']); ?></h2>

        <form method="POST">
            <div class="mb-3">
                <label for="subject_id" class="form-label">Select an Unassigned Subject:</label>
                <select name="subject_id" id="subject_id" class="form-select">
                    <?php if ($unassigned_subjects_result->num_rows > 0) : ?>
                        <option value="">-- Select Subject --</option>
                        <?php while ($subject = $unassigned_subjects_result->fetch_assoc()) : ?>
                            <option value="<?php echo $subject['subject_id']; ?>"><?php echo htmlspecialchars($subject['subject_name']); ?></option>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <option value="">No unassigned subjects available</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="new_subject_name" class="form-label">Or Add a New Subject:</label>
                <input type="text" name="new_subject_name" id="new_subject_name" class="form-control" placeholder="Enter new subject name">
            </div>

            <div class="mb-3">
                <label for="subject_code" class="form-label">Subject Code:</label>
                <input type="text" name="subject_code" id="subject_code" class="form-control" placeholder="Enter subject code">
            </div>

            <div class="mb-3">
                <label for="academic_id" class="form-label">Academic Year:</label>
                <select name="academic_id" id="academic_id" class="form-select">
                    <option value="">-- Select Academic Year --</option>
                    <?php while ($academic = $academic_years_result->fetch_assoc()) : ?>
                        <option value="<?php echo $academic['academic_id']; ?>"><?php echo htmlspecialchars($academic['academic_year']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Assign Subject</button>
        </form>
    </div>
</body>

</html>
