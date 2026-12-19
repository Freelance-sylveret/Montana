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

$nom = trim($in['nom'] ?? '');
$tel = trim($in['tel'] ?? '');
$date = trim($in['date'] ?? '');
$heure = trim($in['heure'] ?? '');
$pers = (int)($in['pers'] ?? 0);
$note = trim($in['note'] ?? '');

if ($nom === '' || $tel === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}$/', $heure) || $pers < 1 || $pers > 50) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Données invalides']);
    exit;
}

$ref = 'RSV-' . date('dmy') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $st = $pdo->prepare('INSERT INTO reservations (ref, nom, telephone, date_res, heure, personnes, note) VALUES (?,?,?,?,?,?,?)');
    $st->execute([$ref, mb_substr($nom, 0, 100), mb_substr($tel, 0, 30), $date, $heure, $pers,
                  $note !== '' ? mb_substr($note, 0, 500) : null]);
    echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId(), 'ref' => $ref]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Erreur serveur']);
}
