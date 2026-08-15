<?php
session_start();

include("../database/db_connect.php");

/* =========================
   GET COUNTS FROM DATABASE
========================= */

// Total Donors
$donor_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM donors");
$donor_data = mysqli_fetch_assoc($donor_query);
$total_donors = $donor_data['total'];

// Total Blood Units
$blood_query = mysqli_query($conn, "SELECT SUM(units) AS total FROM blood_inventory");
$blood_data = mysqli_fetch_assoc($blood_query);
$total_blood = $blood_data['total'] ?? 0;

// Total Hospitals
$hospital_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM hospitals");
$hospital_data = mysqli_fetch_assoc($hospital_query);
$total_hospitals = $hospital_data['total'];

// Total Blood Requests
$request_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM blood_requests");
$request_data = mysqli_fetch_assoc($request_query);
$total_requests = $request_data['total'];

// Pending Admin Requests
$admin_request_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM admin_requests WHERE status='Pending'"
);

$admin_request_data = mysqli_fetch_assoc($admin_request_query);
$pending_admin_requests = $admin_request_data['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - LifeLink</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        /* Sidebar */

        .sidebar {
            width: 310px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #e52f45;
            color: white;
            padding: 25px 15px;
        }

        .logo {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.4);
        }

        .menu {
            margin-top: 30px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            margin-bottom: 8px;
            font-size: 18px;
            border-radius: 8px;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* Main */

        .main {
            margin-left: 310px;
            padding: 35px;
        }

        .welcome {
            font-size: 40px;
            font-weight: bold;
            color: #14213d;
        }

        .subtitle {
            font-size: 20px;
            margin-top: 5px;
            margin-bottom: 35px;
        }

        /* Cards */

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.10);
            height: 140px;
        }

        .stat-card h3 {
            font-size: 25px;
            margin-bottom: 15px;
        }

        .stat-card h1 {
            font-size: 40px;
        }

        .donors {
            color: #e52f45;
        }

        .blood {
            color: #198754;
        }

        .hospitals {
            color: #0d6efd;
        }

        .requests {
            color: #f5a400;
        }

        .admin-requests {
            color: #8e44ad;
        }

        /* Quick Actions */

        .quick-title {
            margin-top: 55px;
            padding-top: 25px;
            border-top: 1px solid #ccc;
            font-size: 35px;
        }

        .action-btn {
            width: 100%;
            border: none;
            padding: 15px;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-red {
            background: #e52f45;
        }

        .btn-green {
            background: #198754;
        }

        .btn-blue {
            background: #0d6efd;
        }

        .btn-purple {
            background: #8e44ad;
        }

        .btn-dark-custom {
            background: #212529;
        }

        .badge-count {
            background: white;
            color: #8e44ad;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 13px;
            margin-left: 5px;
        }

    </style>

</head>

<body>


<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar">

    <div class="logo">
        💧 LifeLink
    </div>

    <div class="menu">

        <a href="dashboard.php">
            🏠 Dashboard
        </a>

        <a href="donors.php">
            👥 Manage Donors
        </a>

        <a href="inventory.php">
            🩸 Blood Inventory
        </a>

        <a href="blood_requests.php">
            📋 Blood Requests
        </a>

        <!-- NEW ADMIN REQUESTS -->

        <a href="admin_requests.php">
            👤 Admin Requests

            <?php if($pending_admin_requests > 0) { ?>

                <span class="badge-count">
                    <?php echo $pending_admin_requests; ?>
                </span>

            <?php } ?>

        </a>

        <a href="reports.php">
            📊 Reports
        </a>

        <a href="logout.php">
            🚪 Logout
        </a>

    </div>

</div>


<!-- =========================
     MAIN CONTENT
========================= -->

<div class="main">

    <div class="welcome">
        Welcome Admin 👋
    </div>

    <div class="subtitle">
        Blood Bank Management Dashboard
    </div>


    <!-- =========================
         STATISTICS
    ========================= -->

    <div class="row g-4">

        <!-- Donors -->

        <div class="col-md-6 col-lg-3">

            <div class="stat-card">

                <h3>Total Donors</h3>

                <h1 class="donors">
                    <?php echo $total_donors; ?>
                </h1>

            </div>

        </div>


        <!-- Blood -->

        <div class="col-md-6 col-lg-3">

            <div class="stat-card">

                <h3>Blood Units</h3>

                <h1 class="blood">
                    <?php echo $total_blood; ?>
                </h1>

            </div>

        </div>


        <!-- Hospitals -->

        <div class="col-md-6 col-lg-3">

            <div class="stat-card">

                <h3>Hospitals</h3>

                <h1 class="hospitals">
                    <?php echo $total_hospitals; ?>
                </h1>

            </div>

        </div>


        <!-- Blood Requests -->

        <div class="col-md-6 col-lg-3">

            <div class="stat-card">

                <h3>Blood Requests</h3>

                <h1 class="requests">
                    <?php echo $total_requests; ?>
                </h1>

            </div>

        </div>

    </div>


    <!-- =========================
         ADMIN REQUEST COUNT
    ========================= -->

    <div class="row g-4 mt-2">

        <div class="col-md-6 col-lg-3">

            <div class="stat-card">

                <h3>Admin Requests</h3>

                <h1 class="admin-requests">
                    <?php echo $pending_admin_requests; ?>
                </h1>

            </div>

        </div>

    </div>


    <!-- =========================
         QUICK ACTIONS
    ========================= -->

    <h2 class="quick-title">
        Quick Actions
    </h2>

    <div class="row g-4 mt-2">


        <!-- Donors -->

        <div class="col-md-6 col-lg-3">

            <a
                href="donors.php"
                class="action-btn btn-red"
            >
                👥 View Donors
            </a>

        </div>


        <!-- Inventory -->

        <div class="col-md-6 col-lg-3">

            <a
                href="inventory.php"
                class="action-btn btn-green"
            >
                🩸 Blood Inventory
            </a>

        </div>


        <!-- Blood Requests -->

        <div class="col-md-6 col-lg-3">

            <a
                href="blood_requests.php"
                class="action-btn btn-blue"
            >
                📋 Blood Requests
            </a>

        </div>


        <!-- Admin Requests -->

        <div class="col-md-6 col-lg-3">

            <a
                href="admin_requests.php"
                class="action-btn btn-purple"
            >
                👤 Admin Requests

                <?php if($pending_admin_requests > 0) { ?>

                    (<?php echo $pending_admin_requests; ?>)

                <?php } ?>

            </a>

        </div>


        <!-- Reports -->

        <div class="col-md-6 col-lg-3">

            <a
                href="reports.php"
                class="action-btn btn-dark-custom"
            >
                📊 Reports
            </a>

        </div>

    </div>

</div>


</body>

</html>