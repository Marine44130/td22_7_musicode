<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Mon compte</title>
    <link rel="icon" href="<?= url('/public/img/logo.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('/public/css/tailwind.css') ?>">
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-sm text-slate-900 antialiased">

<header>
        <?php foreach ($messages as $message): ?>
            <p class="<?= $message['type'] === 'erreur' ? 'text-red-700' : 'text-green-700' ?>"><?= echapper($message['texte']) ?></p>
        <?php endforeach; ?>
        <section class="flex flex-col gap-4" id="header">
            <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
            <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
                <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= url('musics') ?>">
                        <img class="block size-10" src="<?= url('/public/img/logo.svg') ?>" width="40" height="40" alt="">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="<?= url('musics') ?>" aria-current="page">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('bibliotheque') ?>">Ma bibliothèque</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('mon-compte') ?>">Mon compte</a>
                        <form method="post" action="<?= url('deconnexion') ?>">
                            <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </header>
        </div>
    </section>
</header>

<main class="mx-auto w-full max-w-[1120px] flex-1 px-4 py-8">
    <section class="flex flex-col gap-4" id="panels">
    <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <section class="mx-auto flex w-full max-w-[512px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
                <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Mon compte</h1>
                <?php if (!empty($erreurs)): ?>
                    <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-700" role="alert">
                        <ul class="list-disc pl-5">
                            <?php foreach ($erreurs as $erreur): ?>
                                <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?= url('mon-compte') ?>" class="flex flex-col gap-5">
                    <div class="flex flex-col gap-2">
                        <label for="demo-acc-name" class="text-[13.6px] text-slate-700">Nom d'affichage</label>
                        <input type="text" id="demo-acc-name" name="pseudo" required maxlength="50"
                        value="<?= htmlspecialchars($pseudo, ENT_QUOTES, 'UTF-8') ?>"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="demo-acc-email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
                        <input type="email" id="demo-acc-email" name="email" required maxlength="50"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="demo-acc-pw" class="text-[13.6px] text-slate-700">Nouveau mot de passe</label>
                            <input type="password" id="demo-acc-pw" name="nouveau_mdp" minlength="8"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <p class="-mt-1 text-xs text-slate-500">Laissez vide pour conserver l'actuel.</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="demo-acc-pw2" class="text-[13.6px] text-slate-700">Confirmation</label>
                            <input type="password" id="demo-acc-pw2" name="mdp_confirmation"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="demo-acc-current" class="text-[13.6px] text-slate-700">Mot de passe actuel</label>
                        <input type="password" id="demo-acc-current" name="mdp_actuel" required
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        <p class="-mt-1 text-xs text-slate-500">Requis pour enregistrer les modifications.</p>
                    </div>
                    <button type="submit" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-purple-400 to-pink-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Mettre à jour</button>
                </form>
            </section>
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