<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/funciones.php';
$busqueda = trim((string) ($_GET['q'] ?? ''));
$categoriaId = filter_var($_GET['categoria'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$categorias = obtenerCategorias($pdo);
$libros = obtenerLibros($pdo, $busqueda, $categoriaId);
$total = contarLibros($pdo);
$pageTitle = 'Inicio';
require __DIR__ . '/partials/header.php';
?>
<section class="hero p-4 p-md-5 rounded-4 mb-4 text-white">
  <h1 class="display-6 fw-bold">Encuentra tu próxima lectura</h1>
  <p class="mb-0">Explora los libros del catálogo universitario.</p>
</section>
<?php if (isset($_GET['mensaje'])): ?><div class="alert alert-success alert-dismissible fade show" role="alert"><?= e((string) $_GET['mensaje']) ?><button class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div><?php endif; ?>
<form class="row g-2 mb-4" method="get" action="index.php">
  <div class="col-md-7"><label class="visually-hidden" for="q">Buscar</label><input class="form-control" id="q" name="q" value="<?= e($busqueda) ?>" placeholder="Buscar por título o autor"></div>
  <div class="col-md-3"><label class="visually-hidden" for="categoria">Categoría</label><select class="form-select" id="categoria" name="categoria"><option value="0">Todas las categorías</option><?php foreach ($categorias as $cat): ?><option value="<?= (int) $cat['id'] ?>" <?= $categoriaId === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2 d-grid"><button class="btn btn-primary">Buscar</button></div>
</form>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h4 mb-0">Libros</h2><span class="text-secondary small"><?= count($libros) ?> resultado(s) · <?= $total ?> en total</span></div>
<?php if (!$libros): ?><div class="alert alert-info">No hay libros que coincidan con la búsqueda.</div><?php else: ?>
<div class="row g-3"><?php foreach ($libros as $libro): ?>
  <div class="col-sm-6 col-lg-4"><article class="card h-100 shadow-sm book-card"><div class="card-body">
    <span class="badge text-bg-primary mb-2"><?= e($libro['categoria']) ?></span><h3 class="h5 card-title"><?= e($libro['titulo']) ?></h3>
    <p class="card-text text-secondary mb-1">Autor: <?= e($libro['autor']) ?></p><p class="card-text small text-secondary">Año: <?= $libro['anio'] ? (int) $libro['anio'] : 'No especificado' ?></p>
    <?php if (!empty($_SESSION['usuario_id'])): ?><div class="d-flex gap-2 mt-3"><a class="btn btn-sm btn-outline-primary" href="editar_libro.php?id=<?= (int) $libro['id'] ?>">Editar</a><form class="delete-form" method="post" action="eliminar_libro.php"><input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><input type="hidden" name="id" value="<?= (int) $libro['id'] ?>"><button class="btn btn-sm btn-outline-danger">Eliminar</button></form></div><?php endif; ?>
  </div></article></div>
<?php endforeach; ?></div><?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
