<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Composants · Musicode</title>
    <link rel="icon" href="../public/assets/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-sm text-slate-900 antialiased">
<div class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16">

    <div>
        <h1 class="text-[28px] leading-9 font-semibold">Composants Musicode</h1>
        <p class="mt-1 text-[15px] leading-6 text-slate-500">Extrait HTML de tous les composants de l’application, en classes Tailwind CSS (v4, CDN).</p>
    </div>

    <nav class="flex flex-wrap gap-x-4 gap-y-2 text-[13.7px] text-sky-600" aria-label="Sommaire">
        <a class="hover:underline" href="#header">En-tête</a>
        <a class="hover:underline" href="#footer">Pied de page</a>
        <a class="hover:underline" href="#page-head">Titres de page</a>
        <a class="hover:underline" href="#alerts">Alertes</a>
        <a class="hover:underline" href="#buttons">Boutons &amp; liens</a>
        <a class="hover:underline" href="#card">Carte catalogue</a>
        <a class="hover:underline" href="#card-library">Carte bibliothèque</a>
        <a class="hover:underline" href="#detail">Fiche musique</a>
        <a class="hover:underline" href="#fields">Champs de formulaire</a>
        <a class="hover:underline" href="#panels">Panneaux formulaires</a>
        <a class="hover:underline" href="#music-form">Formulaire ajout musique</a>
        <a class="hover:underline" href="#empty">État vide</a>
    </nav>