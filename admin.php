<?php
require __DIR__ . '/config.php';
session_start();
header('Content-Type: text/html; charset=utf-8');

$PAR_PAGE = 20;
$VUES = ['commandes' => 'Commandes', 'reservations' => 'Réservations'];

$erreur = '';
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }
if (($_POST['action'] ?? '') === 'login') {
    if (($_POST['pass'] ?? '') === ADMIN_PASS) $_SESSION['admin'] = true;
    else $erreur = 'Mot de passe incorrect';
}
if (!empty($_SESSION['admin']) && ($_POST['action'] ?? '') === 'statut') {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $table = ($_POST['type'] ?? 'commandes') === 'reservations' ? 'reservations' : 'commandes';
    $st = $pdo->prepare("UPDATE {$table} SET statut=? WHERE id=?");
    $st->execute([$_POST['statut'], (int)$_POST['id']]);
    header('Location: admin.php?vue=' . urlencode($table) . '&page=' . max(1, (int)($_POST['page'] ?? 1))); exit;
}

if (empty($_SESSION['admin'])): ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin — La Montana</title><style>
body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0a0a0a;color:#f3ebdd;font:16px system-ui,sans-serif}
form{background:#151515;border:1px solid #2b2615;padding:2rem;width:min(340px,90%)}
h1{font-size:1.4rem;color:#d4af37;margin:0 0 1rem}
input{width:100%;padding:.7rem;margin-bottom:1rem;background:#101010;border:1px solid #2b2615;color:#f3ebdd;font:inherit;box-sizing:border-box}
button{width:100%;padding:.8rem;background:#d4af37;border:0;color:#0a0a0a;font:600 .8rem system-ui;letter-spacing:.1em;text-transform:uppercase;cursor:pointer}
.e{color:#e07070;font-size:.9rem;margin-bottom:.8rem}
</style></head><body><form method="post">
<h1>LA MONTANA — Admin</h1>
<?php if ($erreur): ?><p class="e"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<input type="hidden" name="action" value="login">
<input type="password" name="pass" placeholder="Mot de passe" required autofocus>
<button>Connexion</button></form></body></html>
<?php exit; endif;

$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$vue = isset($VUES[$_GET['vue'] ?? '']) ? $_GET['vue'] : 'commandes';
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $PAR_PAGE;

if ($vue === 'commandes') {
    $total = (int)$pdo->query('SELECT COUNT(*) FROM commandes')->fetchColumn();
    $st = $pdo->prepare('SELECT * FROM commandes ORDER BY id DESC LIMIT ? OFFSET ?');
    $st->bindValue(1, $PAR_PAGE, PDO::PARAM_INT);
    $st->bindValue(2, $offset, PDO::PARAM_INT);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    $statuts = ['nouvelle' => 'Nouvelle', 'preparee' => 'Préparée', 'livree' => 'Livrée', 'annulee' => 'Annulée'];
    $cols = 9;
} else {
    $total = (int)$pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
    $st = $pdo->prepare('SELECT * FROM reservations ORDER BY date_res ASC, heure ASC, id DESC LIMIT ? OFFSET ?');
    $st->bindValue(1, $PAR_PAGE, PDO::PARAM_INT);
    $st->bindValue(2, $offset, PDO::PARAM_INT);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    $statuts = ['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'annulee' => 'Annulée'];
    $cols = 8;
}
$pages = max(1, (int)ceil($total / $PAR_PAGE));
$page = min($page, $pages);

function url($vue, $page) { return 'admin.php?vue=' . urlencode($vue) . '&page=' . $page; }
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin — La Montana</title><style>
body{margin:0;background:#0a0a0a;color:#f3ebdd;font:15px system-ui,sans-serif}
header{display:flex;justify-content:space-between;align-items:center;padding:1rem 1.5rem;border-bottom:1px solid #2b2615;flex-wrap:wrap;gap:.6rem}
h1{font-size:1.2rem;color:#d4af37;margin:0}
nav{display:flex;gap:.4rem}
nav a{padding:.4rem .9rem;border:1px solid #2b2615;color:#a79f8e;text-decoration:none;font-size:.8rem;letter-spacing:.06em;text-transform:uppercase}
nav a.on{background:#d4af37;color:#0a0a0a;border-color:#d4af37;font-weight:600}
header>div{display:flex;gap:1rem;align-items:center}
a{color:#a79f8e;text-decoration:none;font-size:.85rem}
table{width:100%;border-collapse:collapse}
th,td{padding:.7rem 1rem;border-bottom:1px solid #2b2615;text-align:left;vertical-align:top}
th{color:#a79f8e;font-size:.72rem;letter-spacing:.1em;text-transform:uppercase}
.wrap{overflow-x:auto}
.items{font-size:.85rem;color:#cfc6b4;white-space:pre-line}
select{background:#151515;color:#f3ebdd;border:1px solid #2b2615;padding:.35rem;font:inherit}
.btn{display:inline-block;padding:.4rem .8rem;background:#d4af37;color:#0a0a0a;text-decoration:none;font-size:.75rem;font-weight:600;letter-spacing:.05em}
.empty{padding:3rem;text-align:center;color:#a79f8e}
.pagi{display:flex;gap:.4rem;justify-content:center;padding:1.2rem;flex-wrap:wrap}
.pagi a{padding:.4rem .8rem;border:1px solid #2b2615;color:#a79f8e;text-decoration:none;font-size:.85rem}
.pagi a.on{background:#d4af37;color:#0a0a0a;border-color:#d4af37}
.pagi span{padding:.4rem .6rem;color:#a79f8e;font-size:.85rem}
</style></head><body>
<header><h1>LA MONTANA — Admin</h1>
<nav>
<?php foreach ($VUES as $k => $label): ?>
<a href="<?= url($k, 1) ?>" class="<?= $vue === $k ? 'on' : '' ?>"><?= $label ?> (<?= $k === 'commandes' ? (int)$pdo->query('SELECT COUNT(*) FROM commandes')->fetchColumn() : (int)$pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn() ?>)</a>
<?php endforeach; ?>
</nav>
<div><span style="color:#a79f8e;font-size:.8rem"><?= $total ?> élément(s)</span><a href="admin.php?logout=1">Déconnexion</a></div>
</header>
<div class="wrap"><table><thead><tr>
<?php if ($vue === 'commandes'): ?>
<th>Date</th><th>Réf.</th><th>Client</th><th>Contact</th><th>Adresse</th><th>Articles</th><th>Total</th><th>Statut</th><th></th>
<?php else: ?>
<th>Date</th><th>Réf.</th><th>Client</th><th>Contact</th><th>Pers.</th><th>Note</th><th>Statut</th><th></th>
<?php endif; ?>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
<?php if ($vue === 'commandes'):
    $items = json_decode($r['items'], true) ?: [];
    $txt = implode("\n", array_map(fn($i) => "{$i['qte']} x {$i['nom']} — " . number_format($i['prix'] * $i['qte'], 0, ',', ' ') . " FCFA", $items));
    $wa = rawurlencode("Commande {$r['ref']}\n{$r['nom']} ({$r['telephone']})" . ($r['adresse'] ? "\n{$r['adresse']}" : '') . "\n\n{$txt}\n\nTotal : " . number_format($r['total'], 0, ',', ' ') . " FCFA");
?>
<td><?= date('d/m H:i', strtotime($r['created_at'])) ?></td>
<td><?= htmlspecialchars($r['ref']) ?></td>
<td><?= htmlspecialchars($r['nom']) ?></td>
<td><?= htmlspecialchars($r['telephone']) ?></td>
<td><?= htmlspecialchars($r['adresse'] ?? '—') ?></td>
<td class="items"><?= htmlspecialchars($txt) ?></td>
<td><?= number_format($r['total'], 0, ',', ' ') ?> FCFA</td>
<?php else:
    $wa = rawurlencode("Réservation {$r['ref']}\n{$r['nom']} ({$r['telephone']})\n" . date('d/m/Y', strtotime($r['date_res'])) . " à {$r['heure']} — {$r['personnes']} pers." . ($r['note'] ? "\nNote : {$r['note']}" : ''));
?>
<td><?= date('d/m/Y', strtotime($r['date_res'])) ?> à <?= htmlspecialchars($r['heure']) ?></td>
<td><?= htmlspecialchars($r['ref']) ?></td>
<td><?= htmlspecialchars($r['nom']) ?></td>
<td><?= htmlspecialchars($r['telephone']) ?></td>
<td><?= (int)$r['personnes'] ?></td>
<td class="items"><?= htmlspecialchars($r['note'] ?? '—') ?></td>
<?php endif; ?>
<td><form method="post" style="display:flex;gap:.4rem;align-items:center">
<input type="hidden" name="action" value="statut"><input type="hidden" name="type" value="<?= $vue ?>"><input type="hidden" name="page" value="<?= $page ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<select name="statut" onchange="this.form.submit()"><?php foreach ($statuts as $k => $v): ?>
<option value="<?= $k ?>" <?= $r['statut'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
</form></td>
<td><a class="btn" target="_blank" rel="noopener" href="https://wa.me/<?= GERANT_WHATSAPP ?>?text=<?= $wa ?>">WhatsApp</a></td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="<?= $cols ?>" class="empty">Aucun élément pour le moment.</td></tr><?php endif; ?>
</tbody></table></div>
<?php if ($pages > 1): ?>
<div class="pagi">
<?php if ($page > 1): ?><a href="<?= url($vue, $page - 1) ?>">← Précédent</a><?php else: ?><span>← Précédent</span><?php endif; ?>
<?php
$deb = max(1, $page - 3); $fin = min($pages, $page + 3);
for ($p = $deb; $p <= $fin; $p++):
    if ($p === $page): ?><span class="on" style="border:1px solid #d4af37;background:#d4af37;color:#0a0a0a;padding:.4rem .8rem"><?= $p ?></span><?php else: ?><a href="<?= url($vue, $p) ?>"><?= $p ?></a><?php endif;
endfor;
?>
<?php if ($page < $pages): ?><a href="<?= url($vue, $page + 1) ?>">Suivant →</a><?php else: ?><span>Suivant →</span><?php endif; ?>
</div>
<?php endif; ?>
</body></html>
