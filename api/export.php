<?php
/**
 * AgriConnect SL - Open Data Export API
 * Provides JSON data for interoperability (Digital Public Good)
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/database.php';

try {
    $db = getDB();
    $type = $_GET['type'] ?? 'all';

    $response = [
        'project' => 'AgriConnect SL',
        'description' => 'Digital Public Good for Agricultural Information in Sierra Leone',
        'license' => 'MIT',
        'format' => 'JSON',
        'generated_at' => date('c'),
    ];

    switch ($type) {
        case 'market_prices':
            $response['data'] = $db->query('SELECT product_name, current_price, unit, updated_at FROM market_prices ORDER BY product_name')->fetchAll();
            break;

        case 'products':
            $response['data'] = $db->query(
                'SELECT p.name, p.quantity, p.unit, p.price, p.location, u.district, p.created_at
                 FROM products p JOIN users u ON p.farmer_id = u.id
                 ORDER BY p.created_at DESC'
            )->fetchAll();
            break;

        case 'grants':
            $response['data'] = $db->query(
                'SELECT title, description, deadline, eligibility, created_at FROM grants ORDER BY deadline'
            )->fetchAll();
            break;

        case 'tips':
            $response['data'] = $db->query(
                'SELECT title, category, content, created_at FROM farming_tips ORDER BY created_at DESC'
            )->fetchAll();
            break;

        case 'all':
        default:
            $response['market_prices'] = $db->query('SELECT product_name, current_price, unit, updated_at FROM market_prices')->fetchAll();
            $response['products'] = $db->query(
                'SELECT p.name, p.quantity, p.unit, p.price, p.location, u.district FROM products p JOIN users u ON p.farmer_id = u.id'
            )->fetchAll();
            $response['grants'] = $db->query('SELECT title, description, deadline, eligibility FROM grants')->fetchAll();
            $response['farming_tips'] = $db->query('SELECT title, category, content FROM farming_tips')->fetchAll();
            break;
    }

    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Unable to export data. Ensure database is configured.']);
}
