<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$message = "";
$message_type = "";

// ALLOWED EMAIL DOMAINS

$allowed_domains = [
    "gmail.com",
    "yahoo.com",
    "yahoo.co.in",
    "outlook.com",
    "hotmail.com",
    "icloud.com",
    "live.com",
    "proton.me",
    "protonmail.com",
    "rediffmail.com",
    "email.com"
];

// REGISTER USER

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // GET EMAIL DOMAIN

    $domain = strtolower(
        substr(strrchr($email, "@") ?: "", 1)
    );

    // CHECK EMAIL FORMAT

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address!";
        $message_type = "error";

    }

    // CHECK EMAIL DOMAIN

    elseif (!in_array($domain, $allowed_domains, true)) {

        $message = "Invalid email domain! Please use a valid email provider.";
        $message_type = "error";

    }

    // CHECK PASSWORD

    elseif ($password !== $confirm_password) {

        $message = "Passwords do not match!";
        $message_type = "error";

    } else {

        // CHECK EMAIL ALREADY EXISTS

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $check_result = $stmt->get_result();

        $stmt->close();

        if ($check_result->num_rows > 0) {

            $message = "Email already registered!";
            $message_type = "error";

        } else {

            // PASSWORD HASH

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // INSERT USER

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if ($stmt->execute()) {

                $message = "Account created successfully!";
                $message_type = "success";

            } else {

                $message = "Registration failed!";
                $message_type = "error";

            }

            $stmt->close();

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta

        name="viewport"

        content="width=device-width, initial-scale=1.0"

    >

    <title>Create Account - SkillSwap</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body class="auth-body">


    <div class="auth-container">


        <div class="auth-card">
            <div class="auth-logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="8.5" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="20" y1="8" x2="20" y2="14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="17" y1="11" x2="23" y2="11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <h1>Create your Account</h1>
            <p class="auth-subtitle">Join SkillSwap to start your learning journey</p>

            <?php if (!empty($message)) { ?>
                <p class="message <?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php } ?>

            <form method="POST">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Create a strong password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input id="confirm_password" type="password" name="confirm_password" placeholder="Confirm your password" required>
                </div>

                <button type="submit" name="register" class="auth-button">Create Account</button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="login.php">login</a>
            </p>
        </div>


    </div>


</body>

</html>