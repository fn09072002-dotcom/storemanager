<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StoreManager Pro | Gestion Dettes</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #060913;
            --panel-bg: rgba(17, 24, 43, 0.45);
            --border-color: rgba(255, 255, 255, 0.08);
            --text-main: #f1f5f9;
            --text-muted: #64748b;
            --accent: #14b8a6;
            --success: #10b981;
            --danger: #f43f5e;
            --warning: #f59e0b;
            --font-family: 'Plus Jakarta Sans', sans-serif;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: var(--bg-color); color: var(--text-main); font-family: var(--font-family);
            min-height: 100vh; padding: 24px;
        }
        .app-container { max-width: 1500px; margin: 0 auto; }

        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(11, 17, 32, 0.6); border: 1px solid var(--border-color);
            padding: 16px 24px; border-radius: 16px; margin-bottom: 24px;
        }
        .nav-logo { font-size: 20px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
        .nav-links { display: flex; gap: 8px; }
        .nav-links a {
            color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 600;
            padding: 10px 16px; border-radius: 10px; transition: all 0.2s;
        }
        .nav-links a:hover { color: var(--text-main); }
        .nav-links a.active { background: rgba(20, 184, 166, 0.12); color: var(--accent); }

        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px; }
        .stat-card {
            background: rgba(17, 24, 43, 0.6); border: 1px solid var(--border-color);
            border-left: 3px solid var(--danger); border-radius: 16px; padding: 20px 24px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .stat-card.warning { border-left-color: var(--warning); }
        .stat-card.success { border-left-color: var(--success); }
        .stat-label { font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px; }
        .stat-value { font-size: 24px; font-weight: 800; }
        .stat-icon { font-size: 28px; }

        .panel-card {
            background: var(--panel-bg); border: 1px solid var(--border-color);
            border-radius: 24px; padding: 28px;
        }
        .panel-title {
            font-size: 17px; font-weight: 700; margin-bottom: 20px; border-left: 3px solid var(--accent);
            padding-left: 12px; display: flex; justify-content: space-between; align-items: center;
        }
        .search-input {
            background: rgba(255,255,255,0.03); border: 1px solid var(--border-color); border-radius: 10px;
            padding: 10px 16px; color: white; font-family: var(--font-family); font-size: 13px; outline: none;
            width: 260px;
        }

        .debt-table { width: 100%; border-collapse: collapse; text-align: left; }
        .debt-table th {
            color: var(--text-muted); font-size: 11px; font-weight: 700; text-transform: uppercase;
            padding-bottom: 12px; border-bottom: 1px solid var(--border-color);
        }
        .debt-table td { padding: 14px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.03); font-size: 13px; vertical-align: top; }

        .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .badge.non-soldee { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge.soldee { background: rgba(16, 185, 129, 0.1); color: var(--success); }

        .btn-quick-action {
            background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border-color); color: var(--text-main);
            border-radius: 8px; padding: 6px 12px; font-size: 11px; font-weight: 700; cursor: pointer; margin-right: 6px;
        }
        .btn-quick-action:hover { background: rgba(20, 184, 166, 0.1); border-color: var(--accent); color: var(--accent); }
        .btn-quick-action.remb { border-color: var(--warning); color: var(--warning); }

        .details-drawer {
            display: none;
            background: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.03);
            border-radius: 12px; padding: 18px; margin: 10px 0 20px 0;
        }
        .drawer-title { font-weight: 700; font-size: 13px; margin-bottom: 12px; }
        .reste-badge {
            display: inline-block; background: rgba(244, 63, 94, 0.1); color: var(--danger);
            padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; margin-bottom: 14px;
        }
        .shortcut-row { display: flex; gap: 10px; margin-bottom: 14px; }
        .shortcut-btn {
            background: rgba(20, 184, 166, 0.08); border: 1px solid var(--accent); color: var(--accent);
            border-radius: 8px; padding: 6px 12px; font-size: 11px; font-weight: 700; cursor: pointer;
        }
        .remb-form-row { display: grid; grid-template-columns: 1fr 1fr auto; gap: 12px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 10px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }
        .form-control {
            background: rgba(10, 15, 30, 0.6); border: 1px solid var(--border-color); border-radius: 10px;
            padding: 10px 14px; color: white; font-family: var(--font-family); outline: none;
            font-size: 13px; width: 100%; box-sizing: border-box; min-width: 0;
        }
        .btn-submit-remb {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%); color: #060913; border: none;
            border-radius: 10px; padding: 11px 20px; font-weight: 800; font-size: 12px; cursor: pointer; white-space: nowrap;
        }

        .paiements-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 12px; }
        .paiements-table th { color: var(--text-muted); font-size: 10px; text-transform: uppercase; padding-bottom: 6px; }
        .paiements-table td { padding: 6px 0; border-bottom: 1px solid rgba(255,255,255,0.03); }
    </style>
