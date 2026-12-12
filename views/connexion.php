<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title> Page de connexion</title>
    
    <link rel="icon" type="image/svg+xml" href="<?= url('public/img/logo.svg') ?>">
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
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= url('musics') ?>">
                        <img class="block size-10" src="<?= url('public/img/logo.svg') ?>" width="40" height="40" alt="">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="<?= url('musics') ?>" aria-current="page">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('connexion') ?>">Connexion</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?= url('inscription') ?>">Inscription</a>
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
    
    <section class="flex flex-col gap-4" id="panels">
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <section class="mx-auto flex w-full max-w-[448px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
                <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Connexion</h1>
                <?php if (!empty($erreurs)): ?>
                    <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-700" role="alert">
                        <ul class="list-disc pl-5">
                            <?php foreach ($erreurs as $erreur): ?>
                                <li><?= e($erreur) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?= url('connexion') ?>" class="flex flex-col gap-5">
                    <div class="flex flex-col gap-2">
                        <label for="demo-login-email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
                        <input type="email" id="demo-login-email" name="email" required maxlength="50" autocomplete="email"
                         value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="demo-login-pw" class="text-[13.6px] text-slate-700">Mot de passe</label>
                        <input type="password" id="demo-login-pw" name="mdp" required autocomplete="current-password"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <button type="submit" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Se connecter</button>
                </form>
                <p class="text-[13.9px] text-slate-500">Pas encore de compte ? <a href="<?= url('inscription') ?>" class="text-sky-600 hover:underline">Créer un compte</a>.</p>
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