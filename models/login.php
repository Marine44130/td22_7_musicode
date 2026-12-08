<?php
require_once __DIR__ . '/database.php';

function trouverUtilisateurParEmail(string $email): array|false
{
    $requete = getDatabaseConnection()->prepare(
        'SELECT IdUser, Pseudo, Email, Mdp
         FROM UTILISATEUR
         WHERE Email = :email'
    );
    $requete->execute([':email' => $email]);
    return $requete->fetch();
}

function verifierUserExiste(string $email): bool
{
    return trouverUtilisateurParEmail($email) !== false;
}

function creerUtilisateur(string $pseudo, string $email, string $mdp): int
{
    $bdd = getDatabaseConnection();
    $bdd->beginTransaction();
    try {
        $requete = $bdd->prepare(
            'INSERT INTO UTILISATEUR (Pseudo, Email, Mdp)
             VALUES (:pseudo, :email, :mdp)'
        );
        $requete->execute([
            ':pseudo' => $pseudo,
            ':email' => $email,
            ':mdp' => password_hash($mdp, PASSWORD_DEFAULT),
        ]);
        $idUser = (int) $bdd->lastInsertId();

        $requete = $bdd->prepare('INSERT INTO COLLECTION (IdUser) VALUES (:idUser)');
        $requete->execute([':idUser' => $idUser]);

        $bdd->commit();
        return $idUser;
    } catch (PDOException $e) {
        $bdd->rollBack();
        throw $e;
    }
}
