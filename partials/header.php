<?php $pageTitle = $pageTitle ?? 'Catálogo UM'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> · Catálogo de libros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary"><div class="container">
  <a class="navbar-brand fw-bold" href="index.php">📚 Catálogo UM</a>
  <div class="ms-auto d-flex gap-2 align-items-center">
    <?php if (!empty($_SESSION['usuario_id'])): ?>
      <span class="text-white small d-none d-sm-inline">Hola, <?= e($_SESSION['usuario_nombre'] ?? '') ?></span>
      <a class="btn btn-sm btn-light" href="agregar_libro.php">Agregar libro</a>
      <a class="btn btn-sm btn-outline-light" href="logout.php">Salir</a>
    <?php else: ?><a class="btn btn-sm btn-outline-light" href="login.php">Acceso administrador</a><?php endif; ?>
  </div>
</div></nav>
<main class="container py-4">
