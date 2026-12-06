

<?php

include "../components/session.php";
include "../components/connection.php";

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit();
}

$products = $connection->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];

$users = $connection->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];

$blogs = $connection->query("SELECT COUNT(*) AS total FROM blogs")->fetch_assoc()['total'];

$team = $connection->query("SELECT COUNT(*) AS total FROM team")->fetch_assoc()['total'];

$contacts = $connection->query("SELECT COUNT(*) AS total FROM contact")->fetch_assoc()['total'];

$subscribers = $connection->query("SELECT COUNT(*) AS total FROM subscribe")->fetch_assoc()['total'];

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | San Taw Chein</title>
    <link rel="icon" href="../images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell">
        <?php include "components/sidebar.php"; ?>
        <div class="admin__main">
            <?php include "components/topbar.php"; ?>
            <main class="admin__content">
                <div class="stats__grid">
                    <div class="stat__card">
                        <div class="icon"><i class="ri-shopping-bag-3-line"></i></div>
                        <div class="meta">
                            <span>products</span>
                            <strong><?php echo $products; ?></strong>
                        </div>
                    </div>
                    <div class="stat__card">
                        <div class="icon"><i class="ri-user-3-line"></i></div>
                        <div class="meta">
                            <span>users</span>
                            <strong><?php echo $users; ?></strong>
                        </div>
                    </div>
                    <div class="stat__card">
                        <div class="icon"><i class="ri-article-line"></i></div>
                        <div class="meta">
                            <span>blog posts</span>
                            <strong><?php echo $blogs; ?></strong>
                        </div>
                    </div>
                    <div class="stat__card">
                        <div class="icon"><i class="ri-team-line"></i></div>
                        <div class="meta">
                            <span>team</span>
                            <strong><?php echo $team; ?></strong>
                        </div>
                    </div>
                    <div class="stat__card">
                        <div class="icon"><i class="ri-mail-line"></i></div>
                        <div class="meta">
                            <span>contacts</span>
                            <strong><?php echo $contacts; ?></strong>
                        </div>
                    </div>
                    <div class="stat__card">
                        <div class="icon"><i class="ri-mail-add-line"></i></div>
                        <div class="meta">
                            <span>subscribers</span>
                            <strong><?php echo $subscribers; ?></strong>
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