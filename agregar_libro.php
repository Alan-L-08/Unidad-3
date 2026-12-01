<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db_connect.php'; require_once __DIR__ . '/funciones.php'; requiereLogin();
$errores = []; $datos = ['titulo'=>'', 'autor'=>'', 'categoria_id'=>'', 'anio'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf(); [$errores, $datos] = validarLibro($pdo, $_POST);
    if (!$errores) { guardarLibro($pdo, $datos); header('Location: index.php?mensaje=' . rawurlencode('Libro agregado correctamente.')); exit; }
}
$categorias = obtenerCategorias($pdo); $pageTitle = 'Agregar libro'; require __DIR__ . '/partials/header.php';
?>
<h1 class="h3 mb-3">Agregar libro</h1>
<?php if ($errores): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card card-body needs-validation" novalidate><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
<?php require __DIR__ . '/partials/form_libro.php'; ?><div class="d-flex gap-2 mt-3"><button class="btn btn-primary">Guardar libro</button><a class="btn btn-outline-secondary" href="index.php">Cancelar</a></div></form>
<?php require __DIR__ . '/partials/footer.php'; ?>
