<?php include "components/session.php"; ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | SAN TAW CHEIN</title>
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
</head>

<body class="bg-white text-emerald-950 antialiased">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <main class="overflow-hidden">
        <section class="relative isolate flex min-h-[680px] items-center overflow-hidden bg-emerald-950 text-white lg:min-h-[790px]">
            <video autoplay loop muted playsinline class="absolute inset-0 -z-20 h-full w-full object-cover object-center opacity-75">
                <source src="video/34855-403777679_medium.mp4" type="video/mp4">
            </video>
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-emerald-950 via-emerald-950/85 to-emerald-950/15"></div>
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-emerald-950/80 via-transparent to-emerald-950/20"></div>

            <div class="mx-auto w-full max-w-7xl px-6 pb-24 pt-32 sm:px-10 lg:px-16 lg:pb-32 lg:pt-40">
                <div class="max-w-2xl">
                    <div class="mb-8 flex items-center gap-4">
                        <span class="h-px w-12 bg-[#C5A059]"></span>
                        <p class="text-[10px] font-medium uppercase tracking-[0.42em] text-[#D9BD83] sm:text-xs">တစ်ချိန်မှာ ပြန်သတိရနေမယ့် အခိုက်အတန့်များအတွက်</p>
                    </div>
                    <p class="mb-5 text-xs uppercase tracking-[0.5em] text-white/70">Welcome to</p>
                    <h1 class="text-6xl font-light leading-[0.95] tracking-[0.12em] sm:text-7xl lg:text-8xl">စံတော်ချိန်</h1>
                    <p class="mt-8 max-w-lg text-base font-light leading-8 text-white/75 sm:text-lg">
                        တိတ်ဆိတ်တဲ့ မနက်ခင်းတွေနဲ့ ရှည်လျားတဲ့ ခရီးစဉ်တွေကြား ကိုယ်ပိုင်အချိန်တိုင်းအတွက် —</br> ကျွန်ုပ်တို့ နာရီတိုက်မှ သင့်လက်ကောက်ဝတ်ဆီသို့
                    </p>
                    <div class="mt-11 flex flex-wrap items-center gap-6">
                        <a href="shop.php" class="inline-flex items-center gap-5 border border-[#C5A059] bg-[#C5A059] px-8 py-4 text-[10px] font-semibold uppercase tracking-[0.25em] text-emerald-950 transition duration-300 hover:border-white hover:bg-white">
                            Discover the collection <span aria-hidden="true">↗</span>
                        </a>
                        <a href="#manifesto" class="group inline-flex items-center gap-3 text-[10px] uppercase tracking-[0.25em] text-white/80 transition hover:text-[#D9BD83]">
                            Explore our world <span class="text-lg transition group-hover:translate-y-1">↓</span>
                        </a>
                    </div>
                </div>
                <div class="absolute bottom-8 right-8 hidden items-center gap-5 text-[9px] uppercase tracking-[0.3em] text-white/55 sm:flex lg:bottom-12 lg:right-16">
                    <span class="h-px w-14 bg-[#C5A059]/70"></span> လက်ကောက်ဝတ်ပေါ်က တန်ဖိုးတစ်စုံတစ်ရာ
                </div>
            </div>
            <div class="absolute bottom-0 left-0 h-1 w-1/3 bg-[#C5A059]"></div>
        </section>


        <section id="manifesto" class="bg-[#D3D3D3] px-6 py-24 sm:px-10 lg:px-16 lg:py-32">
            <div class="mx-auto grid max-w-7xl gap-14 lg:grid-cols-[0.8fr_1.2fr] lg:items-start lg:gap-24">
                <div>
                    <p class="mb-6 text-[10px] font-semibold uppercase tracking-[0.4em] text-[#A78342]">တိတ်ဆိတ်တဲ့ ဘဝရဲ့ရှုထောင့်</p>
                    <h2 class="max-w-md text-4xl font-light leading-tight tracking-wide sm:text-5xl">Not simply a watch </br><span class="text-[#A78342]">A point of view</span></h2>
                </div>
                <div class="max-w-2xl lg:pb-2">
                    <p class="text-lg font-light leading-9 text-emerald-950/75">ပြင်ပလောကကြီးက အမြဲလိုလို အလောတကြီး ဖြစ်နေတတ်ပေမယ့် သင့်လက်ကောက်ဝတ်ပေါ်က အချိန်ကတော့ တည်ငြိမ်နေဖို့ လိုပါတယ် နက်ရှိုင်းတဲ့ အေးချမ်းမှု၊ သေသပ်တဲ့ လက်ရာတွေနဲ့ ဖန်တီးထားတဲ့ စံတော်ချိန် နာရီတစ်လုံးဟာ လူအများ ငေးကြည့်ဖို့ သက်သက်မဟုတ်ပါဘူး — ပတ်ဝန်းကျင် တိတ်ဆိတ်သွားချိန်တိုင်း သင်ဟာ ဘယ်လိုလူစားမျိုးလဲဆိုတာကို ပြန်လည်သတိပေးနေမယ့် အဖော်မွန်တစ်ခုပါ</p>
                    <a href="about.php" class="mt-8 inline-flex items-center gap-4 border-b border-[#C5A059] pb-3 text-[10px] font-semibold uppercase tracking-[0.28em] text-emerald-950 transition hover:gap-6">The story of SAN TAW CHEIN <span class="text-[#A78342]">↗</span></a>
                </div>
            </div>
        </section>


        <section class="bg-[#F5F6F2] px-6 py-24 sm:px-10 lg:px-16 lg:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="mb-14 flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                    <div>
                        <p class="mb-5 text-[10px] font-semibold uppercase tracking-[0.4em] text-[#A78342]">သီးသန့်ရွေးချယ်မှုများ</p>
                        <h2 class="text-4xl font-light tracking-wide text-emerald-950 sm:text-5xl">The Collections</h2>
                    </div>
                    <a href="shop.php" class="inline-flex items-center gap-4 self-start border-b border-[#C5A059] pb-3 text-[10px] font-semibold uppercase tracking-[0.25em] text-emerald-950 transition hover:gap-6 sm:self-auto">View all timepieces <span class="text-[#A78342]">↗</span></a>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <a href="shop.php" class="group relative min-h-[430px] overflow-hidden bg-emerald-950 md:min-h-[520px]">
                        <img src="images/119baacd-1835-4d28-aa6c-dc305e18adc8.webp" alt="watch" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/15 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-8 text-white sm:p-10">
                            <p class="mb-3 text-[9px] uppercase tracking-[0.35em] text-[#D9BD83]">01 / ဂန္တဝင် လက်ရာ</p>
                            <h3 class="text-2xl font-light tracking-widest">THE History</h3>
                            <p class="mt-4 text-xs tracking-[0.18em] text-white/70">မဟောင်းနွမ်းသောအေးချမ်းမှု</p>
                        </div>
                    </a>
                    <a href="shop.php" class="group relative min-h-[430px] overflow-hidden bg-emerald-950 md:min-h-[520px]">
                        <img src="images/228911cc-335b-4fe8-ab9a-63cf49f75a52.webp" alt="watch" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/15 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-8 text-white sm:p-10">
                            <p class="mb-3 text-[9px] uppercase tracking-[0.35em] text-[#D9BD83]">02 / ရန်ကုန်မြို့ပြ</p>
                            <h3 class="text-2xl font-light tracking-widest">THE Rangon</h3>
                            <p class="mt-4 text-xs tracking-[0.18em] text-white/70">သင့်အဆင့်အတန်းကို ဖော်ပြပေးမယ့် ဒီဇိုင်း</p>
                        </div>
                    </a>
                    <a href="shop.php" class="group relative min-h-[430px] overflow-hidden bg-emerald-950 md:min-h-[520px]">
                        <img src="images/33ba8719e0-fdcc-475c-8a86-2d6bb6e6b136.webp" alt="watch" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/15 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-8 text-white sm:p-10">
                            <p class="mb-3 text-[9px] uppercase tracking-[0.35em] text-[#D9BD83]">03 / အမွေအနှစ်</p>
                            <h3 class="text-2xl font-light tracking-widest">THE HERITAGE</h3>
                            <p class="mt-4 text-xs tracking-[0.18em] text-white/70">တစ်သက်တာ သိမ်းဆည်းထိုက်တဲ့ အနုပညာ</p>
                        </div>
                    </a>
                </div>
            </div>
        </section>


        <section class="grid bg-white lg:grid-cols-2">
            <div class="relative min-h-[440px] overflow-hidden bg-emerald-950 lg:min-h-[650px]">
                <img src="images/Gemini-922f-4f12-92c8-0750eca49147.webp" alt="Close-up details of a finely crafted watch" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-emerald-950/10"></div>
            </div>
            <div class="flex items-center px-8 py-20 sm:px-14 lg:px-20 xl:px-28">
                <div class="max-w-xl">
                    <p class="mb-6 text-[10px] font-semibold uppercase tracking-[0.4em] text-[#A78342]">စံတော်ချိန်ရဲ့လက်ရာသစ်</p>
                    <h2 class="text-4xl font-light leading-tight tracking-wide text-emerald-950 sm:text-5xl">Every detail has a purpose</h2>
                    <p class="mt-8 text-base font-light leading-8 text-emerald-950/70">လူတိုင်းက နာရီတစ်လုံး ပတ်ထားကြပေမဲ့ ကိုယ့်ဟန်ပန်နဲ့ ကိုက်ညီတဲ့ နာရီကောင်းတစ်လုံးကို ရွေးချယ်နိုင်သူကတော့ ရှားပါတယ်။ သေသပ်တဲ့ ရွှေရောင်မျက်နှာပြင်နဲ့ တည်ငြိမ်တဲ့ လက်ရာက သင်ဝင်လာတဲ့ နေရာတိုင်းမှာ ကိုယ့်ကိုယ်ကိုယ် ယုံကြည်မှု အပြည့်ရှိစေမယ့် နာရီတစ်လုံးပါ</p>
                    <a href="about.php" class="mt-10 inline-flex items-center gap-4 border-b border-[#C5A059] pb-3 text-[10px] font-semibold uppercase tracking-[0.28em] text-emerald-950 transition hover:gap-6">Discover our standards <span class="text-[#A78342]">↗</span></a>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-emerald-950 px-6 py-24 text-center text-white sm:px-10 lg:py-32">

            <div class="absolute inset-0 pointer-events-none opacity-[0.07]" style="background-image: repeating-linear-gradient(135deg, #C5A059 0px, #C5A059 1px, transparent 1px, transparent 45px);"></div>
            <div class="absolute -left-40 -top-40 h-[500px] w-[500px] rounded-full border border-[#C5A059]/10 pointer-events-none"></div>
            <div class="absolute -right-40 -bottom-40 h-[500px] w-[500px] rounded-full border border-[#C5A059]/10 pointer-events-none"></div>
            <div class="absolute left-1/2 top-1/2 h-[600px] w-[600px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#C5A059]/[0.06] pointer-events-none"></div>
            <div class="absolute left-1/2 top-0 h-px w-32 -translate-x-1/2 bg-[#C5A059]"></div>
            <div class="absolute left-1/2 top-0 h-px w-32 -translate-x-1/2 bg-[#C5A059]"></div>

            <p class="mb-7 text-[10px] uppercase tracking-[0.45em] text-[#D9BD83]">ကိုယ်ပိုင်စံတော်ချိန် ကိုယ်ပိုင်အရှိန်အဝါ</p>
            <h2 class="mx-auto max-w-3xl text-4xl font-light leading-tight tracking-[0.08em] sm:text-6xl">MAKE EVERY MOMENT <span class="text-[#C5A059]">MATTER</span></h2>
            <p class="mx-auto mt-7 max-w-xl text-sm font-light leading-7 text-white/65">ဟန်ဆောင်မှုတွေ မလိုဘဲ သင့်ကိုယ်ပိုင်ဟန်နဲ့ တည်ငြိမ်မှုကို ဖော်ပြပေးမယ့် နာရီလက်ရာများကို ဤနေရာတွင် တွေ့ရှိနိုင်ပါတယ်</p>
            <a href="shop.php" class="mt-10 inline-flex items-center gap-5 border border-[#C5A059] px-9 py-4 text-[10px] font-semibold uppercase tracking-[0.25em] text-[#E4CC9A] transition duration-300 hover:bg-[#C5A059] hover:text-emerald-950">Enter the collection <span aria-hidden="true">↗</span></a>
        </section>

    </main>
    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>
</body>

</html>