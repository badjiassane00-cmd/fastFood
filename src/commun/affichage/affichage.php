<?php
require_once __DIR__.'/../repository/repository.php';

function afficherPlats():void{
    $plats=getPlats();
    echo "\nMenu\n";

    foreach($plats as $index=>$plat){
        $statutPlat=$plat['disponible']?'Disponible':'Indisponible';
        echo 'Index : '.$index."\n";
        echo 'Nom : '.$plat['nom']."\n";
        echo 'Prix : '.$plat['prix']." F\n";
        echo 'Statut : '.$statutPlat."\n";
        echo "------------------------\n";
    }
}

function afficherCommandesParStatut(string $statut):array{
    $indexCommandes=trouverIndexCommandesParStatut($statut);
    echo "\nCommandes ($statut)\n";

    foreach($indexCommandes as $index){
        $commande=getCommande($index);
        echo 'Index : '.$index."\n";
        echo 'Montant total : '.$commande['montantTotal']." F\n";
        echo "------------------------\n";
    }

    return $indexCommandes;
}

function afficherLivreursDisponibles():array{
    $indexLivreurs=trouverIndexLivreursDisponibles();
    $livreurs=getLivreurs();
    echo "\nLivreurs disponibles\n";

    foreach($indexLivreurs as $index){
        $livreur=$livreurs[$index];
        echo 'Index : '.$index."\n";
        echo 'Nom : '.$livreur['nom']."\n";
        echo "------------------------\n";
    }

    return $indexLivreurs;
}
?>