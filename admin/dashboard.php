<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';


// ADMIN LOGIN CHECK

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");

    exit();

}


// TOTAL USERS

$users_sql = "

    SELECT COUNT(*) AS total

    FROM users

    WHERE role = 'user'

";

$users_result = mysqli_query($conn, $users_sql);

$users = mysqli_fetch_assoc($users_result);


// TOTAL SKILLS

$skills_sql = "

    SELECT COUNT(*) AS total

    FROM skills

";

$skills_result = mysqli_query($conn, $skills_sql);

$skills = mysqli_fetch_assoc($skills_result);


// TOTAL CONNECTIONS

$connections_sql = "

    SELECT COUNT(*) AS total

    FROM connection_requests

    WHERE status = 'accepted'

";

$connections_result = mysqli_query(

    $conn,

    $connections_sql

);

$connections = mysqli_fetch_assoc(

    $connections_result

);


// PENDING REQUESTS

$requests_sql = "

    SELECT COUNT(*) AS total

    FROM connection_requests

    WHERE status = 'pending'

";

$requests_result = mysqli_query(

    $conn,

    $requests_sql

);

$requests = mysqli_fetch_assoc(

    $requests_result

);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta

        name="viewport"

        content="width=device-width, initial-scale=1.0"

    >

    <title>Admin Dashboard - SkillSwap</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body>


    <nav class="navbar">
        <div class="container">
            <h2>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 17l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                SkillSwap Admin
            </h2>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="users.php">Users</a>
            <a href="skills.php">Skills</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <main class="dashboard-container">
        <section class="welcome-section">
            <div>
                <p class="small-text">Admin Panel</p>
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></h1>
                <p class="welcome-description">Here you can manage your SkillSwap platform.</p>
            </div>
            <div class="welcome-icon">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 17l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </section>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <p>Total Users</p>
                    <h2><?php echo $users['total']; ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 17l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <p>Total Skills</p>
                    <h2><?php echo $skills['total']; ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="8.5" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="20" y1="8" x2="20" y2="14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="17" y1="11" x2="23" y2="11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <p>Connections</p>
                    <h2><?php echo $connections['total']; ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <polyline points="12 6 12 12 16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <p>Pending Requests</p>
                    <h2><?php echo $requests['total']; ?></h2>
                </div>
            </div>
        </section>

        <section class="dashboard-panel">
            <div class="panel-heading">
                <h2>Admin Controls</h2>
                <p>Manage the core components of the SkillSwap platform.</p>
            </div>
            <div class="action-grid">
                <a href="users.php" class="action-card">
                    <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <strong>Manage Users</strong>
                    <small>View, edit, or remove user accounts.</small>
                </a>
                <a href="skills.php" class="action-card">
                    <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 17l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <strong>Manage Skills</strong>
                    <small>Add or remove available skills.</small>
                </a>
            </div>
        </section>
    </main>


</body>

</html>