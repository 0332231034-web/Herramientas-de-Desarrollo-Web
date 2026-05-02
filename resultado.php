<?php
session_start();

$r = $_SESSION['resultado'] ?? [];

// descripciones reales
$desc = [
0=>"Actividad al aire libre: actividades en campo, bosques o mar.",
1=>"Interés mecánico: trabajar con máquinas y herramientas.",
2=>"Interés por el cálculo: trabajar con números.",
3=>"Interés científico: investigar causas y resolver problemas.",
4=>"Interés persuasivo: convencer y tratar con personas.",
5=>"Interés artístico: creatividad, diseño, dibujo.",
6=>"Interés literario: lectura y escritura.",
7=>"Interés musical: música, canto, instrumentos.",
8=>"Interés social: ayudar a otras personas.",
9=>"Interés oficina: trabajo ordenado y administrativo."
];
// SIGNIFICADO
$detalle = [
0=>"Actividades en campo, bosques o mar.",
1=>"Trabajo con máquinas y herramientas.",
2=>"Interés por números y cálculos.",
3=>"Investigación científica.",
4=>"Persuadir, vender, liderar.",
5=>"Creatividad, diseño y arte.",
6=>"Lectura y escritura.",
7=>"Música e instrumentos.",
8=>"Ayudar a personas.",
9=>"Trabajo administrativo."
];

// TOP AREAS
$areas = array_keys($r);
$top1 = $areas[0];
$top2 = $areas[1];

// COMBINACIONES COMPLETAS (TU CUADRO)
$comb = [
"01"=>"Ingenieros agrónomos, civiles, minas, petróleo",
"02"=>"Ingenieros agrónomos, meteorólogos",
"03"=>"Agrónomos, forestales, geólogos, veterinarios",
"08"=>"Educación física, trabajo social",
"12"=>"Ingenieros civiles, eléctricos, mecánicos",
"13"=>"Ingenieros, químicos, odontólogos",
"14"=>"Ingenieros industriales, ventas técnicas",
"15"=>"Arquitectos, textiles",
"17"=>"Ingeniero de sonido",
"18"=>"Profesores técnicos",
"23"=>"Matemáticos, físicos",
"24"=>"Economistas",
"25"=>"Arquitectos, ingenieros",
"28"=>"Economistas, profesores matemáticas",
"29"=>"Contadores, banca",
"34"=>"Ciencias sociales, farmacéuticos",
"35"=>"Arquitectos, médicos",
"36"=>"Psicólogos, sociólogos",
"37"=>"Ingeniero de sonido",
"38"=>"Psicólogos, médicos",
"45"=>"Diseño, cine",
"46"=>"Abogados, periodistas",
"47"=>"Actores, músicos",
"48"=>"Pedagogos, trabajo social",
"49"=>"Administradores",
"56"=>"Escritores, actores",
"58"=>"Profesores artes",
"67"=>"Música, actuación",
"68"=>"Ciencias sociales",
"69"=>"Secretariado",
"78"=>"Profesores música",
"89"=>"Profesores comerciales"
];

$combo = $top1.$top2;
$combo2 = $top2.$top1;
?>

<link rel="stylesheet" href="css/estilos.css">

<div class="hoja">

<h2>RESULTADOS DEL TEST</h2>

<!-- TABLA -->
<h3>INTERÉS VOCACIONAL</h3>

<table border="1" width="100%" cellpadding="5">
<tr>
<th>Área</th>
<th>Nombre</th>
<th>Puntaje</th>
<th>Detalle</th>
</tr>

<?php foreach($r as $a=>$v): ?>
<tr>
<td><?= $a ?></td>
<td><?= $desc[$a] ?></td>
<td><?= $v ?></td>
<td><?= $detalle[$a] ?></td>
</tr>
<?php endforeach; ?>

</table>

<br>

<!-- AREA PRINCIPAL -->
<h3>ÁREA PRINCIPAL</h3>
<p><strong><?= $desc[$top1] ?></strong></p>
<p><?= $detalle[$top1] ?></p>

<br>

<!-- COMBINACION -->
<h3>COMBINACIÓN VOCACIONAL</h3>

<?php
if(isset($comb[$combo])){
    echo "<p><strong>$combo:</strong> ".$comb[$combo]."</p>";
}
elseif(isset($comb[$combo2])){
    echo "<p><strong>$combo2:</strong> ".$comb[$combo2]."</p>";
}
else{
    echo "<p>No definida</p>";
}
?>

<br>

<!-- DIAGNOSTICO AUTOMATICO -->
<h3>DIAGNÓSTICO</h3>

<?php
if($r[$top1] >= 20){
    echo "Alto interés en ".$desc[$top1];
}else{
    echo "Interés moderado en ".$desc[$top1];
}
?>

<br><br>

<!-- PERSONALIDAD AUTOMATICA -->
<h3>PERSONALIDAD</h3>

<?php
if($top1 == 3) echo "Perfil analítico";
elseif($top1 == 5) echo "Perfil creativo";
elseif($top1 == 8) echo "Perfil social";
else echo "Perfil general";
?>

<br><br>

<a href="index.php">
<button>NUEVO TEST</button>
</a>

</div>