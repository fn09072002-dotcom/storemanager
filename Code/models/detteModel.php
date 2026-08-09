<?php

require_once dirname(__DIR__)."/database.php";

function getAllDettes(): array {
    $connexion = getConnexion();
    $sql = "SELECT
                d.id,
                d.vente_id,
                d.dateCreation,
                d.montantInitial,
                c.nom,
                c.prenom,
                c.telephone,
                COALESCE(SUM(p.montantVerse), 0) AS montantPaye,
                d.montantInitial - COALESCE(SUM(p.montantVerse), 0) AS resteDu,
                s.nom AS statut
            FROM dettes d
            INNER JOIN ventes v ON d.vente_id = v.id
            INNER JOIN clients c ON v.client_id = c.id
            INNER JOIN statutsDette s ON d.statut_id = s.id
            LEFT JOIN paiements p ON p.dette_id = d.id
            GROUP BY d.id, d.vente_id, d.dateCreation, d.montantInitial, c.nom, c.prenom, c.telephone, s.nom
            ORDER BY d.dateCreation DESC";
    $datas = query($connexion, $sql, false);
    $connexion = null;
    return $datas;
}

function getPaiementsDette(int $detteId): array {
    $connexion = getConnexion();
    $sql = "SELECT p.datePaiement, p.montantVerse, m.nomMode
            FROM paiements p
            INNER JOIN modesPaiement m ON p.modePaiement_id = m.id
            WHERE p.dette_id = :dette_id
            ORDER BY p.datePaiement ASC";
    $datas = executeQuery($connexion, $sql, ['dette_id' => $detteId], false);
    $connexion = null;
    return $datas;
}

function getStatsDettes(): array {
    $connexion = getConnexion();

    $sqlCreances = "SELECT COALESCE(SUM(d.montantInitial),0) - COALESCE((
                        SELECT SUM(montantVerse) FROM paiements
                    ),0) AS creances
                    FROM dettes d";
    $creances = query($connexion, $sqlCreances)['creances'];

    $sqlDebiteurs = "SELECT COUNT(*) AS total FROM (
                        SELECT d.id, v.client_id,
                               d.montantInitial - COALESCE(SUM(p.montantVerse),0) AS reste
                        FROM dettes d
                        INNER JOIN ventes v ON d.vente_id = v.id
                        LEFT JOIN paiements p ON p.dette_id = d.id
                        GROUP BY d.id, v.client_id, d.montantInitial
                        HAVING d.montantInitial - COALESCE(SUM(p.montantVerse),0) > 0
                    ) t";
    $debiteurs = query($connexion, $sqlDebiteurs)['total'];

    $sqlRecouvrements = "SELECT COALESCE(SUM(montantVerse),0) AS total FROM paiements";
    $recouvrements = query($connexion, $sqlRecouvrements)['total'];

    $connexion = null;

    return [
        'creances' => (float) $creances,
        'debiteurs' => (int) $debiteurs,
        'recouvrements' => (float) $recouvrements
    ];
}

function createPaiement(int $detteId, float $montant, int $modePaiementId): void {
    $connexion = getConnexion();

    try {
        $connexion->beginTransaction();

        $sqlPaiement = "INSERT INTO paiements (dette_id, montantVerse, modePaiement_id)
                         VALUES (:dette_id, :montant, :mode_id)";
        $stmt = $connexion->prepare($sqlPaiement);
        $stmt->execute([
            'dette_id' => $detteId,
            'montant' => $montant,
            'mode_id' => $modePaiementId
        ]);

        $sqlReste = "SELECT d.montantInitial - COALESCE(SUM(p.montantVerse),0) AS reste
                     FROM dettes d
                     LEFT JOIN paiements p ON p.dette_id = d.id
                     WHERE d.id = :dette_id
                     GROUP BY d.montantInitial";
        $stmtReste = $connexion->prepare($sqlReste);
        $stmtReste->execute(['dette_id' => $detteId]);
        $reste = $stmtReste->fetch()['reste'];

        if ($reste <= 0) {
            $sqlStatut = "UPDATE dettes SET statut_id = (SELECT id FROM statutsDette WHERE nom = 'SOLDEE')
                          WHERE id = :dette_id";
            $stmtStatut = $connexion->prepare($sqlStatut);
            $stmtStatut->execute(['dette_id' => $detteId]);
        }

        $connexion->commit();
    } catch (Exception $e) {
        $connexion->rollBack();
        throw $e;
    } finally {
        $connexion = null;
    }
}
