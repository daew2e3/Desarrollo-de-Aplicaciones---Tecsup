<?php
include 'db.php';

$stmt = $conn->prepare(
    "INSERT INTO libros (titulo, autor, anio, especialidad, editorial, url_recurso)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("ssisss",
    $_POST['titulo'],
    $_POST['autor'],
    $_POST['anio'],
    $_POST['especialidad'],
    $_POST['editorial'],
    $_POST['url_recurso']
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