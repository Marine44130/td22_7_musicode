<?php
public function trouverParLogin(string $email): ?array
    {
        return $this->ligne(
            'SELECT IdUser, Pseudo, Email, Mdp
            FROM UTILISATEUR
            WHERE Email = ?',
            [$email]
        );
    }