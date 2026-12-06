<?php

include "../components/session.php";
include "../components/connection.php";

$error_msg = "";

if (isset($_SESSION['admin_user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['admin_login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $data = $connection->prepare("SELECT id, email, password FROM users WHERE email = ?");

    $data->bind_param("s", $email);
    $data->execute();
    $result = $data->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['admin_user_id'] = $user['id'];
            $_SESSION['admin_email'] = $user['email'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error_msg = "Email သို့မဟုတ် Password မှားယွင်းနေပါသည်";
        }
    } else {
        $error_msg = "Account မရှိပါ ... Website မှာ Register အရင်လုပ်ပါ";
    }

    $data->close();
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | San Taw Chein</title>
    <link rel="icon" href="../images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="admin__body admin__login">
    <div class="login__wrap">
        <div class="auth__card">
            <div class="auth__intro">
                <span class="auth__icon"><i class="ri-home-smile-line"></i></span>
                <h3>Admin login</h3>
                <p>Sign in to manage the store</p>
            </div>
            <form action="" method="post" class="auth__form">
                <?php if (!empty($error_msg)) { ?>
                    <p style="color: red; margin-bottom: 15px;">
                        <?php echo $error_msg; ?>
                    </p>
                <?php } ?>
                <div class="auth__field">
                    <label for="email">Email</label>
                    <div class="auth__input">
                        <i class="ri-mail-line"></i>
                        <input type="email" id="email" name="email" class="box" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="auth__field">
                    <label for="password">Password</label>
                    <div class="auth__input">
                        <i class="ri-lock-2-line"></i>
                        <input type="password" id="password" name="password" class="box" placeholder="Enter password" required>
                    </div>
                </div>
                <button type="submit" name="admin_login" class="admin__btn login__submit">
                    <i class="ri-login-box-line"></i> Login Now
                </button>
            </form>
        </div>
    </div>
</body>

</html>