<?php
require_once __DIR__ . '/database.php';

function trouverIdCollection(int $idUser): int
{
    $bdd = getDatabaseConnection();
    $requete = $bdd->prepare('SELECT IdCollection FROM COLLECTION WHERE IdUser = :idUser');
    $requete->execute([':idUser' => $idUser]);
    $idCollection = $requete->fetchColumn();

    if ($idCollection !== false) {
        return (int) $idCollection;
    }

    $requete = $bdd->prepare('INSERT INTO COLLECTION (IdUser) VALUES (:idUser)');
    $requete->execute([':idUser' => $idUser]);
    return (int) $bdd->lastInsertId();
}

function listerBibliotheque(int $idUser): array
{
    $requete = getDatabaseConnection()->prepare(
        'SELECT M.IdMusic, M.Titre, M.Auteur, M.Duree, MIN(A.Nom) AS Album,
                (SELECT N.Valeur
                 FROM NOTE N
                 WHERE N.IdUser = :idUserNote AND N.IdMusic = M.IdMusic
                 ORDER BY N.Date_ DESC, N.IdNote DESC
                 LIMIT 1) AS Note
         FROM COLLECTION CO
         INNER JOIN CONSERVER C ON C.IdCollection = CO.IdCollection
         INNER JOIN MUSIQUE M ON M.IdMusic = C.IdMusic
         LEFT JOIN RASSEMBLER R ON R.IdMusic = M.IdMusic
         LEFT JOIN ALBUM A ON A.IdAlbum = R.IdAlbum
         WHERE CO.IdUser = :idUser
         GROUP BY M.IdMusic, M.Titre, M.Auteur, M.Duree
         ORDER BY M.Titre'
    );
    $requete->execute([':idUserNote' => $idUser, ':idUser' => $idUser]);
    return $requete->fetchAll();
}

function listerIdsBibliotheque(int $idUser): array
{
    $requete = getDatabaseConnection()->prepare(
        'SELECT C.IdMusic
         FROM CONSERVER C
         INNER JOIN COLLECTION CO ON CO.IdCollection = C.IdCollection
         WHERE CO.IdUser = :idUser'
    );
    $requete->execute([':idUser' => $idUser]);
    return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
}

function estDansBibliotheque(int $idUser, int $idMusic): bool
{
    return in_array($idMusic, listerIdsBibliotheque($idUser), true);
}

function ajouterABibliotheque(int $idUser, int $idMusic): bool
{
    $requete = getDatabaseConnection()->prepare(
        'INSERT IGNORE INTO CONSERVER (IdMusic, IdCollection)
         VALUES (:idMusic, :idCollection)'
    );
    return $requete->execute([':idMusic' => $idMusic, ':idCollection' => trouverIdCollection($idUser)]);
}

function retirerDeBibliotheque(int $idUser, int $idMusic): bool
{
    $requete = getDatabaseConnection()->prepare(
        'DELETE FROM CONSERVER
         WHERE IdMusic = :idMusic AND IdCollection = :idCollection'
    );
    return $requete->execute([':idMusic' => $idMusic, ':idCollection' => trouverIdCollection($idUser)]);
}

function noterMusique(int $idUser, int $idMusic, int $valeur): bool
{
    $bdd = getDatabaseConnection();
    $requete = $bdd->prepare(
        'SELECT IdNote
         FROM NOTE
         WHERE IdUser = :idUser AND IdMusic = :idMusic
         ORDER BY Date_ DESC, IdNote DESC
         LIMIT 1'
    );
    $requete->execute([':idUser' => $idUser, ':idMusic' => $idMusic]);
    $idNote = $requete->fetchColumn();

    if ($idNote !== false) {
        $requete = $bdd->prepare('UPDATE NOTE SET Valeur = :valeur, Date_ = CURDATE() WHERE IdNote = :idNote');
        return $requete->execute([':valeur' => $valeur, ':idNote' => $idNote]);
    }

    $requete = $bdd->prepare(
        'INSERT INTO NOTE (Date_, Valeur, IdUser, IdMusic)
         VALUES (CURDATE(), :valeur, :idUser, :idMusic)'
    );
    return $requete->execute([':valeur' => $valeur, ':idUser' => $idUser, ':idMusic' => $idMusic]);
}
