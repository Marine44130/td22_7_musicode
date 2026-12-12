<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page introuvable</title>
    <link rel="icon" href="<?= url('public/img/logo.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-sm text-slate-900 antialiased">

<header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
    <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
        <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= url('musics') ?>">
            <img class="block size-10" src="<?= url('public/img/logo.svg') ?>" width="40" height="40" alt="">
            <span>Musicode</span>
        </a>
        <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
            <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('musics') ?>">Catalogue</a>
        </nav>
    </div>
</header>

<main class="mx-auto flex w-full max-w-[1120px] flex-1 flex-col items-center justify-center gap-4 px-4 py-16 text-center">
    <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Page introuvable</h1>
    <p class="text-[15px] leading-6 text-slate-500">La page demandée n'existe pas ou a été déplacée.</p>
    <a href="<?= url('musics') ?>" class="rounded-lg bg-sky-600 px-4 py-2 text-[13.8px] font-medium text-white shadow-sm hover:bg-sky-700">Retour au catalogue</a>
</main>

<footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
    <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
</footer>

</body>
</html>
