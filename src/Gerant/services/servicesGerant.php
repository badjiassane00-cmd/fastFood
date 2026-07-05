<?php
require_once __DIR__.'/../../commun/repository/repository.php';
require_once __DIR__.'/../../commun/validator/validator.php';

function validerCommandeEntranteService(int $indexCommande):array{
    if(!indexCommandeValide($indexCommande)){
        return ['success'=>false,'message'=>'Commande introuvable'];
    }

    if(!commandeEstPayee($indexCommande)){
        return ['success'=>false,'message'=>'Cette commande n\'est pas au statut Payee'];
    }

    mettreAJourStatutCommande($indexCommande,'En preparation');

    ajouterNotification([
        'type'=>'Email',
        'message'=>'Votre commande est en preparation',
        'dateEnvoi'=>date('Y-m-d H:i:s')
    ]);

    return ['success'=>true,'message'=>'Commande en preparation, client notifie'];
}

function assignerLivreurService(int $indexCommande,int $indexLivreur):array{
    if(!indexCommandeValide($indexCommande)){
        return ['success'=>false,'message'=>'Commande introuvable'];
    }

    if(!commandeEstEnPreparation($indexCommande)){
        return ['success'=>false,'message'=>'Cette commande n\'est pas prete a etre expediee'];
    }

    if(!indexLivreurValide($indexLivreur)){
        return ['success'=>false,'message'=>'Livreur introuvable'];
    }

    if(!livreurEstDisponible($indexLivreur)){
        return ['success'=>false,'message'=>'Ce livreur n\'est plus disponible'];
    }

    mettreAJourStatutCommande($indexCommande,'En livraison');
    mettreAJourStatutLivreur($indexLivreur,'Occupe');
    affecterLivreurCommande($indexCommande,$indexLivreur);

    ajouterNotification([
        'type'=>'SMS',
        'message'=>'Une nouvelle livraison vous a ete assignee',
        'dateEnvoi'=>date('Y-m-d H:i:s')
    ]);

    return ['success'=>true,'message'=>'Livreur assigne, statut En livraison'];
}
?>