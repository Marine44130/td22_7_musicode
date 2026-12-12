<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/musique.php';
require_once __DIR__ . '/../models/bibliotheque.php';

function afficherBibliotheque(): void
{
    $utilisateur = exigerConnexion();

    afficherVue('bibliotheque', [
        'musiques' => listerBibliotheque($utilisateur['id']),
    ]);
}

function ajouterBibliotheque(): void
{
    $utilisateur = exigerConnexion();
    $idMusic = lireEntier($_POST, 'music_id');

    if ($idMusic === null || trouverMusique($idMusic) === false) {
        ajouterMessage('erreur', "Cette musique n'existe pas.");
        rediriger('/musics');
    }

    ajouterABibliotheque($utilisateur['id'], $idMusic);
    ajouterMessage('succes', 'La musique a été ajoutée à votre bibliothèque.');

    if (($_POST['retour'] ?? '') === 'fiche') {
        rediriger('/musics/' . $idMusic);
    }
    rediriger('/musics');
}

function retirerBibliotheque(?int $idMusic = null): void
{
    $utilisateur = exigerConnexion();
    $idMusic = $idMusic ?? lireEntier($_POST, 'music_id');

    if ($idMusic === null || !estDansBibliotheque($utilisateur['id'], $idMusic)) {
        ajouterMessage('erreur', "Cette musique n'est pas dans votre bibliothèque.");
    } else {
        retirerDeBibliotheque($utilisateur['id'], $idMusic);
        ajouterMessage('succes', 'La musique a été retirée de votre bibliothèque.');
    }

    rediriger('/library');
}

function noterBibliotheque(?int $idMusic = null): void
{
    $utilisateur = exigerConnexion();
    $idMusic = $idMusic ?? lireEntier($_POST, 'music_id');
    $note = lireEntier($_POST, isset($_POST['note']) ? 'note' : 'rating', 0, 5);

    if ($idMusic === null || !estDansBibliotheque($utilisateur['id'], $idMusic)) {
        ajouterMessage('erreur', "Cette musique n'est pas dans votre bibliothèque.");
    } elseif ($note === null) {
        ajouterMessage('erreur', 'La note doit être un nombre entier entre 0 et 5.');
    } else {
        noterMusique($utilisateur['id'], $idMusic, $note);
        ajouterMessage('succes', 'Votre note a été enregistrée.');
    }

    rediriger('/library');
}
