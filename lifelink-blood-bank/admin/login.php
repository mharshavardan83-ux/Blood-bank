<?php

session_start();

include("../database/db_connect.php");

$message = "";

if(isset($_POST['login']))
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admin
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_username'] = $row['username'];

        header("Location: dashboard.php");
        exit();
    }
    else
    {
        $message = "Invalid username or password.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login - LifeLink</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            background: #f8f9fa;
        }

        .login-box {
            max-width: 500px;
            margin: 100px auto;
        }

        .card-header {
            background: #dc3545;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .btn-danger {
            width: 100%;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="login-box">

        <div class="card shadow">

            <div class="card-header">

                <h2>Admin Login</h2>

                <p class="mb-0">
                    LifeLink Blood Bank
                </p>

            </div>

            <div class="card-body p-4">

                <?php

                if($message != "")
                {
                    echo '<div class="alert alert-danger text-center">';
                    echo $message;
                    echo '</div>';
                }

                ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            placeholder="Enter username"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter password"
                            required>

                    </div>

                    <button
                        type="submit"
                        name="login"
                        class="btn btn-danger">

                        Login

                    </button>

                </form>

                <div class="text-center mt-3">

                    <p>
                        Don't have an admin account?
                    </p>

                    <a
                        href="register.php"
                        class="btn btn-outline-danger">

                        Admin Register

                    </a>

                </div>

                <div class="text-center mt-3">

                    <a href="../index.php">
                        ← Back to Home
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>