<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /users/welcome.php');
    exit;
}

$login = $_POST['login'] ?? '';
$username = trim((string) ($_POST['uname'] ?? ''));
$password = (string) ($_POST['pswd'] ?? '');

$roles = [
    'Student' => [
        'sql' => 'SELECT student_id AS user_id, s_username AS username, password, role_id FROM students WHERE s_username = ?',
        'redirect' => '/student/student_home.php',
        'session_name' => 's_username',
        'session_id' => 'student_id',
    ],
    'faculty' => [
        'sql' => 'SELECT faculty_id AS user_id, f_username AS username, password, role_id FROM faculty WHERE f_username = ?',
        'redirect' => '/guide/subject_faculty_selection.php',
        'session_name' => 'f_username',
        'session_id' => 'faculty_id',
    ],
    'HOD' => [
        'sql' => 'SELECT faculty_id AS user_id, f_username AS username, password, role_id FROM faculty WHERE f_username = ? AND role_id = 1',
        'redirect' => '/hod/hod_home.php',
        'session_name' => 'f_username',
        'session_id' => 'faculty_id',
    ],
    'coordinator' => [
        'sql' => 'SELECT f.faculty_id AS user_id, f.f_username AS username, f.password, pc.role_id FROM faculty f INNER JOIN project_coordinator pc ON f.faculty_id = pc.faculty_id WHERE f.f_username = ?',
        'redirect' => '/exam_crood/exam_crood_home.php',
        'session_name' => 'f_username',
        'session_id' => 'faculty_id',
    ],
];

if ($username === '' || $password === '' || !isset($roles[$login])) {
    denyLogin($login);
}

$role = $roles[$login];
$statement = $conn->prepare($role['sql']);
$statement->bind_param('s', $username);
$statement->execute();
$user = $statement->get_result()->fetch_assoc();

// Existing installations may contain legacy plaintext passwords. They remain
// usable during migration, but every successful legacy login is upgraded.
$passwordValid = $user && (
    password_verify($password, $user['password']) ||
    hash_equals((string) $user['password'], $password)
);

if (!$passwordValid) {
    denyLogin($login);
}

if (!password_get_info((string) $user['password'])['algo']) {
    $table = $login === 'Student' ? 'students' : 'faculty';
    $idColumn = $login === 'Student' ? 'student_id' : 'faculty_id';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $upgrade = $conn->prepare("UPDATE {$table} SET password = ? WHERE {$idColumn} = ?");
    $userId = (int) $user['user_id'];
    $upgrade->bind_param('si', $hash, $userId);
    $upgrade->execute();
}

session_regenerate_id(true);
$_SESSION[$role['session_name']] = $user['username'];
$_SESSION[$role['session_id']] = (int) $user['user_id'];
$_SESSION['role_id'] = (int) $user['role_id'];

header('Location: ' . $role['redirect']);
exit;

function denyLogin(string $login): never
{
    $target = $login === 'Student' ? '/authentication/student_login.php' : '/authentication/login.php';
    http_response_code(401);
    header('Refresh: 3; URL=' . $target);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login failed</title>
        <link rel="stylesheet" href="/bootstraps/css/bootstrap.min.css">
        <link rel="stylesheet" href="/authentication/login.css">
    </head>
    <body class="text-center">
        <main class="p-3"><h1 class="text-danger">Invalid username or password</h1><p>Redirecting in 3 seconds.</p></main>
    </body>
    </html>
    <?php
    exit;
}
