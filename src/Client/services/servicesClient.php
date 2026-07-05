<?php
require_once __DIR__.'/../../commun/repository/repository.php';
require_once __DIR__.'/../../commun/validator/validator.php';

function passerCommandeService(int $indexClient,array $platsSelectionnes):array{
    $indexCommande=ajouterCommande([
        'clientIndex'=>$indexClient,
        'date'=>date('Y-m-d'),
        'montantTotal'=>0,
        'statut'=>'En attente',
        'lignes'=>[],
        'livreurIndex'=>null
    ]);

    $montantTotal=0;
    $platsRefuses=0;

    foreach($platsSelectionnes as $selection){
        $indexPlat=$selection['indexPlat'];
        $quantite=$selection['quantite'];

        if(!indexPlatValide($indexPlat) || !platEstDisponible($indexPlat) || !quantiteValide($quantite)){
            $platsRefuses=$platsRefuses+1;
            continue;
        }

        ajouterLigneCommande($indexCommande,$indexPlat,$quantite);
        $plat=getPlat($indexPlat);
        $montantTotal=$montantTotal+($plat['prix']*$quantite);
    }

    mettreAJourMontantTotalCommande($indexCommande,$montantTotal);

    if($platsRefuses>0){
        return ['success'=>true,'message'=>'Commande enregistree avec '.$platsRefuses.' plat(s) indisponible(s) ignore(s), statut En attente','indexCommande'=>$indexCommande,'montantTotal'=>$montantTotal];
    }

    return ['success'=>true,'message'=>'Commande enregistree, statut En attente, montant total '.$montantTotal.' F','indexCommande'=>$indexCommande,'montantTotal'=>$montantTotal];
}

function payerCommandeService(int $indexCommande,string $numeroCarte):array{
    if(!indexCommandeValide($indexCommande)){
        return ['success'=>false,'message'=>'Commande introuvable'];
    }

    if(!commandeEstEnAttente($indexCommande)){
        return ['success'=>false,'message'=>'Cette commande ne peut plus etre payee'];
    }

    $commande=getCommande($indexCommande);

    if(!numeroCarteValide($numeroCarte)){
        ajouterPaiement(['commandeIndex'=>$indexCommande,'montant'=>0,'datePaiement'=>date('Y-m-d H:i:s'),'statut'=>'Refuse']);
        return ['success'=>false,'message'=>'Transaction refusee par le systeme bancaire'];
    }

    ajouterPaiement(['commandeIndex'=>$indexCommande,'montant'=>$commande['montantTotal'],'datePaiement'=>date('Y-m-d H:i:s'),'statut'=>'Valide']);
    mettreAJourStatutCommande($indexCommande,'Payee');

    return ['success'=>true,'message'=>'Transaction validee, recu genere, statut Payee'];
}
?>