</head>
<body>

    <div class="app-container">

        <?php
        $bannerType = null;
        $bannerMsg = '';
        if (isset($_GET['paiement'])) {
            if ($_GET['paiement'] === 'ok') {
                $bannerType = 'success';
                $bannerMsg = 'Remboursement enregistré avec succès.';
            } elseif ($_GET['paiement'] === 'erreur') {
                $bannerType = 'error';
                $bannerMsg = 'Erreur : ' . ($_GET['msg'] ?? 'une erreur est survenue.');
            }
        }
        ?>
        <?php if ($bannerType): ?>
        <div style="padding:14px 20px; border-radius:12px; margin-bottom:20px; font-weight:700; font-size:13px;
            background: <?= $bannerType === 'success' ? 'rgba(16,185,129,0.1)' : 'rgba(244,63,94,0.1)' ?>;
            color: <?= $bannerType === 'success' ? 'var(--success)' : 'var(--danger)' ?>;
            border: 1px solid <?= $bannerType === 'success' ? 'var(--success)' : 'var(--danger)' ?>;">
            <?= $bannerMsg ?>
        </div>
        <?php endif; ?>

        <div class="navbar">
            <div class="nav-logo"><span>📦</span> StoreManager Pro</div>
            <div class="nav-links">
                <a href="#">Tableau de Bord</a>
                <a href="/">Ventes / POS</a>
                <a href="/dettes" class="active">Gestion Dettes</a>
                <a href="#">Approvisionnements</a>
                <a href="#">Produits & Tiers</a>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div>
                    <span class="stat-label">Créances Actives</span>
                    <span class="stat-value"><?= number_format($stats['creances'], 0, ',', ' ') ?> F</span>
                </div>
                <span class="stat-icon">💳</span>
            </div>
            <div class="stat-card warning">
                <div>
                    <span class="stat-label">Clients Débiteurs</span>
                    <span class="stat-value"><?= $stats['debiteurs'] ?> clients</span>
                </div>
                <span class="stat-icon">👥</span>
            </div>
            <div class="stat-card success">
                <div>
                    <span class="stat-label">Total Recouvrements</span>
                    <span class="stat-value"><?= number_format($stats['recouvrements'], 0, ',', ' ') ?> F</span>
                </div>
                <span class="stat-icon">📈</span>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-title">
                <span>Registre des Dettes Actives</span>
                <input type="text" id="search-input" class="search-input" placeholder="Rechercher un client..." onkeyup="filterDettes()">
            </div>
            <table class="debt-table">
                <thead>
                    <tr>
                        <th>ID Dette</th><th>Date Création</th><th>Client</th>
                        <th>Montant Initial</th><th>Montant Payé</th><th>Reste Dû</th>
                        <th>Statut</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody id="dettes-rows">
                    <?php foreach ($dettes as $d): ?>
                    <tr data-client="<?= strtolower($d['prenom'] . ' ' . $d['nom']) ?>">
                        <td>
                            <strong>#DT-<?= $d['id'] ?></strong><br>
                            <span style="color:var(--text-muted); font-size:11px;">#CMD-<?= $d['vente_id'] ?></span>
                        </td>
                        <td><?= date('d M Y H:i', strtotime($d['datecreation'])) ?></td>
                        <td>
                            <strong><?= $d['prenom'] ?> <?= $d['nom'] ?></strong><br>
                            <span style="color:var(--text-muted); font-size:11px;">Tél : <?= $d['telephone'] ?></span>
                        </td>
                        <td style="font-weight:700;"><?= number_format($d['montantinitial'], 0, ',', ' ') ?> F</td>
                        <td style="color:var(--success); font-weight:700;"><?= number_format($d['montantpaye'], 0, ',', ' ') ?> F</td>
                        <td style="color:var(--danger); font-weight:800;"><?= number_format($d['restedu'], 0, ',', ' ') ?> F</td>
                        <td>
                            <span class="badge <?= $d['statut'] === 'SOLDEE' ? 'soldee' : 'non-soldee' ?>"><?= $d['statut'] ?></span>
                        </td>
                        <td>
                            <button class="btn-quick-action" onclick="toggleDrawer('articles-<?= $d['id'] ?>')">Articles</button>
                            <button class="btn-quick-action" onclick="toggleDrawer('paiements-<?= $d['id'] ?>')">Paiements</button>
                            <?php if ($d['statut'] !== 'SOLDEE'): ?>
                            <button class="btn-quick-action remb" onclick="toggleDrawer('remb-<?= $d['id'] ?>')">Rembourser</button>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- Tiroir articles de la vente liee -->
                    <tr>
                        <td colspan="8" style="padding:0; border:none;">
                            <div class="details-drawer" id="articles-<?= $d['id'] ?>">
                                <div class="drawer-title">Articles de la vente #CMD-<?= $d['vente_id'] ?> :</div>
                                <table class="paiements-table">
                                    <thead><tr><th>Produit</th><th>Qté</th><th>P.U.</th><th>Sous-total</th></tr></thead>
                                    <tbody>
                                        <?php foreach (getLignesVente($d['vente_id']) as $ligne): ?>
                                        <tr>
                                            <td><?= $ligne['libelle'] ?></td>
                                            <td><?= $ligne['quantite'] ?></td>
                                            <td><?= number_format($ligne['prixunitaire'], 0, ',', ' ') ?> F</td>
                                            <td style="font-weight:700; color:var(--accent);"><?= number_format($ligne['soustotal'], 0, ',', ' ') ?> F</td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>

                    <!-- Tiroir historique des paiements -->
                    <tr>
                        <td colspan="8" style="padding:0; border:none;">
                            <div class="details-drawer" id="paiements-<?= $d['id'] ?>">
                                <div class="drawer-title">Paiements enregistrés :</div>
                                <?php if (empty($d['paiements'])): ?>
                                <p style="font-size:12px; color:var(--text-muted);">Aucun paiement enregistré pour l'instant.</p>
                                <?php else: ?>
                                <table class="paiements-table">
                                    <thead><tr><th>Date</th><th>Versement</th><th>Mode</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($d['paiements'] as $p): ?>
                                        <tr>
                                            <td><?= date('Y-m-d H:i:s', strtotime($p['datepaiement'])) ?></td>
                                            <td style="font-weight:700; color:var(--success);"><?= number_format($p['montantverse'], 0, ',', ' ') ?> F</td>
                                            <td><?= $p['nommode'] ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                    <!-- Tiroir Nouveau Remboursement -->
                    <?php if ($d['statut'] !== 'SOLDEE'): ?>
                    <tr>
                        <td colspan="8" style="padding:0; border:none;">
                            <div class="details-drawer" id="remb-<?= $d['id'] ?>">
                                <div class="drawer-title">💳 Nouveau Remboursement — <?= $d['prenom'] ?> <?= $d['nom'] ?></div>
                                <span class="reste-badge">Reste dû : <?= number_format($d['restedu'], 0, ',', ' ') ?> FCFA</span>

                                <div class="shortcut-row">
                                    <button type="button" class="shortcut-btn" onclick="setMontant('montant-<?= $d['id'] ?>', <?= $d['restedu'] ?>)">Tout solder (<?= number_format($d['restedu'], 0, ',', ' ') ?> F)</button>
                                    <button type="button" class="shortcut-btn" onclick="setMontant('montant-<?= $d['id'] ?>', <?= $d['restedu'] / 2 ?>)">50% (<?= number_format($d['restedu'] / 2, 0, ',', ' ') ?> F)</button>
                                </div>

                                <form method="post" action="/paiement">
                                    <input type="hidden" name="dette_id" value="<?= $d['id'] ?>">
                                    <div class="remb-form-row">
                                        <div class="form-group">
                                            <label>Montant du versement (FCFA)</label>
                                            <input type="number" id="montant-<?= $d['id'] ?>" name="montant" class="form-control" min="1" max="<?= $d['restedu'] ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Canal de paiement</label>
                                            <select name="mode_paiement_id" class="form-control">
                                                <?php foreach ($modesPaiement as $mode): ?>
                                                <option value="<?= $mode['id'] ?>"><?= $mode['nommode'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn-submit-remb">✓ Enregistrer le Remboursement</button>
                                    </div>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if (empty($dettes)): ?>
                    <tr><td colspan="8" style="text-align:center; color:var(--text-muted); padding:20px;">Aucune dette enregistrée.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <script>
        function toggleDrawer(id) {
            const panel = document.getElementById(id);
            panel.style.display = window.getComputedStyle(panel).display !== 'none' ? 'none' : 'block';
        }
        function setMontant(inputId, value) {
            document.getElementById(inputId).value = Math.round(value);
        }
        function filterDettes() {
            const query = document.getElementById("search-input").value.toLowerCase();
            document.querySelectorAll("#dettes-rows > tr[data-client]").forEach(row => {
                row.style.display = row.getAttribute("data-client").includes(query) ? "" : "none";
            });
        }
    </script>
</body>
</html>
