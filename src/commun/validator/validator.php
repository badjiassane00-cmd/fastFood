<?php
require_once __DIR__.'/../model/model.php';

function estChaineVide(string $valeur):bool{}

function indexPlatValide(int $indexPlat):bool{}

function platEstDisponible(int $indexPlat):bool{}

function quantiteValide(int $quantite):bool{}

function indexCommandeValide(int $indexCommande):bool{}

function commandeEstEnAttente(int $indexCommande):bool{}

function commandeEstPayee(int $indexCommande):bool{}

function commandeEstEnPreparation(int $indexCommande):bool{}

function numeroCarteValide(string $numeroCarte):bool{}

function indexLivreurValide(int $indexLivreur):bool{}

function livreurEstDisponible(int $indexLivreur):bool{}
?>