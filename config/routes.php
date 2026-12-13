<?php
// "METHODE chemin" => fonction du contrôleur
return [
    // Catalogue
    'GET /'                       => 'afficherCatalogue',
    'GET /musics'                 => 'afficherCatalogue',
    'GET /catalogue'              => 'afficherCatalogue',
    'GET /musics/{id}'            => 'afficherFicheMusique',
    'GET /musics/add'             => 'ajouterMusiqueCatalogue',
    'POST /musics/add'            => 'ajouterMusiqueCatalogue',
    'GET /musics/ajouter'         => 'ajouterMusiqueCatalogue',
    'POST /musics/ajouter'        => 'ajouterMusiqueCatalogue',

    // Connexion / inscription / déconnexion
    'GET /login'                  => 'seConnecter',
    'POST /login'                 => 'seConnecter',
    'GET /connexion'              => 'seConnecter',
    'POST /connexion'             => 'seConnecter',
    'GET /register'               => 'inscrire',
    'POST /register'              => 'inscrire',
    'GET /inscription'            => 'inscrire',
    'POST /inscription'           => 'inscrire',
    'POST /logout'                => 'seDeconnecter',
    'POST /deconnexion'           => 'seDeconnecter',

    // Bibliothèque
    'GET /library'                => 'afficherBibliotheque',
    'GET /bibliotheque'           => 'afficherBibliotheque',
    'POST /library/add'           => 'ajouterBibliotheque',
    'POST /bibliotheque/ajouter'  => 'ajouterBibliotheque',
    'POST /library/remove'        => 'retirerBibliotheque',
    'POST /library/rate'          => 'noterBibliotheque',

    // Compte
    'GET /account'                => 'modifierMonCompte',
    'POST /account'               => 'modifierMonCompte',
    'GET /mon-compte'             => 'modifierMonCompte',
    'POST /mon-compte'            => 'modifierMonCompte',
    'GET /compte'                 => 'modifierMonCompte',
    'POST /compte'                => 'modifierMonCompte',
];

