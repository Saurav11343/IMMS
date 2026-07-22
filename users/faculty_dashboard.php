<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
  <link rel="stylesheet" href="/users/dashboard.css">
</head>

<body>
  <?php

  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }


  require_once(__DIR__ . '/../authentication/database.php');
  $dashboardtext = '';
  if (isset($_SESSION['role_id'])) {
    $role_id = $_SESSION['role_id'];

    if ($role_id == '1') {
      $dashboardtext = "HOD Dashboard";
    } elseif ($role_id == '2') {
      $dashboardtext = "Faculty Dashboard";
    } elseif ($role_id == '4') {
      $dashboardtext = "Exam Coordinator Dashboard";
    } elseif ($role_id == '3') {
      $dashboardtext = "Student Dashboard";
    } else
      $dashboardtext = "Unknown Dashboard";
  }

  ?>
  <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="/users/welcome.php">IMMS</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class=" w-100 flex-wrap flex-md-nowrap align-items-center text-white">
      <?php

      echo "<h1 class='h1'>";
      echo $dashboardtext;
      echo "</h1>";
      ?>

    </div>
    <!--
      <input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">
-->
    <div class="navbar-nav">
      <div class="nav-item text-nowrap">
        <a class="nav-link px-3" href="/authentication/logout.php">Logout</a>
      </div>
    </div>
  </header>

  <div class="container-fluid">
    <div class="row">
      <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
        <div class="position-sticky pt-3">
          <ul class="nav flex-column">

            <?php

            if (isset($_SESSION['academic_id'])) {
              $academicId = $_SESSION['academic_id'];
              echo '<form id="myForm" action="/exam_crood/exam_shedule_form.php" method="post">';
              echo '<input type="hidden" name="academicID" value="' . $academicId . '">';
              echo '</form>';
            }
            if (isset($_SESSION['academic_id'])) {
              $academicId = $_SESSION['academic_id'];
              echo '<form id="myForm" action="/exam_crood/exam_crood_home.php" method="post">';
              echo '<input type="hidden" name="academicID" value="' . $academicId . '">';
              echo '</form>';
            }
            $currentURL = $_SERVER['REQUEST_URI'];
            if ($role_id == '4') {
              if (strpos($_SERVER['REQUEST_URI'], 'exam_history.php') !== false) {

                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/exam_crood/exam_crood_home.php?academic_id=0> <span data-feather='home'> </span>Exam Home</a> </li>";

              } elseif (strpos($_SERVER['REQUEST_URI'], 'exam_shedule_form.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/exam_crood/exam_crood_home.php?academic_id=0> <span data-feather='home'> </span>Exam Home</a> </li>";

              } elseif (strpos($_SERVER['REQUEST_URI'], 'allocate_guide.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/faculty/view_group.php'> <span data-feather='home'> </span>View Groups</a> </li>";
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/faculty/course_selection.php'> <span data-feather='home'> </span>course/semester</a> </li>";
              } elseif (strpos($_SERVER['REQUEST_URI'], 'view_group_detail.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/faculty/view_group.php'> <span data-feather='home'> </span>View Groups</a> </li>";
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/faculty/course_procces.php'> <span data-feather='home'> </span>Create Group</a> </li>";
              }
              elseif (strpos($_SERVER['REQUEST_URI'], 'exam_crood_agg_result_home.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/exam_crood/exam_crood_home.php'> <span data-feather='home'> </span>Home</a> </li>";
                
              }
              
            } elseif ($role_id == '2') {
              if (strpos($_SERVER['REQUEST_URI'], 'faculty_exam_history.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/guide/faculty_home.php'> <span data-feather='home'> </span>Faculty Home </a> </li>";
              } elseif (strpos($_SERVER['REQUEST_URI'], 'faculty_home.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/guide/subject_faculty_selection.php'> <span data-feather='home'> </span>course/semester</a> </li>";
                
             
              } elseif (strpos($_SERVER['REQUEST_URI'], 'student_marking.php') !== false) {

                $subject_id = $_SESSION['subject_id'];
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/guide/faculty_exam_history.php?subject_id=$subject_id'> <span data-feather='home'> </span>Exam Selection</a> </li>";
             
              } elseif (strpos($_SERVER['REQUEST_URI'], 'agg_result.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/guide/faculty_home.php'> <span data-feather='home'> </span>home</a> </li>";
              } elseif (strpos($_SERVER['REQUEST_URI'], 'faculty_exam_schedule.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/guide/faculty_home.php'> <span data-feather='home'> </span>home</a> </li>";
              }
            }
            elseif ($role_id == '3') {
              if (strpos($_SERVER['REQUEST_URI'], 'student_exam_schedule.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/student/student_home.php'> <span data-feather='home'> </span>Home</a> </li>";
              }elseif (strpos($_SERVER['REQUEST_URI'], 'student_result.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/student/student_home.php'> <span data-feather='home'> </span>Home</a> </li>";
                
             
              }
            }
            elseif ($role_id == '1') {
              if (strpos($_SERVER['REQUEST_URI'], 'hod_exam_history.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/hod/hod_home.php'> <span data-feather='home'> </span>Home</a> </li>";
              } elseif (strpos($_SERVER['REQUEST_URI'], 'hod_agg_result_home.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/hod/hod_home.php'> <span data-feather='home'> </span>Home</a> </li>";
                
             
              }elseif (strpos($_SERVER['REQUEST_URI'], 'faculty_management.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/hod/hod_home.php'> <span data-feather='home'> </span>Home</a> </li>";
                
             
              }elseif (strpos($_SERVER['REQUEST_URI'], 'exam_crood_agg_result_home.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/hod/hod_home.php'> <span data-feather='home'> </span>Home</a> </li>";
                
             
              }elseif (strpos($_SERVER['REQUEST_URI'], 'add_faculty.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/hod/faculty_management.php'> <span data-feather='home'> </span>Faculty Management</a> </li>";
                
             
              }elseif (strpos($_SERVER['REQUEST_URI'], 'assign_subject.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/hod/faculty_management.php'> <span data-feather='home'> </span>Faculty Management</a> </li>";
                
             
              }elseif (strpos($_SERVER['REQUEST_URI'], 'add_croodinator.php') !== false) {
                echo "<li class='nav-item'> <a class='nav-link active' aria-current='page' href='/hod/faculty_management.php'> <span data-feather='home'> </span>Faculty Management</a> </li>";
                
             
              }
              
            }
            ?>
          </ul>
        </div>
      </nav>

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <!--
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
         <?php

          // echo "<h1 class='h1'>";
          //echo $dashboardtext;
          //echo "</h1>";
          ?> 

        </div>
          -->
        <!--
        <canvas class="my-4 w-100" id="myChart" width="900" height="380"></canvas>
        
        <h2>Section title</h2>
        <div class="table-responsive">
          <table class="table table-striped table-sm">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Header</th>
                <th scope="col">Header</th>
                <th scope="col">Header</th>
                <th scope="col">Header</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1,001</td>
                <td>random</td>
                <td>data</td>
                <td>placeholder</td>
                <td>text</td>
              </tr>
              <tr>
                <td>1,002</td>
                <td>placeholder</td>
                <td>irrelevant</td>
                <td>visual</td>
                <td>layout</td>
              </tr>
              <tr>
                <td>1,003</td>
                <td>data</td>
                <td>rich</td>
                <td>dashboard</td>
                <td>tabular</td>
              </tr>
              <tr>
                <td>1,003</td>
                <td>information</td>
                <td>placeholder</td>
                <td>illustrative</td>
                <td>data</td>
              </tr>
              <tr>
                <td>1,004</td>
                <td>text</td>
                <td>random</td>
                <td>layout</td>
                <td>dashboard</td>
              </tr>
              <tr>
                <td>1,005</td>
                <td>dashboard</td>
                <td>irrelevant</td>
                <td>text</td>
                <td>placeholder</td>
              </tr>
              <tr>
                <td>1,006</td>
                <td>dashboard</td>
                <td>illustrative</td>
                <td>rich</td>
                <td>data</td>
              </tr>
              <tr>
                <td>1,007</td>
                <td>placeholder</td>
                <td>tabular</td>
                <td>information</td>
                <td>irrelevant</td>
              </tr>
              <tr>
                <td>1,008</td>
                <td>random</td>
                <td>data</td>
                <td>placeholder</td>
                <td>text</td>
              </tr>
              <tr>
                <td>1,009</td>
                <td>placeholder</td>
                <td>irrelevant</td>
                <td>visual</td>
                <td>layout</td>
              </tr>
              <tr>
                <td>1,010</td>
                <td>data</td>
                <td>rich</td>
                <td>dashboard</td>
                <td>tabular</td>
              </tr>
              <tr>
                <td>1,011</td>
                <td>information</td>
                <td>placeholder</td>
                <td>illustrative</td>
                <td>data</td>
              </tr>
              <tr>
                <td>1,012</td>
                <td>text</td>
                <td>placeholder</td>
                <td>layout</td>
                <td>dashboard</td>
              </tr>
              <tr>
                <td>1,013</td>
                <td>dashboard</td>
                <td>irrelevant</td>
                <td>text</td>
                <td>visual</td>
              </tr>
              <tr>
                <td>1,014</td>
                <td>dashboard</td>
                <td>illustrative</td>
                <td>rich</td>
                <td>data</td>
              </tr>
              <tr>
                <td>1,015</td>
                <td>random</td>
                <td>tabular</td>
                <td>information</td>
                <td>text</td>
              </tr>
            </tbody>
          </table>
        </div>
        -->
      </main>
    </div>
  </div>
  <script>
    function submitForm() {
      document.getElementById("myForm").submit(); // Submit the form
    }
  </script>
  <script src="/bootstraps/js/bootstrap.bundle.js"></script>
</body>

</html>
