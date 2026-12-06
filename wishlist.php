<?php

include "components/session.php";
include "components/connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$wishlist_data = $connection->prepare(" SELECT products.* FROM wishlist INNER JOIN products ON wishlist.product_id = products.id WHERE wishlist.user_id = ?");

$wishlist_data->bind_param("i", $user_id);
$wishlist_data->execute();
$result = $wishlist_data->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | SAN TAW CHEIN</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include "components/css.php"; ?>
</head>

<body class="bg-[#F8F6F0] text-emerald-950">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <main class="min-h-screen mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:px-12">
        <div class="mb-12 border-b border-emerald-950/10 pb-8">
            <p class="mb-4 text-xs uppercase tracking-[0.3em] text-[#A78342]">Your Collection</p>

            <h1 class="text-4xl font-light tracking-wider sm:text-5xl">My Wishlist</h1>

            <p class="mt-4 text-sm text-emerald-950/60">Your favorite timepieces, saved in one place</p>

        </div>

        <?php if ($result->num_rows > 0) { ?>
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <?php while ($item = $result->fetch_assoc()) { ?>
                    <article class="group">
                        <div class="aspect-[4/5] overflow-hidden bg-[#F5F5F1] p-8">
                            <img src="<?php echo $item['image'] != '' ? 'media/' . $item['image'] : 'images/placeholder.svg'; ?>"  alt="<?php echo htmlspecialchars($item['name']); ?>" class="h-full w-full object-contain transition duration-500 group-hover:scale-105">
                        </div>

                        <div class="border-b border-emerald-950/10 py-5">
                            <p class="mb-2 text-[10px] uppercase tracking-[0.2em] text-[#A78342]">San Taw Chein Timepiece </p>

                            <h2 class="text-xl font-medium"> <?php echo htmlspecialchars($item['name']); ?></h2>

                            <p class="mt-3 text-sm font-medium text-[#A78342]">$<?php echo $item['price']; ?></p>

                            <a href="product_detail.php?id=<?php echo $item['id']; ?>" class="mt-5 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider transition hover:text-[#A78342]"> View Product
                                <i class="ri-arrow-right-line"></i>
                            </a>

                            <form action="wishlist_remove.php" method="POST" class="mt-4">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="text-sm text-red-500 transition hover:text-red-700">
                                    <i class="ri-delete-bin-line"></i>
                                    Remove Wishlist
                                </button>
                            </form>
                        </div>
                    </article>
                <?php } ?>

            </div>

        <?php } else { ?>

            <div class="py-20 text-center">
                <i class="ri-heart-line text-6xl text-[#A78342]"></i>
                <h2 class="mt-6 text-2xl font-medium">Your Wishlist is Empty</h2>
                <p class="mt-3 text-sm text-emerald-950/60">You haven't saved any products yet</p>
                <a href="shop.php" class="mt-8 inline-flex items-center justify-center bg-emerald-950 px-8 py-3 text-sm font-semibold text-white transition hover:bg-[#A78342]">Explore Collection</a>
            </div>

        <?php } ?>

    </main>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>

<?php
$wishlist_data->close();
?>