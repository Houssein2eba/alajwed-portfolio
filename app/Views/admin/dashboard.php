<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070a0d">
    <title>لوحة إدارة الأعمال — Abdellah Alajwad</title>
    <link rel="preload" href="/alfont_com_Zain-PC-VF.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="/build.css">
</head>
<body class="min-h-screen bg-night font-sans text-ink antialiased">
<main class="mx-auto min-h-screen w-full max-w-[1440px] px-5 py-8 sm:px-8 lg:px-12">
    <header class="mb-10 flex items-center justify-between gap-5 border-b border-line pb-6">
        <a class="grid text-green" href="/" aria-label="عرض الموقع">
            <span class="text-[11px] font-bold tracking-[.16em]">ABDELLAH</span>
            <strong class="font-display text-xl font-extrabold tracking-[.04em]">ALAJWAD</strong>
        </a>
        <div class="flex items-center gap-4">
            <a class="text-sm font-bold text-white/70 transition hover:text-green" href="/">عرض الموقع ↗</a>
            <form action="/admin/logout" method="post">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <button class="rounded-full border border-white/20 px-4 py-2 text-sm font-bold transition hover:border-green hover:text-green" type="submit">تسجيل الخروج</button>
            </form>
        </div>
    </header>

    <section class="mb-9 flex flex-wrap items-end justify-between gap-6">
        <div>
            <p class="mb-2 text-xs font-bold tracking-[.14em] text-green">لوحة التحكم</p>
            <h1 class="font-display text-4xl font-bold tracking-[-.055em] sm:text-5xl">إدارة الأعمال</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-muted">أضف الأعمال وعدّل عناوينها وروابطها. أحدث خمسة أعمال منشورة تظهر في الموقع.</p>
        </div>
        <a class="rounded-full border border-white/20 px-4 py-2.5 text-sm font-bold transition hover:border-green hover:text-green" href="/#work">معاينة الموقع ↗</a>
    </section>

    <?php if ($flash !== ''): ?>
        <p class="mb-5 rounded border border-green/30 bg-green/10 p-3 text-sm font-semibold text-green"><?= e($flash) ?></p>
    <?php endif; ?>
    <?php foreach ($errors as $error): ?>
        <p class="mb-4 rounded border border-red-400/30 bg-red-400/10 p-3 text-sm text-red-100"><?= e($error) ?></p>
    <?php endforeach; ?>

    <section class="mb-8 grid gap-3 sm:grid-cols-3">
        <article class="rounded-lg border border-line bg-panel p-5"><span class="text-xs font-bold tracking-[.12em] text-muted">إجمالي الأعمال</span><strong class="mt-3 block font-display text-3xl text-white"><?= $totalVideoCount ?></strong></article>
        <article class="rounded-lg border border-line bg-panel p-5"><span class="text-xs font-bold tracking-[.12em] text-muted">أعمال منشورة</span><strong class="mt-3 block font-display text-3xl text-green"><?= $publishedCount ?></strong></article>
        <article class="rounded-lg border border-line bg-panel p-5"><span class="text-xs font-bold tracking-[.12em] text-muted">روابط فيديو مضافة</span><strong class="mt-3 block font-display text-3xl text-white"><?= $linkedVideoCount ?></strong></article>
    </section>

    <section class="grid gap-5">
        <?php foreach ($videos as $video): ?>
            <?php
            $videoId = (int) $video['id'];
            $editingThisVideo = ($oldValues['action'] ?? '') === 'save_video'
                && (string) ($oldValues['id'] ?? '') === (string) $videoId;
            $isPublished = $editingThisVideo
                ? (($oldValues['is_published'] ?? '') === '1')
                : (int) $video['is_published'] === 1;
            ?>
            <article class="rounded-lg border border-line bg-panel p-5 sm:p-7">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-[#1a292b] text-sm font-bold text-green"><?= str_pad((string) $video['sort_order'], 2, '0', STR_PAD_LEFT) ?></span>
                        <div>
                            <h2 class="font-display text-lg font-bold" dir="auto"><?= e($video['title_ar']) ?></h2>
                            <p class="text-xs text-muted">رقم العمل <?= $videoId ?></p>
                        </div>
                    </div>
                    <span class="rounded-full border px-3 py-1 text-xs font-bold <?= $isPublished ? 'border-green/30 bg-green/10 text-green' : 'border-white/15 text-muted' ?>"><?= $isPublished ? 'منشور' : 'مسودة' ?></span>
                </div>

                <form action="/admin/videos/save" method="post" class="grid gap-5">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="action" value="save_video">
                    <input type="hidden" name="id" value="<?= $videoId ?>">
                    <input type="hidden" name="return_page" value="<?= $currentPage ?>">
                    <div class="grid gap-4 md:grid-cols-3">
                        <?php foreach (['en' => 'الإنجليزية', 'fr' => 'الفرنسية', 'ar' => 'العربية'] as $language => $languageLabel): ?>
                            <?php
                            $titleKey = 'title_' . $language;
                            $categoryKey = 'category_' . $language;
                            $title = $editingThisVideo && isset($oldValues[$titleKey])
                                ? (string) $oldValues[$titleKey]
                                : (string) $video[$titleKey];
                            $category = $editingThisVideo && isset($oldValues[$categoryKey])
                                ? (string) $oldValues[$categoryKey]
                                : (string) $video[$categoryKey];
                            ?>
                            <fieldset class="grid content-start gap-3 rounded border border-white/10 p-4">
                                <legend class="px-1 text-xs font-bold tracking-[.1em] text-green"><?= $languageLabel ?></legend>
                                <label class="grid gap-1.5 text-xs font-semibold text-white/75">العنوان
                                    <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-sm text-white outline-none focus:border-green" dir="<?= $language === 'ar' ? 'rtl' : 'ltr' ?>" maxlength="200" name="<?= $titleKey ?>" required value="<?= e($title) ?>">
                                </label>
                                <label class="grid gap-1.5 text-xs font-semibold text-white/75">التصنيف
                                    <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-sm text-white outline-none focus:border-green" dir="<?= $language === 'ar' ? 'rtl' : 'ltr' ?>" maxlength="100" name="<?= $categoryKey ?>" value="<?= e($category) ?>">
                                </label>
                            </fieldset>
                        <?php endforeach; ?>
                    </div>
                    <?php
                    $videoUrl = $editingThisVideo && isset($oldValues['video_url'])
                        ? (string) $oldValues['video_url']
                        : (string) $video['video_url'];
                    $duration = $editingThisVideo && isset($oldValues['duration'])
                        ? (string) $oldValues['duration']
                        : (string) $video['duration'];
                    ?>
                    <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_150px]">
                        <label class="grid gap-1.5 text-xs font-semibold text-white/75">رابط الفيديو <span class="font-normal text-muted">YouTube أو Facebook أو رابط HTTPS مباشر لفيديو؛ اتركه فارغاً لإظهار عنصر مؤقت.</span>
                            <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-left text-sm text-white outline-none focus:border-green" dir="ltr" type="url" inputmode="url" maxlength="2048" name="video_url" value="<?= e($videoUrl) ?>">
                        </label>
                        <label class="grid gap-1.5 text-xs font-semibold text-white/75">المدة
                            <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-left text-sm text-white outline-none focus:border-green" dir="ltr" maxlength="6" name="duration" placeholder="02:35" value="<?= e($duration) ?>">
                        </label>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-4">
                        <label class="inline-flex items-center gap-2 text-sm font-semibold text-white/80">
                            <input class="h-4 w-4 accent-[#36d8c2]" type="checkbox" name="is_published" value="1" <?= $isPublished ? 'checked' : '' ?>>
                            عرض في الموقع
                        </label>
                        <div class="flex items-center gap-3">
                            <button class="rounded-full bg-green px-5 py-2.5 text-sm font-bold text-night transition hover:bg-white" type="submit">حفظ العمل</button>
                            <button class="rounded-full border border-red-400/30 px-4 py-2.5 text-sm font-bold text-red-200 transition hover:border-red-300 hover:bg-red-400/10" form="delete-<?= $videoId ?>" type="submit">حذف</button>
                        </div>
                    </div>
                </form>
                <form id="delete-<?= $videoId ?>" action="/admin/videos/delete" method="post" onsubmit="return confirm('هل تريد حذف هذا العمل؟ لا يمكن التراجع عن ذلك.');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="id" value="<?= $videoId ?>">
                    <input type="hidden" name="return_page" value="<?= $currentPage ?>">
                </form>
            </article>
        <?php endforeach; ?>
        <?php if ($videos === []): ?>
            <p class="rounded-lg border border-line bg-panel p-6 text-sm text-muted">لا توجد أعمال في هذه الصفحة حالياً.</p>
        <?php endif; ?>
    </section>

    <?php if ($totalPages > 1): ?>
        <nav class="mt-8 flex flex-wrap items-center justify-center gap-2" aria-label="التنقل بين صفحات الأعمال">
            <?php if ($currentPage > 1): ?>
                <a class="rounded-full border border-white/20 px-4 py-2 text-sm font-bold transition hover:border-green hover:text-green" href="/admin?page=<?= $currentPage - 1 ?>">السابق</a>
            <?php endif; ?>
            <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
                <?php if ($pageNumber === $currentPage): ?>
                    <span class="grid h-10 min-w-10 place-items-center rounded-full bg-green px-3 text-sm font-bold text-night" aria-current="page"><?= $pageNumber ?></span>
                <?php else: ?>
                    <a class="grid h-10 min-w-10 place-items-center rounded-full border border-white/20 px-3 text-sm font-bold transition hover:border-green hover:text-green" href="/admin?page=<?= $pageNumber ?>" aria-label="الصفحة <?= $pageNumber ?>"><?= $pageNumber ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($currentPage < $totalPages): ?>
                <a class="rounded-full border border-white/20 px-4 py-2 text-sm font-bold transition hover:border-green hover:text-green" href="/admin?page=<?= $currentPage + 1 ?>">التالي</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>

    <section class="mt-8 rounded-lg border border-dashed border-white/20 bg-panel/60 p-5 sm:p-7">
        <p class="mb-2 text-xs font-bold tracking-[.12em] text-green">إضافة عمل</p>
        <h2 class="mb-5 font-display text-2xl font-bold">أضف فيلماً إلى القائمة</h2>
        <form action="/admin/videos/save" method="post" class="grid gap-5">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="action" value="save_video">
            <input type="hidden" name="return_page" value="<?= $currentPage ?>">
            <div class="grid gap-4 md:grid-cols-3">
                <?php foreach (['en' => 'الإنجليزية', 'fr' => 'الفرنسية', 'ar' => 'العربية'] as $language => $languageLabel): ?>
                    <?php
                    $titleKey = 'title_' . $language;
                    $categoryKey = 'category_' . $language;
                    $title = ($oldValues['action'] ?? '') === 'save_video' && (string) ($oldValues['id'] ?? '') === ''
                        ? (string) ($oldValues[$titleKey] ?? '')
                        : '';
                    $category = ($oldValues['action'] ?? '') === 'save_video' && (string) ($oldValues['id'] ?? '') === ''
                        ? (string) ($oldValues[$categoryKey] ?? '')
                        : '';
                    ?>
                    <fieldset class="grid content-start gap-3 rounded border border-white/10 p-4">
                        <legend class="px-1 text-xs font-bold tracking-[.1em] text-green"><?= $languageLabel ?></legend>
                        <label class="grid gap-1.5 text-xs font-semibold text-white/75">العنوان
                            <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-sm text-white outline-none focus:border-green" dir="<?= $language === 'ar' ? 'rtl' : 'ltr' ?>" maxlength="200" name="<?= $titleKey ?>" required value="<?= e($title) ?>">
                        </label>
                        <label class="grid gap-1.5 text-xs font-semibold text-white/75">التصنيف
                            <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-sm text-white outline-none focus:border-green" dir="<?= $language === 'ar' ? 'rtl' : 'ltr' ?>" maxlength="100" name="<?= $categoryKey ?>" value="<?= e($category) ?>">
                        </label>
                    </fieldset>
                <?php endforeach; ?>
            </div>
            <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_150px]">
                <label class="grid gap-1.5 text-xs font-semibold text-white/75">رابط الفيديو <span class="font-normal text-muted">YouTube أو Facebook أو رابط HTTPS مباشر لفيديو</span>
                    <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-left text-sm text-white outline-none focus:border-green" dir="ltr" type="url" inputmode="url" maxlength="2048" name="video_url" value="<?= e(($oldValues['action'] ?? '') === 'save_video' && (string) ($oldValues['id'] ?? '') === '' ? (string) ($oldValues['video_url'] ?? '') : '') ?>">
                </label>
                <label class="grid gap-1.5 text-xs font-semibold text-white/75">المدة
                    <input class="min-h-10 rounded border border-white/15 bg-night px-3 text-left text-sm text-white outline-none focus:border-green" dir="ltr" maxlength="6" name="duration" placeholder="02:35" value="<?= e(($oldValues['action'] ?? '') === 'save_video' && (string) ($oldValues['id'] ?? '') === '' ? (string) ($oldValues['duration'] ?? '--:--') : '--:--') ?>">
                </label>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-4">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-white/80">
                    <input class="h-4 w-4 accent-[#36d8c2]" type="checkbox" name="is_published" value="1" <?= ($oldValues['action'] ?? '') !== 'save_video' || (string) ($oldValues['id'] ?? '') !== '' || ($oldValues['is_published'] ?? '') === '1' ? 'checked' : '' ?>>
                    عرض في الموقع
                </label>
                <button class="rounded-full bg-green px-5 py-2.5 text-sm font-bold text-night transition hover:bg-white" type="submit">إضافة العمل</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
