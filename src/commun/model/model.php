<?php
$clients=[
    0=>['nom'=>'Sarr','prenom'=>'Aida','email'=>'aida.sarr@mail.sn','telephone'=>'761234567','adresse'=>'Almadies, Dakar']
];

$plats=[
    0=>['nom'=>'Burger Classic','prix'=>2500,'description'=>'Steak, cheddar, salade','disponible'=>true],
    1=>['nom'=>'Menu Poulet','prix'=>3000,'description'=>'Poulet frit, frites, soda','disponible'=>true],
    2=>['nom'=>'Tacos Mixte','prix'=>2000,'description'=>'Boeuf, poulet, sauce fromagere','disponible'=>false]
];

$commandes=[];

$paiements=[];

$livreurs=[
    0=>['nom'=>'Ibrahima Fall','telephone'=>'770001122','statut'=>'Disponible'],
    1=>['nom'=>'Cheikh Ba','telephone'=>'781112233','statut'=>'Disponible']
];

$notifications=[];

function ajouterClient(array $newClient):void{}

function ajouterPlat(array $newPlat):void{}

function ajouterCommande(array $newCommande):int{}

function ajouterPaiement(array $newPaiement):void{}

function ajouterLivreur(array $newLivreur):void{}

function ajouterNotification(array $newNotification):void{}

function trouverIndexClientParTelephone(string $telephone):int{}

function ajouterLigneCommande(int $indexCommande,int $indexPlat,int $quantite):void{}

function mettreAJourMontantTotalCommande(int $indexCommande,float $montant):void{}

function mettreAJourStatutCommande(int $indexCommande,string $statut):void{}

function mettreAJourStatutLivreur(int $indexLivreur,string $statut):void{}

function affecterLivreurCommande(int $indexCommande,int $indexLivreur):void{
    global $commandes;
    $commandes[$indexCommande]['livreurIndex']=$indexLivreur;
}

function trouverIndexCommandesParStatut(string $statut):array{}

function trouverIndexLivreursDisponibles():array{}

function getPlats():array{}

function getPlat(int $indexPlat):array{}

function getCommandes():array{}

function getCommande(int $indexCommande):array{}

function getLivreurs():array{}

function getNotifications():array{}
?>