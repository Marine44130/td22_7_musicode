<?php
public function inscrire(string $pseudo, string $email, string $mdp)
    {
        if (!verifierUserExiste($email)) {
            inscription($pseudo, $email, $mdp);
        }
        else {
            throw new Exception("L'utilisateur avec l'email $email existe déjà.");
        }
    }

public function seConnecter(string $email, string $mdp)
    {
        if (verifierUserExiste($email)) {
            $mdpStocke = trouverMdpParLogin($email);
            if (password_verify($mdp, $mdpStocke)) {
                session_start();
                $_SESSION['email'] = $email;
                return true;
            } else {
                throw new Exception("Mot de passe incorrect.");
            }
        } else {
            throw new Exception("L'utilisateur avec l'email $email n'existe pas.");
        }
    }

public function seDeconnecter()
    {
        $_SESSION = [];
        session_destroy();
    }

public 