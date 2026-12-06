
<?php
include "components/connection.php";
$search_keyword = "";
$products_data = null;

if (isset($_GET['keyword']) && is_string($_GET['keyword'])) {
    $search_keyword = trim($_GET['keyword']);
    if ($search_keyword !== "") {
        $search_pattern = "%" . $search_keyword . "%";
        $data = $connection->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id ASC");

        if ($data) {
            $data->bind_param("s", $search_pattern);
            $data->execute();
            $products_data = $data->get_result();
            $data->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results | San Taw Chein</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include "components/css.php"; ?>
</head>

<body class="bg-white font-sans text-emerald-950 antialiased">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <main class="min-h-screen bg-white">
        <section class="mx-auto max-w-7xl px-5 pb-20 pt-14 sm:px-8 sm:pt-20 lg:px-12">
            <div class="mb-12 border-b border-emerald-950/10 pb-8">
                <div class="mb-5 flex items-center gap-3">
                    <span class="h-px w-9 bg-[#C5A059]"></span>
                    <p class="text-[10px] font-medium uppercase tracking-[0.35em] text-[#A78342]">San Taw Chein / Search</p>
                </div>

                <h1 class="text-4xl font-light tracking-[0.08em] text-emerald-950 sm:text-5xl">Search Results</h1>

                <p class="mt-5 text-sm text-emerald-950/60">Search:
                    <span class="font-medium text-emerald-950">
                        <?php echo htmlspecialchars($search_keyword, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </p>
            </div>

            <?php if ($search_keyword === "") { ?>
                <div class="py-20 text-center">
                    <h2 class="text-xl font-medium text-emerald-950">ကျေးဇူးပြု၍ သင်ရှာဖွေလိုသောအရာကိုထည့်သွင်းပါ</h2>
                </div>

            <?php } elseif ($products_data && $products_data->num_rows > 0) { ?>
                <div class="grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-3 lg:gap-x-9 lg:gap-y-14">
                    <?php while ($item = $products_data->fetch_assoc()) { ?>
                        <article class="group min-w-0">
                            <div class="relative overflow-hidden bg-[#F5F5F1]">
                                <div class="aspect-[4/5] overflow-hidden p-7 sm:p-9">
                                    <a href="product_detail.php?id=<?php echo (int) $item['id']; ?>" class="absolute left-1/2 top-1/2 z-20 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-white/80 bg-white/95 text-2xl text-emerald-950 opacity-0 shadow-lg transition-all duration-300 hover:scale-110 hover:bg-[#C5A059] group-hover:opacity-100" aria-label="View product details" >
                                        <i class="ri-eye-line"></i>
                                    </a>

                                    <img src="<?php echo !empty($item['image']) ? 'media/' . rawurlencode($item['image']) : 'images/placeholder.svg'; ?>" alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>" class="h-full w-full object-contain transition-transform duration-700 group-hover:scale-[1.045]">
                                </div>
                                <div class="pointer-events-none absolute inset-0 bg-emerald-950/35 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                            </div>

                            <div class="grid grid-cols-[1fr_auto] grid-rows-[auto_auto] items-start gap-x-4 border-b border-emerald-950/10 py-5">
                                <p class="col-start-2 row-start-1 shrink-0 pt-5 text-sm font-medium tracking-wide text-emerald-950">
                                    $<?php echo htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8'); ?>
                                </p>

                                <div class="col-start-1 row-span-2 row-start-1 min-w-0">
                                    <p class="mb-2 text-[9px] font-medium uppercase tracking-[0.25em] text-[#A78342]">Chronos Timepiece</p>
                                    <h2 class="break-words text-lg font-medium tracking-[0.04em] text-emerald-950 sm:text-xl">
                                        <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h2>
                                    <p class="mt-2 text-[10px] uppercase tracking-[0.15em] text-emerald-950/45">
                                        Available  <?php echo htmlspecialchars($item['stock'], ENT_QUOTES, 'UTF-8'); ?> in stock
                                    </p>
                                </div>
                            </div>
                        </article>
                    <?php } ?>
                </div>

            <?php } else { ?>

                <div class="py-20 text-center">
                    <i class="ri-search-line text-5xl text-[#C5A059]"></i>
                    <h2 class="mt-5 text-2xl font-medium text-emerald-950">No Products Found</h2>
                    <p class="mt-3 text-sm text-emerald-950/50">We couldn't find any products matching your search</p>

                    <a href="shop.php" class="mt-7 inline-block border border-[#C5A059] px-7 py-3 text-xs uppercase tracking-[0.2em] text-emerald-950 transition hover:bg-[#C5A059]"> Back to Shop</a>
                </div>

            <?php } ?>

        </section>
    </main>
    <?php include "components/footer.php"; ?>

</body>

</html>