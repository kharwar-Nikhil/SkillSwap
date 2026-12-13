<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';


// Check login

if (!isset($_SESSION['user_id'])) {

    echo "User not logged in.";

    exit();

}


$user_id = $_SESSION['user_id'];


// Check receiver

if (!isset($_GET['user_id'])) {

    echo "Receiver not selected.";

    exit();

}


$receiver_id = filter_var(
    $_GET['user_id'],
    FILTER_VALIDATE_INT
);

if (!$receiver_id || $receiver_id < 1) {
    exit("Invalid user.");
}

$connection_sql = "SELECT id FROM connection_requests
    WHERE (
        (sender_id = ? AND receiver_id = ?)
        OR
        (sender_id = ? AND receiver_id = ?)
    )
    AND status = 'accepted'";

$stmt = mysqli_prepare($conn, $connection_sql);

mysqli_stmt_bind_param(
    $stmt, "iiii",
    $user_id, $receiver_id,
    $receiver_id, $user_id
);

mysqli_stmt_execute($stmt);

$connection_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($connection_result) == 0) {
    exit("You are not connected with this user.");
}

mysqli_stmt_close($stmt);


// Get messages

$sql = "

    SELECT

        messages.message,

        messages.sender_id,

        messages.created_at,

        users.name

    FROM messages

    INNER JOIN users

        ON messages.sender_id = users.id

    WHERE

        (

            messages.sender_id = '$user_id'

            AND messages.receiver_id = '$receiver_id'

        )

        OR

        (

            messages.sender_id = '$receiver_id'

            AND messages.receiver_id = '$user_id'

        )

    ORDER BY messages.created_at ASC

";


$result = mysqli_query($conn, $sql);


// Check SQL error

if (!$result) {

    echo "Database Error: " . mysqli_error($conn);

    exit();

}


// Display messages

if (mysqli_num_rows($result) > 0) {


    while ($chat = mysqli_fetch_assoc($result)) {


        if ($chat['sender_id'] == $user_id) {

            $class = "sent";

        } else {

            $class = "received";

        }


?>

```
    <div class="message <?php echo $class; ?>">


        <div class="message-name">

            <?php

            echo htmlspecialchars(

                $chat['name']

            );

            ?>

        </div>


        <div>

            <?php

            echo htmlspecialchars(

                $chat['message']

            );

            ?>

        </div>


        <div class="message-time">

            <?php

            echo date(

                "h:i A",

                strtotime(

                    $chat['created_at']

                )

            );

            ?>

        </div>


    </div>


    <div class="clear"></div>
```

<?php


    }


} else {


    echo "<p>No messages yet. Start the conversation! 👋</p>";


}

?>
