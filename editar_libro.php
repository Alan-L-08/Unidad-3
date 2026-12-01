<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db_connect.php'; require_once __DIR__ . '/funciones.php'; requiereLogin();
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('Falta un identificador de libro válido.'); }
$stmt = $pdo->prepare('SELECT * FROM libros WHERE id=:id'); $stmt->execute(['id' => $id]); $libro = $stmt->fetch();
if (!$libro) { http_response_code(404); exit('No se encontró el libro.'); }
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf(); [$errores, $datos] = validarLibro($pdo, $_POST);
    if (!$errores) { guardarLibro($pdo, $datos, $id); header('Location: index.php?mensaje=' . rawurlencode('Cambios guardados correctamente.')); exit; }
    $libro = array_merge($libro, $datos);
}
$categorias = obtenerCategorias($pdo); $pageTitle = 'Editar libro'; require __DIR__ . '/partials/header.php';
?>
<h1 class="h3 mb-3">Editar libro</h1>
<?php if ($errores): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card card-body"><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><input type="hidden" name="id" value="<?= (int) $id ?>">
<?php require __DIR__ . '/partials/form_libro.php'; ?><div class="d-flex gap-2 mt-3"><button class="btn btn-primary">Guardar cambios</button><a class="btn btn-outline-secondary" href="index.php">Cancelar</a></div></form>
<?php require __DIR__ . '/partials/footer.php'; ?>
