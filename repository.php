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

function ajouterClient(array $newClient):void{
    global $clients;
    $clients[]=$newClient;
}

function ajouterPlat(array $newPlat):void{
    global $plats;
    $plats[]=$newPlat;
}

function ajouterCommande(array $newCommande):int{
    global $commandes;
    $commandes[]=$newCommande;
    return count($commandes)-1;
}

function ajouterPaiement(array $newPaiement):void{
    global $paiements;
    $paiements[]=$newPaiement;
}

function ajouterLivreur(array $newLivreur):void{
    global $livreurs;
    $livreurs[]=$newLivreur;
}

function ajouterNotification(array $newNotification):void{
    global $notifications;
    $notifications[]=$newNotification;
}

function trouverIndexClientParTelephone(string $telephone):int{
    global $clients;

    foreach($clients as $index=>$client){
        if($client['telephone']==$telephone){
            return $index;
        }
    }

    return -1;
}

function ajouterLigneCommande(int $indexCommande,int $indexPlat,int $quantite):void{
    global $commandes;
    $commandes[$indexCommande]['lignes'][]=['platIndex'=>$indexPlat,'quantite'=>$quantite];
}

function mettreAJourMontantTotalCommande(int $indexCommande,float $montant):void{
    global $commandes;
    $commandes[$indexCommande]['montantTotal']=$montant;
}

function mettreAJourStatutCommande(int $indexCommande,string $statut):void{
    global $commandes;
    $commandes[$indexCommande]['statut']=$statut;
}

function mettreAJourStatutLivreur(int $indexLivreur,string $statut):void{
    global $livreurs;
    $livreurs[$indexLivreur]['statut']=$statut;
}

function affecterLivreurCommande(int $indexCommande,int $indexLivreur):void{
    global $commandes;
    $commandes[$indexCommande]['livreurIndex']=$indexLivreur;
}

function trouverIndexCommandesParStatut(string $statut):array{
    global $commandes;
    $resultat=[];

    foreach($commandes as $index=>$commande){
        if($commande['statut']==$statut){
            $resultat[]=$index;
        }
    }

    return $resultat;
}

function trouverIndexLivreursDisponibles():array{
    global $livreurs;
    $resultat=[];

    foreach($livreurs as $index=>$livreur){
        if($livreur['statut']=='Disponible'){
            $resultat[]=$index;
        }
    }

    return $resultat;
}

function getPlats():array{
    global $plats;
    return $plats;
}

function getPlat(int $indexPlat):array{
    global $plats;
    return $plats[$indexPlat];
}

function getCommandes():array{
    global $commandes;
    return $commandes;
}

function getCommande(int $indexCommande):array{
    global $commandes;
    return $commandes[$indexCommande];
}

function getLivreurs():array{
    global $livreurs;
    return $livreurs;
}

function getNotifications():array{
    global $notifications;
    return $notifications;
}
?>