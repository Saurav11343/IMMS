<?php require_once __DIR__ . '/../authentication/require_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Faculty</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
</head>

<body>
    <?php
    require_once(__DIR__ . '/../authentication/database.php');
    require_once(__DIR__ . '/../users/faculty_dashboard.php');
    ?>

    <h2 class="ms-sm-auto col-lg-10 px-md-4 text-center">Add Faculty</h2>
    <div class="table-responsive col-md-9 ms-sm-auto col-lg-10 px-md-4">

        <form class="needs-validation" action="/hod/add_faculty_process.php" method="post" novalidate>
            <hr class="my-4">
            <div class="w-75 d-block mx-auto row g-3">

                <!-- Faculty Name -->
                <div class="d-block mx-auto col-md-5">
                    <label for="facultyName" class="form-label h6">Faculty Name</label>
                    <input type="text" class="form-control" id="facultyName" name="faculty_name" placeholder="Enter Faculty Name" required>
                    <div class="invalid-feedback">
                        Please enter the faculty name.
                    </div>
                </div>

                <!-- Faculty Short Name -->
                <div class="d-block mx-auto col-md-5">
                    <label for="facultyShortName" class="form-label h6">Faculty Short Name</label>
                    <input type="text" class="form-control" id="facultyShortName" name="faculty_short_name" placeholder="Enter Faculty Short Name" required>
                    <div class="invalid-feedback">
                        Please enter the faculty short name.
                    </div>
                </div>

                <!-- Faculty Username (Auto-generated) -->
                <div class="d-block mx-auto col-md-5">
                    <label for="fUsername" class="form-label h6">Faculty Username</label>
                    <input type="text" class="form-control" id="fUsername" name="f_username" placeholder="Username will be generated" readonly required>
                    <div class="invalid-feedback">
                        Faculty username will be generated automatically.
                    </div>
                </div>

                <!-- Password (Hidden with default value) -->
                <input type="hidden" id="password" name="password" value="mmp">

                <!-- Role ID (Hidden with default value 2) -->
                <input type="hidden" id="role_id" name="role_id" value="2">

                <!-- Submit Button -->
                <input class="w-25 btn btn-primary btn-lg d-block mx-auto" type="submit" value="Add Faculty">

            </div>
            <hr class="my-4">
        </form>
    </div>

    <script>
        // Bootstrap form validation script
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })

            // Generate faculty username based on first name
            document.getElementById('facultyName').addEventListener('input', function () {
                const fullName = this.value.trim();
                const firstName = fullName.split(' ')[0]; // Get the first name
                const capitalizedFirstName = firstName.charAt(0).toUpperCase() + firstName.slice(1).toLowerCase(); // Capitalize the first letter of the first name
                const username = `MMP${capitalizedFirstName}`; // Prefix with "MMP"
                document.getElementById('fUsername').value = username; // Auto-fill username
            });
        })()
    </script>

</body>

</html>
