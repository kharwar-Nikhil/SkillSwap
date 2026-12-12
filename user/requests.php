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
// ACCEPT / REJECT REQUEST
// ==============================

if (isset($_POST['action'])) {

    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    if ($action == "accept") {
        $status = "accepted";
    } else {
        $status = "rejected";
    }

    $sql = "
        UPDATE connection_requests
        SET status = '$status'
        WHERE
            id = '$request_id'
            AND receiver_id = '$user_id'
    ";

    mysqli_query($conn, $sql);

    // Redirect after action
    header("Location: requests.php");
    exit();
}


// ==============================
// GET PENDING REQUESTS (Incoming)
// ==============================

$sql = "
    SELECT
        connection_requests.id AS request_id,
        users.name,
        users.email
    FROM connection_requests
    INNER JOIN users
        ON connection_requests.sender_id = users.id
    WHERE
        connection_requests.receiver_id = '$user_id'
        AND connection_requests.status = 'pending'
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection Requests - SkillSwap</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="requests-container">

    <div class="requests-header">
        <div class="requests-badge" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.5 13.5L6 11l2-2 2.5 2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M15.5 13.5L18 11l-2-2-2.5 2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9.5 12.5l2 2c1 1 2.5 1 3.5 0l1.5-1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M4 12l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M20 12l-3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
        <div>
            <h1>Connection Requests</h1>
            <p>People who want to connect with you.</p>
        </div>
    </div>

    <!-- INCOMING PENDING REQUESTS -->
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($request = mysqli_fetch_assoc($result)) {
    ?>
            <div class="request-card">
                <div class="request-card-body">
                    <div class="request-avatar" aria-hidden="true">SS</div>
                    <div class="request-info">
                        <h2><?php echo htmlspecialchars($request['name']); ?></h2>
                        <p class="request-email">
                            <span class="request-email-label">Email:</span>
                            <span class="request-email-value"><?php echo htmlspecialchars($request['email']); ?></span>
                        </p>
                        <p class="request-subtext">Wants to connect with you.</p>
                    </div>
                </div>

                <div class="request-card-actions">
                    <!-- ACCEPT -->
                    <form method="POST" class="request-action-form">
                        <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                        <button type="submit" name="action" value="accept" class="btn btn-accept">
                            <span class="btn-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            Accept
                        </button>
                    </form>

                    <!-- REJECT -->
                    <form method="POST" class="request-action-form">
                        <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                        <button type="submit" name="action" value="reject" class="btn btn-reject">
                            <span class="btn-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            Reject
                        </button>
                    </form>
                </div>
            </div>
    <?php
        }
    } else {
        echo "<p class='no-requests'>No pending requests.</p>";
    }
    ?>

    <!-- SENT REQUESTS STATUS SECTION -->
    <div class="sent-requests-section" style="margin-top: 40px;">
        <h2>Your Sent Requests</h2>
        <?php
        $sent_sql = "SELECT cr.*, u.name as receiver_name 
                     FROM connection_requests cr 
                     JOIN users u ON cr.receiver_id = u.id 
                     WHERE cr.sender_id = '$user_id'";
        $sent_result = mysqli_query($conn, $sent_sql);

        if (mysqli_num_rows($sent_result) > 0) {
            while ($sent_req = mysqli_fetch_assoc($sent_result)) {
        ?>
                <div class="request-card" style="padding: 15px; margin-bottom: 10px; border: 1px solid #ddd; background: #fafafa;">
                    <p>To: <strong><?php echo htmlspecialchars($sent_req['receiver_name']); ?></strong></p>
                    <p style="margin-top: 5px;">Status: 
                        <?php if ($sent_req['status'] === 'pending') { ?>
                            <span style="color: #ca8a04; font-weight: bold;">Pending ⏳</span>
                        <?php } elseif ($sent_req['status'] === 'accepted') { ?>
                            <span style="color: #16a34a; font-weight: bold;">Accepted 🎉</span>
                        <?php } elseif ($sent_req['status'] === 'rejected') { ?>
                            <span style="color: #991b1b; font-weight: bold;">Rejected ❌</span>
                        <?php } ?>
                    </p>
                </div>
        <?php 
            }
        } else {
            echo "<p>You haven't sent any requests yet.</p>";
        }
        ?>
    </div>

    <div class="requests-footer" style="margin-top: 20px;">
        <a href="dashboard.php" class="btn btn-secondary-link">
            <span class="btn-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            Back to Dashboard
        </a>
    </div>

</div>
</body>
</html>