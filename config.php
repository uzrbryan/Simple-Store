<?php
// config_new.php - Updated for LOCAL MongoDB instead of Atlas
// MySQL local (MAMP credentials)
// MySQL - usar variables de entorno para Railway
define('MYSQL_HOST', getenv('MYSQL_HOST') ?: '127.0.0.1');
define('MYSQL_PORT', getenv('MYSQL_PORT') ?: '8889');
define('MYSQL_DB', getenv('MYSQL_DATABASE') ?: 'tienda_db');
define('MYSQL_USER', getenv('MYSQL_USER') ?: 'root');
define('MYSQL_PASS', getenv('MYSQL_PASSWORD') ?: 'root');

// MongoDB - usar variables de entorno para Railway
define('MONGO_HOST', getenv('MONGO_HOST') ?: '127.0.0.1');
define('MONGO_PORT', getenv('MONGO_PORT') ?: '27017');
define('MONGO_DB', getenv('MONGO_DB') ?: 'college_project');
define('MONGO_COLLECTION', 'products');

// MongoDB connection helper using shell commands
function mongo_shell_command($action, $query = '', $data = '')
{
    $mongo_cmd = 'export PATH="/usr/local/mongodb/bin:$PATH" && mongo ' . MONGO_DB . ' --quiet --eval ';

    switch ($action) {
        case 'find':
            $cmd = $mongo_cmd . '"JSON.stringify(db.' . MONGO_COLLECTION . '.find(' . ($query ?: '{}') . ').toArray())"';
            break;
        case 'insertOne':
            $cmd = $mongo_cmd . '"JSON.stringify(db.' . MONGO_COLLECTION . '.insertOne(' . $data . '))"';
            break;
        case 'updateOne':
            $cmd = $mongo_cmd . '"JSON.stringify(db.' . MONGO_COLLECTION . '.updateOne(' . $query . ', ' . $data . '))"';
            break;
        case 'deleteOne':
            $cmd = $mongo_cmd . '"JSON.stringify(db.' . MONGO_COLLECTION . '.deleteOne(' . $query . '))"';
            break;
        default:
            return ['error' => 'Unknown action'];
    }

    $output = shell_exec($cmd);
    if ($output === null) {
        return ['error' => 'MongoDB command failed'];
    }

    $result = json_decode(trim($output), true);
    return $result ?: ['error' => 'Invalid JSON response'];
}

// Helper function for local MongoDB operations
function mongo_local_call($action, $body)
{
    switch ($action) {
        case 'find':
            // Direct shell command for find
            $cmd = 'export PATH="/usr/local/mongodb/bin:$PATH" && mongo ' . MONGO_DB . ' --quiet --eval "JSON.stringify(db.' . MONGO_COLLECTION . '.find({}).toArray())"';
            $output = shell_exec($cmd);
            if ($output === null) {
                return ['error' => 'MongoDB command failed'];
            }
            $result = json_decode(trim($output), true);
            return ['documents' => $result ?: []];

        case 'insertOne':
            $doc = $body['document'];
            // Use single quotes for the eval and escape properly
            $name = addslashes($doc['name']);
            $price = floatval($doc['price']);
            $supplierId = intval($doc['supplierId']);
            $condition = $doc['condition'] ?? 'new';  // Don't use addslashes on condition
            $createdAt = addslashes($doc['createdAt']);

            // Add debug to see what condition we're getting
            file_put_contents(__DIR__ . '/debug_condition.log', "Condition received: " . $condition);

            // FIXED: Added condition to the insertOne command
            $cmd = 'export PATH="/usr/local/mongodb/bin:$PATH" && mongo ' . MONGO_DB . ' --quiet --eval \'JSON.stringify(db.' . MONGO_COLLECTION . '.insertOne({name: "' . $name . '", price: ' . $price . ', supplierId: ' . $supplierId . ', condition: "' . $condition . '", createdAt: "' . $createdAt . '"}))\'';
            $output = shell_exec($cmd);
            if ($output === null) {
                return ['error' => 'MongoDB command failed'];
            }
            $result = json_decode(trim($output), true);
            return $result ?: ['error' => 'Invalid response'];

        case 'updateOne':
            $filter = json_encode($body['filter']);
            $update = json_encode($body['update']);
            $cmd = 'export PATH="/usr/local/mongodb/bin:$PATH" && mongo ' . MONGO_DB . ' --quiet --eval "JSON.stringify(db.' . MONGO_COLLECTION . '.updateOne(' . $filter . ', ' . $update . '))"';
            $output = shell_exec($cmd);
            if ($output === null) {
                return ['error' => 'MongoDB command failed'];
            }
            $result = json_decode(trim($output), true);
            return $result ?: ['error' => 'Invalid response'];

        case 'deleteOne':
            $filter = json_encode($body['filter']);
            $cmd = 'export PATH="/usr/local/mongodb/bin:$PATH" && mongo ' . MONGO_DB . ' --quiet --eval "JSON.stringify(db.' . MONGO_COLLECTION . '.deleteOne(' . $filter . '))"';
            $output = shell_exec($cmd);
            if ($output === null) {
                return ['error' => 'MongoDB command failed'];
            }
            $result = json_decode(trim($output), true);
            return $result ?: ['error' => 'Invalid response'];

        default:
            return ['error' => 'Unknown action: ' . $action];
    }
}
