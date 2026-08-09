<?php

require_once dirname(__DIR__)."/database.php";

function getAllVentes(){
$connexion=getConnexion();
$sql="SELECT v.id,
v.dateVente,
v.montantTotal,
v.montantVerse,
c.nom,
c.prenom,
c.telephone,
CASE
WHEN montantVerse >= montantTotal THEN 'COMPTANT (' || m.nomMode || ')'
WHEN montantVerse = 0 THEN 'CRÉDIT TOTAL'
ELSE 'AVANCE (CREDIT)'
END AS REGLEMENT
FROM ventes v
INNER JOIN clients c ON v.client_id = c.id
INNER JOIN modesPaiement m ON v.modePaiement_id = m.id
ORDER BY v.dateVente DESC
";
$datas = query($connexion, $sql, false);

$connexion = null;

return $datas;
}

function getLignesVente(int $venteId): array {
    $connexion = getConnexion();
    $sql = "SELECT lv.quantite, lv.prixUnitaire, p.libelle,
                   (lv.quantite * lv.prixUnitaire) AS soustotal
            FROM ligneVente lv
            INNER JOIN produits p ON lv.produit_id = p.id
            WHERE lv.vente_id = :vente_id
            ORDER BY lv.id";
    $datas = executeQuery($connexion, $sql, ['vente_id' => $venteId], false);
    $connexion = null;
    return $datas;
}

function getAllModesPaiement(): array {
    $connexion = getConnexion();
    $datas = query($connexion, "SELECT id, nomMode FROM modesPaiement ORDER BY id", false);
    $connexion = null;
    return $datas;
}

function getStatsVentes(): array {
    $connexion = getConnexion();

    $sqlCa = "SELECT
        (SELECT COALESCE(SUM(v.montantVerse),0) FROM ventes v
            WHERE NOT EXISTS (SELECT 1 FROM dettes d WHERE d.vente_id = v.id))
        +
        (SELECT COALESCE(SUM(montantVerse),0) FROM paiements)
        AS ca_encaisse";
    $ca = query($connexion, $sqlCa)['ca_encaisse'];

    $sqlEncours = "SELECT
        COALESCE((SELECT SUM(montantInitial) FROM dettes),0)
        -
        COALESCE((SELECT SUM(montantVerse) FROM paiements),0)
        AS encours";
    $encours = query($connexion, $sqlEncours)['encours'];

    $sqlCount = "SELECT COUNT(*) AS total FROM ventes";
    $count = query($connexion, $sqlCount)['total'];

    $connexion = null;

    return [
        'ca_encaisse' => (float) $ca,
        'encours' => (float) $encours,
        'nombre_ventes' => (int) $count
    ];
}

/**
 * Enregistre une vente complete : ligne d'entete, lignes de vente, decrement du stock,
 * et creation automatique d'une dette (+ paiement initial si avance) si montantVerse < montantTotal.
 * $lignes = [['produit_id' => int, 'quantite' => int, 'prix' => float], ...]
 */
function createVente(int $clientId, int $modePaiementId, array $lignes, float $montantVerse): int {
    $connexion = getConnexion();

    try {
        $connexion->beginTransaction();

        $montantTotal = 0;
        foreach ($lignes as $l) {
            $montantTotal += $l['quantite'] * $l['prix'];
        }

        $sqlVente = "INSERT INTO ventes (client_id, modePaiement_id, montantTotal, montantVerse)
                     VALUES (:client_id, :mode_id, :total, :verse)
                     RETURNING id";
        $statement = $connexion->prepare($sqlVente);
        $statement->execute([
            'client_id' => $clientId,
            'mode_id' => $modePaiementId,
            'total' => $montantTotal,
            'verse' => $montantVerse
        ]);
        $venteId = $statement->fetch()['id'];

        $sqlLigne = "INSERT INTO ligneVente (vente_id, produit_id, quantite, prixUnitaire)
                     VALUES (:vente_id, :produit_id, :qte, :prix)";
        $sqlStock = "UPDATE produits SET qteStock = qteStock - :qte WHERE id = :produit_id";

        foreach ($lignes as $l) {
            $stmt = $connexion->prepare($sqlLigne);
            $stmt->execute([
                'vente_id' => $venteId,
                'produit_id' => $l['produit_id'],
                'qte' => $l['quantite'],
                'prix' => $l['prix']
            ]);
            $stmtStock = $connexion->prepare($sqlStock);
            $stmtStock->execute([
                'qte' => $l['quantite'],
                'produit_id' => $l['produit_id']
            ]);
        }

        if ($montantVerse < $montantTotal) {
            $sqlDette = "INSERT INTO dettes (vente_id, montantInitial, statut_id)
                         VALUES (:vente_id, :montant,
                                (SELECT id FROM statutsDette WHERE nom = 'NON SOLDEE'))
                         RETURNING id";
            $stmtDette = $connexion->prepare($sqlDette);
            $stmtDette->execute([
                'vente_id' => $venteId,
                'montant' => $montantTotal
            ]);
            $detteId = $stmtDette->fetch()['id'];

            if ($montantVerse > 0) {
                $sqlPaiement = "INSERT INTO paiements (dette_id, montantVerse, modePaiement_id)
                                 VALUES (:dette_id, :montant, :mode_id)";
                $stmtPaiement = $connexion->prepare($sqlPaiement);
                $stmtPaiement->execute([
                    'dette_id' => $detteId,
                    'montant' => $montantVerse,
                    'mode_id' => $modePaiementId
                ]);
            }
        }

        $connexion->commit();
        return $venteId;

    } catch (Exception $e) {
        $connexion->rollBack();
        throw $e;
    } finally {
        $connexion = null;
    }
}
