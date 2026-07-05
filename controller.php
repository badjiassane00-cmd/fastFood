<?php
require_once 'services.php';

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

function gererPasserCommande():void{
    $telephone=readline('Veuillez saisir votre telephone (client) : ');
    $indexClient=trouverIndexClientParTelephone($telephone);

    if($indexClient==-1){
        echo "Client introuvable\n";
        return;
    }

    afficherPlats();

    $platsSelectionnes=[];
    $continuer='oui';

    while($continuer=='oui'){
        $indexPlat=(int)readline('Veuillez saisir l\'index du plat a ajouter : ');
        $quantite=(int)readline('Veuillez saisir la quantite : ');
        $platsSelectionnes[]=['indexPlat'=>$indexPlat,'quantite'=>$quantite];
        $continuer=readline('Ajouter un autre plat ? (oui/non) : ');
    }

    $resultat=passerCommandeService($indexClient,$platsSelectionnes);
    echo $resultat['message']."\n";
}

function gererPayerCommande():void{
    afficherCommandesParStatut('En attente');
    $indexCommande=(int)readline('Veuillez saisir l\'index de la commande a payer : ');
    $numeroCarte=readline('Veuillez saisir le numero de carte (16 chiffres) : ');

    $resultat=payerCommandeService($indexCommande,$numeroCarte);
    echo $resultat['message']."\n";
}

function gererValiderCommande():void{
    afficherCommandesParStatut('Payee');
    $indexCommande=(int)readline('Veuillez saisir l\'index de la commande a valider : ');
    $confirmation=readline('Confirmez-vous le lancement de la preparation ? (oui/non) : ');

    if($confirmation!='oui'){
        echo "Validation abandonnee\n";
        return;
    }

    $resultat=validerCommandeEntranteService($indexCommande);
    echo $resultat['message']."\n";
}

function gererAssignerLivreur():void{
    afficherCommandesParStatut('En preparation');
    $indexCommande=(int)readline('Veuillez saisir l\'index de la commande a expedier : ');
    $indexLivreurs=afficherLivreursDisponibles();

    if(count($indexLivreurs)==0){
        echo "Aucun livreur disponible\n";
        return;
    }

    $indexLivreur=(int)readline('Veuillez saisir l\'index du livreur choisi : ');
    $resultat=assignerLivreurService($indexCommande,$indexLivreur);
    echo $resultat['message']."\n";
}
?>