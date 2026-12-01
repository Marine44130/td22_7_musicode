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

