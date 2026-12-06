<?php

include "../components/session.php";
include "../components/connection.php";

$user_id = $_SESSION['admin_user_id'];

$sql = $connection->query("SELECT username, profile_image FROM users WHERE id='$user_id'");
$user = $sql->fetch_assoc();

?>

<script src="https://cdn.tailwindcss.com"></script>

<header class="admin__topbar">
    <div class="left">
        <button type="button" class="menu__toggle" id="sidebar-toggle" aria-label="Toggle menu">
            <i class="ri-menu-line"></i>
        </button>
        <h1 class="page__title">Admin</h1>
    </div>
    <div class="right">
        <div class="user__chip ">
            <span class="avatar flex items-center gap-3">
                <img src="../<?php echo $user['profile_image']; ?>" alt="Profile" class="w-12 h-12 rounded-full object-cover">
            </span>

            <span><?php echo $user['username']; ?></span>
        </div>
    </div>
</header>