<?php

include "../components/session.php";
include "../components/connection.php";


$error_msg = "";
if (isset($_POST['create'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $sql = $connection->query("SELECT * FROM users WHERE email='$email' ");
    if (mysqli_num_rows($sql) > 0) {
        $error_msg = 'ဤအီးမေးလ်ဖြင့် အကောင့်ရှိနှင့်ပြီးသား ဖြစ်ပါသည်';
    } else {

        if ($password == $confirm_password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $data = "INSERT INTO users (username, email, password) VALUES ('$username', '$email','$hashed_password')";

            if ($connection->query($data)) {
                header("location: users.php");
            }
        }else{
            $error_msg = 'တစ်ခုခုမှားယွင်းနေပါသည် နောက်တစ်ကြိမ်ပြန်ကြိုးစားပါ';
        }
    }
}

?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User | San Taw Chein</title>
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
                        <h3>create user</h3>
                        <a href="users.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro">
                                <span class="auth__icon"><i class="ri-user-add-line"></i></span>
                                <h3>Create user</h3>
                                <p>Add a new account to the system</p>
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
                                <div class="auth__field">
                                    <label for="username">Username</label>
                                    <div class="auth__input">
                                        <i class="ri-user-line"></i>
                                        <input type="text" id="username" name="username" class="box" placeholder="Enter username" required>
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="email">Email</label>
                                    <div class="auth__input">
                                        <i class="ri-mail-line"></i>
                                        <input type="email" id="email" name="email" class="box" placeholder="Enter email" required>
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="password">Password</label>
                                    <div class="auth__input">
                                        <i class="ri-lock-2-line"></i>
                                        <input type="password" id="password" name="password" class="box" placeholder="Enter password" required>
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="confirm_password">Confirm password</label>
                                    <div class="auth__input">
                                        <i class="ri-lock-password-line"></i>
                                        <input type="password" id="confirm_password" name="confirm_password" class="box" placeholder="Confirm password" required>
                                    </div>
                                </div>
                                <button type="submit" name="create" class="admin__btn"><i class="ri-add-line"></i> Create user</button>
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