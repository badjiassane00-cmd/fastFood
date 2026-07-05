<?php
require_once __DIR__.'/../repository/repository.php';

function estChaineVide(string $valeur):bool{
    return trim($valeur)=='';
}

function indexPlatValide(int $indexPlat):bool{
    global $plats;
    return isset($plats[$indexPlat]);
}

function platEstDisponible(int $indexPlat):bool{
    global $plats;
    return $plats[$indexPlat]['disponible']==true;
}

function quantiteValide(int $quantite):bool{
    return $quantite>0;
}

function indexCommandeValide(int $indexCommande):bool{
    global $commandes;
    return isset($commandes[$indexCommande]);
}

function commandeEstEnAttente(int $indexCommande):bool{
    global $commandes;
    return $commandes[$indexCommande]['statut']=='En attente';
}

function commandeEstPayee(int $indexCommande):bool{
    global $commandes;
    return $commandes[$indexCommande]['statut']=='Payee';
}

function commandeEstEnPreparation(int $indexCommande):bool{
    global $commandes;
    return $commandes[$indexCommande]['statut']=='En preparation';
}

function numeroCarteValide(string $numeroCarte):bool{
    if(estChaineVide($numeroCarte)){
        return false;
    }

    return strlen($numeroCarte)==16;
}

function indexLivreurValide(int $indexLivreur):bool{
    global $livreurs;
    return isset($livreurs[$indexLivreur]);
}

function livreurEstDisponible(int $indexLivreur):bool{
    global $livreurs;
    return $livreurs[$indexLivreur]['statut']=='Disponible';
}
?>