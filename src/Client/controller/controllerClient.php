<?php
require_once __DIR__.'/../services/servicesClient.php';
require_once __DIR__.'/../../commun/affichage/affichage.php';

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
?>