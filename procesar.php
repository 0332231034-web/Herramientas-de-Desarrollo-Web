<?php
session_start();
include("conexion.php");

// datos alumno
$apellidos=$_POST['apellidos'];
$nombres=$_POST['nombres'];
$escuela=$_POST['escuela'];
$edad=$_POST['edad'];
$fecha=$_POST['fecha'];
$correo=$_POST['correo'];

// guardar test
mysqli_query($cn,"INSERT INTO test(apellidos,nombres,escuela,edad,fecha,correo)
VALUES('$apellidos','$nombres','$escuela',$edad,'$fecha','$correo')");

$test_id=mysqli_insert_id($cn);

// respuestas
for($i=1;$i<=60;$i++){
$v=$_POST["p$i"];
mysqli_query($cn,"INSERT INTO respuestas(test_id,pregunta,valor)
VALUES($test_id,$i,$v)");
}

// mapeo
$areas=[
0=>[1,6,11,16,21,26],
1=>[2,7,12,17,22,27],
2=>[3,8,13,18,23,28],
3=>[4,9,14,19,24,29],
4=>[5,10,15,20,25,30],
5=>[31,36,41,46,51,56],
6=>[32,37,42,47,52,57],
7=>[33,38,43,48,53,58],
8=>[34,39,44,49,54,59],
9=>[35,40,45,50,55,60]
];

$resultados=[];

foreach($areas as $a=>$pregs){
$s=0;
foreach($pregs as $p){$s+=$_POST["p$p"];}
$resultados[$a]=$s;
}

arsort($resultados);
$_SESSION['resultado']=$resultados;
$_SESSION['apellidos'] = $apellidos;
$_SESSION['nombres'] = $nombres;
$_SESSION['escuela'] = $escuela;
$_SESSION['edad'] = $edad;
$_SESSION['fecha'] = $fecha;
$_SESSION['correo'] = $correo;

// top areas
$areas_keys = array_keys($resultados);
$top1 = $areas_keys[0];
$top2 = $areas_keys[1];
$combo = $top1.$top2;

mysqli_query($cn, "UPDATE test SET 
    area1=$top1, 
    area2=$top2, 
    recomendacion='$combo'
WHERE id=$test_id");

header("Location: resultado.php");
exit;
?>