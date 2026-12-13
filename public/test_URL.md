# Tests des URL – Musicode

Site testé : <https://td22-7-musicode-2026.78-232-40-68.sslip.io>

Les captures sont dans le dossier [`captures-tests/`](captures-tests/), numérotées dans l'ordre des tests.

## Sommaire

1. [Sans compte](#1-sans-compte)
2. [Inscription](#2-inscription)
3. [Déconnexion et connexion](#3-déconnexion-et-connexion)
4. [Catalogue et bibliothèque](#4-catalogue-et-bibliothèque)
5. [Ajout d'une musique au catalogue](#5-ajout-dune-musique-au-catalogue)
6. [Mon compte](#6-mon-compte)
7. [Plusieurs comptes](#7-plusieurs-comptes)
8. [Accès interdits](#8-accès-interdits)

---

## 1. Sans compte

### 1.1 Accueil, catalogue et fiche d'une musique

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/>
- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics>
- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics/1>

![Fiche d'une musique consultée sans compte](captures-tests/01-fiche-musique-sans-compte.png)

### 1.2 Musique qui n'existe pas

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics/9999>

Résultat : retour au catalogue avec le message « Cette musique n'existe pas ».

![Message « Cette musique n'existe pas »](captures-tests/02-musique-inexistante.png)

### 1.3 Erreur 404 (page introuvable)

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/404>
- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics/abc>

![Page 404](captures-tests/03-page-404.png)

### 1.4 Redirection vers la connexion pour une page réservée

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/library>

Résultat : redirection vers la page de connexion.

![Redirection vers la connexion en accédant à /library sans compte](captures-tests/04-bibliotheque-sans-compte.png)

---

## 2. Inscription

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/register>

### 2.1 Page d'inscription

![Page d'inscription](captures-tests/05-inscription.png)

### 2.2 Adresse e-mail invalide

![Erreur : adresse e-mail invalide](captures-tests/06-inscription-email-invalide.png)

### 2.3 Mot de passe trop court

![Erreur : mot de passe invalide](captures-tests/07-inscription-mot-de-passe-invalide.png)

### 2.4 Adresse e-mail déjà utilisée

![Erreur : adresse e-mail déjà utilisée](captures-tests/08-inscription-email-deja-utilise.png)

### 2.5 Mots de passe différents

![Erreur : les mots de passe ne correspondent pas](captures-tests/09-inscription-mots-de-passe-differents.png)

### 2.6 Inscription réussie : message de bienvenue

![Message de bienvenue après l'inscription](captures-tests/10-inscription-bienvenue.png)

---

## 3. Déconnexion et connexion

### 3.1 Déconnexion

Le bouton « Déconnexion » ramène à la page de connexion et ferme la session.

![Retour à la page de connexion après la déconnexion](captures-tests/11-deconnexion.png)

### 3.2 Identifiants incorrects

![Erreur : e-mail ou mot de passe incorrect](captures-tests/12-connexion-identifiants-incorrects.png)

### 3.3 Connexion réussie : message de bienvenue

![Message de bienvenue après la connexion](captures-tests/13-connexion-bienvenue.png)

### 3.4 Redirection quand on est déjà connecté

Une fois connecté, ces URL :

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/login>
- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/register>

redirigent vers <https://td22-7-musicode-2026.78-232-40-68.sslip.io/library>.

![Redirection vers la bibliothèque quand on est déjà connecté](captures-tests/14-redirection-si-connecte.png)

---

## 4. Catalogue et bibliothèque

### 4.1 Catalogue

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics>

![Catalogue des musiques](captures-tests/15-catalogue-connecte.png)

> ⚠️ Cette capture est identique à la précédente (bibliothèque vide) : à refaire sur la page du catalogue.

### 4.2 Fiche d'une musique (connecté)

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics/4>

![Fiche d'une musique en étant connecté](captures-tests/16-fiche-musique-connecte.png)

### 4.3 Ajouter à la bibliothèque depuis la fiche

![Ajout à la bibliothèque depuis la fiche](captures-tests/17-ajout-bibliotheque-depuis-fiche.png)

### 4.4 Ajouter à la bibliothèque depuis le catalogue

![Ajout à la bibliothèque depuis le catalogue](captures-tests/18-ajout-bibliotheque-depuis-catalogue.png)

### 4.5 Noter une musique (0 à 5)

![Note enregistrée](captures-tests/19-noter-musique.png)

### 4.6 Retirer de la bibliothèque

![Musique retirée de la bibliothèque](captures-tests/20-retirer-de-la-bibliotheque.png)

---

## 5. Ajout d'une musique au catalogue

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics/add>

### 5.1 Formulaire d'ajout

![Formulaire d'ajout d'une musique](captures-tests/21-ajout-musique-formulaire.png)

### 5.2 Redirection vers la fiche de la nouvelle musique

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/musics/72>

![Fiche de la musique ajoutée](captures-tests/22-ajout-musique-redirection.png)

### 5.3 Champs obligatoires et durée valide

![Erreurs : champs obligatoires et durée invalide](captures-tests/23-ajout-musique-champs-obligatoires.png)

---

## 6. Mon compte

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/account>

### 6.1 Informations du compte

![Page « Mon compte »](captures-tests/24-mon-compte.png)

### 6.2 Mots de passe différents

![Erreur : les nouveaux mots de passe ne correspondent pas](captures-tests/25-mon-compte-mots-de-passe-differents.png)

### 6.3 Changement de mot de passe

![Mot de passe modifié](captures-tests/26-changement-mot-de-passe.png)

---

## 7. Plusieurs comptes

Deux utilisateurs connectés en même temps, chacun avec sa propre bibliothèque et ses propres notes.

![Deux comptes connectés en même temps avec des bibliothèques différentes](captures-tests/27-multi-comptes.png)

---

## 8. Accès interdits

Les fichiers internes du projet ne sont pas accessibles directement (erreur 403 Forbidden).

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/config/routes.php>

![Accès interdit à config/routes.php](captures-tests/28-acces-interdit-config.png)

- <https://td22-7-musicode-2026.78-232-40-68.sslip.io/views/catalogue.php>

![Accès interdit à views/catalogue.php](captures-tests/29-acces-interdit-views.png)
