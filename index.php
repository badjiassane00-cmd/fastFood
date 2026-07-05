<?php
require_once __DIR__.'/src/Client/controller/controllerClient.php';
require_once __DIR__.'/src/Gerant/controller/controllerGerant.php';

function afficherMenu():void{
    echo "\n** Systeme de Gestion de Commandes - Fast-Food **\n";
    echo "1 - Passer une commande (client)\n";
    echo "2 - Payer une commande en ligne (client)\n";
    echo "3 - Valider une commande entrante (gerant)\n";
    echo "4 - Assigner un livreur (gerant)\n";
    echo "0 - Quitter\n";
}

$choix=-1;

while($choix!=0){
    afficherMenu();
    $choix=readline('Veuillez faire un choix : ');

    if($choix==1){
        gererPasserCommande();
    }elseif($choix==2){
        gererPayerCommande();
    }elseif($choix==3){
        gererValiderCommande();
    }elseif($choix==4){
        gererAssignerLivreur();
    }elseif($choix==0){
        echo "Merci et a bientot\n";
    }else{
        echo "Choix invalide, veuillez reessayer\n";
    }
}
?>