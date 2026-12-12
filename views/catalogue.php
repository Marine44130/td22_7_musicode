<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon catalogue</title>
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
            <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="<?= url('musics') ?>" aria-current="page">Catalogue</a>
            <?php if ($utilisateur === null): ?>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('connexion') ?>">Connexion</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('inscription') ?>">Inscription</a>
            <?php else: ?>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('library') ?>">Ma bibliothèque</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('account') ?>">Mon compte</a>
                <form method="post" action="<?= url('logout') ?>">
                    <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="mx-auto w-full max-w-[1120px] flex-1 px-4 py-8">
    <?php foreach ($messages ?? [] as $message): ?>
        <p class="mb-4 rounded-lg border px-4 py-3 text-[13.7px] <?= $message['type'] === 'erreur' ? 'border-red-300 bg-red-50 text-red-700' : 'border-emerald-300 bg-emerald-50 text-emerald-700' ?>" role="status"><?= e($message['texte']) ?></p>
    <?php endforeach; ?>

    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <div class="flex flex-col gap-1">
            <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Catalogue des musiques</h1>
            <p class="text-[15px] leading-6 text-slate-500">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>
        </div>
        <?php if ($utilisateur !== null): ?>
            <a href="<?= url('musics/ajouter') ?>" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-[13.8px] font-medium text-white shadow-sm hover:bg-sky-700">
                <span class="text-lg leading-[18px]" aria-hidden="true">＋</span> Nouvelle musique
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($musiques)): ?>
        <p class="text-slate-500">Aucune musique dans le catalogue pour le moment.</p>
    <?php else: ?>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($musiques as $musique): ?>
                <?php $id = (int) $musique['id']; ?>
                <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold">
                        <a class="text-slate-900 hover:text-sky-700" href="<?= url('musics/' . $id) ?>"><?= e($musique['titre']) ?></a>
                    </h2>
                    <p class="text-[13.6px] text-slate-500">
                        <?= e($musique['auteur']) ?>
                        <?php if (!empty($musique['album'])): ?>
                            · Album : <?= e($musique['album']) ?>
                        <?php endif; ?>
                    </p>
                    <p class="pt-2 text-xs text-slate-400">Durée : <?= e(formaterDuree((int) $musique['duree'])) ?></p>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                        <a href="<?= url('musics/' . $id) ?>" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>

                        <?php if ($utilisateur === null): ?>
                            <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                        <?php elseif (in_array($id, $idsBibliotheque, true)): ?>
                            <span class="text-xs text-slate-400">Dans ma bibliothèque</span>
                        <?php else: ?>
                            <form method="post" action="<?= url('bibliotheque/ajouter') ?>">
                                <input type="hidden" name="music_id" value="<?= $id ?>">
                                <button type="submit" class="cursor-pointer rounded-lg border border-sky-200 bg-sky-100 px-3 py-1 text-[13.7px] leading-5 text-sky-700 hover:brightness-95">Ajouter</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
    <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
</footer>

</body>
</html>