<!doctype html>
<html lang="<?= htmlspecialchars($initialLanguage, ENT_QUOTES, 'UTF-8') ?>" dir="<?= $initialLanguage === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070a0d">
    <meta name="description" content="Video editor, filmmaker and motion designer. Stories shaped with rhythm, sound and cinematic detail.">
    <title>Abdellah Alajwad — Video Editor &amp; Motion Designer</title>
    <link rel="preload" href="/alfont_com_Zain-PC-VF.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="/build.css">
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js" defer></script>
    <script>window.portfolioVideos = <?= json_encode($publicVideos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>;</script>
    <script src="/app.js?v=<?= filemtime(__DIR__ . '/../../public/app.js') ?>" defer></script>
</head>
<body>
<div id="app" v-cloak :dir="language === 'ar' ? 'rtl' : 'ltr'" :class="{ 'font-arabic': language === 'ar' }">
    <header class="absolute inset-x-0 top-0 z-10 flex h-[82px] items-center justify-between gap-6 border-b border-white/10 px-[4.5%] max-lg:gap-4 max-lg:px-5 max-sm:h-[68px] max-sm:px-4">
        <a class="inline-flex shrink-0 items-center gap-2 text-green" href="#home" aria-label="Abdellah Alajwad">
            <svg class="h-[34px] w-[29px]" viewBox="0 0 29 34" fill="none" aria-hidden="true">
                <rect x="1" y="5" width="5" height="24" rx="2" stroke="currentColor" stroke-width="1.5"/>
                <rect x="8" y="10" width="3" height="14" rx="1.5" fill="currentColor"/>
                <rect x="13" y="6" width="3" height="22" rx="1.5" fill="currentColor"/>
                <rect x="18" y="11" width="3" height="12" rx="1.5" fill="currentColor"/>
                <rect x="23" y="5" width="5" height="24" rx="2" stroke="currentColor" stroke-width="1.5"/>
            </svg>
            <span class="grid justify-items-start leading-[.95] tracking-[.02em]"><small class="text-[11px] font-bold tracking-[.16em] max-sm:text-[9px]">ABDELLAH</small><strong class="pt-0.5 font-display text-[20px] font-extrabold tracking-[.04em] max-sm:text-[16px]">ALAJWAD</strong></span>
        </a>
        <nav class="mx-auto flex items-center gap-[clamp(18px,3vw,46px)] max-lg:gap-4 max-md:hidden" :aria-label="t.navLabel">
            <a class="text-[13px] font-semibold text-white/70 transition-colors hover:text-green" href="#work">{{ t.work }}</a>
            <a class="text-[13px] font-semibold text-white/70 transition-colors hover:text-green" href="#services">{{ t.services }}</a>
            <a class="text-[13px] font-semibold text-white/70 transition-colors hover:text-green" href="#about">{{ t.about }}</a>
            <a class="text-[13px] font-semibold text-white/70 transition-colors hover:text-green" href="#process">{{ t.process }}</a>
            <a class="text-[13px] font-semibold text-white/70 transition-colors hover:text-green" href="#contact">{{ t.contact }}</a>
        </nav>
        <div class="ms-auto flex items-center gap-3">
            <a class="inline-flex min-h-[43px] items-center justify-center rounded-full bg-white px-5 text-[13px] font-bold text-night transition-colors hover:bg-green hover:text-night max-sm:min-h-[37px] max-sm:px-3 max-sm:text-[11px]" href="#contact">{{ t.hire }}</a>
            <label class="relative inline-flex h-[39px] items-center gap-2 rounded-full border border-white/15 px-3 text-white max-sm:h-[35px]">
                <span class="sr-only">{{ t.language }}</span>
                <select class="cursor-pointer appearance-none border-0 bg-transparent pe-4 text-xs font-bold outline-none" v-model="language" @change="setLanguage" aria-label="Language">
                    <option class="bg-night text-white" value="en">EN</option>
                    <option class="bg-night text-white" value="fr">FR</option>
                    <option class="bg-night text-white" value="ar">ع</option>
                </select>
                <span class="pointer-events-none absolute end-2.5 text-xs" aria-hidden="true">⌄</span>
            </label>
        </div>
    </header>

    <main>
        <section id="home" class="relative flex min-h-[760px] items-end overflow-hidden bg-night px-[4.5%] pb-[90px] pt-[130px] text-white max-md:min-h-[790px] max-md:px-[6%] max-md:pb-[45px] max-md:pt-[124px]">
            <div class="relative z-[2] max-w-[550px] py-[15px]">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/20 px-[13px] py-[9px] text-sm font-bold tracking-[.02em] backdrop-blur"><span class="inline-block h-[7px] w-[7px] shrink-0 rounded-full bg-green shadow-[0_0_0_4px_rgba(54,216,194,.18)]"></span>{{ t.available }}</p>
                <p class="mb-[17px] mt-[24px] text-[10px] font-bold tracking-[.16em] text-green max-md:mt-[20px] max-md:text-[9px]">{{ t.role }}</p>
                <h1 class="mb-[17px] max-w-[600px] font-display text-[clamp(44px,5.3vw,76px)] font-bold leading-[1.06] tracking-[-.065em] text-white max-md:max-w-[470px] max-md:text-[clamp(43px,12vw,66px)]">{{ t.heroTitle }}<span class="font-serif font-normal italic tracking-[-.05em] text-green">{{ t.heroAccent }}</span></h1>
                <p class="m-0 max-w-[435px] text-base font-medium leading-[1.8] text-white/75 max-md:max-w-[430px]">{{ t.heroDescription }}</p>
                <div class="mt-8 flex items-center gap-6 max-md:mt-[23px] max-[370px]:gap-[13px]">
                    <a class="inline-flex min-h-12 items-center justify-center gap-2.5 rounded-full bg-white px-[22px] text-sm font-bold text-night transition-colors hover:bg-green max-[370px]:px-[15px]" href="#work"><span class="text-[10px]">▶</span>{{ t.watchReel }}</a>
                    <a class="inline-flex items-center gap-3 rounded-full border border-white/30 px-5 py-3 text-sm font-bold text-white transition-colors hover:border-green hover:text-green max-[370px]:text-[11px]" href="#contact">{{ t.startProject }} <span class="text-base text-green">↗</span></a>
                </div>
                <div class="mt-14 flex items-center gap-3.5 text-sm font-bold tracking-[.1em] text-white/55 max-md:mt-[27px] max-md:flex-wrap max-md:gap-x-3 max-md:gap-y-2 rtl:tracking-normal rtl:text-[15px]">
                    <span>01 — 05</span><span class="h-px w-[42px] bg-white/35"></span><span class="text-sm text-white/85">{{ t.scrollToExplore }} ↓</span>
                </div>
            </div>
            <div class="pointer-events-none absolute inset-0 z-[1]">
                <img class="h-full w-full object-cover object-[center_30%] opacity-70" src="https://images.unsplash.com/photo-1502982720700-bfff97f2ecac?auto=format&fit=crop&w=1800&q=85" alt="">
                <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(5,9,13,.78)_0%,rgba(5,9,13,.24)_60%,rgba(5,9,13,.45)_100%),linear-gradient(0deg,#070a0d_0%,rgba(7,10,13,.2)_58%,rgba(7,10,13,.4)_100%)]"></div>
                <div class="absolute end-[8%] top-[48%] grid -rotate-[5deg] gap-1 font-display text-sm font-extrabold leading-none tracking-[.04em] text-green max-md:end-[5%] max-md:top-[28%]"><span>ABDELLAH</span><strong class="text-xl">ALAJWAD</strong></div>
                <div class="absolute bottom-[12%] end-[8%] flex items-center gap-2.5 text-xs text-white/70 max-md:bottom-[8%]"><span class="inline-block h-[7px] w-[7px] rounded-full bg-green shadow-[0_0_0_4px_rgba(54,216,194,.18)]"></span>{{ t.heroCaption }}</div>
            </div>
        </section>

        <section id="services" class="border-t border-line bg-night px-[9%] py-[100px] text-white max-lg:px-[6%] max-md:px-[6%] max-md:py-[72px]">
            <div class="mb-[43px] flex items-end justify-between gap-10 max-md:mb-[30px] max-md:block">
                <div><p class="mb-[13px] text-[10px] font-bold leading-relaxed tracking-[.13em] text-green">{{ t.whatIDo }}</p><h2 class="m-0 font-display text-[clamp(32px,4vw,48px)] font-bold leading-[1.13] tracking-[-.055em] max-md:text-[36px]">{{ t.servicesTitle }}</h2></div>
                <p class="mb-1 mt-0 max-w-[350px] text-sm font-medium leading-[1.8] text-muted max-md:mt-[15px]">{{ t.servicesIntro }}</p>
            </div>
            <div class="grid grid-cols-4 gap-3 max-lg:grid-cols-2 max-md:gap-[9px] max-[370px]:grid-cols-1">
                <article v-for="(service, index) in t.serviceCards" :key="service.title" class="relative min-h-[240px] rounded border border-line bg-panel p-[22px_19px_18px] transition hover:-translate-y-1 hover:border-green/60 hover:shadow-[0_14px_35px_rgba(0,0,0,.2)] max-lg:min-h-[215px] max-md:min-h-[228px] max-md:p-[17px_14px] max-[370px]:min-h-[190px]">
                    <span class="text-[9px] tracking-[.12em] text-muted">0{{ index + 1 }}</span>
                    <div class="absolute end-[19px] top-[19px] grid h-[35px] w-[35px] place-items-center rounded-full bg-[#1a292b] text-[17px] text-green" aria-hidden="true">{{ serviceIcons[index] }}</div>
                    <h3 class="mb-2.5 mt-[42px] font-display text-[15px] font-bold tracking-[-.03em] max-md:mt-[33px] max-md:text-[13px]">{{ service.title }}</h3>
                    <p class="m-0 min-h-14 text-sm font-medium leading-[1.7] text-muted max-md:text-xs">{{ service.description }}</p>
                    <span class="mt-[17px] block text-xs font-bold tracking-[.08em] text-green-dark">{{ service.tools }}</span>
                    <span class="absolute bottom-[17px] end-[18px] text-sm text-white/40" aria-hidden="true">↗</span>
                </article>
            </div>
        </section>

        <section id="work" class="bg-pale px-[9%] py-[100px] text-white max-lg:px-[6%] max-md:px-[6%] max-md:py-[72px]">
            <div class="mb-10 flex items-end justify-between gap-10 max-md:mb-[30px] max-md:block">
                <div><p class="mb-[13px] text-[10px] font-bold leading-relaxed tracking-[.13em] text-green">{{ t.selectedWork }}</p><h2 class="m-0 font-display text-[clamp(32px,4vw,48px)] font-bold leading-[1.13] tracking-[-.055em] max-md:text-[36px]">{{ t.workTitle }}</h2></div>
                <p class="mb-1 mt-0 max-w-[350px] text-sm font-medium leading-[1.8] text-muted max-md:mt-[15px]">{{ t.workIntro }}</p>
            </div>
            <div class="grid grid-cols-[minmax(0,1.5fr)_minmax(280px,.75fr)] gap-[25px] max-md:flex max-md:flex-col max-md:gap-[30px]">
                <div class="min-w-0">
                    <div class="relative grid aspect-video w-full place-items-center overflow-hidden bg-[#17201a] max-md:aspect-[16/10]">
                        <template v-if="currentVideo.type === 'youtube' || currentVideo.type === 'facebook'">
                            <iframe class="block h-full w-full border-0 bg-[#111] object-contain" :key="currentVideo.url" :src="currentVideo.embed" :title="currentVideo.title" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe>
                        </template>
                        <video v-else-if="currentVideo.type === 'file'" class="block h-full w-full border-0 bg-[#111] object-contain" :key="currentVideo.url" :src="currentVideo.url" controls playsinline></video>
                        <div v-else class="flex h-full w-full flex-col items-center justify-center gap-3 bg-[radial-gradient(ellipse_at_55%_40%,#315743,#17251d_63%,#111813)] text-white">
                            <div class="grid h-16 w-16 place-items-center rounded-full border border-white/60 text-[15px]"><span class="translate-x-0.5">▶</span></div>
                            <p class="m-0 font-display text-lg font-bold tracking-[-.03em]">{{ videos.length ? t.playerReady : t.noVideos }}</p>
                            <span class="text-sm font-semibold text-white/85">{{ t.addVideoLinks }}</span>
                        </div>
                        <div v-if="!currentVideo.url" class="absolute start-[17px] top-[17px] flex items-center gap-2 text-xs font-bold tracking-[.12em] text-white"><span class="inline-block h-[7px] w-[7px] rounded-full bg-[#45ac74] shadow-[0_0_0_4px_rgba(69,172,116,.12)]"></span>{{ t.previewMode }}</div>
                        <div class="absolute bottom-[15px] end-[18px] text-[11px] font-bold tracking-[.1em] text-white">{{ String(videos.length ? selectedVideo + 1 : 0).padStart(2, '0') }} <span class="text-white/55">/ {{ String(videos.length).padStart(2, '0') }}</span></div>
                    </div>
                    <div class="flex items-center justify-between gap-5 py-[18px] pb-2">
                        <div><p class="mb-[7px] text-[10px] font-bold leading-relaxed tracking-[.13em] text-green">{{ t.nowPlaying }}</p><h3 class="m-0 font-display text-lg font-bold tracking-[-.04em]">{{ currentVideo.title }}</h3></div>
                        <span class="text-end text-xs font-semibold tracking-[.04em] text-muted">{{ currentVideo.category }}</span>
                    </div>
                    <p class="mb-0 mt-1 max-w-[520px] text-sm leading-[1.7] text-muted">{{ t.playerNote }}</p>
                </div>
                <div class="min-w-0">
                    <div class="flex h-[35px] items-center justify-between border-b border-white/15 px-px pb-3 text-xs font-bold tracking-[.12em]"><span>{{ t.latestFilms }}</span><span class="text-[10px] text-white/50">{{ String(videos.length).padStart(2, '0') }} {{ t.projects }}</span></div>
                    <div class="max-h-[395px] overflow-y-auto [scrollbar-color:#ffffff30_transparent] [scrollbar-width:thin] max-md:max-h-none" role="list">
                        <button v-for="(video, index) in videos" :key="video.id" class="group grid min-h-[74px] w-full grid-cols-[26px_26px_minmax(0,1fr)_auto] items-center gap-2 border-0 border-b border-white/10 bg-transparent py-3 text-start" type="button" @click="selectVideo(index)" role="listitem">
                            <span class="text-xs text-white/50">0{{ index + 1 }}</span>
                            <span class="grid h-6 w-6 place-items-center rounded-full border border-white/20 text-[8px] text-green transition-colors group-hover:border-green" :class="{ 'border-green bg-green text-night': selectedVideo === index }" aria-hidden="true">{{ selectedVideo === index ? 'Ⅱ' : '▶' }}</span>
                            <span class="grid min-w-0 gap-[5px]"><strong class="truncate font-display text-sm font-semibold text-white/85 transition-colors group-hover:text-green" :class="{ 'text-green': selectedVideo === index }">{{ video.title }}</strong><small class="truncate text-xs tracking-[.08em] text-white/50">{{ video.category }}</small></span>
                            <span class="text-xs text-white/50">{{ video.duration }}</span>
                        </button>
                        <p v-if="!videos.length" class="py-6 text-sm leading-6 text-muted">{{ t.noVideos }}</p>
                    </div>
                    <div class="flex min-h-12 items-center justify-between text-sm font-bold tracking-[.08em] text-white/65 rtl:tracking-normal rtl:text-[15px]"><span>{{ t.scrollPlaylist }}</span><span class="text-[15px] text-green" aria-hidden="true">↓</span></div>
                </div>
            </div>
        </section>

        <section id="about" class="grid min-h-[590px] grid-cols-2 bg-[#0a0f12] text-white max-lg:min-h-[520px] max-md:flex max-md:flex-col">
            <div class="relative min-h-[590px] overflow-hidden bg-panel max-lg:min-h-[520px] max-md:min-h-[390px]">
                <img class="absolute inset-0 h-full w-full object-cover object-[center_48%]" src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1300&q=85" alt="">
                <div class="absolute inset-0 bg-[linear-gradient(0deg,rgba(5,9,13,.85),transparent_58%),linear-gradient(90deg,rgba(10,40,43,.16),rgba(5,9,13,.28))]"></div>
                <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(54,216,194,.13),transparent_50%)]"></div>
                <span class="absolute start-[8%] top-[35px] [writing-mode:vertical-rl] text-xs tracking-[.15em] text-white/80">ABDELLAH / 2026</span>
                <div class="absolute bottom-[50px] start-[9%] grid gap-[7px] text-white"><strong class="font-serif text-[clamp(26px,3vw,40px)] font-normal italic">{{ t.aboutImageTitle }}</strong><span class="text-sm font-semibold">{{ t.aboutImageCaption }}</span></div>
            </div>
            <div class="self-center px-[12%] py-[94px] max-lg:px-[9%] max-md:px-[7%] max-md:py-16">
                <p class="mb-[13px] text-[10px] font-bold leading-relaxed tracking-[.13em] text-green">{{ t.aboutLabel }}</p>
                <h2 class="m-0 max-w-[500px] font-display text-[clamp(31px,3.8vw,45px)] font-bold leading-[1.13] tracking-[-.055em]">{{ t.aboutTitle }}</h2>
                <p class="mb-7 mt-[22px] text-sm leading-[1.8] text-muted">{{ t.aboutLead }}</p>
                <div class="flex gap-[clamp(20px,4vw,52px)] justify-between border-y border-line py-5 max-md:gap-2">
                    <div class="grid gap-[5px]"><span class="font-display text-[26px] font-bold tracking-[-.06em] text-green max-md:text-[23px]">04</span><small class="whitespace-nowrap text-xs font-bold tracking-[.08em] text-muted max-md:text-[10px]">{{ t.creativeFields }}</small></div>
                    <div class="grid gap-[5px]"><span class="font-display text-[26px] font-bold tracking-[-.06em] text-green max-md:text-[23px]">03</span><small class="whitespace-nowrap text-xs font-bold tracking-[.08em] text-muted max-md:text-[10px]">{{ t.languagesSupported }}</small></div>
                    <div class="grid gap-[5px]"><span class="font-display text-[26px] font-bold tracking-[-.06em] text-green max-md:text-[23px]">01</span><small class="whitespace-nowrap text-xs font-bold tracking-[.08em] text-muted max-md:text-[10px]">{{ t.storytelling }}</small></div>
                </div>
                <p class="my-[23px] text-sm leading-[1.8] text-muted">{{ t.aboutDetail }}</p>
                <div class="flex gap-[22px]">
                    <a class="text-sm font-bold" href="https://www.facebook.com/" target="_blank" rel="noreferrer">Facebook <span class="ms-1 text-base text-green">↗</span></a>
                    <a class="text-sm font-bold" href="https://www.youtube.com/" target="_blank" rel="noreferrer">YouTube <span class="ms-1 text-base text-green">↗</span></a>
                    <a class="text-sm font-bold" href="https://www.instagram.com/" target="_blank" rel="noreferrer">Instagram <span class="ms-1 text-base text-green">↗</span></a>
                </div>
            </div>
        </section>

        <section id="process" class="bg-night px-[9%] py-[100px] text-white max-lg:px-[6%] max-md:px-[6%] max-md:py-[72px]">
            <div class="mb-[43px] flex items-end justify-between gap-10 max-md:mb-[30px] max-md:block">
                <div><p class="mb-[13px] text-[10px] font-bold leading-relaxed tracking-[.13em] text-green">{{ t.processLabel }}</p><h2 class="m-0 font-display text-[clamp(32px,4vw,48px)] font-bold leading-[1.13] tracking-[-.055em] max-md:text-[36px]">{{ t.processTitle }}</h2></div>
                <p class="mb-1 mt-0 max-w-[350px] text-sm font-medium leading-[1.8] text-muted max-md:mt-[15px]">{{ t.processIntro }}</p>
            </div>
            <div class="grid grid-cols-4 border-t border-line max-md:grid-cols-2">
                <article v-for="(step, index) in t.processSteps" :key="step.title" class="min-h-[180px] border-e border-line py-[23px] pe-[25px] first:ps-0 not-first:ps-[25px] last:border-e-0 max-md:min-h-[172px] max-md:pe-[15px] max-md:not-first:ps-[15px] max-md:[&:nth-child(n+3)]:border-t max-md:[&:nth-child(n+3)]:pt-5 max-md:[&:nth-child(2)]:border-e-0">
                    <span class="text-[10px] font-bold tracking-[.14em] text-green">0{{ index + 1 }}</span>
                    <h3 class="mb-[9px] mt-[29px] font-display text-[17px] font-bold max-md:mt-5">{{ step.title }}</h3>
                    <p class="m-0 max-w-[220px] text-sm leading-[1.7] text-muted">{{ step.description }}</p>
                </article>
            </div>
        </section>

        <section id="contact" class="relative overflow-hidden border-y border-white/10 bg-[#0c1518] px-[9%] py-[58px] text-white max-lg:px-[6%] max-md:px-[6%] max-md:py-[43px]">
            <div class="flex items-center justify-between gap-5 text-white/80 max-md:items-start"><span class="text-[10px] font-bold leading-relaxed tracking-[.13em] text-green">{{ t.contactLabel }}</span><span class="text-xs tracking-[.16em] text-white/65 max-md:text-[10px] max-md:text-end">{{ t.availableWorldwide }}</span></div>
            <h2 class="relative z-[1] mb-[34px] mt-[47px] max-w-[780px] font-display text-[clamp(43px,7vw,86px)] font-bold leading-[1.04] tracking-[-.065em] max-md:mb-[26px] max-md:mt-[38px] max-md:text-[clamp(44px,12vw,68px)]">{{ t.contactTitle }}<span class="font-serif font-normal italic tracking-[-.04em] text-green">{{ t.contactAccent }}</span></h2>
            <div class="relative z-[1] flex items-center justify-between gap-[30px] max-md:flex-col max-md:items-start max-md:gap-[22px]">
                <p class="m-0 max-w-[360px] text-sm leading-[1.7] text-white/90">{{ t.contactIntro }}</p>
                <a class="inline-flex min-h-[47px] items-center justify-center gap-2.5 rounded-full bg-white px-5 text-sm font-bold text-night transition-colors hover:bg-green" href="mailto:hello@example.com">{{ t.emailMe }} <span class="text-base text-green">↗</span></a>
            </div>
            <span class="pointer-events-none absolute -bottom-24 end-[4%] font-display text-[310px] font-extrabold leading-none tracking-[-.12em] text-white/[.035] max-md:-bottom-[55px] max-md:text-[190px] rtl:end-auto rtl:start-[4%]" aria-hidden="true">AE</span>
        </section>
    </main>

    <footer class="flex min-h-[77px] items-center justify-between gap-5 px-[6.1%] py-4 text-xs text-muted max-sm:flex-wrap max-sm:px-[5%]">
        <a class="inline-flex shrink-0 items-center gap-2 text-green" href="#home">
            <svg class="h-[34px] w-[29px]" viewBox="0 0 29 34" fill="none" aria-hidden="true">
                <rect x="1" y="5" width="5" height="24" rx="2" stroke="currentColor" stroke-width="1.5"/>
                <rect x="8" y="10" width="3" height="14" rx="1.5" fill="currentColor"/>
                <rect x="13" y="6" width="3" height="22" rx="1.5" fill="currentColor"/>
                <rect x="18" y="11" width="3" height="12" rx="1.5" fill="currentColor"/>
                <rect x="23" y="5" width="5" height="24" rx="2" stroke="currentColor" stroke-width="1.5"/>
            </svg>
            <span class="grid justify-items-start leading-[.95] tracking-[.02em]"><small class="text-[11px] font-bold tracking-[.16em] max-sm:text-[9px]">ABDELLAH</small><strong class="pt-0.5 font-display text-[20px] font-extrabold tracking-[.04em] max-sm:text-[16px]">ALAJWAD</strong></span>
        </a>
        <span class="max-sm:order-3 max-sm:w-full">© {{ new Date().getFullYear() }} Abdellah Alajwad</span>
        <a class="text-xs font-bold tracking-[.12em] transition-colors hover:text-green" href="#home">{{ t.backToTop }} ↑</a>
    </footer>
</div>
</body>
</html>
