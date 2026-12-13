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
        http_response_code(404);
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

function ajouterMusiqueCatalogue(): void
{
    exigerConnexion();

    $erreurs = [];
    $titre = '';
    $auteur = '';
    $duree = '';
    $album = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = trim($_POST['titre'] ?? '');
        $auteur = trim($_POST['auteur'] ?? '');
        // Le formulaire envoie minutes + secondes : on reconstruit "m:ss" pour lireDuree()
        $duree = isset($_POST['minutes'])
            ? trim($_POST['minutes']) . ':' . str_pad(trim($_POST['seconds'] ?? '0'), 2, '0', STR_PAD_LEFT)
            : trim($_POST['duree'] ?? '');
        $album = trim($_POST['album'] ?? '');
        $secondes = lireDuree($duree);

        if (!longueurValide($titre, 100)) {
            $erreurs[] = 'Le titre est obligatoire (100 caractères maximum).';
        }
        if (!longueurValide($auteur, 100)) {
            $erreurs[] = "L'auteur est obligatoire (100 caractères maximum).";
        }
        if ($secondes === null) {
            $erreurs[] = 'La durée doit être au format mm:ss ou en secondes.';
        }
        if (mb_strlen($album) > 100) {
            $erreurs[] = "Le nom de l'album ne doit pas dépasser 100 caractères.";
        }

        if (empty($erreurs)) {
            $idMusic = ajouterMusique($titre, $auteur, $secondes, $album !== '' ? $album : null);
            ajouterMessage('succes', 'La musique a bien été ajoutée au catalogue.');
            rediriger('/musics/' . $idMusic);
        }
    }

    afficherVue('ajoutermusique', [
        'erreurs' => $erreurs,
        'titre' => $titre,
        'auteur' => $auteur,
        'duree' => $duree,
        'album' => $album,
    ]);
}
