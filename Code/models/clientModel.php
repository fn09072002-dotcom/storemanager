<?php

require_once dirname(__DIR__)."/database.php";

function getAllClients(){
$connexion=getConnexion();
$sql="SELECT c.id,
c.nom,
c.prenom,
c.telephone
FROM clients c
ORDER BY nom ASC;                

";
$datas = query($connexion, $sql, false);

$connexion = null;

return $datas;
}
