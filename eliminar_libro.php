<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db_connect.php'; require_once __DIR__ . '/funciones.php'; requiereLogin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido.'); }
validarCsrf();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('Identificador inválido.'); }
$stmt = $pdo->prepare('DELETE FROM libros WHERE id=:id'); $stmt->execute(['id' => $id]);
header('Location: index.php?mensaje=' . rawurlencode($stmt->rowCount() ? 'Libro eliminado.' : 'No se encontró ese libro.'));
exit;
