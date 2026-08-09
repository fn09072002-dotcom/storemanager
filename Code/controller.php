<?php
require_once __DIR__ . '/models/clientModel.php';
require_once __DIR__ . '/models/produitModel.php';
require_once __DIR__ . '/models/venteModel.php';
require_once __DIR__ . '/models/detteModel.php';

function afficherVentes() {
    $clients = getAllClients();
    $produits = getAllProduits();
    $ventes = getAllVentes();
    $modesPaiement = getAllModesPaiement();
    $stats = getStatsVentes();

    foreach ($ventes as &$v) {
        $v['lignes'] = getLignesVente($v['id']);
    }
    unset($v);

    require_once __DIR__ . '/view/ventes.php';
}

function enregistrerVente() {
    try {
        $clientId = (int) ($_POST['client_id'] ?? 0);
        $modePaiementId = (int) ($_POST['mode_paiement_id'] ?? 0);
        $montantVerse = (float) ($_POST['montant_verse'] ?? 0);
        $lignesJson = $_POST['lignes'] ?? '[]';
        $lignes = json_decode($lignesJson, true);

        if ($clientId <= 0 || $modePaiementId <= 0 || empty($lignes)) {
            throw new Exception('Client, mode de règlement et au moins un article sont requis.');
        }

        createVente($clientId, $modePaiementId, $lignes, $montantVerse);

        header('Location: /?vente=ok');
        exit;
    } catch (Exception $e) {
        header('Location: /?vente=erreur&msg=' . urlencode($e->getMessage()));
        exit;
    }
}

function afficherDettes() {
    $dettes = getAllDettes();
    $modesPaiement = getAllModesPaiement();
    $stats = getStatsDettes();

    foreach ($dettes as &$d) {
        $d['paiements'] = getPaiementsDette($d['id']);
    }
    unset($d);

    require_once __DIR__ . '/view/dettes.php';
}

function enregistrerPaiement() {
    try {
        $detteId = (int) ($_POST['dette_id'] ?? 0);
        $montant = (float) ($_POST['montant'] ?? 0);
        $modePaiementId = (int) ($_POST['mode_paiement_id'] ?? 0);

        if ($detteId <= 0 || $montant <= 0 || $modePaiementId <= 0) {
            throw new Exception('Dette, montant et mode de paiement sont requis.');
        }

        createPaiement($detteId, $montant, $modePaiementId);

        header('Location: /dettes?paiement=ok');
        exit;
    } catch (Exception $e) {
        header('Location: /dettes?paiement=erreur&msg=' . urlencode($e->getMessage()));
        exit;
    }
}
