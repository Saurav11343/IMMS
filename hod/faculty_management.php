<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<?php
require_once(__DIR__ . '/../authentication/database.php');
require_once(__DIR__ . '/../users/faculty_dashboard.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Management</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2></h2>

        <!-- Display success message if available -->
        <?php if (isset($_SESSION['message'])) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <!-- Faculty Members Section -->
        <h3>Regular Faculty Members</h3>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Faculty ID</th>
                        <th>Faculty Name</th>
                        <th>Assigned Subjects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query to fetch regular faculty details (role_id = 2) along with their assigned subjects
                    $query = "SELECT f.faculty_id, f.faculty_name, GROUP_CONCAT(s.subject_name SEPARATOR ', ') AS assigned_subjects, 
                              GROUP_CONCAT(s.subject_id SEPARATOR ',') AS subject_ids
                              FROM faculty f
                              JOIN roles r ON f.role_id = r.role_id
                              LEFT JOIN subject s ON f.faculty_id = s.faculty_id
                              WHERE r.role_id = 2
                              GROUP BY f.faculty_id
                              ORDER BY f.faculty_name";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $faculty_id = $row['faculty_id'];
                            $assigned_subjects = $row['assigned_subjects'] ? $row['assigned_subjects'] : 'None';

                            echo "<tr>
                                    <td>{$faculty_id}</td>
                                    <td>{$row['faculty_name']}</td>
                                    <td>{$assigned_subjects}</td>
                                    <td>
                                        <a href='delete_faculty.php?id={$faculty_id}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this faculty?\");'>Delete</a>
                                        <a href='/hod/assign_subject.php?id={$faculty_id}' class='btn btn-info btn-sm'>Assign Subject</a>";

                            // Show the "Deassign" button only if there are assigned subjects
                            if (!empty($row['subject_ids'])) {
                                echo "<form method='POST' action='/hod/deassign_subject.php?id={$faculty_id}' class='d-inline'>
                                        <input type='hidden' name='faculty_id' value='{$faculty_id}'>
                                        <input type='hidden' name='subject_ids' value='{$row['subject_ids']}'>
                                        <button type='submit' class='btn btn-warning btn-sm'>Deassign Subject</button>
                                      </form>";
                            }

                            echo "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center'>No regular faculty records found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="mb-3">
            <a href="/hod/add_faculty.php" class="btn btn-primary">Add Faculty</a>
        </div>

        <!-- Exam Coordinators Section -->
        <h3>Exam Coordinators</h3>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Faculty ID</th>
                        <th>Faculty Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query to fetch exam coordinator details (role_id = 4)
                    $query = "SELECT pc.faculty_id, f.faculty_name 
                              FROM project_coordinator pc
                              JOIN faculty f ON pc.faculty_id = f.faculty_id
                              WHERE pc.role_id = 4
                              ORDER BY f.faculty_name";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['faculty_id']}</td>
                                    <td>{$row['faculty_name']}</td>
                                    <td>
                                    <a href='/hod/delete_croodinator.php?id={$row['faculty_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this exam coordinator?\");'>Delete</a>
                                    </td>
                                    </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='text-center'>No exam coordinator records found.</td></tr>";
                    }

                    // Close the database connection
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
        <div class="mb-3">
            <a href="/hod/add_croodinator.php" class="btn btn-primary">Add Coordinator</a>
        </div>
    </div>

    <script>
        // Auto-hide alert after 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000); // Closes the alert after 5 seconds
        });
    </script>
</body>

</html>