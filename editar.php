<?php
include("conexion.php");

$id = $_GET['id'] ?? 0;
$row = mysqli_fetch_assoc(mysqli_query($cn, "SELECT * FROM test WHERE id=$id"));

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $apellidos = $_POST['apellidos'];
    $nombres = $_POST['nombres'];
    $escuela = $_POST['escuela'];
    $edad = $_POST['edad'];
    $fecha = $_POST['fecha'];
    $correo = $_POST['correo'];

    mysqli_query($cn, "UPDATE test SET 
        apellidos='$apellidos',
        nombres='$nombres',
        escuela='$escuela',
        edad=$edad,
        fecha='$fecha',
        correo='$correo'
    WHERE id=$id");

    header("Location: historial.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar - Test Kuder</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="hoja">

<h2>EDITAR DATOS DEL ALUMNO</h2>

<form method="POST">
<div class="datos">
    <label>APELLIDOS: <input type="text" name="apellidos" value="<?= $row['apellidos'] ?>" required></label>
    <label>NOMBRES: <input type="text" name="nombres" value="<?= $row['nombres'] ?>" required></label>
    <label>ESCUELA: <input type="text" name="escuela" value="<?= $row['escuela'] ?>" required></label>
    <label>EDAD: <input type="number" name="edad" value="<?= $row['edad'] ?>" required></label>
    <label>FECHA: <input type="date" name="fecha" value="<?= $row['fecha'] ?>" required></label>
    <label>CORREO: <input type="email" name="correo" value="<?= $row['correo'] ?>" required></label>
</div>

<br>
<div style="display:flex; gap:10px;">
    <button type="submit" style="flex:1; padding:10px;">GUARDAR</button>
    <a href="historial.php" style="flex:1;"><button type="button" style="width:100%; padding:10px;">CANCELAR</button></a>
</div>

</form>

</div>
</body>
</html>