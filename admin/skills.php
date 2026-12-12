<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");

    exit();

}

$message = "";


// ADD SKILL

if (isset($_POST['add_skill'])) {

    $skill_name = trim($_POST['skill_name']);

    if (!empty($skill_name)) {

        $check_sql = "

            SELECT id

            FROM skills

            WHERE skill_name = '$skill_name'

        ";

        $check_result = mysqli_query(

            $conn,

            $check_sql

        );


        if (mysqli_num_rows($check_result) > 0) {

            $message = "This skill already exists!";

        } else {

            $sql = "

                INSERT INTO skills (skill_name)

                VALUES ('$skill_name')

            ";

            if (mysqli_query($conn, $sql)) {

                $message = "Skill added successfully!";

            }

        }

    }

}

// DELETE SKILL

if (isset($_GET['delete'])) {

    $delete_id = $_GET['delete'];

    $sql = "

        DELETE FROM skills

        WHERE id = '$delete_id'

    ";

    mysqli_query($conn, $sql);

    header("Location: skills.php");

    exit();

}


// GET SKILLS

$sql = "SELECT * FROM skills ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Skills - SkillSwap</title>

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
            <a href="dashboard.php">Dashboard</a>
            <a href="users.php">Users</a>
            <a href="skills.php" class="active">Skills</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <main class="admin-container">
        <div class="admin-header">
            <h1>Manage Skills</h1>
            <p>Add or remove skills available on the SkillSwap platform.</p>
        </div>

        <div class="admin-grid">
            <div class="admin-form-card">
                <h3>Add New Skill</h3>
                <?php if (!empty($message)) { ?>
                    <div class="message success"><?php echo $message; ?></div>
                <?php } ?>
                <form method="POST" class="skill-form">
                    <div class="form-group">
                        <input type="text" name="skill_name" placeholder="e.g., Graphic Design" required>
                    </div>
                    <button type="submit" name="add_skill" class="primary-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <line x1="12" y1="5" x2="12" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Add Skill
                    </button>
                </form>
            </div>

            <div class="admin-table-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Skill ID</th>
                                <th>Skill Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($skill = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td>#<?php echo $skill['id']; ?></td>
                                    <td><?php echo htmlspecialchars($skill['skill_name']); ?></td>
                                    <td>
                                        <a href="skills.php?delete=<?php echo $skill['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this skill?');">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 6h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>


</body>

</html>