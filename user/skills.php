<?php

session_start();

// include "../config/database.php";
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error_message = "";

// ==============================
// GET SAVED SKILLS
// ==============================

$saved_skills = [];

$sql = "SELECT skill_id, skill_type
        FROM user_skills
        WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result_saved = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result_saved)) {
    $saved_skills[$row['skill_type']][] = $row['skill_id'];
}


// ==============================
// SAVE SKILLS
// ==============================

if (isset($_POST['save_skills'])) {

    $teach_skills = isset($_POST['teach_skills']) ? $_POST['teach_skills'] : [];
    $learn_skills = isset($_POST['learn_skills']) ? $_POST['learn_skills'] : [];

    // Server-side safety check: Ensure no skill is selected in both teach and learn
    $overlap = array_intersect($teach_skills, $learn_skills);

    if (!empty($overlap)) {
        $error_message = "You cannot select the same skill for both teaching and learning.";
    } else {
        // Delete old skills
        $delete_sql = "DELETE FROM user_skills WHERE user_id = ?";

        $stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Prepare insert query
        $sql = "INSERT INTO user_skills (user_id, skill_id, skill_type)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        // Save teach skills
        foreach ($teach_skills as $skill_id) {

            $skill_type = "teach";

            mysqli_stmt_bind_param($stmt, "iis", $user_id, $skill_id, $skill_type);
            mysqli_stmt_execute($stmt);
        }

        // Save learn skills
        foreach ($learn_skills as $skill_id) {

            $skill_type = "learn";

            mysqli_stmt_bind_param($stmt, "iis", $user_id, $skill_id, $skill_type);
            mysqli_stmt_execute($stmt);
        }

        mysqli_stmt_close($stmt);

        // Redirect after saving
        header("Location: skills.php");
        exit();
    }
}


// ==============================
// GET ALL SKILLS
// ==============================

$sql = "SELECT * FROM skills";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Skills - SkillSwap</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>

<body>

    <?php include "navbar.php"; ?>

    <div class="skills-container">
        <div class="skills-header">
            <h1>Manage Your Skills</h1>
            <p>Select the skills you can teach and the skills you want to learn.</p>
            <?php if (!empty($error_message)) { ?>
                <p style="color: #ef4444; font-weight: bold; margin-top: 10px;"><?php echo $error_message; ?></p>
            <?php } ?>
        </div>

        <form method="POST">
            <div class="skills-grid">
                <!-- I CAN TEACH -->
                <div class="skills-card">
                    <div class="skills-card-header">
                        <i class="fa-solid fa-chalkboard-teacher"></i>
                        <h2>I Can Teach</h2>
                        <p>What skills can you share with others?</p>
                    </div>
                    <div class="skills-list">
                        <?php
                        mysqli_data_seek($result, 0);
                        while ($skill = mysqli_fetch_assoc($result)) {
                        ?>
                            <label class="skill-checkbox teach-label-<?php echo $skill['id']; ?>">
                                <input type="checkbox" name="teach_skills[]" value="<?php echo $skill['id']; ?>" class="teach-checkbox" data-id="<?php echo $skill['id']; ?>" <?php
                                if (isset($saved_skills['teach']) && in_array($skill['id'], $saved_skills['teach'])) {
                                    echo "checked";
                                }
                                ?>>
                                <span class="checkbox-custom"></span>
                                <span class="skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></span>
                            </label>
                        <?php } ?>
                    </div>
                </div>

                <!-- I WANT TO LEARN -->
                <div class="skills-card">
                    <div class="skills-card-header">
                        <i class="fa-solid fa-book-reader"></i>
                        <h2>I Want to Learn</h2>
                        <p>What skills are you interested in learning?</p>
                    </div>
                    <div class="skills-list">
                        <?php
                        mysqli_data_seek($result, 0);
                        while ($skill = mysqli_fetch_assoc($result)) {
                        ?>
                            <label class="skill-checkbox learn-label-<?php echo $skill['id']; ?>">
                                <input type="checkbox" name="learn_skills[]" value="<?php echo $skill['id']; ?>" class="learn-checkbox" data-id="<?php echo $skill['id']; ?>" <?php
                                if (isset($saved_skills['learn']) && in_array($skill['id'], $saved_skills['learn'])) {
                                    echo "checked";
                                }
                                ?>>
                                <span class="checkbox-custom"></span>
                                <span class="skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></span>
                            </label>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="skills-footer">
                <a href="dashboard.php" class="secondary-button">
                    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
                </a>
                <button type="submit" name="save_skills" class="primary-button">
                    <i class="fa-solid fa-save"></i> Save Skills
                </button>
            </div>
        </form>
    </div>

    <!-- JavaScript to handle live mutual exclusion of checkboxes -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const teachCheckboxes = document.querySelectorAll('.teach-checkbox');
        const learnCheckboxes = document.querySelectorAll('.learn-checkbox');

        function updateConstraints() {
            // Get selected IDs
            const teachSelected = Array.from(teachCheckboxes).filter(cb => cb.checked).map(cb => cb.dataset.id);
            const learnSelected = Array.from(learnCheckboxes).filter(cb => cb.checked).map(cb => cb.dataset.id);

            // Disable/Enable learn checkboxes if selected in teach
            learnCheckboxes.forEach(cb => {
                const skillId = cb.dataset.id;
                const wrapper = document.querySelector('.learn-label-' + skillId);
                if (teachSelected.includes(skillId)) {
                    cb.disabled = true;
                    if(wrapper) wrapper.style.opacity = '0.4';
                } else {
                    cb.disabled = false;
                    if(wrapper) wrapper.style.opacity = '1';
                }
            });

            // Disable/Enable teach checkboxes if selected in learn
            teachCheckboxes.forEach(cb => {
                const skillId = cb.dataset.id;
                const wrapper = document.querySelector('.teach-label-' + skillId);
                if (learnSelected.includes(skillId)) {
                    cb.disabled = true;
                    if(wrapper) wrapper.style.opacity = '0.4';
                } else {
                    cb.disabled = false;
                    if(wrapper) wrapper.style.opacity = '1';
                }
            });
        }

        teachCheckboxes.forEach(cb => cb.addEventListener('change', updateConstraints));
        learnCheckboxes.forEach(cb => cb.addEventListener('change', updateConstraints));

        // Run on page load to apply rules to pre-saved skills
        updateConstraints();
    });
    </script>
</body>

</html>