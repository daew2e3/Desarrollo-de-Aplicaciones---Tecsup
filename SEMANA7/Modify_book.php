<?php
include 'db.php';

$id = intval($_POST['id']);

$stmt = $conn->prepare(
    "UPDATE libros SET titulo=?, autor=?, anio=?, especialidad=?, editorial=?, url_recurso=?
     WHERE id=?"
);
$stmt->bind_param("ssisssi",
    $_POST['titulo'],
    $_POST['autor'],
    $_POST['anio'],
    $_POST['especialidad'],
    $_POST['editorial'],
    $_POST['url_recurso'],
    $id
);

if ($stmt->execute()) {
    header("Location: List_books.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>