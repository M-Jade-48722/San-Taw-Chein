<?php

include "components/session.php";
include "components/connection.php";


$error_msg = "";
if (isset($_POST['click'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $sql = $connection->query("SELECT * FROM users WHERE email='$email'");
    $register = $sql->fetch_assoc();
    if ($register) {
        $error_msg = "ဤအီးမေးလ်ဖြင့် အကောင့်ရှိနှင့်ပြီးသား ဖြစ်ပါသည်";
    } else {
        if ($password == $confirm_password) {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $user = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

            if ($connection->query($user)) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $connection->insert_id;
                $_SESSION['user_email'] = $email;

                header("Location: index.php");
            }
        } else {
            $error_msg = "စကားဝှက် နှစ်ခု မကိုက်ညီပါ";
        }
    }
}


?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | San Taw Chein</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include "components/css.php"; ?>
</head>

<body class="bg-white text-emerald-950">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>
    <section class="heading relative !mx-[2%] !my-6 !flex !flex-wrap !items-center !justify-between !gap-4 !overflow-hidden !rounded-[2rem] !bg-emerald-950 !px-8 !py-12 md:!px-14" style="background-image: linear-gradient(135deg, rgba(2,44,34,.98), rgba(2,44,34,.92)), repeating-linear-gradient(135deg, transparent 0 22px, rgba(197,160,89,.14) 23px 24px, transparent 25px 48px);">
        <h3 class="!m-0 !text-3xl md:!text-4xl !font-light !tracking-[.14em] !text-white">register</h3>
        <p class="!m-0 !inline-flex !items-center !gap-2 !rounded-full !border !border-[#C5A059]/35 !bg-white/5 !px-4 !py-1.5 !text-sm !text-white/75">
            <a href="index.php" class="!text-[#C5A059] hover:!underline">home</a>
            <span class="!text-white/40">/</span>
            <span class="!text-white">register</span>
        </p>
    </section>

    <section class="auth relative !px-[2%] !py-10 md:!py-16" style="background-image: repeating-linear-gradient(135deg, transparent 0 68px, rgba(2,44,34,.035) 69px 70px, transparent 71px 138px), repeating-linear-gradient(45deg, transparent 0 110px, rgba(197,160,89,.07) 111px 112px, transparent 113px 224px);">
        <div class="auth__card auth__card--split !mx-auto !grid !max-w-5xl !grid-cols-1 !overflow-hidden !rounded-2xl !border !border-emerald-950/10 !bg-white !shadow-[0_18px_55px_rgba(2,44,34,0.09)] lg:!grid-cols-2">
            <div class="auth__visual !flex !min-h-[22rem] !items-center !justify-center !bg-emerald-950 !p-8 md:!p-12" style="background-image: radial-gradient(circle at 1px 1px, rgba(197,160,89,.18) 1px, transparent 0); background-size: 22px 22px;">
                <img src="images/auth-register.svg" alt="Register illustration" width="420" height="420" loading="lazy" class="!mx-auto !h-auto !w-full !max-w-[360px]">
            </div>

            <div class="auth__content !px-7 !py-9 md:!px-12 md:!py-12">
                <div class="auth__intro">
                    <span class="auth__icon !mb-5 !inline-flex !h-12 !w-12 !items-center !justify-center !rounded-full !border !border-[#C5A059]/60 !text-xl !text-[#A78342]"><i class="ri-user-add-line"></i></span>
                    <h3 class="!m-0 !text-3xl !font-light !tracking-wide !text-emerald-950">Create account</h3>
                    <p class="!mt-2 !text-sm !text-emerald-950/55">Join Chronos and discover timepieces made to last</p>
                </div>

                <form action="" method="POST" class="auth__form !mt-7 !space-y-5">

                    <?php if (!empty($error_msg)): ?>
                        <div class="flex items-start gap-4 p-4 bg-white border-l-8 border-red-600 rounded-r-2xl shadow-sm">
                            <div class="flex items-center justify-center w-10 h-10 bg-red-600 rounded-full shrink-0">
                                <i class="ri-error-warning-fill text-2xl text-white"></i>
                            </div>
                            <div class="flex-1 pt-0.5">
                                <p class="m-0 text-base text-red-600"><?php echo $error_msg; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="auth__field">
                        <label for="username" class="!block !mb-2 !text-sm !font-medium !text-emerald-950/80">Username</label>
                        <div class="auth__input !flex !items-center !gap-3 !border-b !border-emerald-950/20 !pb-2 focus-within:!border-[#C5A059]">
                            <i class="ri-user-line !text-lg !text-[#9A7A3D] !shrink-0"></i>
                            <input type="text" id="username" placeholder="Enter your username" name="username" class="box !m-0 !w-full !border-0 !p-0 !text-base !rounded-none !bg-transparent !text-emerald-950 focus:!outline-none" required>
                        </div>
                    </div>

                    <div class="auth__field">
                        <label for="email" class="!block !mb-2 !text-sm !font-medium !text-emerald-950/80">Email</label>
                        <div class="auth__input !flex !items-center !gap-3 !border-b !border-emerald-950/20 !pb-2 focus-within:!border-[#C5A059]">
                            <i class="ri-mail-line !text-lg !text-[#9A7A3D] !shrink-0"></i>
                            <input type="email" id="email" placeholder="Enter your email" name="email" class="box !m-0 !w-full !border-0 !p-0 !text-base !rounded-none !bg-transparent !text-emerald-950 focus:!outline-none" required>
                        </div>
                    </div>

                    <div class="auth__field">
                        <label for="password" class="!block !mb-2 !text-sm !font-medium !text-emerald-950/80">Password</label>
                        <div class="auth__input !flex !items-center !gap-3 !border-b !border-emerald-950/20 !pb-2 focus-within:!border-[#C5A059]">
                            <i class="ri-lock-2-line !text-lg !text-[#9A7A3D] !shrink-0"></i>
                            <input type="password" id="password" placeholder="Enter your password" name="password" class="box !m-0 !w-full !border-0 !p-0 !text-base !rounded-none !bg-transparent !text-emerald-950 focus:!outline-none" required>
                        </div>
                    </div>

                    <div class="auth__field">
                        <label for="confirm_password" class="!block !mb-2 !text-sm !font-medium !text-emerald-950/80">Confirm password</label>
                        <div class="auth__input !flex !items-center !gap-3 !border-b !border-emerald-950/20 !pb-2 focus-within:!border-[#C5A059]">
                            <i class="ri-lock-password-line !text-lg !text-[#9A7A3D] !shrink-0"></i>
                            <input type="password" id="confirm_password" placeholder="Confirm your password" name="confirm_password" class="box !m-0 !w-full !border-0 !p-0 !text-base !rounded-none !bg-transparent !text-emerald-950 focus:!outline-none" required>
                        </div>
                    </div>

                    <div class="!pt-2">
                        <input type="submit" value="Register Now" name="click" class="btn !m-0 !h-auto !w-full !cursor-pointer !rounded-full !bg-emerald-950 !px-6 !py-3.5 !text-base !font-medium !text-white hover:!bg-[#C5A059] hover:!text-emerald-950 !transition-colors !duration-300">
                    </div>

                    <p class="auth__switch !pt-2 !text-center !text-sm !text-emerald-950/60">Already have an account? <a href="login.php" class="!font-medium !text-[#9A7A3D] hover:!text-emerald-950">Login</a></p>
                </form>
            </div>
        </div>
    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>
</body>

</html>