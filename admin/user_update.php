<?php

include "../components/session.php";
include "../components/connection.php";

$error_msg = "";
if (isset($_GET['id'])) {
    $update_id = $_GET['id'];

    $result = $connection->query("SELECT * FROM users WHERE id='$update_id' ");
    $update = $result->fetch_assoc();
} else {
    header('location: users.php');
    exit();
}

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password == $confirm_password) {
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username = '$username', email = '$email', password = '$hashed_password' WHERE id ='$update_id'";

        if ($connection->query($sql)) {
            header("location: users.php");
        }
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
    <title>Update User | San Taw Chein</title>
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
                        <h3>update user</h3>
                        <a href="users.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro">
                                <span class="auth__icon"><i class="ri-user-settings-line"></i></span>
                                <h3>Update user</h3>
                                <p>Edit account details and save changes</p>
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


                            <form method="POST" class="auth__form">
                                <input type="hidden" name="id" value="1">
                                <div class="auth__field">
                                    <label for="username">Username</label>
                                    <div class="auth__input">
                                        <i class="ri-user-line"></i>
                                        <input type="text" id="username" name="username" class="box" placeholder="Enter username" required value="<?php echo $update['username']; ?>">
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="email">Email</label>
                                    <div class="auth__input">
                                        <i class="ri-mail-line"></i>
                                        <input type="email" id="email" name="email" class="box" placeholder="Enter email" required value="<?php echo $update['email']; ?>">
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="password">Password</label>
                                    <div class="auth__input">
                                        <i class="ri-lock-2-line"></i>
                                        <input type="password" id="password" name="password" class="box" placeholder="Enter new password">
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="confirm_password">Confirm password</label>
                                    <div class="auth__input">
                                        <i class="ri-lock-password-line"></i>
                                        <input type="password" id="confirm_password" name="confirm_password" class="box" placeholder="Confirm new password">
                                    </div>
                                </div>
                                <button type="submit" name="update" class="admin__btn"><i class="ri-save-line"></i> Update user</button>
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