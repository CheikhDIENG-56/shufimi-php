# Jeu Shifumi en PHP

## Description

Ce projet est un jeu de Shifumi (Pierre - Feuille - Ciseau) développé en PHP et jouable depuis le terminal.

L'utilisateur peut jouer contre le CPU, consulter l'historique des parties précédentes et afficher des statistiques détaillées.


## Fonctionnalités

### Menu principal
- Lancer une nouvelle partie
- Consulter l’historique des parties
- Voir les statistiques
- Quitter le jeu

### Nouvelle partie
- Choix entre pierre, feuille ou ciseau
- Possibilité d’annuler
- Résultat affiché (victoire, défaite, égalité)
- Possibilité de rejouer

### Historique
- Sauvegarde automatique dans un fichier JSON
- Affichage paginé (5 parties par page)
- Date, choix joueur, choix CPU et résultat

### Statistiques
- Nombre total de parties jouées
- Taux de victoire global
- Taux de victoire par main
- Main la plus gagnante
- Temps total passé à jouer


## Technologies utilisées

- PHP
- Terminal (Cmd)
- Fichiers JSON
- Manipulation de fichiers


## Lancement du projet

Dans le terminal :

php -f shifumi.php


Projet réalisé par Cheikh Dieng
B1 Informatique