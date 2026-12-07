<?php
require_once __DIR__ . '/database.php';

function trouverUtilisateurParId(int $idUser): array|false
{
    $requete = getDatabaseConnection()->prepare(
        'SELECT IdUser, Pseudo, Email, Mdp
         FROM UTILISATEUR
         WHERE IdUser = :idUser'
    );
    $requete->execute([':idUser' => $idUser]);
    return $requete->fetch();
}

function emailUtiliseParAutre(string $email, int $idUser): bool
{
    $requete = getDatabaseConnection()->prepare(
        'SELECT COUNT(*)
         FROM UTILISATEUR
         WHERE Email = :email AND IdUser <> :idUser'
    );
    $requete->execute([':email' => $email, ':idUser' => $idUser]);
    return (int) $requete->fetchColumn() > 0;
}

function modifierCompte(int $idUser, string $pseudo, string $email, ?string $nouveauMdp): bool
{
    $parametres = [':pseudo' => $pseudo, ':email' => $email, ':idUser' => $idUser];
    $sql = 'UPDATE UTILISATEUR SET Pseudo = :pseudo, Email = :email';

    if ($nouveauMdp !== null) {
        $sql .= ', Mdp = :mdp';
        $parametres[':mdp'] = password_hash($nouveauMdp, PASSWORD_DEFAULT);
    }

    $requete = getDatabaseConnection()->prepare($sql . ' WHERE IdUser = :idUser');
    return $requete->execute($parametres);
}
