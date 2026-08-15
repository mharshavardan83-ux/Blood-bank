<?php

include("../database/db_connect.php");

$message = "";
$message_type = "";

if(isset($_POST['register']))
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username == "" || $password == "")
    {
        $message = "Please fill all fields.";
        $message_type = "danger";
    }
    else
    {
        // Check if username already exists in admin table
        $check_admin = "SELECT * FROM admin WHERE username='$username'";
        $admin_result = mysqli_query($conn, $check_admin);

        // Check if request already exists
        $check_request = "SELECT * FROM admin_requests WHERE username='$username'";
        $request_result = mysqli_query($conn, $check_request);

        if(mysqli_num_rows($admin_result) > 0)
        {
            $message = "This username is already an admin.";
            $message_type = "danger";
        }
        elseif(mysqli_num_rows($request_result) > 0)
        {
            $message = "Admin request already submitted.";
            $message_type = "warning";
        }
        else
        {
            $sql = "INSERT INTO admin_requests
                    (username, password, status)
                    VALUES
                    ('$username', '$password', 'Pending')";

            if(mysqli_query($conn, $sql))
            {
                $message = "Admin request submitted successfully. Please wait for approval.";
                $message_type = "success";
            }
            else
            {
                $message = "Something went wrong.";
                $message_type = "danger";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Registration - LifeLink</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            background: #f8f9fa;
        }

        .register-box {
            max-width: 550px;
            margin: 80px auto;
        }

        .card-header {
            background: #dc3545;
            color: white;
            text-align: center;
            padding: 25px;
        }

        .btn-danger {
            width: 100%;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="register-box">

        <div class="card shadow">

            <div class="card-header">

                <h2>Admin Registration</h2>

                <p class="mb-0">
                    LifeLink Blood Bank
                </p>

            </div>

            <div class="card-body p-4">

                <?php

                if($message != "")
                {
                    echo '<div class="alert alert-' . $message_type . ' text-center">';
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
                        name="register"
                        class="btn btn-danger">

                        Send Admin Request

                    </button>

                </form>

                <div class="text-center mt-4">

                    <p>
                        Already an admin?
                    </p>

                    <a
                        href="login.php"
                        class="btn btn-outline-danger">

                        Admin Login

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