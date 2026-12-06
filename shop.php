<?php include "components/session.php"; ?>
<?php

include "components/connection.php";
$products_data = $connection->query("SELECT * FROM products ORDER BY id ASC");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | SAN TAW CHEIN</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include "components/css.php"; ?>

    <style>
        html {
            scroll-behavior: smooth;
        }
        section[id] {
            scroll-margin-top: 2rem;
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        campus: {
                            red: '#A71935',
                            dark: '#711329',
                            paper: '#F8F7F3',
                            line: '#E6E1DA',
                            muted: '#77736F'
                        }
                    },
                    fontFamily: {
                        editorial: ['Georgia', 'serif'],
                        sans: ['DM Sans', 'Arial', 'sans-serif']
                    },
                    boxShadow: {
                        card: '0 12px 35px rgba(45, 31, 28, 0.06)',
                        lift: '0 22px 55px rgba(45, 31, 28, 0.12)'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-white font-sans text-emerald-950 antialiased">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <main class="min-h-screen bg-[#F8F6F0]">
        <section class="mx-auto max-w-7xl px-5 pb-20 pt-14 sm:px-8 sm:pb-24 sm:pt-20 lg:px-12">
            <div class="mb-12 border-b border-emerald-950/10 pb-8 sm:mb-16 sm:pb-10">
                <div class="mb-5 flex items-center gap-3">
                    <span class="h-px w-9 bg-[#C5A059]"></span>
                    <p class="text-[10px] font-medium uppercase tracking-[0.35em] text-[#A78342]">စံတော်ချိန် / Timepieces</p>
                </div>
                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
                    <div>
                        <h1 class="text-4xl font-light tracking-[0.08em] text-emerald-950 sm:text-5xl lg:text-6xl">The Collection</h1>
                        <p class="mt-5 max-w-xl text-sm font-light leading-7 text-emerald-950/60 sm:text-base">အရေးကြီးတဲ့ အခိုက်အတန့်တိုင်းကို အမှတ်တရ ဖြစ်စေဖို့ စံတော်ချိန်မှာ ရှာဖွေလိုက်ပါ</p>
                    </div>
                    <p class="text-[9px] font-medium uppercase tracking-[0.28em] text-emerald-950/45">အချိန်ကို တန်ဖိုးထားသူများအတွက်</p>
                </div>
            </div>

            <?php if (isset($_GET['purchase']) && $_GET['purchase'] === 'success'): ?>

                <div class="mx-auto max-w-7xl px-4 pt-6">
                    <div class="rounded-lg bg-green-100 p-4 text-green-800">
                        အောင်မြင်စွာ ဝယ်ယူပြီးပါပြီ။ ကျေးဇူးတင်ပါတယ်
                    </div>
                </div>

            <?php endif; ?>

            <div class="grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-3 lg:gap-x-9 lg:gap-y-14">
                <?php while ($item = $products_data->fetch_assoc()) { ?>
                    <article class="group min-w-0">
                        <div class="relative overflow-hidden bg-[#F5F5F1]">

                            <form action="wishlist_add.php" method="POST" class="absolute right-4 top-4 z-30">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-xl text-emerald-950 shadow-md transition hover:bg-red-500 hover:text-white">
                                    <i class="ri-heart-line"></i>
                                </button>
                            </form>

                            <div class="aspect-[4/5] overflow-hidden p-7 sm:p-9">
                                <a href="product_detail.php?id=<?php echo $item['id']; ?>" class="absolute left-1/2 top-1/2 z-20 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-white/80 bg-white/95 text-2xl text-emerald-950 opacity-0 shadow-lg transition-all duration-300 hover:scale-110 hover:bg-[#C5A059] hover:text-emerald-950 focus-visible:scale-110 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C5A059] focus-visible:ring-offset-2 group-hover:opacity-100 group-focus-within:opacity-100" aria-label="View product details">
                                    <i class="ri-eye-line" aria-hidden="true"></i>
                                </a>
                                <img src="<?php echo $item['image'] != '' ? 'media/' . $item['image'] : 'images/placeholder.svg'; ?>" alt="Chronos timepiece" class="h-full w-full object-contain transition-transform duration-700 ease-out group-hover:scale-[1.045]">
                            </div>
                            <div class="pointer-events-none absolute inset-0 bg-emerald-950/35 opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-within:opacity-100"></div>
                        </div>

                        <div class="grid grid-cols-[1fr_auto] grid-rows-[auto_auto] items-start gap-x-4 border-b border-emerald-950/10 py-5">
                            <p class="col-start-2 row-start-1 shrink-0 pt-5 text-sm font-medium tracking-wide text-emerald-950">$<?php echo $item['price']; ?></p>
                            <div class="col-start-1 row-span-2 row-start-1 min-w-0">
                                <p class="mb-2 text-[9px] font-medium uppercase tracking-[0.25em] text-[#A78342]">San Taw Chein Timepiece</p>
                                <h2 class="break-words text-lg font-medium tracking-[0.04em] text-emerald-950 sm:text-xl"><?php echo $item['name']; ?></h2>
                                <p class="mt-2 text-[10px] uppercase tracking-[0.15em] text-emerald-950/45">Available  <?php echo $item['stock']; ?> in stock</p>
                            </div>
                        </div>
                    </article>
                <?php } ?>

            </div>
        </section>
    </main>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>
</body>

</html>