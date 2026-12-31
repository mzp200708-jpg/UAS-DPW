<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$debugLogPath = 'C:/laragon/tmp/php_errors.log';
ini_set('error_log', $debugLogPath);

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        error_log('Login admin ditolak: CSRF token tidak valid.');
        $error = 'Permintaan tidak valid. Muat ulang halaman dan coba lagi.';
    } else {
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        if (is_string($email) && is_string($password)) {
            $normalizedEmail = strtolower(trim($email));
            require_once __DIR__ . '/../includes/koneksi.php';
            $lookupFailed = false;
            try {
                $statement = $pdo->prepare(
                    'SELECT id, nama, email, password_hash
                     FROM admin
                     WHERE LOWER(email) = :email'
                );
                $statement->execute(['email' => $normalizedEmail]);
                $admin = $statement->fetch();
            } catch (PDOException $exception) {
                error_log('Gagal mencari akun admin: ' . $exception->getMessage());
                $lookupFailed = true;
                $admin = null;
            }

            if (!$lookupFailed) {
                if (!is_array($admin)) {
                    error_log('Login admin gagal: akun tidak ditemukan untuk email yang diberikan.');
                } elseif (!password_verify($password, $admin['password_hash'])) {
                    error_log('Login admin gagal: password tidak cocok untuk akun yang ditemukan.');
                } else {
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = (int) $admin['id'];
                    $_SESSION['admin_nama'] = $admin['nama'];
                    $_SESSION['admin_email'] = $admin['email'];
                    header('Location: dashboard.php');
                    exit;
                }
            }
        } else {
            error_log('Login admin gagal: field email atau password tidak valid.');
        }

        $error = 'Email atau password salah.';
    }
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit;
}

require_once __DIR__ . '/../functions.php';
$pageTitle = 'Sign In';
$pageLanguage = 'en';
$pageStylesheets = ['login.css'];
require __DIR__ . '/../includes/header.php';
?>
    <main>
      <h1>Welcome Back!</h1>
      <h2>Login dulu yuk!!</h2>
      <p>Sign in to your account</p>
      <?php if ($error !== null): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>
      <form action="login.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <div>
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            autocomplete="email"
            required
          />
        </div>
        <div>
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
          />
        </div>
        <p><a href="login.php">Forgot Password?</a></p>
        <button type="submit">Sign In</button>
      </form>
      <p>
        Don't have an account?
        <span>Sign Up</span>
      </p>
    </main>
    <?php
    $pageScripts = [
        '../assets/js/main.js',
        '../custom-cursor/cursor-v3.js',
    ];
    require __DIR__ . '/../includes/footer.php';
    ?>
