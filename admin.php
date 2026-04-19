<?php
require 'config.php';

/* --- Sécurité : admin uniquement --- */
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = '';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   TRAITEMENT DES ACTIONS POST
   ===================================================== */

/* --- Ajouter un accessoire --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'ajouter') {
    $name          = trim($_POST['name'] ?? '');
    $brand         = trim($_POST['brand'] ?? '');
    $cat_id        = (int)($_POST['category_id'] ?? 0);
    $price         = (float)($_POST['price'] ?? 0);
    $stock_quantity = max(0, (int)($_POST['stock_quantity'] ?? 0));
    $shelf_location = trim($_POST['shelf_location'] ?? '');
    $version       = trim($_POST['version'] ?? '');
    $capacity      = trim($_POST['capacity'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $image_url     = trim($_POST['image_url'] ?? '');

    if (!$name || $price <= 0) {
        $message = ['type' => 'err', 'texte' => "Le nom et le prix sont obligatoires."];
    } else {
        $pdo->prepare("
            INSERT INTO accessories (name, brand, category_id, price, stock_quantity, shelf_location, version, capacity, description, image_url)
            VALUES (?,?,?,?,?,?,?,?,?,?)
        ")->execute([$name, $brand, $cat_id ?: null, $price, $stock_quantity, $shelf_location, $version, $capacity, $description, $image_url ?: null]);
        $message = ['type' => 'ok', 'texte' => "Accessoire \"$name\" ajouté avec succès."];
    }
}

/* --- Modifier un accessoire --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'modifier') {
    $id             = (int)($_POST['id'] ?? 0);
    $name           = trim($_POST['name'] ?? '');
    $brand          = trim($_POST['brand'] ?? '');
    $cat_id         = (int)($_POST['category_id'] ?? 0);
    $price          = (float)($_POST['price'] ?? 0);
    $stock_quantity = max(0, (int)($_POST['stock_quantity'] ?? 0));
    $shelf_location = trim($_POST['shelf_location'] ?? '');
    $version        = trim($_POST['version'] ?? '');
    $capacity       = trim($_POST['capacity'] ?? '');
    $description    = trim($_POST['description'] ?? '');
    $image_url      = trim($_POST['image_url'] ?? '');

    if (!$name || !$id || $price <= 0) {
        $message = ['type' => 'err', 'texte' => "Données incomplètes."];
    } else {
        $pdo->prepare("
            UPDATE accessories
            SET name=?, brand=?, category_id=?, price=?, stock_quantity=?, shelf_location=?, version=?, capacity=?, description=?, image_url=?
            WHERE id=?
        ")->execute([$name, $brand, $cat_id ?: null, $price, $stock_quantity, $shelf_location, $version, $capacity, $description, $image_url ?: null, $id]);
        $message = ['type' => 'ok', 'texte' => "Accessoire \"$name\" modifié."];
    }
}

/* --- Supprimer un accessoire --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $pdo->prepare("DELETE FROM accessories WHERE id=?")->execute([$id]);
        $message = ['type' => 'ok', 'texte' => "Accessoire #$id supprimé."];
    }
}

/* --- Ajouter une catégorie --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'ajouter_categorie') {
    $nom_cat = trim($_POST['nom_categorie'] ?? '');
    if ($nom_cat) {
        $pdo->prepare("INSERT INTO categories (name) VALUES (?)")->execute([$nom_cat]);
        $message = ['type' => 'ok', 'texte' => "Catégorie \"$nom_cat\" ajoutée."];
        $categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }
}

/* --- Supprimer une catégorie --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer_categorie') {
    $id_cat = (int)($_POST['categorie_id'] ?? 0);
    if ($id_cat) {
        $pdo->prepare("UPDATE accessories SET category_id = NULL WHERE category_id = ?")->execute([$id_cat]);
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id_cat]);
        $message = ['type' => 'ok', 'texte' => "Catégorie supprimée."];
        $categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }
}

/* =====================================================
   CHARGEMENT DES DONNÉES
   ===================================================== */

/* Accessoire à modifier si on vient de la page produit ou si ?modifier=X */
$produit_modif = null;
if (isset($_GET['modifier'])) {
    $idMod = (int)$_GET['modifier'];
    $stmtM = $pdo->prepare("SELECT * FROM accessories WHERE id = ?");
    $stmtM->execute([$idMod]);
    $produit_modif = $stmtM->fetch(PDO::FETCH_ASSOC);
}

