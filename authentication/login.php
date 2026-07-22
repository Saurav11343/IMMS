<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/bootstraps/css/bootstrap.css">
    <link rel="stylesheet" href="/authentication/login.css">
</head>

<body class="text-center bg-dark">

    <main class="form-signin">
        <form class="bg-light p-3 rounded-3 border border-5" action="/authentication/login_process.php" method="post">
            <img class="mb-4" src="/images/logo.png" alt="" width="200" height="180">
            <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

            <div class="form-floating">
                <input type="text" class="form-control" id="floatingInput" name="uname" placeholder="name@example.com" required>
                <label for="floatingInput">username</label>
            </div>
            <div class="form-floating">
                <input type="password" class="form-control" id="floatingPassword" name="pswd" placeholder="Password" required>
                <label for="floatingPassword">Password</label>
            </div>

            <div class="checkbox mb-3">
                <label>
                    <input type="radio" value="HOD" name="login" required> HOD
                </label>
                
                <label>
                    <input type="radio" value="coordinator" name="login" required> Coordinator
                </label>

                <label>
                    <input type="radio" value="faculty" name="login" required> Faculty
                </label>
                
            </div>
            <button class="w-100 btn btn-lg btn-primary" type="submit">Sign in</button>
        </form>
    </main>
</body>

</html>