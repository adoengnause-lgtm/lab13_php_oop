<?php
session_start();
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function jsonResponse($status, $payload) {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
function readJson() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) jsonResponse(400, ['success'=>false, 'message'=>'Body JSON tidak valid']);
    return $data;
}
function requireApiLogin() {
    if (empty($_SESSION['user'])) jsonResponse(401, ['success'=>false, 'message'=>'Silakan login terlebih dahulu']);
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        jsonResponse(403, ['success'=>false, 'message'=>'Token CSRF tidak valid']);
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
try {
    $db = new Database();
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            if (!$id || $id < 1) jsonResponse(400, ['success'=>false, 'message'=>'ID tidak valid']);
            $article = $db->getArticleById($id);
            if (!$article) jsonResponse(404, ['success'=>false, 'message'=>'Artikel tidak ditemukan']);
            jsonResponse(200, ['success'=>true, 'data'=>$article]);
        }
        jsonResponse(200, ['success'=>true, 'data'=>$db->getAllArticles()]);
    }

    if (!in_array($method, ['POST','PUT','PATCH','DELETE'], true)) {
        header('Allow: GET, POST, PUT, PATCH, DELETE');
        jsonResponse(405, ['success'=>false, 'message'=>'Method tidak diizinkan']);
    }
    requireApiLogin();

    if ($method === 'POST') {
        $input = readJson();
        $judul = trim((string)($input['judul'] ?? ''));
        $isi = trim((string)($input['isi'] ?? ''));
        if ($judul === '' || $isi === '') jsonResponse(400, ['success'=>false, 'message'=>'Judul dan isi wajib diisi']);
        $newId = $db->insertArticle($judul, $isi);
        if (!$newId) jsonResponse(500, ['success'=>false, 'message'=>'Gagal menyimpan artikel']);
        jsonResponse(201, ['success'=>true, 'message'=>'Artikel berhasil ditambahkan', 'id'=>$newId]);
    }

    if (!$id || $id < 1) jsonResponse(400, ['success'=>false, 'message'=>'ID tidak valid']);
    if (!$db->getArticleById($id)) jsonResponse(404, ['success'=>false, 'message'=>'Artikel tidak ditemukan']);

    if ($method === 'PUT') {
        $input = readJson();
        $judul = trim((string)($input['judul'] ?? ''));
        $isi = trim((string)($input['isi'] ?? ''));
        if ($judul === '' || $isi === '') jsonResponse(400, ['success'=>false, 'message'=>'Judul dan isi wajib diisi']);
        if (!$db->updateArticle($id, $judul, $isi)) jsonResponse(500, ['success'=>false, 'message'=>'Gagal memperbarui artikel']);
        jsonResponse(200, ['success'=>true, 'message'=>'Artikel berhasil diperbarui']);
    }
    if ($method === 'PATCH') {
        $input = readJson();
        foreach (['judul','isi'] as $field) {
            if (array_key_exists($field, $input) && trim((string)$input[$field]) === '')
                jsonResponse(400, ['success'=>false, 'message'=>"$field tidak boleh kosong"]);
        }
        if (!$db->patchArticle($id, $input)) jsonResponse(400, ['success'=>false, 'message'=>'Tidak ada data yang diperbarui']);
        jsonResponse(200, ['success'=>true, 'message'=>'Artikel berhasil diperbarui']);
    }
    if ($method === 'DELETE') {
        if (!$db->deleteArticle($id)) jsonResponse(500, ['success'=>false, 'message'=>'Gagal menghapus artikel']);
        jsonResponse(200, ['success'=>true, 'message'=>'Artikel berhasil dihapus']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    jsonResponse(500, ['success'=>false, 'message'=>'Terjadi kesalahan pada server. Periksa konfigurasi database dan tabel artikel.']);
}