/* Onglet actif */
$onglet = $_GET['onglet'] ?? 'accessories';

/* Liste des accessoires avec filtre stock bas si demandé */
$filtre_bas = isset($_GET['bas_stock']);
$sqlProd = "SELECT a.*, c.name as category_name
            FROM accessories a
            LEFT JOIN categories c ON a.category_id = c.id";
if ($filtre_bas) $sqlProd .= " WHERE a.stock_quantity < 5";
$sqlProd .= " ORDER BY a.stock_quantity ASC, a.name ASC";
$produits = $pdo->query($sqlProd)->fetchAll(PDO::FETCH_ASSOC);

/* Stats */
$total_produits = $pdo->query("SELECT COUNT(*) FROM accessories")->fetchColumn();
$bas_stock_nb   = $pdo->query("SELECT COUNT(*) FROM accessories WHERE stock_quantity < 5")->fetchColumn();
$valeur_stock   = $pdo->query("SELECT COALESCE(SUM(price * stock_quantity), 0) FROM accessories")->fetchColumn();
$total_users    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$page_titre = "Administration — EliteTech";
require 'header.php';
?>

<div class="container section">

    <!-- En-tête admin -->
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:32px;">
        <div>
            <h1 style="font-size:32px;border-left:4px solid var(--or);padding-left:14px;">
                Espace Administration
            </h1>
            <p style="font-family:Arial;font-size:14px;color:var(--gris3);margin-top:6px;padding-left:18px;">
                Connecté en tant que <strong style="color:var(--noir);"><?= htmlspecialchars($_SESSION['username']) ?></strong>
            </p>
        </div>
        <div style="display:flex;gap:10px;">
            <a href="index.php" class="btn btn-contour btn-sm">
                <i class="fa fa-store"></i> Voir la boutique
            </a>
            <a href="logout.php" class="btn btn-rouge btn-sm">
                <i class="fa fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-num"><?= $total_produits ?></div>
            <div class="stat-label"><i class="fa fa-box"></i> Total produits</div>
        </div>
        <div class="stat-card" style="border-top-color:<?= $bas_stock_nb > 0 ? 'var(--rouge)' : 'var(--vert)'; ?>;">
            <div class="stat-num" style="color:<?= $bas_stock_nb > 0 ? 'var(--rouge)' : 'var(--vert)'; ?>;">
                <?= $bas_stock_nb ?>
            </div>
            <div class="stat-label"><i class="fa fa-exclamation-triangle"></i> Stock critique (&lt;5)</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= number_format($valeur_stock, 0, '', ' ') ?></div>
            <div class="stat-label"><i class="fa fa-coins"></i> Valeur stock (F CFA)</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= $total_users ?></div>
            <div class="stat-label"><i class="fa fa-users"></i> Utilisateurs</div>
        </div>
    </div>

    <!-- Message flash -->
    <?php if ($message): ?>
        <div class="alerte alerte-<?= $message['type'] === 'ok' ? 'ok' : 'err' ?>">
            <?= htmlspecialchars($message['texte']) ?>
        </div>
    <?php endif; ?>

    <!-- ===== SI MODIFICATION D'UN PRODUIT ===== -->
    <?php if ($produit_modif): ?>
    <div style="background:var(--blanc);border:2px solid var(--or);padding:32px;margin-bottom:32px;">
        <h2 style="font-size:22px;margin-bottom:24px;">
            <i class="fa fa-edit" style="color:var(--or);"></i>
            Modifier : <?= htmlspecialchars($produit_modif['name']) ?>
        </h2>

        <form method="POST" action="admin.php">
            <input type="hidden" name="action" value="modifier">
            <input type="hidden" name="id" value="<?= $produit_modif['id'] ?>">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="champ">
                    <label>Nom du produit *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($produit_modif['name']) ?>" required>
                </div>
                <div class="champ">
                    <label>Marque</label>
                    <input type="text" name="brand" value="<?= htmlspecialchars($produit_modif['brand'] ?? '') ?>">
                </div>
                <div class="champ">
                    <label>Catégorie</label>
                    <select name="category_id">
                        <option value="">-- Aucune --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $produit_modif['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="champ">
                    <label>Prix (F CFA) *</label>
                    <input type="number" name="price" value="<?= $produit_modif['price'] ?>" min="0" step="100" required>
                </div>
                <div class="champ">
                    <label>Stock (quantité)</label>
                    <input type="number" name="stock_quantity" value="<?= $produit_modif['stock_quantity'] ?>" min="0">
                </div>
                <div class="champ">
                    <label>Emplacement en magasin</label>
                    <input type="text" name="shelf_location" value="<?= htmlspecialchars($produit_modif['shelf_location'] ?? '') ?>" placeholder="Ex: Rayon A3">
                </div>
            </div>

            <div class="champ">
                <label>URL de l'image</label>
                <input type="text" name="image_url" value="<?= htmlspecialchars($produit_modif['image_url'] ?? '') ?>"
                       placeholder="https://... ou images/monfichier.jpg">
                <small style="font-family:Arial;font-size:12px;color:var(--gris3);">
                    Mettez vos images dans le dossier <strong>images/</strong> et écrivez : images/monfichier.jpg
                </small>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="champ">
                    <label>Version</label>
                    <input type="text" name="version" value="<?= htmlspecialchars($produit_modif['version'] ?? '') ?>" placeholder="Ex: 2024, Pro, Max">
                </div>
                <div class="champ">
                    <label>Capacité</label>
                    <input type="text" name="capacity" value="<?= htmlspecialchars($produit_modif['capacity'] ?? '') ?>" placeholder="Ex: 128GB, 5000mAh">
                </div>
            </div>

            <div class="champ">
                <label>Description du produit</label>
                <textarea name="description" placeholder="Décrivez le produit, ses caractéristiques..."><?= htmlspecialchars($produit_modif['description'] ?? '') ?></textarea>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <button type="submit" class="btn btn-or">
                    <i class="fa fa-save"></i> Enregistrer les modifications
                </button>
                <a href="admin.php" class="btn btn-contour">Annuler</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Onglets -->
    <div class="onglets">
        <a href="admin.php?onglet=accessories" class="onglet <?= $onglet === 'accessories' ? 'actif' : '' ?>">
            <i class="fa fa-box"></i> Accessoires
        </a>
        <a href="admin.php?onglet=ajouter" class="onglet <?= $onglet === 'ajouter' ? 'actif' : '' ?>">
            <i class="fa fa-plus"></i> Ajouter un produit
        </a>
        <a href="admin.php?onglet=categories" class="onglet <?= $onglet === 'categories' ? 'actif' : '' ?>">
            <i class="fa fa-tags"></i> Catégories
        </a>
    </div>

    <!-- ===== ONGLET : LISTE DES ACCESSOIRES ===== -->
    <?php if ($onglet === 'accessories'): ?>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
        <h2 style="font-size:20px;">Liste des accessoires</h2>
        <div style="display:flex;gap:10px;">
            <a href="admin.php?onglet=accessories" class="btn btn-contour btn-sm <?= !$filtre_bas ? 'btn-noir' : '' ?>">
                Tous
            </a>
            <a href="admin.php?onglet=accessories&bas_stock=1" class="btn btn-sm" style="background:var(--rouge);color:var(--blanc);border:2px solid var(--rouge);">
                <i class="fa fa-exclamation-triangle"></i> Stock critique (<?= $bas_stock_nb ?>)
            </a>
        </div>
    </div>

    <?php if (empty($produits)): ?>
        <div class="vide">
            <div class="vide-icone"><i class="fa fa-box-open"></i></div>
            <p class="vide-titre">Aucun accessoire</p>
            <p class="vide-texte">Ajoutez votre premier accessoire dans l'onglet "Ajouter".</p>
        </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
        <table class="tableau">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Marque</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produits as $p): ?>
                <tr>
                    <td style="color:var(--gris3);"><?= $p['id'] ?></td>
                    <td>
                        <?php if ($p['image_url']): ?>
                            <img src="<?= htmlspecialchars($p['image_url']) ?>"
                                 style="width:48px;height:48px;object-fit:cover;border:1px solid var(--gris2);">
                        <?php else: ?>
                            <div style="width:48px;height:48px;background:var(--gris1);display:flex;align-items:center;justify-content:center;border:1px solid var(--gris2);font-size:18px;">
                                <i class="fa fa-box" style="color:var(--gris3);"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="produit.php?id=<?= $p['id'] ?>" style="font-weight:bold;color:var(--noir);">
                            <?= htmlspecialchars($p['name']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($p['brand'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                    <td class="prix"><?= number_format($p['price'], 0, '', ' ') ?> F</td>
                    <td>
                        <?php if ($p['stock_quantity'] <= 0): ?>
                            <span class="badge badge-zero">0</span>
                        <?php elseif ($p['stock_quantity'] < 5): ?>
                            <span class="badge badge-bas"><?= $p['stock_quantity'] ?></span>
                        <?php else: ?>
                            <span class="badge badge-stock"><?= $p['stock_quantity'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="admin.php?modifier=<?= $p['id'] ?>" class="btn btn-contour btn-sm" title="Modifier">
                                <i class="fa fa-edit"></i> Modifier
                            </a>
                            <a href="produit.php?id=<?= $p['id'] ?>" class="btn btn-noir btn-sm" title="Voir">
                                <i class="fa fa-eye"></i> Voir
                            </a>
                            <form method="POST" style="display:inline;"
                                  onsubmit="return confirm('Supprimer cet accessoire ?');">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-rouge btn-sm" title="Supprimer">
                                    <i class="fa fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <!-- ===== ONGLET : AJOUTER UN ACCESSOIRE ===== -->
    <?php elseif ($onglet === 'ajouter'): ?>

    <h2 style="font-size:20px;margin-bottom:24px;">Ajouter un nouvel accessoire</h2>

    <div style="background:var(--blanc);border:1px solid var(--gris2);padding:32px;max-width:760px;">
        <form method="POST" action="admin.php?onglet=ajouter">
            <input type="hidden" name="action" value="ajouter">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="champ">
                    <label>Nom du produit *</label>
                    <input type="text" name="name" placeholder="Ex: iPhone 15 Pro Case" required>
                </div>
                <div class="champ">
                    <label>Marque</label>
                    <input type="text" name="brand" placeholder="Ex: Apple">
                </div>
                <div class="champ">
                    <label>Catégorie</label>
                    <select name="category_id">
                        <option value="">-- Aucune catégorie --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="champ">
                    <label>Prix (F CFA) *</label>
                    <input type="number" name="price" placeholder="0" min="0" step="100" required>
                </div>
                <div class="champ">
                    <label>Quantité en stock</label>
                    <input type="number" name="stock_quantity" placeholder="0" min="0" value="0">
                </div>
                <div class="champ">
                    <label>Emplacement en magasin</label>
                    <input type="text" name="shelf_location" placeholder="Ex: Rayon B2, Vitrine 3">
                </div>
                <div class="champ">
                    <label>Version</label>
                    <input type="text" name="version" placeholder="Ex: 2024, Pro, Max">
                </div>
                <div class="champ">
                    <label>Capacité</label>
                    <input type="text" name="capacity" placeholder="Ex: 128GB, 5000mAh">
                </div>
            </div>

            <div class="champ">
                <label>URL de l'image du produit</label>
                <input type="text" name="image_url"
                       placeholder="images/iphone15.jpg  OU  https://example.com/photo.jpg">
                <small style="font-family:Arial;font-size:12px;color:var(--gris3);display:block;margin-top:4px;">
                    <i class="fa fa-info-circle"></i>
                    Pour utiliser une image locale, copiez-la dans le dossier <strong>images/</strong>
                    et écrivez son nom ici. Voir le guide en bas de page.
                </small>
            </div>

            <div class="champ">
                <label>Description du produit</label>
                <textarea name="description" placeholder="Décrivez le produit, ses caractéristiques..."></textarea>
            </div>

            <button type="submit" class="btn btn-or" style="font-size:15px;padding:14px 32px;">
                <i class="fa fa-plus"></i> Ajouter le produit
            </button>
        </form>
    </div>

    <!-- Guide ajout produit -->
    <div style="margin-top:40px;background:var(--blanc);border:1px solid var(--gris2);padding:28px;max-width:760px;">
        <h3 style="font-size:18px;margin-bottom:16px;border-left:4px solid var(--or);padding-left:12px;">
            <i class="fa fa-book"></i> Guide : Comment ajouter des produits avec images
        </h3>

        <div style="font-family:Arial;font-size:14px;line-height:1.8;color:#444;">

            <p><strong>Option 1 — Image depuis internet (plus simple)</strong></p>
            <ol style="padding-left:20px;margin-bottom:16px;">
                <li>Allez sur Google Images ou n'importe quel site.</li>
                <li>Faites clic droit sur l'image → "Copier l'adresse de l'image".</li>
                <li>Collez cette URL dans le champ "URL de l'image".</li>
                <li>Exemple : <code style="background:var(--gris1);padding:2px 6px;">https://exemple.com/produit.jpg</code></li>
            </ol>

            <p><strong>Option 2 — Image locale depuis votre ordinateur (recommandé)</strong></p>
            <ol style="padding-left:20px;margin-bottom:16px;">
                <li>Prenez la photo du produit ou téléchargez une image.</li>
                <li>Renommez-la simplement : <code style="background:var(--gris1);padding:2px 6px;">iphone15.jpg</code></li>
                <li>Copiez ce fichier dans le dossier <strong>images/</strong> de votre site.</li>
                <li>Dans le formulaire, écrivez : <code style="background:var(--gris1);padding:2px 6px;">images/iphone15.jpg</code></li>
            </ol>

            <p><strong>Où se trouve le dossier images/ ?</strong></p>
            <p>Le dossier <strong>images/</strong> est dans le même dossier que les fichiers PHP du site.
               Si votre site est dans <code>C:/wamp64/www/elitetech/</code>, le dossier images est :
               <code style="background:var(--gris1);padding:2px 6px;">C:/wamp64/www/elitetech/images/</code>
            </p>

            <p style="margin-top:16px;padding:12px;background:#fef9ec;border:1px solid var(--or);">
                <i class="fa fa-lightbulb" style="color:var(--or);"></i>
                <strong>Conseil :</strong> Utilisez des images de 600x600 pixels minimum pour un bon rendu.
                Les formats JPG, PNG, WebP sont acceptés.
            </p>
        </div>
    </div>

    <!-- ===== ONGLET : CATÉGORIES ===== -->
    <?php elseif ($onglet === 'categories'): ?>

    <h2 style="font-size:20px;margin-bottom:24px;">Gestion des catégories</h2>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;max-width:900px;">

        <!-- Liste des catégories -->
        <div style="background:var(--blanc);border:1px solid var(--gris2);padding:24px;">
            <h3 style="font-size:16px;margin-bottom:16px;">Catégories existantes</h3>

            <?php if (empty($categories)): ?>
                <p style="font-family:Arial;font-size:14px;color:var(--gris3);">Aucune catégorie.</p>
            <?php else: ?>
                <?php foreach ($categories as $cat): ?>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--gris2);gap:8px;flex-wrap:wrap;">
                    <span style="font-family:Arial;font-size:14px;font-weight:600;">
                        <?= htmlspecialchars($cat['name']) ?>
                    </span>
                    <form method="POST" onsubmit="return confirm('Supprimer cette catégorie ? Les produits ne seront pas supprimés.');">
                        <input type="hidden" name="action" value="supprimer_categorie">
                        <input type="hidden" name="categorie_id" value="<?= $cat['id'] ?>">
                        <button type="submit" class="btn btn-rouge btn-sm">
                            <i class="fa fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Ajouter catégorie -->
        <div style="background:var(--blanc);border:1px solid var(--gris2);padding:24px;">
            <h3 style="font-size:16px;margin-bottom:16px;">Ajouter une catégorie</h3>

            <form method="POST" action="admin.php?onglet=categories">
                <input type="hidden" name="action" value="ajouter_categorie">
                <div class="champ">
                    <label>Nom de la catégorie</label>
                    <input type="text" name="nom_categorie" placeholder="Ex: Coques, Chargeurs..." required>
                </div>
                <button type="submit" class="btn btn-or">
                    <i class="fa fa-plus"></i> Ajouter
                </button>
            </form>
        </div>

    </div>

    <?php endif; ?>

</div>

<?php require 'footer.php'; ?>
