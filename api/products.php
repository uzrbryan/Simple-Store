<?php
// api/products_new.php - Updated for LOCAL MongoDB
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'GET') {
    // Expert System: Advanced search functionality
    if (isset($_GET['search'])) {
        $minPrice = isset($_GET['minPrice']) ? floatval($_GET['minPrice']) : null;
        $maxPrice = isset($_GET['maxPrice']) ? floatval($_GET['maxPrice']) : null;
        $condition = isset($_GET['condition']) && $_GET['condition'] !== '' ? $_GET['condition'] : null;
        // Normalize english values to spanish
        if ($condition === 'new') $condition = 'nuevo';
        if ($condition === 'used') $condition = 'usado';

        // Get all products first
        $res = mongo_local_call('find', ['filter' => [], 'limit' => 200]);

        if (isset($res['error'])) {
            http_response_code(500);
            echo json_encode($res);
            exit;
        }

        $allProducts = $res['documents'] ?? [];

        // Apply expert system rules
        $filteredProducts = array_filter($allProducts, function ($product) use ($minPrice, $maxPrice, $condition) {
            // Price range filter
            if ($minPrice !== null && $product['price'] < $minPrice) return false;
            if ($maxPrice !== null && $product['price'] > $maxPrice) return false;

            // Condition filter - if condition filter provided, normalize and compare
            if ($condition !== null) {
                $productCondition = $product['condition'] ?? 'nuevo';
                if ($productCondition !== $condition) return false;
            }

            return true;
        });

        echo json_encode(array_values($filteredProducts));
        exit;
    }

    // Default: return all documents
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
    // Normalize condition (accept 'new'/'used' or 'nuevo'/'usado')
    $cond = $input['condition'] ?? null;
    if ($cond === 'new') $cond = 'nuevo';
    if ($cond === 'used') $cond = 'usado';

    $doc = [
        'name' => $input['name'] ?? 'sin nombre',
        'price' => floatval($input['price'] ?? 0),
        'supplierId' => intval($input['supplierId'] ?? 0),
        'condition' => $cond ?? 'nuevo',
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
    if (isset($input['condition'])) {
        $cond = $input['condition'];
        if ($cond === 'new') $cond = 'nuevo';
        if ($cond === 'used') $cond = 'usado';
        $update['$set']['condition'] = $cond;
    }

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
