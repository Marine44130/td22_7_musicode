<?php
// "METHODE chemin" => fonction du contrôleur
return [
    'GET /'                 => 'afficherCatalogue',
    'GET /musics'           => 'afficherCatalogue',
    'GET /musics/{id}'      => 'afficherFicheMusique',
    'GET /musics/add'       => 'ajouterMusiqueCatalogue',
    'POST /musics/add'      => 'ajouterMusiqueCatalogue',

    'GET /login'            => 'seConnecter',
    'POST /login'           => 'seConnecter',
    'GET /register'         => 'inscrire',
    'POST /register'        => 'inscrire',
    'POST /logout'          => 'seDeconnecter',

    'GET /library'          => 'afficherBibliotheque',
    'POST /library/add'     => 'ajouterBibliotheque',
    'POST /library/remove'  => 'retirerBibliotheque',
    'POST /library/rate'    => 'noterBibliotheque',

    'GET /account'          => 'modifierMonCompte',
    'POST /account'         => 'modifierMonCompte',
]; 

php?>