<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/login.php';

function seConnecter(): void
{
    if (utilisateurConnecte() !== null) {
        rediriger('/library');
    }

    $erreurs = [];
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $mdp = $_POST['mdp'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email n'est pas valide.";
        }
        if ($mdp === '') {
            $erreurs[] = 'Le mot de passe est obligatoire.';
        }

        if (empty($erreurs)) {
            $utilisateur = trouverUtilisateurParEmail($email);
            if ($utilisateur !== false && password_verify($mdp, $utilisateur['Mdp'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int) $utilisateur['IdUser'],
                    'pseudo' => $utilisateur['Pseudo'],
                    'email' => $utilisateur['Email'],
                ];
                ajouterMessage('succes', 'Bienvenue ' . $utilisateur['Pseudo'] . ' !');
                rediriger('/library');
            }
            $erreurs[] = 'Email ou mot de passe incorrect.';
        }
    }

    afficherVue('connexion', ['erreurs' => $erreurs, 'email' => $email]);
}

function inscrire(): void
{
    if (utilisateurConnecte() !== null) {
        rediriger('/library');
    }

    $erreurs = [];
    $pseudo = '';
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pseudo = trim($_POST['pseudo'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mdp = $_POST['mdp'] ?? '';
        $confirmation = $_POST['mdp_confirmation'] ?? $mdp;

        if (!longueurValide($pseudo, 50)) {
            $erreurs[] = "Le nom d'affichage est obligatoire (50 caractères maximum).";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 50) {
            $erreurs[] = "L'adresse email n'est pas valide (50 caractères maximum).";
        }
        if (mb_strlen($mdp) < 8) {
            $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($mdp !== $confirmation) {
            $erreurs[] = 'Les mots de passe ne correspondent pas.';
        }
        if (empty($erreurs) && verifierUserExiste($email)) {
            $erreurs[] = 'Un compte existe déjà avec cette adresse email.';
        }

        if (empty($erreurs)) {
            $idUser = creerUtilisateur($pseudo, $email, $mdp);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $idUser, 'pseudo' => $pseudo, 'email' => $email];
            ajouterMessage('succes', 'Votre compte a bien été créé.');
            rediriger('/library');
        }
    }

    afficherVue('inscription', ['erreurs' => $erreurs, 'pseudo' => $pseudo, 'email' => $email]);
}

function seDeconnecter(): void
{
    demarrerSession();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parametres = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $parametres['path'], $parametres['domain'], $parametres['secure'], $parametres['httponly']);
        }
        session_destroy();
    }

    rediriger('/login');
}

