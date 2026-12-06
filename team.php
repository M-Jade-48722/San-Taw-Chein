<?php include "components/session.php"; ?>

<?php
include "components/connection.php";

$raw_data = $connection->query("SELECT * FROM team ORDER BY id ASC");
$team_members = [];
while ($team = $raw_data->fetch_assoc()) {
    $team_members[] = $team;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team | San Taw Chein</title>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="bg-white text-emerald-950">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="relative isolate overflow-hidden border-b border-emerald-950/10 bg-white px-6 py-14 sm:py-20">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_1px_1px,rgba(2,44,34,0.09)_1px,transparent_0)] bg-[size:24px_24px] opacity-70"></div>
        <div class="pointer-events-none absolute -right-20 -top-28 -z-10 h-80 w-80 rounded-full border border-[#C5A059]/20"></div>
        <div class="pointer-events-none absolute -right-10 -top-16 -z-10 h-60 w-60 rounded-full border border-emerald-950/10"></div>

        <div class="mx-auto max-w-7xl">
            <p class="mb-4 flex items-center gap-2 text-[14px] uppercase tracking-[0.42em] text-[#C5A059]">
                <span class="h-px w-9 bg-[#C5A059]"></span>
                စံတော်ချိန်၏ မိသားစုဝင်များ
            </p>

            <h1 class="text-4xl font-light uppercase tracking-[0.18em] text-emerald-950 sm:text-5xl">Meet Our Team</h1>

            <div class="mt-6 flex items-center gap-3 text-[10px] uppercase tracking-[0.24em] text-emerald-950/50">
                <a href="index.php" class="transition-colors hover:text-black">Home</a>
                <span class="h-px w-7 bg-[#C5A059]"></span>
                <span class="text-emerald-950">Our Team</span>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-white px-6 pb-20 pt-8 sm:pb-28">
        <div class="pointer-events-none absolute -bottom-36 -left-32 h-96 w-96 rounded-full border border-[#C5A059]/15"></div>
        <div class="mx-auto max-w-7xl">
            <div class="mb-7 flex items-center justify-between border-b border-emerald-950/10 pb-4">
                <p class="text-[9px] font-semibold uppercase tracking-[0.32em] text-emerald-950/55">စံတော်ချိန်မိသားစု</p>
                <p class="text-[9px] uppercase tracking-[0.24em] text-[#C5A059]">
                    Discover our team <span class="ml-2">→</span>
                </p>
            </div>

            <div id="team-stage" class="relative h-[420px] overflow-hidden sm:h-[520px] lg:h-[600px]">
                <?php foreach ($team_members as $index => $team) { ?>
                    <div class="team-card absolute left-1/2 top-1/2 w-[75%] max-w-[400px] -translate-x-1/2 -translate-y-1/2 pointer-events-none transition-all duration-700 ease-in-out sm:w-[50%] lg:w-[35%]"
                        data-index="<?php echo $index; ?>">
                        <div class="group relative aspect-[4/5] overflow-hidden bg-emerald-950/5 shadow-xl">
                            <img src="<?php echo htmlspecialchars($team['profile'] != '' ? 'media/' . $team['profile'] : 'images/placeholder.svg'); ?>" alt="<?php echo htmlspecialchars($team['name']); ?>" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.045]">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-emerald-950/70 via-emerald-950/0 to-transparent"></div>
                            <div class="pointer-events-none absolute inset-4 border border-white/0 transition-all duration-500 group-hover:inset-5 group-hover:border-[#C5A059]/70"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-5 text-white sm:p-7">
                                <span class="mb-3 block h-px w-9 bg-[#C5A059]"></span>
                                <h3 class="text-lg font-light tracking-[0.12em] sm:text-xl"><?php echo htmlspecialchars($team['name']); ?></h3>

                                <span class="mt-2 block text-[9px] uppercase tracking-[0.28em] text-white/65">
                                    <?php echo htmlspecialchars($team['position']); ?>
                                </span>

                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>

            <div class="mt-8 flex items-center justify-center gap-6">
                <button id="team-prev" class="flex h-12 w-12 items-center justify-center rounded-full border border-emerald-950/15 text-emerald-950 transition-all duration-300 hover:border-[#C5A059] hover:bg-[#C5A059] hover:text-white" aria-label="Previous member">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>

                </button>
                <span id="team-counter" class="min-w-[70px] text-center text-[10px] tracking-[0.3em] text-emerald-950/50"> 01 / 01 </span>
                <button id="team-next" class="flex h-12 w-12 items-center justify-center rounded-full border border-emerald-950/15 text-emerald-950 transition-all duration-300 hover:border-[#C5A059] hover:bg-[#C5A059] hover:text-white" aria-label="Next member">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>

                </button>
            </div>

            <p class="mt-5 text-center text-[9px] uppercase tracking-[0.22em] text-emerald-950/40">Explore each member with the arrows</p>

        </div>
    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

    <script>
        const teamCards = document.querySelectorAll(".team-card");
        const teamPrev = document.getElementById("team-prev");
        const teamNext = document.getElementById("team-next");
        const teamCounter = document.getElementById("team-counter");

        let activeTeam = 0;
        const totalTeam = teamCards.length;

        function updateTeamCarousel() {

            if (totalTeam === 0) return;

            teamCards.forEach((card, index) => {

                let offset = index - activeTeam;

                if (offset > totalTeam / 2) {
                    offset -= totalTeam;
                }

                if (offset < -totalTeam / 2) {
                    offset += totalTeam;
                }

                if (Math.abs(offset) > 1) {

                    card.style.opacity = "0";
                    card.style.filter = "blur(8px)";
                    card.style.pointerEvents = "none";
                    card.style.zIndex = "0";
                    card.style.transform = "translate(-50%, -50%) scale(0.5)";
                    card.style.left = "50%";

                } else {

                    const stage = document.getElementById("team-stage");
                    const stageWidth = stage.offsetWidth;

                    if (offset === 0) {

                        card.style.left = "50%";
                        card.style.opacity = "1";
                        card.style.filter = "blur(0px)";
                        card.style.zIndex = "30";
                        card.style.pointerEvents = "auto";
                        card.style.transform = "translate(-50%, -50%) scale(1.15)";

                    }

                    else if (offset === -1) {

                        card.style.left = "50%";
                        card.style.opacity = "0.55";
                        card.style.filter = "blur(2px)";
                        card.style.zIndex = "10";
                        card.style.pointerEvents = "none";

                        card.style.transform = "translate(calc(-50% - " + (stageWidth * 0.34) + "px), -50%) scale(0.72)";

                    }

                    else if (offset === 1) {

                        card.style.left = "50%";
                        card.style.opacity = "0.55";
                        card.style.filter = "blur(2px)";
                        card.style.zIndex = "10";
                        card.style.pointerEvents = "none";

                        card.style.transform = "translate(calc(-50% + " + (stageWidth * 0.34) + "px), -50%) scale(0.72)";

                    }

                }

            });

            teamCounter.textContent =
                String(activeTeam + 1).padStart(2, "0") +
                " / " +
                String(totalTeam).padStart(2, "0");
        }

        teamNext.addEventListener("click", () => {
            activeTeam = (activeTeam + 1) % totalTeam;
            updateTeamCarousel();
        });

        teamPrev.addEventListener("click", () => {
            activeTeam = (activeTeam - 1 + totalTeam) % totalTeam;
            updateTeamCarousel();
        });

        window.addEventListener("resize", updateTeamCarousel);

        updateTeamCarousel();
    </script>

</body>

</html>