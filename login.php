<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/funciones.php';
if (!empty($_SESSION['usuario_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $stmt = $pdo->prepare('SELECT id, nombre, usuario, password_hash FROM usuarios WHERE usuario=:usuario LIMIT 1');
    $stmt->execute(['usuario' => $usuario]);
    $cuenta = $stmt->fetch();
    if ($cuenta && password_verify((string) ($_POST['password'] ?? ''), $cuenta['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $cuenta['id'];
        $_SESSION['usuario_nombre'] = $cuenta['nombre'];
        setcookie('ultimo_usuario', $cuenta['nombre'], ['expires' => time() + 60 * 60 * 24 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        header('Location: index.php'); exit;
    }
    $error = 'Usuario o contraseña incorrectos.';
}
$pageTitle = 'Iniciar sesión';
require __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-3">Acceso de administración</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="needs-validation" novalidate><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
  <label for="usuario" class="form-label">Usuario</label><input class="form-control mb-3" id="usuario" name="usuario" required value="<?= e($_COOKIE['ultimo_usuario'] ?? '') ?>" autocomplete="username">
  <label for="password" class="form-label">Contraseña</label><input class="form-control mb-3" id="password" name="password" type="password" required autocomplete="current-password">
  <button class="btn btn-primary w-100">Iniciar sesión</button>
</form><p class="small text-secondary mt-3 mb-0">Usuarios de ejemplo: <code>admin</code> o <code>editor</code>. Contraseña: <code>password</code>. Cámbialos para uso real.</p>
</div></div></div></div>
<?php require __DIR__ . '/partials/footer.php'; ?>
