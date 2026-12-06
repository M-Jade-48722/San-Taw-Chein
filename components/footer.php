    <?php

    include "components/connection.php";

    $error_msg = "";
    if (isset($_POST['subscribe'])) {
        $email = $_POST['email'];
        $sql = $connection->query("SELECT * FROM subscribe WHERE email='$email' ");

        if (mysqli_num_rows($sql) > 0) {
            $error_msg = 'ဤအီးမေးလ်ဖြင့် Subscribe လုပ်ပြီးသား ဖြစ်ပါသည်';
        } else {
            $data = "INSERT INTO subscribe (email) VALUES ('$email')";
            if ($connection->query($data)) {
                header("location: index.php");
            }
        }
    }

    ?>


    <script src="https://tailwindcss.com"></script>
    <section class="footer bg-white text-slate-800 border-t-4 border-[#0A3622]">
        <div class="box__container max-w-7xl mx-auto px-6 lg:px-12 py-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="box space-y-3">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0A3622] pb-3 mb-4 border-b border-slate-200 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>quick links</h3>
                <a href="index.php" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> home </a>
                <a href="shop.php" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> menu </a>
                <a href="about.php" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> about </a>
                <a href="team.php" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> team </a>
                <a href="blog.php" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> blog </a>
                <a href="contact.php" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> contact </a>
            </div>
            <div class="box space-y-3">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0A3622] pb-3 mb-4 border-b border-slate-200 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>extra links</h3>
                <a href="#" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> my reservations </a>
                <a href="#" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> my account </a>
                <a href="#" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> my favorite </a>
                <a href="#" class="flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-arrow-right-line text-[#C5A059]"></i> terms of user </a>
            </div>
            <div class="box space-y-3">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0A3622] pb-3 mb-4 border-b border-slate-200 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>extra links</h3>
                <a href="#" class="flex items-center gap-2.5 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-facebook-fill text-[#0A3622] text-base"></i> facebook </a>
                <a href="#" class="flex items-center gap-2.5 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-twitter-fill text-[#0A3622] text-base"></i> twitter </a>
                <a href="#" class="flex items-center gap-2.5 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-instagram-fill text-[#0A3622] text-base"></i> instagram </a>
                <a href="#" class="flex items-center gap-2.5 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-linkedin-box-fill text-[#0A3622] text-base"></i> linkedin </a>
                <a href="#" class="flex items-center gap-2.5 text-sm font-medium text-slate-600 hover:text-[#0A3622] hover:translate-x-1 transition-all duration-200 capitalize"> <i class="ri-pinterest-fill text-[#0A3622] text-base"></i> pinterest </a>
            </div>
            <div class="box space-y-4">
                <h3 class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0A3622] pb-3 border-b border-slate-200 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>newsletter</h3>
                <p class="text-sm text-slate-500 leading-relaxed capitalize">subscribe for latest updates</p>

                <?php if (!empty($error_msg)): ?>
                    <div class="flex items-start gap-4 p-5 mb-6 bg-white border-l-8 border-red-600 rounded-r-2xl ">
                        <div class="flex items-center justify-center w-12 h-12 bg-red-600 rounded-full shrink-0">
                            <i class="ri-error-warning-fill text-4xl text-white"></i>
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="mt-1 text-md font-xl text-red-600 "><?php echo $error_msg; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-3">
                    <input type="email" name="email" placeholder="enter your email" id="" class="w-full px-5 py-3 rounded-full bg-transparent border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0A3622] focus:outline-none focus:ring-4 focus:ring-[#0A3622]/10 transition-all duration-200">
                    <input type="submit" value="subscribe" class="btn w-full py-3 rounded-full bg-[#0A3622] hover:bg-[#062316] text-white font-bold text-xs uppercase tracking-[0.15em] cursor-pointer shadow-sm hover:shadow-md active:scale-[0.99] transition-all duration-200" name="subscribe">
                </form>
            </div>
        </div>
    </section>
    <section class="credit bg-[#0A3622] text-white/95 text-center py-4 px-6 text-xs sm:text-sm tracking-wide">
        coded by <span class="text-[#C5A059] font-bold">Developer Daniel & Jade</span> | all rights reserved!
    </section>




