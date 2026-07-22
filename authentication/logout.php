<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <link rel="stylesheet" href="/authentication/login.css">
</head>

<body class="text-center">
    <div class="p-3 w-100 ">
        <?php
        require_once __DIR__ . '/session.php';
        $_SESSION = array();
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        if (session_destroy()) {
            echo '<h1 class="text-success">Logout Successfully</h1>';
            echo '<h6>You will Auto-redirect in 3 seconds</h1>';
            header("Refresh: 3; URL=/users/welcome.php");
        } else {
            echo '<h1 class="text-danger">Some error while logging out</h1>';
            echo '<h6>You will Auto-redirect in 3 seconds</h1>';
            header("Refresh: 3; URL=/users/welcome.php");
        }
        ?>
    </div>
</body>

</html>
