<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StoreManager Pro | Ventes / POS</title>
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
            border-left: 3px solid var(--success); border-radius: 16px; padding: 20px 24px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .stat-card.danger { border-left-color: var(--danger); }
        .stat-label { font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px; }
        .stat-value { font-size: 24px; font-weight: 800; }
        .stat-icon { font-size: 28px; }

        .main-layout { display: grid; grid-template-columns: 420px 1fr; gap: 24px; align-items: start; }
        .panel-card {
            background: var(--panel-bg); border: 1px solid var(--border-color);
            border-radius: 24px; padding: 28px;
        }
        .panel-title {
            font-size: 17px; font-weight: 700; margin-bottom: 20px; border-left: 3px solid var(--accent);
            padding-left: 12px; display: flex; justify-content: space-between; align-items: center;
        }
        .tag-pill {
            font-size: 11px; font-weight: 600; color: var(--text-muted); background: rgba(255,255,255,0.03);
            padding: 4px 10px; border-radius: 6px;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 18px; }
        .form-group label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control {
            background: rgba(10, 15, 30, 0.6); border: 1px solid var(--border-color); border-radius: 12px;
            padding: 12px 16px; color: white; font-family: var(--font-family); outline: none;
            font-size: 14px; width: 100%; box-sizing: border-box; min-width: 0;
        }
        .form-control:focus { border-color: var(--accent); }

        .article-row { display: grid; grid-template-columns: 2fr 1fr auto; gap: 10px; align-items: flex-end; margin-bottom: 14px; }
        .btn-add {
            height: 44px; width: 44px; flex-shrink: 0; border: none; border-radius: 10px;
            background: var(--accent); color: white; font-size: 18px; font-weight: 800; cursor: pointer;
        }
        .btn-add:hover { filter: brightness(1.1); }

        .cart-table { width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 16px; }
        .cart-table th {
            font-size: 10px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;
            padding-bottom: 6px;
        }
        .cart-table td { padding: 8px 0; font-size: 12px; border-bottom: 1px solid rgba(255,255,255,0.03); }
        .empty-cart { text-align: center; color: var(--text-muted); padding: 14px 0; font-size: 12px; }

        .total-box {
            background: linear-gradient(135deg, rgba(20, 184, 166, 0.08) 0%, rgba(30, 41, 59, 0.4) 100%);
            border: 1px solid rgba(20, 184, 166, 0.15); border-radius: 14px; padding: 16px;
            text-align: center; margin-bottom: 18px;
        }
        .total-box span.label { font-size: 10px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; letter-spacing: 1px; display: block; margin-bottom: 4px; }
        .total-box .value { font-size: 26px; font-weight: 900; color: #2dd4bf; font-family: monospace; }
        .total-box .value small { font-size: 14px; font-weight: 700; }

        .payment-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        .btn-submit {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%); color: #060913; border: none;
            border-radius: 12px; padding: 15px 24px; font-weight: 800; font-size: 13px;
            text-transform: uppercase; cursor: pointer; width: 100%; margin-top: 18px;
        }
        .btn-submit:hover { filter: brightness(1.05); }

        .debt-table { width: 100%; border-collapse: collapse; text-align: left; }
        .debt-table th {
            color: var(--text-muted); font-size: 11px; font-weight: 700; text-transform: uppercase;
            padding-bottom: 12px; border-bottom: 1px solid var(--border-color);
        }
        .debt-table td { padding: 14px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.03); font-size: 13px; vertical-align: top; }

        .btn-quick-action {
            background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border-color); color: var(--text-main);
            border-radius: 8px; padding: 6px 14px; font-size: 11px; font-weight: 700; cursor: pointer;
        }
        .btn-quick-action:hover { background: rgba(20, 184, 166, 0.1); border-color: var(--accent); color: var(--accent); }

        .details-drawer {
            display: none;
            background: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.03);
            border-radius: 12px; padding: 16px; margin: 10px 0 20px 0;
        }
        .details-drawer .drawer-title { font-weight: 700; font-size: 12px; color: var(--accent); margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="app-container">

        <?php
        $bannerType = null;
        $bannerMsg = '';
        if (isset($_GET['vente'])) {
            if ($_GET['vente'] === 'ok') {
                $bannerType = 'success';
                $bannerMsg = 'Vente enregistrée avec succès.';
            } elseif ($_GET['vente'] === 'erreur') {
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
                <a href="/" class="active">Ventes / POS</a>
                <a href="/dettes">Gestion Dettes</a>
                <a href="#">Approvisionnements</a>
                <a href="#">Produits & Tiers</a>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div>
                    <span class="stat-label">CA Encaissé Net</span>
                    <span class="stat-value"><?= number_format($stats['ca_encaisse'], 0, ',', ' ') ?> F</span>
                </div>
                <span class="stat-icon">💰</span>
            </div>
            <div class="stat-card danger">
                <div>
                    <span class="stat-label">Encours Client Total</span>
                    <span class="stat-value"><?= number_format($stats['encours'], 0, ',', ' ') ?> F</span>
                </div>
                <span class="stat-icon">🛑</span>
            </div>
            <div class="stat-card">
                <div>
                    <span class="stat-label">Commandes Enregistrées</span>
                    <span class="stat-value"><?= $stats['nombre_ventes'] ?> ventes</span>
                </div>
                <span class="stat-icon">📊</span>
            </div>
        </div>

        <div class="main-layout">

            <!-- Formulaire Nouvelle Vente -->
            <div class="panel-card">
                <div class="panel-title">
                    <span>🛒 Nouvelle Vente</span>
                    <span class="tag-pill">Terminal POS</span>
                </div>
                <form id="vente-form" method="post" action="/vente" onsubmit="return submitVente(event);">
                    <div class="form-group">
                        <label for="client_id">Client Acheteur</label>
                        <select id="client_id" name="client_id" class="form-control" required>
                            <option value="">-- Choisir un client --</option>
                            <?php foreach ($clients as $cl): ?>
                            <option value="<?= $cl['id'] ?>"><?= $cl['prenom'] ?> <?= $cl['nom'] ?> (<?= $cl['telephone'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="border-top: 1px dashed var(--border-color); padding-top: 14px; margin-top: 14px;">
                        <label style="font-size: 11px; font-weight: 700; color: var(--accent); display: block; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Sélection des Articles</label>
                        <div class="article-row">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="article-select">Article</label>
                                <select id="article-select" class="form-control">
                                    <?php foreach ($produits as $p): ?>
                                    <option value="<?= $p['prixunitaire'] ?>" data-id="<?= $p['id'] ?>" data-name="<?= $p['libelle'] ?>" data-stock="<?= $p['qtestock'] ?>">
                                        <?= $p['qtestock'] == 0 ? '🔴' : ($p['qtestock'] <= 5 ? '🟡' : '🟢') ?> <?= $p['libelle'] ?> (<?= $p['qtestock'] ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="qte">Qté</label>
                                <input type="number" id="qte" class="form-control" value="1" min="1">
                            </div>
                            <button type="button" class="btn-add" onclick="addToCart(event)">+</button>
                        </div>

                        <table class="cart-table">
                            <thead>
                                <tr><th>Produit</th><th>Qté</th><th>Total</th></tr>
                            </thead>
                            <tbody id="cart-rows">
                                <tr id="empty-cart-row"><td colspan="3" class="empty-cart">Panier vide. Ajoutez des articles.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="total-box">
                        <span class="label">Montant Total Net à Payer</span>
                        <div class="value"><span id="montant_total_display">0</span> <small>FCFA</small></div>
                    </div>

                    <div class="payment-row">
                        <div class="form-group">
                            <label for="mode_paiement_id">Règlement</label>
                            <select id="mode_paiement_id" name="mode_paiement_id" class="form-control" required>
                                <?php foreach ($modesPaiement as $mode): ?>
                                <option value="<?= $mode['id'] ?>"><?= $mode['nommode'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="montant_verse">Versé (Avance)</label>
                            <input type="number" id="montant_verse" name="montant_verse" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <input type="hidden" name="lignes" id="lignes_json">

                    <button type="submit" class="btn-submit">Valider la Vente</button>
                </form>
            </div>

            <!-- Registre -->
            <div class="panel-card">
                <div class="panel-title">Registre Général des Ventes & Commandes</div>
                <table class="debt-table">
                    <thead>
                        <tr><th>ID</th><th>Client</th><th>Total Facture</th><th>Règlement</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventes as $v): ?>
                        <tr>
                            <td style="font-weight:700;">#CMD-<?= $v['id'] ?></td>
                            <td>
                                <strong><?= $v['prenom'] ?> <?= $v['nom'] ?></strong><br>
                                <span style="color:var(--text-muted); font-size:11px;">Tél : <?= $v['telephone'] ?></span>
                            </td>
                            <td style="font-weight:800; color:var(--accent);"><?= number_format($v['montanttotal'], 0, ',', ' ') ?> F</td>
                            <td style="font-size:12px; font-weight:700;"><?= $v['reglement'] ?></td>
                            <td><button class="btn-quick-action" onclick="toggleDetails('details-<?= $v['id'] ?>')">Lignes</button></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="padding:0; border:none;">
                                <div class="details-drawer" id="details-<?= $v['id'] ?>">
                                    <div class="drawer-title">Détails Facture :</div>
                                    <table class="cart-table">
                                        <thead>
                                            <tr><th>Produit</th><th>Qté</th><th>P.U.</th><th>Sous-total</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($v['lignes'] as $ligne): ?>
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
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
        const cart = [];

        function toggleDetails(id) {
            const panel = document.getElementById(id);
            panel.style.display = window.getComputedStyle(panel).display !== 'none' ? 'none' : 'block';
        }

        function addToCart(event) {
            event.preventDefault();
            const select = document.getElementById("article-select");
            const price = parseFloat(select.value);
            const id = parseInt(select.options[select.selectedIndex].getAttribute("data-id"));
            const name = select.options[select.selectedIndex].getAttribute("data-name");
            const stock = parseInt(select.options[select.selectedIndex].getAttribute("data-stock"));
            const qty = parseInt(document.getElementById("qte").value);

            if (qty <= 0) return;
            if (qty > stock) {
                alert("Erreur : quantité demandée (" + qty + ") supérieure au stock disponible (" + stock + ") !");
                return;
            }

            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.qty += qty;
                existing.total = existing.qty * price;
            } else {
                cart.push({ id, name, price, qty, total: qty * price });
            }
            renderCart();
        }

        function removeCartItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function renderCart() {
            const body = document.getElementById("cart-rows");
            const totalDisplay = document.getElementById("montant_total_display");

            if (cart.length === 0) {
                body.innerHTML = `<tr id="empty-cart-row"><td colspan="3" class="empty-cart">Panier vide. Ajoutez des articles.</td></tr>`;
                totalDisplay.innerText = "0";
                return;
            }

            body.innerHTML = "";
            let overallTotal = 0;
            cart.forEach((item, index) => {
                overallTotal += item.total;
                body.innerHTML += `
                    <tr>
                        <td style="font-weight:700;">${item.name}</td>
                        <td>${item.qty}</td>
                        <td style="font-weight:800; color:var(--accent);">${new Intl.NumberFormat('fr-FR').format(item.total)} F
                            <button type="button" onclick="removeCartItem(${index})" style="background:none; border:none; color:var(--danger); cursor:pointer; margin-left:6px;">🗑️</button>
                        </td>
                    </tr>`;
            });
            totalDisplay.innerText = new Intl.NumberFormat('fr-FR').format(overallTotal);
        }

        function submitVente(event) {
            if (cart.length === 0) {
                event.preventDefault();
                alert("Erreur : ajoutez au moins un article avant de valider la vente.");
                return false;
            }
            const lignes = cart.map(item => ({ produit_id: item.id, quantite: item.qty, prix: item.price }));
            document.getElementById("lignes_json").value = JSON.stringify(lignes);
            return true;
        }
    </script>
</body>
</html>
