<!DOCTYPE html>
<html>
<head>
<title>Test Psicológico</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="hoja">

<h1>TEST PSICOLÓGICO VOCACIONAL</h1>

<form action="procesar.php" method="POST">

<h2>DATOS DEL ALUMNO</h2>

<div class="datos">
<label>APELLIDOS: <input type="text" name="apellidos" required></label>
<label>NOMBRES: <input type="text" name="nombres" required></label>
<label>ESCUELA PROFESIONAL: <input type="text" name="escuela" required></label>
<label>EDAD: <input type="number" name="edad" required></label>
<label>FECHA: <input type="date" name="fecha" required></label>
<label>CORREO: <input type="email" name="correo" required></label>
</div>

<h2>INSTRUCCIONES</h2>
<p>Marque del 1 al 5 según su preferencia.</p>

<?php
$preguntas = include("preguntas.php");

foreach ($preguntas as $num=>$texto):
?>

<div class="pregunta">
<p><?= $num ?>. <?= $texto ?></p>

<div class="opciones">
<?php for($i=1;$i<=5;$i++): ?>
<label><input type="radio" name="p<?= $num ?>" value="<?= $i ?>" required> <?= $i ?></label>
<?php endfor; ?>
</div>
</div>

<?php endforeach; ?>

<button type="submit">FINALIZAR TEST</button>

</form>

</div>

</body>
</html>