<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

$user_id = $_SESSION['user_id'];


// USER DATA

$sql = "SELECT * FROM users WHERE id = '$user_id'";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);


// SKILLS COUNT

$skills_sql = "

    SELECT COUNT(*) AS total

    FROM user_skills

    WHERE user_id = '$user_id'

";

$skills_result = mysqli_query($conn, $skills_sql);

$skills = mysqli_fetch_assoc($skills_result);


// REQUESTS COUNT

$requests_sql = "

    SELECT COUNT(*) AS total

    FROM connection_requests

    WHERE receiver_id = '$user_id'

    AND status = 'pending'

";

$requests_result = mysqli_query($conn, $requests_sql);

$requests = mysqli_fetch_assoc($requests_result);


// CONNECTIONS COUNT

$connections_sql = "

    SELECT COUNT(*) AS total

    FROM connection_requests

    WHERE

    (

        sender_id = '$user_id'

        OR receiver_id = '$user_id'

    )

    AND status = 'accepted'

";

$connections_result = mysqli_query(

    $conn,

    $connections_sql

);

$connections = mysqli_fetch_assoc(

    $connections_result

);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - SkillSwap</title>

    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    

</head>

<body>
    <?php include "navbar.php"; ?>

    <main class="dashboard-container">
        <!-- WELCOME SECTION -->
        <section class="welcome-section">
            <div>
                <p class="small-text">Welcome back</p>
                <h1>
                    Hello,
                    <?php echo htmlspecialchars(
                        $user['name']
                    ); ?>
                </h1>
                <p class="welcome-description">
                    Learn something new.
                    Share what you know.
                    Connect with people.
                </p>
            </div>
            <!-- <div class="welcome-icon" aria-hidden="true">
                <i class="fa-solid fa-hand-sparkles"></i>
            </div> -->
        </section>

        <!-- STATS -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-person-chalkboard"></i>
                </div>
                <div>
                    <p>My Skills</p>
                    <h2>
                        <?php echo $skills['total']; ?>
                    </h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <div>
                    <p>Find Matches</p>
                    <h2>∞</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <div>
                    <p>Requests</p>
                    <h2>
                        <?php echo $requests['total']; ?>
                    </h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <p>Connections</p>
                    <h2>
                        <?php echo $connections['total']; ?>
                    </h2>
                </div>
            </div>
        </section>

        <!-- MAIN GRID -->
        <section class="dashboard-main-grid">
            <!-- QUICK ACTIONS -->
            <div class="dashboard-panel">
                <div class="panel-heading">
                    <div>
                        <h2>
                            Quick Actions
                        </h2>
                        <p>
                            What would you like to do?
                        </p>
                    </div>
                </div>
                <div class="action-grid">
                    <a href="skills.php" class="action-card">
                        <span aria-hidden="true">
                            <i class="fa-solid fa-person-chalkboard"></i>
                        </span>
                        <strong>
                            Manage Skills
                        </strong>
                        <small>
                            Add or update your skills
                        </small>
                    </a>

                    <a href="matches.php" class="action-card">
                        <span aria-hidden="true">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <strong>
                            Find Matches
                        </strong>
                        <small>
                            Find people to learn from
                        </small>
                    </a>

                    <a href="connections.php" class="action-card">
                        <span aria-hidden="true">
                            <i class="fa-solid fa-message"></i>
                        </span>
                        <strong>
                            My Connections
                        </strong>
                        <small>
                            Chat with your connections
                        </small>
                    </a>

                    <a href="profile.php" class="action-card">
                        <span aria-hidden="true">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <strong>
                            My Profile
                        </strong>
                        <small>
                            Update your profile
                        </small>
                    </a>
                </div>
            </div>

            <!-- GET STARTED -->
            <div class="dashboard-panel get-started-panel">
                <div class="panel-heading">
                    <h2>
                        Get Started
                    </h2>
                </div>
                <div class="step-list">
                    <div class="step">
                        <span class="step-number">
                            1
                        </span>
                        <div>
                            <strong>
                                Add your skills
                            </strong>
                            <p>
                                Tell people what you can teach.
                            </p>
                        </div>
                    </div>

                    <div class="step">
                        <span class="step-number">
                            2
                        </span>
                        <div>
                            <strong>
                                Find a match
                            </strong>
                            <p>
                                Discover people with similar goals.
                            </p>
                        </div>
                    </div>

                    <div class="step">
                        <span class="step-number">
                            3
                        </span>
                        <div>
                            <strong>
                                Start learning
                            </strong>
                            <p>
                                Connect and learn together.
                            </p>
                        </div>
                    </div>
                </div>
                <a href="matches.php" class="primary-button">
                    Explore Matches
                </a>
            </div>
        </section>
    </main>
</body>

</html>