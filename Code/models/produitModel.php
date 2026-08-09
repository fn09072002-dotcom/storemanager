<?php

require_once dirname(__DIR__)."/database.php";

function getAllProduits(){
$connexion=getConnexion();
$sql="SELECT id,libelle, prixUnitaire ,qteStock
FROM produits;               

";
$datas = query($connexion, $sql, false);

$connexion = null;

return $datas;
}
