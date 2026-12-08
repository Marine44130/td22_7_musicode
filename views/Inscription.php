<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Inscriptions </title>
    <link rel="icon" href="../public/img/logo.svg" type="image/svg+xml">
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
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="#">
                        <img class="block size-10" src="../public/img/logo.svg" width="40" height="40" alt="">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="#" aria-current="page">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Ma bibliothèque</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Mon compte</a>
                        <form method="post" action="#">
                            <button type="button" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </header>
        </div>
    </section>
</header>

<main class="mx-auto w-full max-w-[1120px] flex-1 px-4 py-8">
    <section class="flex flex-col gap-4" id="fields">
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <form method="post" action="">
                <div class="flex max-w-[446px] flex-col gap-5">
                    <div class="flex flex-col gap-2">
                        <label for="demo-name" class="text-[13.6px] text-slate-700">Pseudo</label>
                        <input type="text" id="demo-name" name="pseudo"
                               value="<?= htmlspecialchars($pseudo ?? ($_POST['pseudo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="demo-email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
                        <input type="email" id="demo-email" name="email"
                               value="<?= htmlspecialchars($email ?? ($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="demo-password" class="text-[13.6px] text-slate-700">Mot de passe</label>
                        <input type="password" id="demo-password" name="mdp"
                                value="<?= htmlspecialchars($mdp ?? ($_POST['mdp'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="demo-password2" class="text-[13.6px] text-slate-700">Confirmation du mot de passe</label>
                        <input type="password" id="demo-password2" name="confirmation"
                                value="<?= htmlspecialchars($confirmation ?? ($_POST['confirmation'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>

                    <button type="submit"
                            class="h-[42px] cursor-pointer rounded-lg bg-sky-600 px-4 py-2 font-medium text-white hover:bg-sky-700">
                        S'inscrire
                    </button>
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