
<?php 

include "components/session.php";
include "components/connection.php";

$error_msg = "";
if (!isset($_GET['id'])) {
    header('location: blog.php');
    exit();
}

$update_id = $_GET['id'];
$result = $connection->query("SELECT * FROM blogs WHERE id='$update_id' ");
$details = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Detail | San Taw Chein</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="bg-[#F8F7F2] text-[#0A3622] antialiased">

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <main>
        <section class="relative overflow-hidden bg-[#0A3622] px-6 py-16 text-white sm:py-20 lg:py-24">
            <div class="pointer-events-none absolute -right-24 -top-28 h-96 w-96 rounded-full border border-[#C5A059]/20"></div>
            <div class="pointer-events-none absolute -right-12 -top-16 h-72 w-72 rounded-full border border-[#C5A059]/20"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-20 h-80 w-80 rounded-full border border-[#C5A059]/10"></div>
            <div class="relative mx-auto max-w-7xl">
                <div class="max-w-3xl">
                    <p class="mb-5 flex items-center gap-3 text-[11px] font-medium uppercase tracking-[0.35em] text-[#C5A059]">
                        <span class="h-px w-10 bg-[#C5A059]"></span>The STC Blog
                    </p>
                    <h1 class="text-4xl font-light leading-tight tracking-wide sm:text-5xl lg:text-6xl">အချိန်နှင့် တပြေးညီ</h1>
                    <p class="mt-6 max-w-xl text-sm leading-8 text-white/60 sm:text-base">ခေတ်မီပြီး ရှင်းလင်းပြတ်သားတဲ့ ခံစားချက်အတွက်</p>
                </div>
            </div>
        </section>

        <section class="px-5 py-16 sm:px-8 sm:py-20 lg:px-12 lg:py-24">
            <div class="mx-auto max-w-5xl">
                <div class="group relative overflow-hidden bg-[#EAE8DF]">
                    <div class="aspect-[16/9] w-full">
                        <img src="<?php echo $details['image'] != '' ? 'media/' . $details['image'] : 'images/placeholder.svg'; ?>" alt="blog title goes here ..." class="h-full w-full object-contain transition-transform duration-1000 group-hover:scale-[1.03]">
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-[#C5A059]"></div>
                </div>

                <article class="mx-auto max-w-4xl">
                    <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4 border-b border-[#0A3622]/10 pb-7">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#0A3622] text-[#C5A059]"><i class="fas fa-calendar-alt text-sm"></i></span>

                            <div>
                                <p class="text-[9px] uppercase tracking-[0.2em] text-[#0A3622]/40">Published</p>
                                <a href="#" class="mt-1 block text-xs font-medium text-[#0A3622]"><?php echo $details['created_at']?></a>
                            </div>

                        </div>

                        <div class="flex items-center gap-3">

                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#0A3622] text-[#C5A059]">
                                <i class="fas fa-user text-sm"></i>
                            </span>

                            <div>
                                <p class="text-[9px] uppercase tracking-[0.2em] text-[#0A3622]/40">Written by</p>
                                <a href="#" class="mt-1 block text-xs font-medium text-[#0A3622]"><?php echo $details['author']?></a>
                            </div>

                        </div>

                        <div class="ml-auto hidden items-center gap-2 sm:flex">
                            <span class="h-px w-8 bg-[#C5A059]"></span>
                            <span class="text-[10px] font-medium uppercase tracking-[0.25em] text-[#9A783B]">စံတော်ချိန်</span>
                        </div>

                    </div>

                    <div class="py-10 sm:py-12">
                        <h2 class="max-w-4xl text-lg font-small leading-tight tracking-wide text-[#0A3622] sm:text-4xl lg:text-4xl"><?php echo $details['title']; ?></h2>
                        <div class="mt-8 flex items-center gap-3">
                            <span class="h-[2px] w-12 bg-[#C5A059]"></span>
                            <span class="h-[2px] w-3 bg-[#C5A059]/40"></span>
                            <span class="h-[2px] w-2 bg-[#C5A059]/20"></span>
                        </div>
                    </div>
                    <div class="border-l-2 border-[#C5A059] bg-white px-6 py-8 shadow-[0_15px_45px_-35px_rgba(10,54,34,0.25)] sm:px-10 sm:py-12">
                        <div class="mb-7 flex items-center gap-3">
                            <span class="text-2xl font-serif text-[#C5A059]">“</span>
                            <span class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#0A3622]/50">The Story</span>
                        </div>

                        <div class="whitespace-pre-line break-words text-sm leading-8 text-[#45564B] sm:text-base sm:leading-9"><?php echo $details['Description']; ?></div>
                    </div>

                    <div class="mt-12 flex flex-col items-start justify-between gap-6 border-t border-[#0A3622]/10 pt-9 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B18B46]">Continue Exploring</p>
                            <p class="mt-2 text-sm text-[#0A3622]/50">Discover more stories from our journal</p>
                        </div>

                        <a href="blog.php" class="group inline-flex items-center gap-4 border border-[#0A3622] bg-[#0A3622] px-7 py-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-white transition-all duration-300 hover:border-[#C5A059] hover:bg-[#C5A059] hover:text-[#0A3622]">
                            <i class="fas fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1"></i>
                            Back to Journal
                            <span class="h-px w-7 bg-[#C5A059] transition-all duration-300 group-hover:w-3"></span>
                        </a>
                    </div>
                </article>
            </div>
        </section>
    </main>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>