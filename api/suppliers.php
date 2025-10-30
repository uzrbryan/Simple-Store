<?php
// api/suppliers.php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$dsn = 'mysql:host=' . MYSQL_HOST . ';port=' . MYSQL_PORT . ';dbname=' . MYSQL_DB . ';charset=utf8mb4';
try {
    $pdo = new PDO($dsn, MYSQL_USER, MYSQL_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT * FROM suppliers ORDER BY id DESC');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($rows);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'POST') {
    if (empty($input['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'name required']);
        exit;
    }
    $stmt = $pdo->prepare('INSERT INTO suppliers (name, category) VALUES (:name, :category)');
    $stmt->execute([':name' => $input['name'], ':category' => $input['category'] ?? null]);
    $id = $pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT * FROM suppliers WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

if ($method === 'PUT') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'id required']);
        exit;
    }
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare('UPDATE suppliers SET name = :name, category = :category WHERE id = :id');
    $stmt->execute([':name' => $input['name'] ?? '', ':category' => $input['category'] ?? null, ':id' => $id]);
    $stmt = $pdo->prepare('SELECT * FROM suppliers WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

if ($method === 'DELETE') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'id required']);
        exit;
    }
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare('DELETE FROM suppliers WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
