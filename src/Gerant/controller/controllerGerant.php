<?php
require_once __DIR__.'/../services/servicesGerant.php';
require_once __DIR__.'/../../commun/affichage/affichage.php';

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