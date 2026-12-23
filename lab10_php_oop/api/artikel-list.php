<?php
// Endpoint khusus Praktikum 13: pencarian dan pagination artikel.
session_start();
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function sendJson($statusCode, array $payload)
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    sendJson(405, ['success' => false, 'message' => 'Method tidak diizinkan.']);
}

$keyword = trim((string) ($_GET['q'] ?? ''));
$pageInput = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($pageInput !== false && $pageInput !== null && $pageInput > 0) ? $pageInput : 1;
$perPage = 10; // Batas jumlah data ditentukan di server.

if (mb_strlen($keyword) > 100) {
    sendJson(400, ['success' => false, 'message' => 'Kata kunci maksimal 100 karakter.']);
}

try {
    $db = new Database();
    $result = $db->getArticlesPaginated($keyword, $page, $perPage);
    $totalPages = $result['pagination']['total_pages'];

    // Halaman di luar rentang diarahkan ke halaman terakhir yang tersedia.
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
        $result = $db->getArticlesPaginated($keyword, $page, $perPage);
    } elseif ($totalPages === 0) {
        $result['pagination']['current_page'] = 1;
    }

    sendJson(200, [
        'success' => true,
        'data' => $result['data'],
        'pagination' => $result['pagination']
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    sendJson(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data artikel.'
    ]);
}
