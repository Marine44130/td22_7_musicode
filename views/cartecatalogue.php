   <section class="flex flex-col gap-4" id="card">
        <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">Carte catalogue</h2>
        <p class="font-mono text-xs text-slate-500">Trois états : visiteur, connecté, déjà dans la bibliothèque</p>
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#">Bohemian Rhapsody</a></h2>
                    <p class="text-[13.6px] text-slate-500">Queen · Album : A Night at the Opera</p>
                    <p class="pt-2 text-xs text-slate-400">Durée : 05''54''</p>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                        <a href="#" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                        <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                    </div>
                </article>

                <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#">Imagine</a></h2>
                    <p class="text-[13.6px] text-slate-500">John Lennon · Album : Imagine</p>
                    <p class="pt-2 text-xs text-slate-400">Durée : 03''03''</p>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                        <a href="#" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                        <form method="post" action="#">
                            <input type="hidden" name="music_id" value="2">
                            <button type="button" class="cursor-pointer rounded-lg border border-sky-200 bg-sky-100 px-3 py-1 text-[13.7px] leading-5 text-sky-700 hover:brightness-95">Ajouter</button>
                        </form>
                    </div>
                </article>

                <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#">Stairway to Heaven</a></h2>
                    <p class="text-[13.6px] text-slate-500">Led Zeppelin · Album : Led Zeppelin IV</p>
                    <p class="pt-2 text-xs text-slate-400">Durée : 08''02''</p>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                        <a href="#" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                        <span class="text-xs text-slate-400">Dans ma bibliothèque</span>
                    </div>
                </article>
            </div>
        </div>
    </section>