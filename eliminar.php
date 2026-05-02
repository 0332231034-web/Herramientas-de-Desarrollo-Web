<?php
include("conexion.php");

$id = $_GET['id'] ?? 0;

mysqli_query($cn, "DELETE FROM respuestas WHERE test_id=$id");
mysqli_query($cn, "DELETE FROM test WHERE id=$id");

header("Location: historial.php");
exit;
?>