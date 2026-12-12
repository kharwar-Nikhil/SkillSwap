<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';


if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}


$user_id = $_SESSION['user_id'];


// ==============================
// GET ACCEPTED CONNECTIONS
// ==============================

$sql = "

    SELECT DISTINCT

        users.id,

        users.name,

        users.email

    FROM connection_requests

    INNER JOIN users

        ON (

            connection_requests.sender_id

            = users.id

            OR

            connection_requests.receiver_id

            = users.id

        )

    WHERE

        (

            connection_requests.sender_id

            = '$user_id'

            OR

            connection_requests.receiver_id

            = '$user_id'

        )

    AND connection_requests.status

        = 'accepted'

    AND users.id != '$user_id'

";


$result = mysqli_query(

    $conn,

    $sql

);

?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Connections - SkillSwap</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include "navbar.php"; ?>
    <div class="container">
        <div class="connections-header">
            <div class="connections-badge" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.5 13.5L13.5 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M8.5 15.5l-1 1a4 4 0 0 1-5.7-5.7l1-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M15.5 8.5l1-1a4 4 0 0 1 5.7 5.7l-1 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </div>
            <div>
                <h1>My Connections</h1>
                <p>People you are connected with.</p>
            </div>
        </div>

        <?php if (mysqli_num_rows($result) > 0) {
            while ($connection = mysqli_fetch_assoc($result)) { ?>
                <div class="card">
                    <h2>
                        <?php echo $connection['name']; ?>
                    </h2>
                    <p>
                        <strong>Email:</strong>
                        <?php echo $connection['email']; ?>
                    </p>
                    <p>
                        <span class="connections-connected">
                            <span class="connections-connected-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            Connected
                        </span>
                    </p>
                    <a href="chat.php?user_id=<?php echo $connection['id']; ?>" class="btn btn-chat">
                        <span class="btn-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                <path d="M8 10h8" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                <path d="M8 14h5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </span>
                        Chat
                    </a>
                </div>
        <?php }
        } else {
            echo "<p>You don't have any connections yet.</p>";
        } ?>

        <br>
        <a href="dashboard.php" class="btn btn-secondary-link">
            <span class="btn-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
            Back to Dashboard
        </a>
    </div>
</body>

</html>