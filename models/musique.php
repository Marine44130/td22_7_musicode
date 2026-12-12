<?php
require_once __DIR__ . '/database.php';

function listerMusiques(): array
{
    $requete = getDatabaseConnection()->query(
        'SELECT M.IdMusic AS id, M.Titre AS titre, M.Auteur AS auteur, M.Duree AS duree, MIN(A.Nom) AS album
         FROM MUSIQUE M
         LEFT JOIN RASSEMBLER R ON R.IdMusic = M.IdMusic
         LEFT JOIN ALBUM A ON A.IdAlbum = R.IdAlbum
         GROUP BY M.IdMusic, M.Titre, M.Auteur, M.Duree
         ORDER BY M.Titre'
    );
    return $requete->fetchAll();
}

function trouverMusique(int $idMusic): array|false
{
    $requete = getDatabaseConnection()->prepare(
        'SELECT M.IdMusic AS id, M.Titre AS titre, M.Auteur AS auteur, M.Duree AS duree, MIN(A.Nom) AS album
         FROM MUSIQUE M
         LEFT JOIN RASSEMBLER R ON R.IdMusic = M.IdMusic
         LEFT JOIN ALBUM A ON A.IdAlbum = R.IdAlbum
         WHERE M.IdMusic = :idMusic
         GROUP BY M.IdMusic, M.Titre, M.Auteur, M.Duree'
    );
    $requete->execute([':idMusic' => $idMusic]);
    return $requete->fetch();
}

function trouverOuCreerAlbum(string $nom, string $auteur): int
{
    $bdd = getDatabaseConnection();
    $requete = $bdd->prepare('SELECT IdAlbum FROM ALBUM WHERE Nom = :nom AND Auteur = :auteur');
    $requete->execute([':nom' => $nom, ':auteur' => $auteur]);
    $idAlbum = $requete->fetchColumn();

    if ($idAlbum !== false) {
        return (int) $idAlbum;
    }

    $requete = $bdd->prepare('INSERT INTO ALBUM (Nom, Auteur) VALUES (:nom, :auteur)');
    $requete->execute([':nom' => $nom, ':auteur' => $auteur]);
    return (int) $bdd->lastInsertId();
}

function ajouterMusique(string $titre, string $auteur, int $duree, ?string $album): int
{
    $bdd = getDatabaseConnection();
    $bdd->beginTransaction();
    try {
        $requete = $bdd->prepare(
            'INSERT INTO MUSIQUE (Titre, Auteur, Duree)
             VALUES (:titre, :auteur, :duree)'
        );
        $requete->execute([':titre' => $titre, ':auteur' => $auteur, ':duree' => $duree]);
        $idMusic = (int) $bdd->lastInsertId();

        if ($album !== null) {
            $idAlbum = trouverOuCreerAlbum($album, $auteur);
            $requete = $bdd->prepare('INSERT INTO RASSEMBLER (IdMusic, IdAlbum) VALUES (:idMusic, :idAlbum)');
            $requete->execute([':idMusic' => $idMusic, ':idAlbum' => $idAlbum]);
        }

        $bdd->commit();
        return $idMusic;
    } catch (PDOException $e) {
        $bdd->rollBack();
        throw $e;
    }
}

function formaterDuree(int $secondes): string
{
    return sprintf('%02d:%02d', intdiv($secondes, 60), $secondes % 60);
}
