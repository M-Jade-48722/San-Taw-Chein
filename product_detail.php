

<?php

include "components/session.php";
include "components/connection.php";

$error_msg = "";
if (!isset($_GET['id'])) {
    header('location: shop.php');
    exit();
}

$update_id = $_GET['id'];
$result = $connection->query("SELECT * FROM products WHERE id='$update_id' ");
$details = $result->fetch_assoc();

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail | San Taw Chein</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="min-h-screen bg-[#f7f6f2] text-[#153629] antialiased">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-10 lg:py-14">
        <div class="mb-8 flex flex-wrap items-center gap-2 text-xs font-medium uppercase tracking-[.16em] text-[#153629]/50 sm:text-sm">
            <a href="index.php" class="transition hover:text-[#b18a4b]">Home</a>
            <span>/</span>
            <a href="shop.php" class="transition hover:text-[#b18a4b]">Shop</a>
            <span>/</span>
            <span class="text-[#153629]">Product detail</span>
        </div>

        <section class="overflow-hidden rounded-2xl border border-[#153629]/10 bg-white shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="flex min-h-[320px] items-center justify-center bg-[#eeeee8] p-6 sm:p-10 lg:min-h-[600px] lg:p-14">
                    <div class="aspect-square w-full max-w-xl overflow-hidden">
                        <img src="<?php echo $details['image'] != '' ? 'media/' . $details['image'] : 'images/placeholder.svg'; ?>" alt="modern furniture" class="h-full w-full object-contain transition duration-500 hover:scale-[1.03]">
                    </div>
                </div>

                <div class="flex flex-col justify-center p-6 sm:p-10 lg:p-14 xl:p-16">
                    <p class="mb-4 text-xs font-semibold uppercase tracking-[.25em] text-[#b18a4b]">Furniture collection</p>
                    <h1 class="text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl"><?php echo $details['name']; ?></h1>
                    <div class="mt-6 text-2xl font-semibold tracking-wide text-[#b18a4b] sm:text-3xl">$<?php echo $details['price']; ?></div>

                    <div class="mt-6 inline-flex w-fit items-center gap-2 rounded-full bg-[#153629]/5 px-4 py-2 text-sm text-[#153629]/70">
                        <span class="h-2 w-2 rounded-full bg-[#b18a4b]"></span>
                        <span>Available quantity: <?php echo $details['stock']; ?></span>
                    </div>

                    <div class="my-8 h-px w-full bg-[#153629]/10"></div>
                    <p class="whitespace-pre-line text-sm leading-7 text-[#153629]/70 sm:text-base sm:leading-8"><?php echo $details['Description']; ?></p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-end">
                        <a href="shop.php" class="shrink-0 whitespace-nowrap inline-flex  items-center justify-center gap-2 rounded-lg bg-[#153629] px-7 h-12 text-sm font-semibold uppercase tracking-wider text-white transition hover:bg-[#b18a4b] hover:text-[#153629]"><i class="ri-arrow-left-line" aria-hidden="true"></i> Back to shop</a>
                        <form action="receipt.php" method="POST" class="flex items-end gap-3">
                            <input type="hidden" name="product_id" value="<?php echo $details['id']; ?>">

                            <div>
                                <label for="quantity" class="mb-2 block text-sm font-semibold">Quantity</label>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $details['stock']; ?>" required class="w-24 rounded-lg border border-[#153629]/20 bg-white px-4 py-3 outline-none focus:border-[#b18a4b]">
                            </div>

                            <button type="submit" class="inline-flex shrink-0 whitespace-nowrap h-12 items-center justify-center gap-2 rounded-lg border border-[#b18a4b] px-7  text-sm font-semibold uppercase tracking-wider text-[#153629] transition hover:bg-[#b18a4b]">
                                <i class="ri-shopping-bag-line" aria-hidden="true"></i>
                                Buy
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>
</body>

</html>