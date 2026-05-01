<?php
include 'db.php';
$result = $conn->query("SELECT * FROM libros ORDER BY titulo");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca TECSUP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Biblioteca Digital TECSUP</h2>
    <a href="FormBooks.html" class="btn btn-primary mb-3">+ Agregar Libro</a>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Año</th>
                <th>Especialidad</th>
                <th>Editorial</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['titulo']) ?></td>
                <td><?= htmlspecialchars($row['autor']) ?></td>
                <td><?= $row['anio'] ?></td>
                <td><?= htmlspecialchars($row['especialidad']) ?></td>
                <td><?= htmlspecialchars($row['editorial']) ?></td>
                <td>
                    <a href="<?= htmlspecialchars($row['url_recurso']) ?>" target="_blank"
                       class="btn btn-success btn-sm">Leer libro</a>
                    <a href="Edit.php?id=<?= $row['id'] ?>"
                       class="btn btn-warning btn-sm">Editar</a>
                    <a href="Delete.php?id=<?= $row['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar este libro?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>