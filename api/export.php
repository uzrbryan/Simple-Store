<?php
// api/export.php - Export MongoDB products as JSON file
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get all products from MongoDB
$body = ['filter' => []];
$res = mongo_local_call('find', $body);

if (isset($res['error'])) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch products: ' . $res['error']]);
    exit;
}

$products = $res['documents'] ?? [];

// Set headers for file download
$filename = 'productos_' . date('Y-m-d_H-i-s') . '.json';
header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen(json_encode($products, JSON_PRETTY_PRINT)));

// Output formatted JSON
echo json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
exit;
