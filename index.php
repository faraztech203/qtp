<?php

if (isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "12345") {

        echo "<h3 class='success'>Welcome, $username!</h3>";

    } else {

        echo "<h3 class='error'>Invalid username or password.</h3>";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>PHP Login System</title>

    <style>

        body {
            font-family: Arial;
            margin: 50px;
        }

        .login-box {
            width: 300px;
            padding: 20px;
            border: 1px solid black;
        }

        input {
            padding: 8px;
            margin: 5px 0;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

    </style>

</head>

<body>

    <div class="login-box">

        <h2>Login Form</h2>

        <form method="POST" action="">

            <label>Username:</label><br>

            <input type="text" name="username">

            <br>

            <label>Password:</label><br>

            <input type="password" name="password">

            <br><br>

            <input type="submit" name="login" value="Login">

        </form>

    </div>

</body>

</html>