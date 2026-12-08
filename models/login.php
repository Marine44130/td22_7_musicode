<?php
public function trouverMdpParLogin(string $email)
    {
        $bdd = getDatabaseConnection();

        $sql = 'SELECT IdUser, Pseudo, Email, Mdp
                FROM UTILISATEUR
                WHERE Email = :email';
        $user_query = $bdd->prepare($sql);
        $user_query_return = $user_query -> execute([':email'=> $email]);

        $mdp = $user_query_return->fetchColumn();
        return $mdp;
    }

public function inscription(string $pseudo, string $email, string $mdp)
    {
        $bdd = getDatabaseConnection();

        $sql = 'INSERT INTO UTILISATEUR (Pseudo, Email, Mdp)
                VALUES (:pseudo, :email, :mdp)';
        $user_query = $bdd->prepare($sql);
        $user_query_return = $user_query -> execute([':pseudo'=> $pseudo, ':email'=> $email, ':mdp'=> $mdp]);

        return $user_query_return;
    }

public function verifierUserExiste(string $email)
    {
        $bdd = getDatabaseConnection();

        $sql = 'SELECT COUNT(*) FROM UTILISATEUR WHERE Email = :email';
        $user_query = $bdd->prepare($sql);
        $user_query_return = $user_query -> execute([':email'=> $email]);

        $count = $user_query_return->fetchColumn();
        return $count > 0;
    }