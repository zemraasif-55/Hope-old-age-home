<?php
session_start();
include '../includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* 🌿 BACKGROUND IMAGE */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url("../assets/old-age-bg.jpg"); /* apni image path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        /* 🌿 NAVBAR */
        .admin-navbar {
            background: rgba(0, 0, 0, 0.7);
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .admin-navbar .title {
            font-size: 18px;
            font-weight: bold;
        }

        .back-btn {
            background: #28a745;
            border: none;
            padding: 6px 14px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-btn:hover {
            background: #1e7e34;
        }

        /* 🌿 LOGIN BOX */
        .login-box {
            margin-top: 80px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
            background: rgba(255,255,255,0.95);
        }

        .btn-primary {
            background-color: #28a745;
            border: none;
        }

        .btn-primary:hover {
            background-color: #1e7e34;
        }
    </style>

</head>

<body>

<!-- 🌿 NAVBAR -->
<div class="admin-navbar">
    <div class="title">Old Age Home Admin</div>

    <button class="back-btn" onclick="history.back()">⬅ Back</button>
</div>

<!-- LOGIN FORM -->
<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="login-box">

                <h3 class="text-center text-success mb-4">Admin Login</h3>

                <?php
                if (isset($_POST['login'])) {

                    $username = $_POST['username'];
                    $password = $_POST['password'];

                    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) == 1) {
                        $_SESSION['admin'] = $username;
                        header("Location: dashboard.php");
                    } else {
                        echo "<div class='alert alert-danger'>Invalid Login!</div>";
                    }
                }
                ?>

                <form method="POST">

                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button type="submit" name="login" class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

</body>
</html>