<?php
include 'db.php';
$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM libros WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$libro = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Libro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Editar Libro</h2>
    <form action="Modify_book.php" method="POST">
        <input type="hidden" name="id" value="<?= $libro['id'] ?>">
        <div class="mb-2">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control"
                   value="<?= htmlspecialchars($libro['titulo']) ?>" required>
        </div>
        <div class="mb-2">
            <label>Autor</label>
            <input type="text" name="autor" class="form-control"
                   value="<?= htmlspecialchars($libro['autor']) ?>" required>
        </div>
        <div class="mb-2">
            <label>Año</label>
            <input type="number" name="anio" class="form-control"
                   value="<?= $libro['anio'] ?>" required>
        </div>
        <div class="mb-2">
            <label>Especialidad</label>
            <input type="text" name="especialidad" class="form-control"
                   value="<?= htmlspecialchars($libro['especialidad']) ?>">
        </div>
        <div class="mb-2">
            <label>Editorial</label>
            <input type="text" name="editorial" class="form-control"
                   value="<?= htmlspecialchars($libro['editorial']) ?>">
        </div>
        <div class="mb-2">
            <label>URL del recurso</label>
            <input type="url" name="url_recurso" class="form-control"
                   value="<?= htmlspecialchars($libro['url_recurso']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="List_books.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>