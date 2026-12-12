<?php
require_once __DIR__ . '/../models/database.php';

function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function utilisateurConnecte(): ?array
{
    demarrerSession();
    return $_SESSION['user'] ?? null;
}

function rediriger(string $route): never
{
    header('Location: ' . url($route));
    exit;
}

function exigerConnexion(): array
{
    $utilisateur = utilisateurConnecte();
    if ($utilisateur === null) {
        ajouterMessage('erreur', 'Vous devez être connecté pour accéder à cette page.');
        rediriger('/login');
    }
    return $utilisateur;
}

function ajouterMessage(string $type, string $texte): void
{
    demarrerSession();
    $_SESSION['messages'][] = ['type' => $type, 'texte' => $texte];
}

function recupererMessages(): array
{
    demarrerSession();
    $messages = $_SESSION['messages'] ?? [];
    unset($_SESSION['messages']);
    return $messages;
}

function echapper(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

function e(?string $valeur): string
{
    return echapper($valeur);
}

function t(string $texte): string
{
    return $texte;
}

function lireEntier(array $source, string $cle, int $min = 1, ?int $max = null): ?int
{
    $options = ['min_range' => $min];
    if ($max !== null) {
        $options['max_range'] = $max;
    }
    $valeur = filter_var($source[$cle] ?? null, FILTER_VALIDATE_INT, ['options' => $options]);
    return $valeur === false ? null : $valeur;
}

function longueurValide(string $valeur, int $max): bool
{
    return $valeur !== '' && mb_strlen($valeur) <= $max;
}

function afficherVue(string $vue, array $donnees = []): void
{
    $donnees['utilisateur'] = utilisateurConnecte();
    $donnees['messages'] = recupererMessages();
    extract($donnees);
    require __DIR__ . '/../views/' . $vue . '.php';
}

function url(string $route = '/'): string
{
    chargerEnvironnement();
    return rtrim($_ENV['BASE_URL'] ?? '', '/') . '/' . ltrim($route, '/');
}
