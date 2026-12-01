<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function obtenerCategorias(PDO $pdo): array
{
    return $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();
}

function obtenerLibros(PDO $pdo, string $busqueda = '', int $categoria = 0): array
{
    switch ($categoria > 0 ? 'categoria' : 'todas') {
        case 'categoria':
            $sql = 'SELECT l.*, c.nombre AS categoria FROM libros l JOIN categorias c ON c.id=l.categoria_id
                    WHERE (l.titulo LIKE :titulo OR l.autor LIKE :autor) AND c.id=:categoria
                    ORDER BY l.titulo';
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['titulo' => "%{$busqueda}%", 'autor' => "%{$busqueda}%", 'categoria' => $categoria]);
            break;
        default:
            $sql = 'SELECT l.*, c.nombre AS categoria FROM libros l JOIN categorias c ON c.id=l.categoria_id
                    WHERE l.titulo LIKE :titulo OR l.autor LIKE :autor ORDER BY l.titulo';
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['titulo' => "%{$busqueda}%", 'autor' => "%{$busqueda}%"]);
    }
    return $stmt->fetchAll();
}

function contarLibros(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM libros')->fetchColumn();
}

function requiereLogin(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
}

function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function validarCsrf(): void
{
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', (string) $_POST['csrf'])) {
        http_response_code(400);
        exit('La solicitud no es válida. Regresa e inténtalo de nuevo.');
    }
}

function validarLibro(PDO $pdo, array $datos): array
{
    $titulo = trim((string) ($datos['titulo'] ?? ''));
    $autor = trim((string) ($datos['autor'] ?? ''));
    $categoria = filter_var($datos['categoria_id'] ?? null, FILTER_VALIDATE_INT);
    $anioRaw = trim((string) ($datos['anio'] ?? ''));
    $anio = $anioRaw === '' ? null : filter_var($anioRaw, FILTER_VALIDATE_INT);
    $errores = [];
    $largoTitulo = function_exists('mb_strlen') ? mb_strlen($titulo) : strlen($titulo);
    $largoAutor = function_exists('mb_strlen') ? mb_strlen($autor) : strlen($autor);
    if ($titulo === '' || $largoTitulo > 180) $errores[] = 'El título es obligatorio (máximo 180 caracteres).';
    if ($autor === '' || $largoAutor > 150) $errores[] = 'El autor es obligatorio (máximo 150 caracteres).';
    if (!$categoria) {
        $errores[] = 'Selecciona una categoría.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM categorias WHERE id=:id');
        $stmt->execute(['id' => $categoria]);
        if ((int) $stmt->fetchColumn() === 0) $errores[] = 'La categoría seleccionada no existe.';
    }
    if ($anioRaw !== '' && (!$anio || $anio < 1 || $anio > (int) date('Y') + 1)) $errores[] = 'Escribe un año válido.';
    return [$errores, ['titulo' => $titulo, 'autor' => $autor, 'categoria_id' => $categoria, 'anio' => $anio]];
}

function guardarLibro(PDO $pdo, array $libro, ?int $id = null): void
{
    if ($id === null) {
        $stmt = $pdo->prepare('INSERT INTO libros (titulo, autor, categoria_id, anio) VALUES (:titulo, :autor, :categoria, :anio)');
        $stmt->execute(['titulo' => $libro['titulo'], 'autor' => $libro['autor'], 'categoria' => $libro['categoria_id'], 'anio' => $libro['anio']]);
        return;
    }
    $stmt = $pdo->prepare('UPDATE libros SET titulo=:titulo, autor=:autor, categoria_id=:categoria, anio=:anio WHERE id=:id');
    $stmt->execute(['titulo' => $libro['titulo'], 'autor' => $libro['autor'], 'categoria' => $libro['categoria_id'], 'anio' => $libro['anio'], 'id' => $id]);
}
