<?php
// api/products_new.php - Updated for LOCAL MongoDB
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'GET') {
    // Si viene supplierId, filtramos manualmente después de obtener todos
    if (isset($_GET['supplierId']) && $_GET['supplierId'] !== '') {
        $supplierId = intval($_GET['supplierId']);

        // Obtener todos los productos primero
        $res = mongo_local_call('find', ['filter' => [], 'limit' => 200]);

        if (isset($res['error'])) {
            http_response_code(500);
            echo json_encode($res);
            exit;
        }

        // Filtrar manualmente en PHP
        $allProducts = $res['documents'] ?? [];
        $filteredProducts = array_filter($allProducts, function ($product) use ($supplierId) {
            return isset($product['supplierId']) && $product['supplierId'] == $supplierId;
        });

        echo json_encode(array_values($filteredProducts));
        exit;
    }

    // Si no hay filtro, devolver todos
    $res = mongo_local_call('find', ['filter' => [], 'limit' => 200]);

    if (isset($res['error'])) {
        http_response_code(500);
        echo json_encode($res);
        exit;
    }

    echo json_encode($res['documents'] ?? []);
    exit;
}

if ($method === 'POST') {
    $doc = [
        'name' => $input['name'] ?? 'sin nombre',
        'price' => floatval($input['price'] ?? 0),
        'supplierId' => intval($input['supplierId'] ?? 0),
        'createdAt' => date('c') // ISO 8601 format
    ];
    $body = ['document' => $doc];
    $res = mongo_local_call('insertOne', $body);
    echo json_encode($res);
    exit;
}

if ($method === 'PUT') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'id required']);
        exit;
    }
    $id = $_GET['id'];
    $filter = ['_id' => ['$oid' => $id]];
    $update = ['$set' => []];

    if (isset($input['name'])) $update['$set']['name'] = $input['name'];
    if (isset($input['price'])) $update['$set']['price'] = floatval($input['price']);
    if (isset($input['supplierId'])) $update['$set']['supplierId'] = intval($input['supplierId']);

    $body = ['filter' => $filter, 'update' => $update];
    $res = mongo_local_call('updateOne', $body);
    echo json_encode($res);
    exit;
}

if ($method === 'DELETE') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'id required']);
        exit;
    }
    $id = $_GET['id'];
    $body = ['filter' => ['_id' => ['$oid' => $id]]];
    $res = mongo_local_call('deleteOne', $body);
    echo json_encode($res);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
