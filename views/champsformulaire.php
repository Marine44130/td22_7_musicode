    <section class="flex flex-col gap-4" id="fields">
        <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">Champs de formulaire</h2>
        <p class="font-mono text-xs text-slate-500">Normal · erreur · aide · 2 colonnes · placeholder</p>
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <div class="flex max-w-[446px] flex-col gap-5">
                <div class="flex flex-col gap-2">
                    <label for="demo-name" class="text-[13.6px] text-slate-700">Nom d’affichage</label>
                    <input type="text" id="demo-name" value="Guillaume MARCEL"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="demo-email" class="text-[13.6px] text-slate-700">Adresse e-mail (erreur)</label>
                    <input type="email" id="demo-email" value="alice@" aria-invalid="true" aria-describedby="demo-email-error"
                           class="h-[42px] w-full rounded-lg border border-rose-700 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    <p id="demo-email-error" class="text-[12.5px] leading-4 text-rose-700">Adresse e-mail invalide.</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="flex flex-col gap-2">
                        <label for="demo-pw" class="text-[13.6px] text-slate-700">Nouveau mot de passe</label>
                        <input type="password" id="demo-pw"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        <p class="-mt-1 text-xs text-slate-500">Laissez vide pour conserver l’actuel.</p>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="demo-pw2" class="text-[13.6px] text-slate-700">Confirmation</label>
                        <input type="password" id="demo-pw2"
                               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="demo-album" class="text-[13.6px] font-medium text-slate-700">Album</label>
                    <input type="text" id="demo-album" placeholder="Optionnel"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 placeholder:text-gray-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
            </div>
        </div>
    </section>