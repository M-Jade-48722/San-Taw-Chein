<?php

include "components/session.php";
include "components/connection.php";

$user_data = null;

if (isset($_SESSION['user_id'])) {
    $user_id = (int) $_SESSION['user_id'];
    $user = $connection->query("SELECT username, email, profile_image FROM users WHERE id='$user_id'");

    if ($user && mysqli_num_rows($user) > 0) {
        $user_data = mysqli_fetch_assoc($user);
    } else {
        unset($_SESSION['user_id']);
        header("Location: login.php");
        exit();
    }
}

?>


<script src="https://cdn.tailwindcss.com"></script>

<header class="header sticky top-0 z-40 flex items-center justify-between px-6 lg:px-12 py-3.5 bg-[#0A3622]/95 backdrop-blur-md border-b border-[#C5A059]/40 shadow-md shadow-black/20">
    <div class="flex items-center gap-4">
        <div id="menu-btn" class="ri-menu-line flex items-center justify-center w-9 h-9 rounded-full bg-transparent border border-white/30 text-white hover:border-[#C5A059] hover:text-[#C5A059] cursor-pointer text-lg transition-all duration-200"></div>
        <a href="index.php" class="logo flex items-center gap-3 text-xl font-bold tracking-wide text-white group">SAN TAW CHEIN</a>
    </div>

    <form action="search.php" method="GET" class="search__form hidden [&.active]:flex [&.active]:fixed [&.active]:top-[70px] [&.active]:left-4 [&.active]:right-4 [&.active]:w-auto [&.active]:max-w-none [&.active]:mx-0 [&.active]:z-50 sm:flex items-center w-full max-w-sm mx-6 px-5 py-2 rounded-full bg-[#062316]/95 sm:bg-transparent backdrop-blur-md border border-white/35">
        <input type="search" name="keyword" placeholder="Search ..." id="search-box" class="w-full bg-transparent text-sm text-white placeholder-white/60 focus:outline-none" required>
        <button type="submit" class="ri-search-line text-[#C5A059] hover:text-white cursor-pointer text-base ml-2 transition-colors"></button>
    </form>

    <div class="icons flex items-center gap-2.5">
        <div id="search-btn" class="ri-search-line sm:hidden flex items-center justify-center w-9 h-9 rounded-full bg-transparent border border-white/30 text-white hover:border-[#C5A059] hover:text-[#C5A059] cursor-pointer text-lg transition-all duration-200"></div>

        <a href="wishlist.php" title="Wishlist" class="ri-heart-line flex items-center justify-center w-9 h-9 rounded-full bg-transparent border border-white/30 text-white hover:border-[#C5A059] hover:text-[#C5A059] cursor-pointer text-lg transition-all duration-200"></a>

        <a href="shop.php" title="Shop" class="ri-shopping-cart-line flex items-center justify-center w-9 h-9 rounded-full bg-transparent border border-white/30 text-white hover:border-[#C5A059] hover:text-[#C5A059] cursor-pointer text-lg transition-all duration-200"></a>

        <?php if ($user_data) { ?>
            <details class="relative">
                <summary class="flex items-center gap-2.5 cursor-pointer list-none">
                    <?php if (!empty($user_data['profile_image'])) { ?>
                        <img src="<?php echo htmlspecialchars($user_data['profile_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Profile" class="w-9 h-9 rounded-full object-cover border-2 border-[#C5A059]">
                    <?php } else { ?>
                        <div class="flex items-center justify-center w-9 h-9 rounded-full bg-[#C5A059] text-[#062316] font-semibold text-lg uppercase">
                            <?php echo htmlspecialchars(mb_substr(trim($user_data['username']), 0, 1, 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php } ?>
                </summary>

                <div class="absolute right-0 top-full mt-3 w-64 bg-[#0A3622] border border-[#C5A059]/30 rounded-xl shadow-xl z-50 p-4">
                    <div class="border-b border-white/10 pb-3 mb-3">
                        <p class="text-white font-semibold">
                            <?php echo htmlspecialchars($user_data['username'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p class="text-gray-300 text-xs mt-1">
                            <?php echo htmlspecialchars($user_data['email'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>

                    <a href="edit_profile.php" class="flex items-center gap-3 text-white hover:text-[#C5A059] py-2"> <i class="ri-user-settings-line"></i>
                        My Profile
                    </a>
                    <a href="logout.php" class="flex items-center gap-3 text-red-400 hover:text-red-300 py-2"><i class="ri-logout-box-r-line"></i>
                        Logout
                    </a>

                </div>

            </details>

        <?php } else { ?>

            <a href="login.php" id="login-btn" class="ri-user-line flex items-center justify-center w-9 h-9 rounded-full bg-[#C5A059] text-[#062316] hover:bg-white hover:text-[#0A3622] hover:scale-105 active:scale-95 cursor-pointer text-lg shadow-sm transition-all duration-200"></a>

        <?php } ?>

    </div>
</header>