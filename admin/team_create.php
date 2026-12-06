<?php

include "../components/session.php";
include "../components/connection.php";

$error_msg = "";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $profile = $_FILES['profile']['name'];
    if(!empty($profile)){
        $image = time() . '_' . $profile;
        move_uploaded_file($_FILES['profile']['tmp_name'], '../media/' . $image);
        $profile = $image;

    }
    
    $team = "INSERT INTO team (name, profile, position) VALUES ('$name', '$profile', '$position')";
    $connection->query($team);
    header("location: team.php");

    
}

?>









<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Team Member | San Taw Chein</title>
    <link rel="icon" href="../images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell">
        <?php include "components/sidebar.php"; ?>
        <div class="admin__main">
            <?php include "components/topbar.php"; ?>
            <main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>create member</h3>
                        <a href="team.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro">
                                <span class="auth__icon"><i class="ri-team-line"></i></span>
                                <h3>Create member</h3>
                                <p>Add a new team member</p>
                            </div>



                            <?php if (!empty($error_msg)): ?>
                                <div class="flex items-start gap-4 p-5 mb-6 bg-white border-l-8 border-red-600 rounded-r-2xl ">
                                    <div class="flex items-center justify-center w-12 h-12 bg-red-600 rounded-full shrink-0">
                                        <i class="ri-error-warning-fill text-4xl text-white"></i>
                                    </div>
                                    <div class="flex-1 pt-1">
                                        <p class="mt-1 text-xl font-xl text-red-600"><?php echo $error_msg; ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <form method="POST" enctype="multipart/form-data" class="auth__form">
                                <div class="auth__field">
                                    <label for="name">Name</label>
                                    <div class="auth__input">
                                        <i class="ri-user-line"></i>
                                        <input type="text" id="name" name="name" class="box" placeholder="Enter member name" required>
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="profile">Profile</label>
                                    <div class="auth__input">
                                        <i class="ri-image-line"></i>
                                        <input type="file" id="profile" name="profile" class="box" accept="image/*" required>
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="position">Position</label>
                                    <div class="auth__input">
                                        <i class="ri-briefcase-line"></i>
                                        <input type="text" id="position" name="position" class="box" placeholder="Enter position" required>
                                    </div>
                                </div>
                                <button type="submit" name="submit" class="admin__btn"><i class="ri-add-line"></i> Create member</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
            <?php include "components/footer.php"; ?>
        </div>
    </div>
    <?php include "components/js.php"; ?>
</body>

</html>