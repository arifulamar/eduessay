<?php
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$id_token = $input['credential'] ?? '';

if (empty($id_token)) {
    echo json_encode(['status' => 'error', 'message' => 'Token Google tidak ditemukan.']);
    exit;
}

// 1. Verifikasi ID Token ke endpoint resmi Google
$verify_url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . urlencode($id_token);
$response = @file_get_contents($verify_url);

if ($response === false) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal memverifikasi token ke Google.']);
    exit;
}

$payload = json_decode($response, true);

// Pastikan Client ID sesuai dengan milik aplikasi Anda
$EXPECTED_CLIENT_ID = "YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com";
if (!isset($payload['aud']) || $payload['aud'] !== $EXPECTED_CLIENT_ID) {
    echo json_encode(['status' => 'error', 'message' => 'Client ID tidak valid.']);
    exit;
}

$email = strtolower($payload['email'] ?? '');
$nama  = $payload['name'] ?? '';
$foto  = $payload['picture'] ?? '';

// 2. Cek apakah email terdaftar (Bisa diambil dari Google Sheets API / Apps Script)
// Contoh sementara menggunakan daftar email yang diizinkan (ganti dengan query ke Google Sheet Anda)
$allowed_users = [
    'admin@sman1sabang.sch.id' => ['role' => 'admin', 'nama' => 'Admin Presensia'],
    'arifulamar@gmail.com'     => ['role' => 'admin', 'nama' => $nama]
];

if (array_key_exists($email, $allowed_users)) {
    $_SESSION['login'] = true;
    $_SESSION['email'] = $email;
    $_SESSION['nama']  = $allowed_users[$email]['nama'];
    $_SESSION['role']  = $allowed_users[$email]['role'];
    $_SESSION['foto']  = $foto;

    echo json_encode([
        'status'   => 'success',
        'nama'     => $_SESSION['nama'],
        'redirect' => 'admin/index.php'
    ]);
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => "Email ($email) belum terdaftar sebagai petugas/admin Presensia."
    ]);
}