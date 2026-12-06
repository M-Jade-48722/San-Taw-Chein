<?php
include "components/session.php";
include "components/connection.php";

$success_messg = '';
$error_messg = '';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header('location: login.php');
}

if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $message = $_POST['message'];

    $sql = $connection->query("SELECT * FROM users WHERE id='$user_id' ");
    $log_email = mysqli_fetch_assoc($sql);
    if ($log_email['email'] == $email) {
        $contact = "INSERT INTO contact(name,email,number,message)VALUES('$name','$email','$number','$message') ";

        if ($connection->query($contact)) {
            $success_messg = 'မက်ဆေ့ချ် ပို့ခြင်း အောင်မြင်ပါသည်';
        }
    } else {
        $error_messg = 'Error: သင်အကောင့်ဝင်ထားသော အီးမေးလ်(' . $log_email['email'] . ')ဖြင့်သာ Contact ပို့နိုင်ပါသည်';
    }
}



?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | San Taw Chein</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include "components/css.php"; ?>
</head>

<body class="bg-white text-emerald-950">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="heading relative overflow-hidden !bg-emerald-950 !rounded-[2rem] !mx-[2%] !my-6 !px-8 md:!px-14 !py-14"
        style="background-image: linear-gradient(135deg, rgba(2,44,34,.98), rgba(2,44,34,.93)), repeating-linear-gradient(135deg, transparent 0 22px, rgba(197,160,89,.16) 23px 24px, transparent 25px 48px);">
        <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full border border-[#C5A059]/20"></div>
        <div class="pointer-events-none absolute -right-8 -top-12 h-56 w-56 rounded-full border border-[#C5A059]/20"></div>
        <div class="relative z-10">
            <p class="!mb-3 !text-xs !tracking-[.35em] !uppercase !text-[#C5A059]">စံတော်ချိန်</p>
            <h3 class="!text-3xl md:!text-4xl !font-light !tracking-[.12em] !text-white">contact us</h3>
        </div>
        <p class="relative z-10 !text-sm md:!text-base !text-white/70"><a href="index.php" class="!text-[#C5A059]">home</a> <span class="!text-white/40">/</span> <span class="!text-white">contact</span></p>
    </section>


   <div class="contact relative !grid !grid-cols-1 lg:!grid-cols-2 !items-stretch !gap-6 lg:!gap-8 !px-[2%] !py-8 md:!py-12" style="background-image: repeating-linear-gradient(135deg, transparent 0 68px, rgba(2,44,34,.035) 69px 70px, transparent 71px 138px), repeating-linear-gradient(45deg, transparent 0 110px, rgba(197,160,89,.07) 111px 112px, transparent 113px 224px);">
        <form action="" method="post" class="!m-0 !flex !flex-col !w-full !min-w-0 !rounded-2xl !border !border-emerald-950/10 !bg-white !p-7 md:!p-10 !shadow-[0_18px_55px_rgba(2,44,34,0.07)]">

            <?php if (!empty($error_messg)): ?>
                <div class="flex items-start gap-4 p-5 mb-6 bg-white border-l-8 border-red-600 rounded-r-2xl ">
                    <div class="flex items-center justify-center w-12 h-12 bg-red-600 rounded-full shrink-0">
                        <i class="ri-error-warning-fill text-4xl text-white"></i>
                    </div>
                    <div class="flex-1 pt-1">
                        <p class="mt-1 text-xl font-xl text-red-600"><?php echo $error_messg; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_messg)): ?>
                <div class="flex items-start gap-4 p-5 mb-6 bg-white border-l-8 border-blue-600 rounded-r-2xl ">
                    <div class="flex items-center justify-center w-12 h-12 bg-blue-600 rounded-full shrink-0">
                        <i class="ri-checkbox-circle-fill text-4xl text-white"></i>
                    </div>
                    <div class="flex-1 pt-1">
                        <p class="mt-1 text-xl font-xl text-blue-600"><?php echo $success_messg; ?></p>
                    </div>
                </div>
            <?php endif; ?>


            <div class="mb-7 border-b border-[#C5A059]/50 pb-5">
                <p class="!mb-2 !text-xs !uppercase !tracking-[.3em] !text-[#9A7A3D]">We are here to help</p>
                <h3 class="!text-3xl !font-light !tracking-wide !text-emerald-950">Get in touch</h3>
                <p class="!mt-2 !text-sm !text-emerald-950/55">နာရီနင့်ပတ်သက်သော မည်သည့်အကြောင်းအရာမဆို မေးမြန်းနိုင်ပါသည်</p>
            </div>

            <div class="!space-y-6">
                <div>
                    <label class="!block !mb-1 !text-emerald-950/70 !text-sm !tracking-wider">Your name</label>
                    <input type="text" name="name" class="box !block !w-full !py-2 text-2xl !border-0 !border-b !border-emerald-950/20 !rounded-none !text-emerald-950 focus:!border-[#C5A059] focus:!outline-none" required>
                </div>

                <div>
                    <label class="!block !mb-1 !text-emerald-950/70 !text-sm !tracking-wider">Your email</label>
                    <input type="email" name="email" class="box !block !w-full !py-2 text-2xl !border-0 !border-b !border-emerald-950/20 !rounded-none !text-emerald-950 focus:!border-[#C5A059] focus:!outline-none" required>
                </div>

                <div>
                    <label class="!block !mb-1 !text-emerald-950/70 !text-sm !tracking-wider">Your number</label>
                    <input type="number" name="number" class="box !block !w-full !py-2 text-2xl !border-0 !border-b !border-emerald-950/20 !rounded-none !text-emerald-950 focus:!border-[#C5A059] focus:!outline-none" required>
                </div>

                <div>
                    <label class="!block !mb-1 !text-emerald-950/70 !text-sm !tracking-wider">Your message</label>
                    <textarea name="message" rows="5" class="box !block !w-full !py-2 text-md !border-0 !border-b !border-emerald-950/20 !rounded-none !text-emerald-950 focus:!border-[#C5A059] focus:!outline-none !resize-none" required></textarea>
                </div>
            </div>

            <div class="!mt-8">
                <input type="submit" name="send" value="send message" class="btn !w-full md:!w-auto !px-10 !py-4 !cursor-pointer !rounded-full !bg-emerald-950 !text-white hover:!bg-[#C5A059] hover:!text-emerald-950 !transition-colors !duration-300">
            </div>
        </form>

        <div class="!m-0 !flex !w-full !min-w-0 !min-h-[36rem] !flex-col !overflow-hidden !rounded-2xl !border !border-emerald-950/10 !bg-emerald-950 !shadow-[0_18px_55px_rgba(2,44,34,0.10)]">
            <div class="flex items-center justify-between gap-4 px-6 py-5 md:px-8">
                <div>
                    <p class="!mb-1 !text-[10px] !uppercase !tracking-[.3em] !text-[#C5A059]">Find our location</p>
                    <h4 class="!text-xl !font-light !tracking-wider !text-white">Visit Chronos</h4>
                </div>
                <span class="flex h-10 w-10 items-center justify-center rounded-full border border-[#C5A059]/50 text-[#C5A059]"><i class="ri-map-pin-2-line text-xl"></i></span>
            </div>
            <div class="relative !min-h-[30rem] !flex-1 overflow-hidden border-t border-[#C5A059]/20">
                <iframe class="map !m-0 !block !h-full !min-h-[30rem] !w-full !rounded-none !border-0 !grayscale-[.35] !transition-all !duration-500 hover:!grayscale-0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7635.167591506357!2d96.06651810000001!3d16.896471100000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c195d9e8dad87d%3A0x27a5d8b44f026ac8!2z4YCQ4YCU4YC64YCW4YCt4YCv4YC44YCU4YCK4YC64YC44YCh4YCt4YCZ4YC64YCb4YCsIOGAoeGAleGAreGAr-GAhOGAuuGAuCjhgYEpIOGAnuGAr-GAtuGAuOGAmOGAruGAuOGAguGAreGAkOGAug!5e0!3m2!1sen!2smm!4v1727112860930!5m2!1sen!2smm"  allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>
</body>

</html>