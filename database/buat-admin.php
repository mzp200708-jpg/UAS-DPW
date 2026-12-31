<?php // FILE SEMENTARA. Jalankan sekali, lalu hapus file ini.
require_once __DIR__ . '/../includes/koneksi.php';

$readInput = static function (string $label): string {
    fwrite(STDOUT, $label);
    $input = fgets(STDIN);
    return $input === false ? '' : rtrim($input, "\r\n");
};
$textLength = static function (string $value): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $length = preg_match_all('/./us', $value);
    return $length === false ? PHP_INT_MAX : $length;
};

$nama = trim($readInput('Nama admin: '));
$email = trim($readInput('Email admin: '));
$password = $readInput('Password admin: ');

if ($textLength($nama) < 3 || $textLength($nama) > 100) {
    fwrite(STDERR, "Gagal: nama harus terdiri dari 3 sampai 100 karakter.\n");
    exit(1);
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || $textLength($email) > 150) {
    fwrite(STDERR, "Gagal: email tidak valid atau terlalu panjang.\n");
    exit(1);
}
if ($textLength($password) < 8) {
    fwrite(STDERR, "Gagal: password minimal 8 karakter.\n");
    exit(1);
}

try {
    $statement = $pdo->prepare(
        'INSERT INTO admin (nama, email, password_hash) VALUES (:nama, :email, :password_hash)'
    );
    $statement->execute([
        'nama' => $nama,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    fwrite(STDOUT, "Akun admin berhasil dibuat.\n");
} catch (PDOException $exception) {
    error_log('Gagal membuat akun admin: ' . $exception->getMessage());
    fwrite(STDERR, "Gagal membuat akun admin. Periksa email dan koneksi database.\n");
    exit(1);
}
