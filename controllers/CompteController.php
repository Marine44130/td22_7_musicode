<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/compte.php';

function modifierMonCompte(): void
{
    $session = exigerConnexion();
    $compte = trouverUtilisateurParId($session['id']);

    if ($compte === false) {
        $_SESSION = [];
        session_destroy();
        rediriger('/login');
    }

    $erreurs = [];
    $pseudo = $compte['Pseudo'];
    $email = $compte['Email'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pseudo = trim($_POST['pseudo'] ?? '');
        $email = isset($_POST['email']) ? trim($_POST['email']) : $compte['Email'];
        $nouveauMdp = $_POST['nouveau_mdp'] ?? '';
        $confirmation = $_POST['mdp_confirmation'] ?? '';

        if (!longueurValide($pseudo, 50)) {
            $erreurs[] = "Le nom d'affichage est obligatoire (50 caractères maximum).";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 50) {
            $erreurs[] = "L'adresse email n'est pas valide (50 caractères maximum).";
        } elseif (emailUtiliseParAutre($email, $session['id'])) {
            $erreurs[] = 'Cette adresse email est déjà utilisée par un autre compte.';
        }
        if (isset($_POST['mdp_actuel']) && !password_verify($_POST['mdp_actuel'], $compte['Mdp'])) {
            $erreurs[] = 'Le mot de passe actuel est incorrect.';
        }
        if ($nouveauMdp !== '' && mb_strlen($nouveauMdp) < 8) {
            $erreurs[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }
        if ($nouveauMdp !== $confirmation) {
            $erreurs[] = 'Les nouveaux mots de passe ne correspondent pas.';
        }

        if (empty($erreurs)) {
            modifierCompte($session['id'], $pseudo, $email, $nouveauMdp !== '' ? $nouveauMdp : null);
            $_SESSION['user']['pseudo'] = $pseudo;
            $_SESSION['user']['email'] = $email;
            ajouterMessage('succes', 'Vos informations ont été mises à jour.');
            rediriger('/account');
        }
    }

    afficherVue('moncompte', ['erreurs' => $erreurs, 'pseudo' => $pseudo, 'email' => $email]);
}
