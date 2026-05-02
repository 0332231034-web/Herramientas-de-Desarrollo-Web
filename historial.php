<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Historial - Test Kuder</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="hoja">

<h2>HISTORIAL DE TESTS</h2>

<table border="1" width="100%" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Apellidos</th>
    <th>Nombres</th>
    <th>Escuela</th>
    <th>Edad</th>
    <th>Fecha</th>
    <th>Área 1</th>
    <th>Área 2</th>
    <th>Recomendación</th>
    <th>Acciones</th>
</tr>

<?php
$result = mysqli_query($cn, "SELECT * FROM test ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)):
?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['apellidos'] ?></td>
    <td><?= $row['nombres'] ?></td>
    <td><?= $row['escuela'] ?></td>
    <td><?= $row['edad'] ?></td>
    <td><?= $row['fecha'] ?></td>
    <td><?= $row['area1'] ?></td>
    <td><?= $row['area2'] ?></td>
    <td><?= $row['recomendacion'] ?></td>
    <td>
        <a href="editar.php?id=<?= $row['id'] ?>">
            <img src="img/editar.png" width="25" title="Editar">
        </a>
        <a href="eliminar.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar este registro?')">
            <img src="img/eliminar.png" width="25" title="Eliminar">
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="index.php"><button>NUEVO TEST</button></a>

</div>
</body>
</html>