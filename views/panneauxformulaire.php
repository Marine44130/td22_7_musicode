    <section class="flex flex-col gap-4" id="panels">
        <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">Panneaux formulaires</h2>

        <p class="font-mono text-xs text-slate-500">Connexion (448 px) — même structure pour l’inscription</p>
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <section class="mx-auto flex w-full max-w-[448px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
                <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Connexion</h1>
                <form method="post" action="#" class="flex flex-col gap-5">
                    <div class="flex flex-col gap-2">
                        <label for="demo-login-email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
                        <input type="email" id="demo-login-email" autocomplete="off"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="demo-login-pw" class="text-[13.6px] text-slate-700">Mot de passe</label>
                        <input type="password" id="demo-login-pw" autocomplete="off"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <button type="button" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Se connecter</button>
                </form>
                <p class="text-[13.9px] text-slate-500">Pas encore de compte ? <a href="#" class="text-sky-600 hover:underline">Créer un compte</a>.</p>
            </section>
        </div>

        <p class="font-mono text-xs text-slate-500">Mon compte (512 px)</p>
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <section class="mx-auto flex w-full max-w-[512px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
                <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Mon compte</h1>
                <form method="post" action="#" class="flex flex-col gap-5">
                    <div class="flex flex-col gap-2">
                        <label for="demo-acc-name" class="text-[13.6px] text-slate-700">Nom d’affichage</label>
                        <input type="text" id="demo-acc-name" value="Guillaume MARCEL"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="demo-acc-pw" class="text-[13.6px] text-slate-700">Nouveau mot de passe</label>
                            <input type="password" id="demo-acc-pw"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <p class="-mt-1 text-xs text-slate-500">Laissez vide pour conserver l’actuel.</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="demo-acc-pw2" class="text-[13.6px] text-slate-700">Confirmation</label>
                            <input type="password" id="demo-acc-pw2"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        </div>
                    </div>
                    <button type="button" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-purple-400 to-pink-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Mettre à jour</button>
                </form>
            </section>
        </div>
    </section>
