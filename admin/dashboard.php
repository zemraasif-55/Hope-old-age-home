<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f4;
        }

        /* 🌿 SIDEBAR */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #28a745;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            color: white;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #1e7e34;
        }

        /* 🌿 MAIN */
        .main {
            margin-left: 220px;
            padding: 20px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
        }

        .logout-btn {
            background: red;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

       .card-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
    transition: 0.3s ease;
    cursor: pointer;
    color: #333;
}

/* Hover effect */
.card-box:hover {
    transform: translateY(-5px);
    box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
    background: #eaffea;
}

/* Card links styling remove underline */
.card-box a {
    text-decoration: none;
    color: inherit;
}
    </style>

</head>

<body>

<!-- 🌿 SIDEBAR -->
<div class="sidebar">
    <h3>Admin Panel</h3>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="residents.php">👴 Residents</a>
    <a href="volunteers.php">👥 Volunteers</a>
    <a href="messages.php">✉ Messages</a>
    <a href="donations.php">💰 Donations</a>
</div>

<!-- 🌿 MAIN -->
<div class="main">

    <!-- TOP BAR -->
    <div class="topbar">
        <h4>Welcome Admin</h4>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- CARDS -->
    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h5>Residents</h5>
                <h3>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM residents");
                    echo mysqli_num_rows($res);
                    ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h5>Volunteers</h5>
                <h3>
                    <?php
                    $vol = mysqli_query($conn, "SELECT * FROM volunteers");
                    echo mysqli_num_rows($vol);
                    ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h5>Messages</h5>
                <h3>
                    <?php
                    $msg = mysqli_query($conn, "SELECT * FROM messages");
                    echo mysqli_num_rows($msg);
                    ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h5>Donations</h5>
                <h3>
                    <?php
                    $don = mysqli_query($conn, "SELECT * FROM donations");
                    echo mysqli_num_rows($don);
                    ?>
                </h3>
            </div>
        </div>

    </div>

</div>

</body>
</html>