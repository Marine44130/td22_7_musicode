<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ma bibliothèque</title>
    <link rel="icon" href="<?= url('/public/img/logo.svg') ?>" type="image/svg+xml">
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
        <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= url('/musics') ?>">
            <img class="block size-10" src="<?= url('/public/img/logo.svg') ?>" width="40" height="40" alt="">
            <span>Musicode</span>
        </a>
        <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
            <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('/musics') ?>">Catalogue</a>
            <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="<?= url('/library') ?>" aria-current="page">Ma bibliothèque</a>
            <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('/account') ?>">Mon compte</a>
            <form method="post" action="<?= url('/logout') ?>">
                <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
            </form>
        </nav>
    </div>
</header>

<main class="mx-auto w-full max-w-[1120px] flex-1 px-4 py-8">
    <?php foreach ($messages ?? [] as $message): ?>
        <p class="mb-4 rounded-lg border px-4 py-3 text-[13.7px] <?= $message['type'] === 'erreur' ? 'border-red-300 bg-red-50 text-red-700' : 'border-emerald-300 bg-emerald-50 text-emerald-700' ?>" role="status"><?= e($message['texte']) ?></p>
    <?php endforeach; ?>
    <section class="flex flex-col gap-4" id="page-head">
        <div class="flex flex-col gap-1">
            <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Ma bibliothèque</h1>
            <p class="text-[15px] leading-6 text-slate-500">Gérez vos morceaux préférés et ajustez vos notes.</p>
        </div>
    </section>

    <section class="mt-6 flex flex-col gap-4" id="card-library">
        <?php if (empty($musiques)): ?>
            <p class="rounded-lg border border-dashed border-slate-300 p-6 text-slate-500">
                Votre bibliothèque est vide.
                <a class="text-sky-700 underline" href="<?= url('/musics') ?>">Parcourir le catalogue</a>
            </p>
        <?php else: ?>
            <div class="grid gap-6 sm:grid-cols-2">
                <?php foreach ($musiques as $musique): ?>
                    <article class="flex flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-6 shadow-md">
                        <h2 class="text-[19px] leading-7 font-semibold">
                            <a class="text-slate-900 hover:text-sky-700" href="<?= url('/musics/' . (int) $musique['IdMusic']) ?>">
                                <?= e($musique['Titre']) ?>
                            </a>
                        </h2>
                        <p class="text-[13.6px] text-slate-500">
                            <?= e($musique['Auteur']) ?>
                            <?php if (!empty($musique['Album'])): ?>
                                · Album : <?= e($musique['Album']) ?>
                            <?php endif; ?>
                        </p>
                        <p class="pt-2 text-xs text-slate-400">Durée : <?= e(formaterDuree((int) $musique['Duree'])) ?></p>

                        <form method="post" action="<?= url('/library/' . (int) $musique['IdMusic'] . '/rate') ?>" class="flex flex-wrap items-center gap-3 pt-3">
                            <label for="note-<?= (int) $musique['IdMusic'] ?>" class="text-[13.6px] text-slate-600">Note</label>
                            <input type="number" id="note-<?= (int) $musique['IdMusic'] ?>" name="note" min="0" max="5" step="1" required
                                   value="<?= $musique['Note'] !== null ? (int) $musique['Note'] : '' ?>"
                                   class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-base leading-6 text-slate-900">
                            <button type="submit" class="cursor-pointer rounded-lg border border-purple-200 bg-purple-100 px-3 py-1 text-[13.7px] leading-5 text-purple-700 hover:brightness-95">Mettre à jour</button>
                        </form>

                        <form method="post" action="<?= url('/library/' . (int) $musique['IdMusic'] . '/remove') ?>" class="pt-3">
                            <button type="submit" class="cursor-pointer rounded-lg border border-rose-200 bg-rose-100 px-3 py-1 text-[13.7px] leading-5 text-rose-700 hover:brightness-95">Retirer de ma bibliothèque</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
    <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
</footer>

</body>
</html>