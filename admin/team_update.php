<?php

include "../components/session.php";
include "../components/connection.php";

$error_msg = "";
if (!isset($_GET['id'])) {
    header('location: team.php');
    exit();
}

$update_id = $_GET['id'];
$result = $connection->query("SELECT * FROM team WHERE id='$update_id' ");
$update = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $old_image = $update['profile'];
    $new_image = $_FILES['profile']['name'];

    if (!empty($new_image)) {
        $image = time() . '_' . $new_image;
        move_uploaded_file($_FILES['profile']['tmp_name'], '../media/' . $image);
        if (!empty($old_image) && file_exists('../media/' . $old_image)){
            unlink('../media/' . $old_image);
        }
    } else {
        $image = $old_image;
    }
    $team_data = "UPDATE team SET name = '$name', profile = '$image', position = '$position' WHERE id = $update_id";
    $result = $connection->query($team_data);
    if ($result) {
        header("location: team.php");
    } else {
        $error_msg = 'ပြင်ဆင်မှု မအောင်မြင်ပါ တစ်ခုခုမှားယွင်းနေပါသည် နောက်တစ်ကြိမ်ပြန်လည်ကြိုးစားပါ';
    }
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Team Member | San Taw Chein</title>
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
                        <h3>update member</h3>
                        <a href="team.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro">
                                <span class="auth__icon"><i class="ri-user-settings-line"></i></span>
                                <h3>Update member</h3>
                                <p>Edit team member details</p>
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
                                <input type="hidden" name="id" value="1">
                                <div class="auth__field">
                                    <label for="name">Name</label>
                                    <div class="auth__input">
                                        <i class="ri-user-line"></i>
                                        <input type="text" id="name" name="name" class="box" placeholder="Enter member name" required value="<?php echo $update['name']; ?>">
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="profile">Profile</label>
                                    <div class="auth__input">
                                        <i class="ri-image-line"></i>
                                        <input type="file" id="profile" name="profile" class="box" accept="image/*">
                                    </div>
                                    <img src="<?php echo $update['profile'] != '' ? '../media/' . $update['profile'] : 'images/placeholder.svg'; ?>" alt="current profile" style="width:6rem;height:6rem;object-fit:cover;border-radius:.6rem;margin-top:.8rem;">
                                </div>
                                <div class="auth__field">
                                    <label for="position">Position</label>
                                    <div class="auth__input">
                                        <i class="ri-briefcase-line"></i>
                                        <input type="text" id="position" name="position" class="box" placeholder="Enter position" required value="<?php echo $update['position']; ?>">
                                    </div>
                                </div>
                                <button type="submit" name="update" class="admin__btn"><i class="ri-save-line"></i> Update member</button>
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