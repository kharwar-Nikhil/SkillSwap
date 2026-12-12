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

// UPDATE PROFILE
// UPDATE PROFILE
if (isset($_POST['update_profile'])) {

    $name = trim($_POST['name']);
    $bio = trim($_POST['bio']);

    $stmt = $conn->prepare(
        "UPDATE users SET name = ?, bio = ? WHERE id = ?"
    );

    $stmt->bind_param("ssi", $name, $bio, $user_id);

    if ($stmt->execute()) {

        $message = "Profile updated successfully!";
        $message_type = "success";

    } else {

        $message = "Profile update failed!";
        $message_type = "error";

    }

    $stmt->close();

}

// CHANGE PASSWORD
if (isset($_POST['change_password'])) {

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    // CHECK EMPTY FIELDS
    if (empty($current_password) || empty($new_password)) {

        $message = "Please fill in all password fields!";
        $message_type = "error";

    }

    // CHECK PASSWORD LENGTH
    elseif (strlen($new_password) < 8) {

        $message = "New password must be at least 8 characters!";
        $message_type = "error";

    } else {

        // GET CURRENT PASSWORD FROM DATABASE
        $stmt = $conn->prepare(
            "SELECT password FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $user_data = $result->fetch_assoc();

        $stmt->close();

        // VERIFY CURRENT PASSWORD
        if (!$user_data || !password_verify(
            $current_password,
            $user_data['password']
        )) {

            $message = "Current password is incorrect!";
            $message_type = "error";

        }

        // CHECK SAME PASSWORD
        elseif (password_verify(
            $new_password,
            $user_data['password']
        )) {

            $message = "New password cannot be the same as current password!";
            $message_type = "error";

        } else {

            // HASH NEW PASSWORD
            $hashed_password = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

            // UPDATE PASSWORD
            $stmt = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $stmt->bind_param(
                "si",
                $hashed_password,
                $user_id
            );

            if ($stmt->execute()) {

                $message = "Password updated successfully!";
                $message_type = "success";

            } else {

                $message = "Password update failed!";
                $message_type = "error";

            }

            $stmt->close();

        }

    }

}

// GET USER DATA
$sql = "SELECT * FROM users WHERE id = '$user_id'";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

// GET USER SKILLS
$skills_sql = "SELECT s.skill_name, us.skill_type FROM user_skills us JOIN skills s ON us.skill_id = s.id WHERE us.user_id = '$user_id' ORDER BY us.skill_type";

$skills_result = mysqli_query($conn, $skills_sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - SkillSwap</title>

    <link rel="stylesheet" href="../style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

</head>

<body>

    <?php include "navbar.php"; ?>

    <div class="profile-container">

        <div class="profile-header">

            <h1>Account Settings</h1>

            <p>Manage your profile, skills, and password.</p>

        </div>

        <?php if (!empty($message)) : ?>

            <div class="message <?php echo $message_type; ?>">

                <?php echo $message; ?>

            </div>

        <?php endif; ?>

        <div class="profile-grid">
            <!-- PROFILE FORM -->
            <div class="profile-form-card">
                
                <!-- Profile Info Form -->
                <form method="POST">
                    <h3 class="form-section-header">
                        <i class="fa-solid fa-user-pen"></i>
                        Profile Information
                    </h3>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="bio">About Me</label>
                        <textarea id="bio" name="bio" rows="4" placeholder="Tell us something about yourself..."><?php echo htmlspecialchars($user['bio']); ?></textarea>
                    </div>
                    <button type="submit" name="update_profile" class="primary-button">Save Changes</button>
                </form>

                <hr class="form-divider">

               <!-- // Change Password Form -->
                <form method="POST">
                    <h3 class="form-section-header">
                        <i class="fa-solid fa-lock"></i>
                        Change Password
                    </h3>
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" placeholder="Enter your current password">
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Enter a new password">
                    </div>
                    <button type="submit" name="change_password" class="primary-button">Update Password</button>
                </form>
            </div>

            <!-- SKILLS SIDEBAR -->
            <div class="sidebar-card">
                <h3><i class="fa-solid fa-graduation-cap"></i> My Skills</h3>
                <div class="skill-list">
                    <strong>I can teach:</strong>
                    <div class="tags">
                        <?php mysqli_data_seek($skills_result, 0);
                        $teach_found = false;
                        while ($skill = mysqli_fetch_assoc($skills_result)) {
                            if ($skill['skill_type'] == 'teach') {
                                echo "<span class='skill-tag'>" . htmlspecialchars($skill['skill_name']) . "</span>";
                                $teach_found = true;
                            }
                        }
                        if (!$teach_found) echo "<p class='no-skills-text'>No teaching skills added yet.</p>"; ?>
                    </div>
                </div>
                <div class="skill-list">
                    <strong>I want to learn:</strong>
                    <div class="tags">
                        <?php mysqli_data_seek($skills_result, 0);
                        $learn_found = false;
                        while ($skill = mysqli_fetch_assoc($skills_result)) {
                            if ($skill['skill_type'] == 'learn') {
                                echo "<span class='skill-tag learn'>" . htmlspecialchars($skill['skill_name']) . "</span>";
                                $learn_found = true;
                            }
                        }
                        if (!$learn_found) echo "<p class='no-skills-text'>No learning skills added yet.</p>"; ?>
                    </div>
                </div>
                <a href="skills.php" class="secondary-button">
                    <i class="fa-solid fa-edit"></i> Manage Skills
                </a>
            </div>
        </div>

    </div>

</body>

</html>