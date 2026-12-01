<?php
public function trouverMdpParLogin(string $email)
    {
        $bdd = getDatabaseConnection();

        $sql = 'SELECT IdUser, Pseudo, Email, Mdp
                FROM UTILISATEUR
                WHERE Email = :email';
        $stmt = $bdd->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $mdp = $stmt->fetch(PDO::FETCH_ASSOC);
        return $mdp;
    }