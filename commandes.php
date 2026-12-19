<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) $in = $_POST;

$nom  = trim($in['nom'] ?? '');
$tel  = trim($in['tel'] ?? '');
$adr  = trim($in['adresse'] ?? '');
$items = $in['items'] ?? [];

if ($nom === '' || $tel === '' || !is_array($items) || !$items) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Données invalides']);
    exit;
}

// Nettoyage et validation des articles
$clean = [];
$total = 0;
foreach ($items as $it) {
    $id  = preg_replace('/[^a-z0-9]/i', '', (string)($it['id'] ?? ''));
    $nomP = mb_substr(trim((string)($it['nom'] ?? '')), 0, 100);
    $qte  = max(1, min(99, (int)($it['qte'] ?? 1)));
    $prix = max(0, (int)($it['prix'] ?? 0));
    if ($id === '' || $nomP === '') continue;
    $clean[] = ['id' => $id, 'nom' => $nomP, 'qte' => $qte, 'prix' => $prix];
    $total += $prix * $qte;
}
if (!$clean) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Panier vide']);
    exit;
}

$ref = 'MTN-' . date('dmy') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $st = $pdo->prepare('INSERT INTO commandes (ref, nom, telephone, adresse, items, total) VALUES (?,?,?,?,?,?)');
    $st->execute([$ref, mb_substr($nom, 0, 100), mb_substr($tel, 0, 30), $adr !== '' ? mb_substr($adr, 0, 255) : null,
                  json_encode($clean, JSON_UNESCAPED_UNICODE), $total]);
    $id = (int)$pdo->lastInsertId();

    // Notification WhatsApp Cloud API (si configurée dans config.php)
    if (WA_PHONE_ID !== '' && WA_API_TOKEN !== '') {
        $lignes = implode("\n", array_map(fn($i) => "- {$i['qte']} x {$i['nom']} (" . number_format($i['prix'] * $i['qte'], 0, ',', ' ') . " FCFA)", $clean));
        $msg = "Nouvelle commande {$ref}\n{$nom} ({$tel})" . ($adr ? "\n{$adr}" : '') . "\n{$lignes}\nTotal : " . number_format($total, 0, ',', ' ') . " FCFA";
        $payload = json_encode([
            'messaging_product' => 'whatsapp',
            'to' => GERANT_WHATSAPP,
            'type' => 'text',
            'text' => ['body' => $msg],
        ]);
        $ctx = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => "Authorization: Bearer " . WA_API_TOKEN . "\r\nContent-Type: application/json\r\n",
            'content' => $payload,
            'timeout' => 5,
        ]]);
        @file_get_contents('https://graph.facebook.com/v19.0/' . WA_PHONE_ID . '/messages', false, $ctx);
    }

    echo json_encode(['ok' => true, 'id' => $id, 'ref' => $ref, 'total' => $total]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Erreur serveur']);
}
