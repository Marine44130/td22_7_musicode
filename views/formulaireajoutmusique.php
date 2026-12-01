<section class="flex flex-col gap-4" id="music-form">
        <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">Formulaire ajout musique</h2>
        <div class="rounded-lg border border-dashed border-slate-300 p-6">
            <form method="post" action="#" class="flex max-w-[768px] flex-col gap-6 pt-2">
                <div class="flex flex-col gap-2">
                    <label for="demo-title" class="text-[13.6px] font-medium text-slate-700">Titre *</label>
                    <input type="text" id="demo-title"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="demo-artist" class="text-[13.6px] font-medium text-slate-700">Artiste *</label>
                    <input type="text" id="demo-artist"
                           class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <fieldset>
                    <legend class="mb-3 text-[13.6px] font-medium text-slate-700">Durée *</legend>
                    <div class="flex items-start gap-3">
                        <div class="flex w-24 flex-col gap-1">
                            <input type="number" name="minutes" value="3" min="0" max="999" aria-label="Minutes"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <span class="text-xs text-slate-400">Minutes</span>
                        </div>
                        <span class="pt-[7px] text-lg leading-7 text-slate-400" aria-hidden="true">:</span>
                        <div class="flex w-24 flex-col gap-1">
                            <input type="number" name="seconds" value="0" min="0" max="59" aria-label="Secondes"
                                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            <span class="text-xs text-slate-400">Secondes</span>
                        </div>
                    </div>
                </fieldset>
                <div class="pt-4">
                    <button type="button" class="cursor-pointer rounded-lg bg-sky-600 px-5 py-2 text-[15.3px] leading-6 text-white shadow-sm hover:bg-sky-700">Enregistrer la musique</button>
                </div>
            </form>
        </div>
    </section>
