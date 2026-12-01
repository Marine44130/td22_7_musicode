<?php requires _once 'views/contenu.php'; ?>
<link rel="stylesheet" href="style.css">
<section class="flex flex-col gap-4" id="card-library">
        <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">Carte bibliothèque</h2>
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <div class="grid gap-6 sm:grid-cols-2">
                <article class="flex flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-6 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#">Bohemian Rhapsody</a></h2>
                    <p class="text-[13.6px] text-slate-500">Queen · Album : A Night at the Opera</p>
                    <p class="pt-2 text-xs text-slate-400">Durée : 05''54''</p>

                    <form method="post" action="#" class="flex flex-wrap items-center gap-3 pt-3">
                        <label for="demo-rating" class="text-[13.6px] text-slate-600">Note</label>
                        <input type="number" id="demo-rating" name="rating" min="0" max="5" step="1" value="4"
                               class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-base leading-6 text-slate-900">
                        <button type="button" class="cursor-pointer rounded-lg border border-purple-200 bg-purple-100 px-3 py-1 text-[13.7px] leading-5 text-purple-700 hover:brightness-95">Mettre à jour</button>
                    </form>

                    <form method="post" action="#" class="pt-3">
                        <button type="button" class="cursor-pointer rounded-lg border border-rose-200 bg-rose-100 px-3 py-1 text-[13.7px] leading-5 text-rose-700 hover:brightness-95">Retirer de ma bibliothèque</button>
                    </form>
                </article>
            </div>
        </div>
    </section>