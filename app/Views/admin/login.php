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
        <a class="text-sm font-bold text-white/70 transition hover:text-green" href="/">عرض الموقع ↗</a>
    </header>

    <section class="mx-auto max-w-md rounded-lg border border-line bg-panel p-7 sm:p-9">
        <p class="mb-2 text-xs font-bold tracking-[.14em] text-green">إدارة الموقع</p>
        <h1 class="mb-2 font-display text-3xl font-bold tracking-[-.04em]">تسجيل الدخول</h1>
        <p class="mb-7 text-sm leading-6 text-muted">أدر أحدث الأعمال المعروضة في الموقع.</p>
        <?php if (!$adminConfigured): ?>
            <p class="mb-5 rounded border border-amber-400/30 bg-amber-400/10 p-3 text-sm leading-6 text-amber-100">الدخول متوقف حتى تضبط <code dir="ltr">ADMIN_USERNAME</code> و<code dir="ltr">ADMIN_PASSWORD</code> في ملف <code dir="ltr">.env</code> محلياً أو في <code dir="ltr">config/hosting.php</code> على الاستضافة.</p>
        <?php endif; ?>
        <?php foreach ($errors as $error): ?>
            <p class="mb-4 rounded border border-red-400/30 bg-red-400/10 p-3 text-sm text-red-100"><?= e($error) ?></p>
        <?php endforeach; ?>
        <?php if ($flash !== ''): ?>
            <p class="mb-4 rounded border border-red-400/30 bg-red-400/10 p-3 text-sm text-red-100"><?= e($flash) ?></p>
        <?php endif; ?>
        <form action="/admin/login" method="post" class="grid gap-4">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <label class="grid gap-2 text-sm font-semibold">اسم المستخدم
                <input class="min-h-11 rounded border border-white/15 bg-night px-3 text-left text-white outline-none focus:border-green" dir="ltr" name="username" autocomplete="username" required>
            </label>
            <label class="grid gap-2 text-sm font-semibold">كلمة المرور
                <input class="min-h-11 rounded border border-white/15 bg-night px-3 text-left text-white outline-none focus:border-green" dir="ltr" type="password" name="password" autocomplete="current-password" required>
            </label>
            <button class="mt-2 min-h-11 rounded-full bg-green px-5 font-bold text-night transition hover:bg-white disabled:cursor-not-allowed disabled:opacity-50" type="submit" <?= !$adminConfigured ? 'disabled' : '' ?>>دخول</button>
        </form>
    </section>
</main>
</body>
</html>
