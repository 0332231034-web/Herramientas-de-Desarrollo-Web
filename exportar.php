<?php
include("conexion.php");

$result = mysqli_query($cn, "SELECT * FROM test ORDER BY id DESC");

$contenido = "<table border='1'>";
$contenido .= "<tr>
    <th>ID</th>
    <th>Apellidos</th>
    <th>Nombres</th>
    <th>Escuela</th>
    <th>Edad</th>
    <th>Fecha</th>
    <th>Correo</th>
    <th>Área 1</th>
    <th>Área 2</th>
    <th>Recomendación</th>
    <th>Fecha Registro</th>
</tr>";

while($row = mysqli_fetch_assoc($result)){
    $contenido .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['apellidos']}</td>
        <td>{$row['nombres']}</td>
        <td>{$row['escuela']}</td>
        <td>{$row['edad']}</td>
        <td>{$row['fecha']}</td>
        <td>{$row['correo']}</td>
        <td>{$row['area1']}</td>
        <td>{$row['area2']}</td>
        <td>{$row['recomendacion']}</td>
        <td>{$row['created_at']}</td>
    </tr>";
}

$contenido .= "</table>";

file_put_contents("registro_KUDER.xls", $contenido);

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=registro_KUDER.xls");
echo $contenido;
?>