<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/musique.php';
require_once __DIR__ . '/../models/bibliotheque.php';

function afficherCatalogue(): void
{
    $utilisateur = utilisateurConnecte();
    $idsBibliotheque = $utilisateur !== null ? listerIdsBibliotheque($utilisateur['id']) : [];

    afficherVue('catalogue', [
        'musiques' => listerMusiques(),
        'idsBibliotheque' => $idsBibliotheque,
    ]);
}

function afficherFicheMusique(int $idMusic): void
{
    $musique = trouverMusique($idMusic);
    if ($musique === false) {
        ajouterMessage('erreur', "Cette musique n'existe pas.");
        rediriger('/musics');
    }

    $utilisateur = utilisateurConnecte();
    $dansBibliotheque = $utilisateur !== null && estDansBibliotheque($utilisateur['id'], $idMusic);

    afficherVue('fichemusique', [
        'musique' => $musique,
        'dansBibliotheque' => $dansBibliotheque,
    ]);
}

function lireDuree(string $saisie): ?int
{
    if (preg_match('/^(\d{1,3}):([0-5]\d)$/', $saisie, $morceaux)) {
        $secondes = (int) $morceaux[1] * 60 + (int) $morceaux[2];
    } elseif (ctype_digit($saisie)) {
        $secondes = (int) $saisie;
    } else {
        return null;
    }
    return $secondes > 0 ? $secondes : null;
}

function lireDureeFormulaire(array $source): ?int
{
    if (isset($source['minutes']) || isset($source['seconds'])) {
        $minutes = lireEntier($source, 'minutes', 0, 999);
        $secondes = lireEntier($source, 'seconds', 0, 59);
        if ($minutes === null || $secondes === null) {
            return null;
        }
        $total = $minutes * 60 + $secondes;
        return $total > 0 ? $total : null;
    }
    return lireDuree(trim($source['duree'] ?? ''));
}

function ajouterMusiqueCatalogue(): void
{
    exigerConnexion();

    $erreurs = [];
    $titre = '';
    $artiste = '';
    $album = '';
    $minutes = 3;
    $secondes = 0;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = trim($_POST['titre'] ?? '');
        $artiste = trim($_POST['artiste'] ?? $_POST['auteur'] ?? '');
        $album = trim($_POST['album'] ?? '');
        $duree = lireDureeFormulaire($_POST);
        $minutes = (int) ($_POST['minutes'] ?? 0);
        $secondes = (int) ($_POST['seconds'] ?? 0);

        if (!longueurValide($titre, 100)) {
            $erreurs[] = 'Le titre est obligatoire (100 caractères maximum).';
        }
        if (!longueurValide($artiste, 100)) {
            $erreurs[] = "L'artiste est obligatoire (100 caractères maximum).";
        }
        if ($duree === null) {
            $erreurs[] = 'La durée doit être supérieure à 0 (minutes entre 0 et 999, secondes entre 0 et 59).';
        }
        if (mb_strlen($album) > 100) {
            $erreurs[] = "Le nom de l'album ne doit pas dépasser 100 caractères.";
        }

        if (empty($erreurs)) {
            $idMusic = ajouterMusique($titre, $artiste, $duree, $album !== '' ? $album : null);
            ajouterMessage('succes', 'La musique a bien été ajoutée au catalogue.');
            rediriger('/musics/' . $idMusic);
        }
    }

    afficherVue('ajoutermusique', [
        'erreurs' => $erreurs,
        'titre' => $titre,
        'artiste' => $artiste,
        'auteur' => $artiste,
        'album' => $album,
        'minutes' => $minutes,
        'secondes' => $secondes,
    ]);
}
