<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';


if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}


$user_id = $_SESSION['user_id'];

$message = "";

$message_type = "";


// ==============================
// SEND CONNECTION REQUEST
// ==============================

if (isset($_POST['connect'])) {

    $receiver_id = $_POST['receiver_id'];


    // Check whether request already exists between these two users
    $check_sql = "

        SELECT *

        FROM connection_requests

        WHERE

        (

            (sender_id = '$user_id'

            AND receiver_id = '$receiver_id')

            OR

            (sender_id = '$receiver_id'

            AND receiver_id = '$user_id')

        )

    ";


    $check_result = mysqli_query(

        $conn,

        $check_sql

    );


    if (mysqli_num_rows($check_result) > 0) {

        $row = mysqli_fetch_assoc($check_result);

        // Agar pehle wali request 'rejected' thi, toh use wapas pending state mein update kar do
        if ($row['status'] === 'rejected') {

            $update_sql = "

                UPDATE connection_requests

                SET sender_id = '$user_id', receiver_id = '$receiver_id', status = 'pending'

                WHERE id = " . $row['id'];

            mysqli_query($conn, $update_sql);

            $message = "Connection request sent successfully!";

            $message_type = "success";

        } else {

            // Agar pending ya accepted hai, toh duplicate request error do
            $message = "Connection request already exists!";

            $message_type = "error";

        }

    } else {

        // Agar koi record nahi hai, toh nayi request insert karo

        $insert_sql = "

            INSERT INTO connection_requests

            (sender_id, receiver_id, status)

            VALUES

            ('$user_id', '$receiver_id', 'pending')

        ";


        mysqli_query(

            $conn,

            $insert_sql

        );


        $message =

            "Connection request sent successfully!";


        $message_type = "success";

    }

}


// ==============================
// FIND MATCHING USERS
// ==============================

$sql = "

    SELECT DISTINCT

        users.id,

        users.name,

        users.email

    FROM users

    INNER JOIN user_skills AS other_user_skills

        ON users.id = other_user_skills.user_id

    INNER JOIN user_skills AS my_skills

        ON other_user_skills.skill_id

        = my_skills.skill_id

    WHERE

        my_skills.user_id = '$user_id'

        AND my_skills.skill_type = 'learn'

        AND other_user_skills.skill_type = 'teach'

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
    <title>My Matches - SkillSwap</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include "navbar.php"; ?>
    <div class="container matches-container">
        <div class="matches-header">
            <h1>Potential Skill Matches</h1>
            <p>Find users who can teach the skills you want to learn.</p>
        </div>

        <?php if (!empty($message)) { ?>
            <p class="<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </p>
        <?php } ?>

        <div class="matches-grid">
            <?php if (mysqli_num_rows($result) > 0) {
                while ($match = mysqli_fetch_assoc($result)) { ?>
                    <div class="match-card">
                        <div class="match-card-header">
                            <div class="user-avatar">
                                <span><?php echo strtoupper(substr($match['name'], 0, 1)); ?></span>
                            </div>
                            <div class="user-info">
                                <h2><?php echo $match['name']; ?></h2>
                                <p><?php echo $match['email']; ?></p>
                            </div>
                        </div>
                        <div class="match-card-body">
                            <p>
                                <i class="fas fa-chalkboard-teacher"></i>
                                This user can teach a skill you want to learn.
                            </p>
                        </div>
                        <div class="match-card-footer">
                            <form method="POST">
                                <input type="hidden" name="receiver_id" value="<?php echo $match['id']; ?>">
                                <button type="submit" name="connect" class="button primary-button">
                                    <i class="fas fa-user-plus"></i> Connect
                                </button>
                            </form>
                        </div>
                    </div>
            <?php }
            } else {
                echo "<p class='no-matches'>No matches found yet.</p>";
            } ?>
        </div>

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