<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';


// ==============================
// CHECK LOGIN
// ==============================

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

$user_id = $_SESSION['user_id'];


// ==============================
// CHECK RECEIVER ID
// ==============================

if (!isset($_GET['user_id'])) {

    echo "User not selected.";

    exit();

}

$receiver_id = $_GET['user_id'];


// ==============================
// CHECK CONNECTION
// ==============================

$connection_sql = "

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

    AND status = 'accepted'

";


$connection_result = mysqli_query(

    $conn,

    $connection_sql

);


if (mysqli_num_rows($connection_result) == 0) {

    echo "You are not connected with this user.";

    exit();

}


// ==============================
// SEND MESSAGE
// ==============================

if (isset($_POST['send_message'])) {

    $message = trim($_POST['message']);

    if (!empty($message)) {

        $sql = "

            INSERT INTO messages

            (sender_id, receiver_id, message)

            VALUES

            ('$user_id', '$receiver_id', '$message')

        ";

        mysqli_query($conn, $sql);


        header(

            "Location: chat.php?user_id="

            . $receiver_id

        );

        exit();

    }

}


// ==============================
// GET RECEIVER NAME
// ==============================

$receiver_sql = "

    SELECT name

    FROM users

    WHERE id = '$receiver_id'

";


$receiver_result = mysqli_query(

    $conn,

    $receiver_sql

);


$receiver = mysqli_fetch_assoc(

    $receiver_result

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

    <title>Chat - SkillSwap</title>


    <link

        rel="stylesheet"

        href="../style.css"

    >


    <style>

        .chat-box {

            max-width: 700px;

            margin: 20px auto;

        }


        .chat-header {

            background-color: #1e293b;

            padding: 20px;

            border-radius: 10px 10px 0 0;

        }


        .messages {

            background-color: #020617;

            min-height: 400px;

            max-height: 500px;

            overflow-y: auto;

            padding: 20px;

        }


        .message {

            max-width: 70%;

            padding: 10px 15px;

            margin: 10px 0;

            border-radius: 12px;

            clear: both;

        }


        .sent {

            float: right;

            background-color: #38bdf8;

            color: #0f172a;

            border-bottom-right-radius: 2px;

        }


        .received {

            float: left;

            background-color: #334155;

            color: #e2e8f0;

            border-bottom-left-radius: 2px;

        }


        .message-name {

            font-size: 12px;

            font-weight: bold;

            margin-bottom: 5px;

        }


        .message-time {

            font-size: 10px;

            margin-top: 5px;

            opacity: 0.7;

            text-align: right;

        }


        .chat-input {

            background-color: #1e293b;

            padding: 15px;

            border-radius: 0 0 10px 10px;

        }


        .chat-input form {

            display: flex;

            gap: 10px;

        }


        .chat-input textarea {

            flex: 1;

            margin: 0;

            resize: none;

        }


        .chat-input button {

            align-self: flex-end;

        }


        .clear {

            clear: both;

        }

    </style>

</head>


<body>


    <?php include "navbar.php"; ?>


    <div class="container">


        <div class="chat-box">


            <!-- CHAT HEADER -->

            <div class="chat-header">

                <h2>

                    💬 Chat with

                    <?php

                    echo htmlspecialchars(

                        $receiver['name']

                    );

                    ?>

                </h2>


                <p>

                    SkillSwap Connection 🤝

                </p>

            </div>


            <!-- MESSAGES -->

            <div

                class="messages"

                id="messages"

            >

                Loading messages...

            </div>


            <!-- MESSAGE INPUT -->

            <div class="chat-input">


                <form method="POST">


                    <textarea

                        name="message"

                        placeholder="Type a message..."

                        rows="2"

                        required

                    ></textarea>


                    <button

                        type="submit"

                        name="send_message"

                    >

                        Send 🚀

                    </button>


                </form>

            </div>


        </div>

    </div>


    <!-- AJAX AUTO REFRESH -->

    <script>


        function loadMessages() {


            fetch(

                "fetch_messages.php?user_id=<?php echo $receiver_id; ?>"

            )


            .then(function(response) {


                return response.text();


            })


            .then(function(data) {


                document.getElementById(

                    "messages"

                ).innerHTML = data;


            })


            .catch(function(error) {


                console.log(error);


                document.getElementById(

                    "messages"

                ).innerHTML =

                    "Error loading messages";


            });


        }


        // Load messages immediately

        loadMessages();


        // Check every 2 seconds

        setInterval(

            loadMessages,

            2000

        );


    </script>


</body>


</html>