# Systeme de Gestion de Commandes - Fast-Food

Application CLI en PHP procedural, meme architecture en couches que
le projet Wallet (Partie A) : repository / validator / services / controller.
Organisation en dossiers : un dossier par acteur (Client, Gerant), et a
l'interieur, un sous-dossier par categorie de fichier (controller, services).
Ce qui n'appartient a aucun acteur (donnees, regles de validation, affichage
partage) est regroupe dans commun/.

## Arborescence

```
index.php
src/
├── commun/
│   ├── repository/repository.php   : donnees globales + acces aux donnees
│   ├── validator/validator.php     : regles de validation
│   └── affichage/affichage.php     : affichage partage (menu, listes)
├── Client/
│   ├── controller/controllerClient.php   : saisie/affichage - Client
│   └── services/servicesClient.php       : logique metier - Client
└── Gerant/
    ├── controller/controllerGerant.php   : saisie/affichage - Gerant
    └── services/servicesGerant.php       : logique metier - Gerant
docs/
├── maquettes/    : esquisses terminal des 4 scenarios
└── sequences/    : diagrammes de sequence bases sur les fichiers reels
```

## Correspondance avec les diagrammes de sequence

| Scenario | Acteur | Controller | Service |
|---|---|---|---|
| 1 - Passer une commande | Client | src/Client/controller/controllerClient.php | passerCommandeService() |
| 2 - Payer une commande en ligne | Client | src/Client/controller/controllerClient.php | payerCommandeService() |
| 3 - Valider une commande entrante | Gerant | src/Gerant/controller/controllerGerant.php | validerCommandeEntranteService() |
| 4 - Assigner un livreur | Gerant | src/Gerant/controller/controllerGerant.php | assignerLivreurService() |

## Lancer le projet

```
php index.php
```
