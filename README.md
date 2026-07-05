# Systeme de Gestion de Commandes - Fast-Food

Application CLI en PHP procedural, meme architecture en couches que
le projet Wallet (Partie A) : repository / validator / services / controller.
Les fichiers services et controller sont separes par acteur (Client / Gerant).

## Fichiers

- repository.php       : donnees globales (tableaux) + acces aux donnees (commun)
- validator.php        : fonctions de validation, regles de gestion (commun)
- affichage.php         : fonctions d'affichage partagees entre Client et Gerant
- servicesClient.php    : logique metier des scenarios 1 et 2 (Client)
- servicesGerant.php    : logique metier des scenarios 3 et 4 (Gerant)
- controllerClient.php  : saisie/affichage CLI des actions du Client
- controllerGerant.php  : saisie/affichage CLI des actions du Gerant
- index.php             : menu principal, point d'entree

## Correspondance avec les diagrammes de sequence

| Scenario | Acteur | Fichier controller | Fonction service |
|---|---|---|---|
| 1 - Passer une commande | Client | controllerClient.php | passerCommandeService() |
| 2 - Payer une commande en ligne | Client | controllerClient.php | payerCommandeService() |
| 3 - Valider une commande entrante | Gerant | controllerGerant.php | validerCommandeEntranteService() |
| 4 - Assigner un livreur | Gerant | controllerGerant.php | assignerLivreurService() |

## Lancer le projet

```
php index.php
```
