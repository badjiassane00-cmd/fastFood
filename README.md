# Systeme de Gestion de Commandes - Fast-Food

Application CLI en PHP procedural, meme architecture en couches que
le projet Wallet (Partie A) : repository / validator / services / controller.

## Fichiers

- repository.php  : donnees globales (tableaux) + acces aux donnees
- validator.php   : fonctions de validation (regles de gestion)
- services.php    : logique metier des 4 scenarios
- controller.php  : saisie et affichage en ligne de commande
- index.php       : menu principal, point d'entree

## Correspondance avec les diagrammes de sequence

| Scenario | Fonction service |
|---|---|
| 1 - Passer une commande | passerCommandeService() |
| 2 - Payer une commande en ligne | payerCommandeService() |
| 3 - Valider une commande entrante | validerCommandeEntranteService() |
| 4 - Assigner un livreur | assignerLivreurService() |

## Lancer le projet

```
php index.php
```
