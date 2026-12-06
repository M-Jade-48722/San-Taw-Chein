<?php 

include "components/connection.php";

$raw_data=$connection->query("SELECT * FROM blogs ORDER BY id ASC");


?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | San Taw Chein</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include "components/css.php"; ?>
</head>

<body class="bg-white text-emerald-950 antialiased">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>
    <main>
        <section class="relative overflow-hidden bg-emerald-950 px-6 py-20 text-white sm:py-24">
            <div class="pointer-events-none absolute -right-24 -top-28 h-80 w-80 rounded-full border border-[#C5A059]/20"></div>
            <div class="pointer-events-none absolute -right-12 -top-16 h-56 w-56 rounded-full border border-[#C5A059]/20"></div>
            <div class="relative mx-auto max-w-7xl">
                <p class="mb-4 text-xs font-medium uppercase tracking-[0.35em] text-[#C5A059]">The STC Journal</p>
                <h1 class="max-w-3xl text-4xl font-light leading-tight tracking-wide sm:text-5xl lg:text-6xl">Stories shaped by <span class="font-medium text-[#C5A059]">time</span></h1>
                <p class="mt-6 max-w-xl text-sm leading-7 text-white/65 sm:text-base">စံတော်ချိန်မှ နောက်ဆုံးရ အကြောင်းအရာများ၊ အသုံးဝင်တဲ့ ဗဟုသုတများနှင့် promotionများကို တစ်နေရာတည်းမှာ ကြည့်ရှုလိုက်ပါ</p>
            </div>
        </section>

        <section class="px-6 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl">
                <div class="mb-10 flex items-end justify-between gap-6 border-b border-emerald-950/10 pb-5">
                    <div>
                        <p class="mb-2 text-[11px] uppercase tracking-[0.3em] text-[#C5A059]">From our journal</p>
                        <h2 class="text-2xl font-medium tracking-wide sm:text-3xl">Latest blogs</h2>
                    </div>
                    <span class="hidden text-xs  tracking-[0.2em] text-emerald-950/45 sm:block">စံတော်ချိန် · Since 1977</span>
                </div>

                <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    <?php while($blog =$raw_data->fetch_assoc()){ ?>
                    <article class="group min-w-0">
                        <a href="blog_detail.php?id=<?php echo $blog['id']; ?>" class="relative mb-6 block aspect-[4/3] overflow-hidden bg-stone-100">
                            <img src="<?php echo $blog['image'] != '' ? 'media/' . $blog['image'] : 'images/placeholder.svg'; ?>" alt="" class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                            <span class="absolute inset-0 bg-emerald-950/0 transition duration-500 group-hover:bg-emerald-950/15"></span>
                        </a>
                        <div class="flex items-center gap-3 text-[10px] uppercase tracking-[0.18em] text-emerald-950/50">
                            <span><?php echo $blog['created_at']; ?></span>
                            <span class="h-1 w-1 rounded-full bg-[#C5A059]"></span>
                            <span>By <?php echo $blog['author']; ?></span>
                        </div>
                        <h3 class="mt-4 text-xl font-medium leading-snug tracking-wide text-emerald-950 transition-colors group-hover:text-[#9A783B]">
                            <a href="blog_detail.php?id=<?php echo $blog['id']; ?>"><?php echo $blog['title']; ?></a>
                        </h3>
                        <p class="mt-3 line-clamp-3 text-sm leading-7 text-emerald-950/60"><?php echo $blog['Description']; ?></p>
                        <a href="blog_detail.php?id=<?php echo $blog['id']; ?>" class="mt-5 inline-flex items-center gap-3 text-[11px] font-medium uppercase tracking-[0.22em] text-emerald-950 transition-colors hover:text-[#9A783B]">
                            Read more <span class="h-px w-8 bg-[#C5A059] transition-all group-hover:w-12"></span>
                        </a>
                    </article>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>
    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>
</body>

</html>