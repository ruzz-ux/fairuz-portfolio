<?php
require __DIR__ . '/includes/bootstrap.php';

function redirectWithMessage(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    header('Location: index.php#contact');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

// Honeypot sederhana untuk mengurangi kiriman bot.
if (!empty($_POST['website'] ?? '')) {
    redirectWithMessage('success', 'Terima kasih. Pesan kamu sudah diterima.');
}

$sentToken = (string) ($_POST['csrf_token'] ?? '');
if (!hash_equals($_SESSION['csrf_token'] ?? '', $sentToken)) {
    redirectWithMessage('error', 'Sesi formulir sudah tidak valid. Silakan muat ulang halaman dan coba lagi.');
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || strlen($name) > 320 || $email === '' || strlen($email) > 480 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '' || strlen($message) > 12000) {
    redirectWithMessage('error', 'Mohon periksa kembali nama, email, dan pesan. Pastikan semua kolom terisi dengan benar.');
}

$storageDir = __DIR__ . '/storage';
$storageFile = $storageDir . '/messages.json';
if (!is_dir($storageDir) || !is_writable($storageDir)) {
    redirectWithMessage('error', 'Pesan belum dapat disimpan. Pastikan folder storage memiliki izin tulis.');
}

$record = [
    'name' => $name,
    'email' => $email,
    'message' => $message,
    'received_at' => date('Y-m-d H:i:s'),
];

$handle = fopen($storageFile, 'c+');
if ($handle === false) {
    redirectWithMessage('error', 'Terjadi kendala saat menyimpan pesan. Silakan coba lagi.');
}

if (!flock($handle, LOCK_EX)) {
    fclose($handle);
    redirectWithMessage('error', 'Pesan belum dapat disimpan. Silakan coba beberapa saat lagi.');
}

$contents = stream_get_contents($handle);
$messages = [];
if ($contents !== false && trim($contents) !== '') {
    $decoded = json_decode($contents, true);
    if (is_array($decoded)) {
        $messages = $decoded;
    }
}
$messages[] = $record;

rewind($handle);
ftruncate($handle, 0);
$written = fwrite($handle, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
fflush($handle);
flock($handle, LOCK_UN);
fclose($handle);

if ($written === false) {
    redirectWithMessage('error', 'Terjadi kendala saat menyimpan pesan. Silakan coba lagi.');
}

// Token diperbarui setelah pengiriman berhasil.
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
redirectWithMessage('success', 'Pesan berhasil disimpan. Terima kasih sudah menghubungi saya!');
