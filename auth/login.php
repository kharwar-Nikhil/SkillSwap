<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);

    $password = $_POST['password'];

    // $sql = "SELECT * FROM users WHERE email = '$email'";

    // $result = mysqli_query($conn, $sql);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    $stmt->close();

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {


        session_regenerate_id(true);
        $_SESSION = [];

            if ($user['role'] == 'admin') {

                $_SESSION['admin_id'] = $user['id'];

                $_SESSION['admin_name'] = $user['name'];

                header("Location: ../admin/dashboard.php");

                exit();

            } else {

                $_SESSION['user_id'] = $user['id'];

                $_SESSION['user_name'] = $user['name'];

                header("Location: ../user/dashboard.php");

                exit();

            }

        } else {

            $message = "Wrong password!";

        }

    } else {

        $message = "Email not found!";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SkillSwap</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body class="auth-body">

    <div class="auth-container">

        <div class="auth-card">
            <div class="auth-logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <h1>Sign In to SkillSwap</h1>
            <p class="auth-subtitle">Enter your credentials to access your account</p>

            <?php if (!empty($message)) { ?>
                <p class="message error"><?php echo $message; ?></p>
            <?php } ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" name="login" class="auth-button">Sign In</button>
            </form>

            <p class="auth-footer">
                Don't have an account yet? <a href="register.php">register</a>
            </p>
        </div>

    </div>

</body>

</html>