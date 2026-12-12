<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Ajouter une musique</title>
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

<header>
        <section class="flex flex-col gap-4" id="header">


        <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
                <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= url(\'musics\') ?>">
                        <img class="block size-10" src="<?= url('public/img/logo.svg') ?>" width="40" height="40" alt="">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="<?= url('catalogue') ?>" aria-current="page">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('bibliothèque') ?>">Ma bibliothèque</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('compte') ?>">Mon compte</a>
                        <form method="post" action="<?= url('déconnexion') ?>">
                            <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </header>
        </div>
    </section>
</header>

<main class="mx-auto w-full max-w-[1120px] flex-1 px-4 py-8">
    <?php foreach ($messages ?? [] as $message): ?>
        <p class="mb-4 rounded-lg border px-4 py-3 text-[13.7px] <?= $message['type'] === 'erreur' ? 'border-red-300 bg-red-50 text-red-700' : 'border-emerald-300 bg-emerald-50 text-emerald-700' ?>" role="status"><?= e($message['texte']) ?></p>
    <?php endforeach; ?>
    <section class="flex flex-col gap-4" id="music-form">
        <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">Formulaire ajout musique</h2>
        
        <?php if (!empty($erreurs)): ?>
            <div class="mb-5 max-w-[446px] rounded-lg border border-red-300 bg-red-50 p-4 text-red-700" role="alert">
                <ul class="list-disc pl-5">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <form method="post" action="<?= url('musics/ajouter') ?>" class="flex max-w-[768px] flex-col gap-6 pt-2">
                <div class="flex flex-col gap-2">
                    <label for="demo-title" class="text-[13.6px] font-medium text-slate-700">Titre </label>
                    <input type="text" id="demo-title" name="titre" required maxlength="100"
                           value="<?= e($titre) ?>"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="demo-artist" class="text-[13.6px] font-medium text-slate-700">Artiste </label>
                    <input type="text" id="demo-artist" name="artiste" required maxlength="100"
                            value="<?= e($artiste) ?>"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="demo-album" class="text-[13.6px] font-medium text-slate-700">Album </label>
                    <input type="text" id="demo-album" name="album" maxlength="100"
                            value="<?= e($album) ?>"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <fieldset>
                    <legend class="mb-3 text-[13.6px] font-medium text-slate-700">Durée *</legend>
                    <div class="flex items-start gap-3">
                        <div class="flex w-24 flex-col gap-1">
                            <input type="number" name="minutes" value="<?= (int) $minutes ?>" required min="0" max="999" aria-label="Minutes"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <span class="text-xs text-slate-400">Minutes</span>
                        </div>
                        <span class="pt-[7px] text-lg leading-7 text-slate-400" aria-hidden="true">:</span>
                        <div class="flex w-24 flex-col gap-1">
                            <input type="number" name="seconds" value="<?= (int) $secondes ?>" required min="0" max="59" aria-label="Secondes"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <span class="text-xs text-slate-400">Secondes</span>
                        </div>
                    </div>
                </fieldset>
                <div class="pt-4">
                    <button type="submit" class="cursor-pointer rounded-lg bg-sky-600 px-5 py-2 text-[15.3px] leading-6 text-white shadow-sm hover:bg-sky-700">Enregistrer la musique</button>
                </div>
            </form>
        </div>
    </section>
</main>

<footer>
    <section class="flex flex-col gap-4" id="footer">
        <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
                <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
            </footer>
        </div>
    </section>

</footer>

</body>
</html>