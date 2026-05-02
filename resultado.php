<?php
session_start();

$r = $_SESSION['resultado'] ?? [];

// descripciones reales
$desc = [
0=>"Actividad al aire libre",
1=>"Interés mecánico",
2=>"Interés por el cálculo",
3=>"Interés científico",
4=>"Interés persuasivo",
5=>"Interés artístico",
6=>"Interés literario",
7=>"Interés musical",
8=>"Interés social",
9=>"Interés oficina"
];
// SIGNIFICADO
$detalle = [
    0 => "Interés y agrado por actividades en el campo, bosques o mar.",
    1 => "Trabajar con máquinas y herramientas, construir o arreglar artefactos mecánicos y eléctricos.",
    2 => "Agrado por trabajar con números.",
    3 => "Investigar la razón de los hechos, descubrir causas y resolver problemas.",
    4 => "Tratar con la gente, influir en su opinión, convencer y vender.",
    5 => "Hacer trabajos creativos: dibujar, pintar, decorar, modelar, esculpir.",
    6 => "Gusto por leer y expresar ideas en forma oral o escrita.",
    7 => "Asistir a conciertos, tocar instrumentos, cantar, bailar o estudiar música.",
    8 => "Disposición altruista: remediar necesidades del prójimo y procurar su bienestar.",
    9 => "Trabajo de escritorio que requiere exactitud, orden y precisión."
];

// TOP AREAS
$areas = array_keys($r);
$top1 = $areas[0];
$top2 = $areas[1];

// RECOMENDACIÓN VOCACIONAL
$comb = [
    "0" => "Ing. agrónomos\nIng. forestales\nIng. de minas\nIng. pesqueros\nGeólogos\nOficiales del ejército, marina, aviación, policía\nProf. de educación física\nPsicólogos\nAvicultores",
    "1" => "Ing. civiles\nIng. electricistas\nIng. industriales\nIng. mecánicos\nIng. metalúrgicos\nIng. químicos\nAviadores\nTécnicos en radio y TV\nEbanistas",
    "2" => "Auditores\nContadores públicos\nEconomistas\nEstadígrafos\nMatemáticos\nFunc. bancarios",
    "3" => "Antropólogos\nAstrónomos\nBiólogos\nFísicos\nIng. electrónicos\nIng. químicos\nMédicos\nOdontólogos\nPsicólogos\nQuímicos\nQuímicos farmacéuticos\nTéc. de laboratorio",
    "4" => "Abogados\nAdministradores de negocios\nDiplomáticos\nPeriodistas\nPolíticos\nAgentes de seguros\nAgentes de publicidad\nJefes de ventas\nLocutores de radio y TV",
    "5" => "Arquitectos\nDecoradores de interiores\nDibujantes\nPintores\nEscultores\nFotógrafos",
    "6" => "Escritores\nJuristas\nLingüistas\nPeriodistas\nProf. de letras\nTraductores",
    "7" => "Compositores\nMúsicos\nProf. de música\nArtistas de ballet",
    "8" => "Consejeros vocacionales\nEnfermeros\nMédicos\nPedagogos\nSacerdotes y religiosos\nTrab. sociales",
    "9" => "Archivistas\nContadores\nMecanógrafos\nSecretarios\nTaquígrafos\nManejo de computadoras"
];

$combo = $top1.$top2;
$combo2 = $top2.$top1;
?>

<link rel="stylesheet" href="css/estilos.css">

<div class="hoja">

<h2>RESULTADOS DEL TEST</h2>

<h3>DATOS DEL ALUMNO</h3>

<p><strong>Apellidos:</strong></p>
<p><?= $_SESSION['apellidos'] ?></p>
<p><strong>Nombres:</strong> <?= $_SESSION['nombres'] ?></p>
<p><strong>Escuela:</strong> <?= $_SESSION['escuela'] ?></p>
<p><strong>Edad:</strong> <?= $_SESSION['edad'] ?></p>
<p><strong>Fecha:</strong> <?= $_SESSION['fecha'] ?></p>
<p><strong>Correo:</strong> <?= $_SESSION['correo'] ?></p>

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
<h3>RECOMENDACIÓN VOCACIONAL</h3>

<?php
if(isset($comb[$combo])){
    echo "<p><strong>$combo:</strong><br> ".nl2br($comb[$combo])."</p>";
}elseif(isset($comb[$combo2])){
    echo "<p><strong>$combo2:</strong><br> ".nl2br($comb[$combo2])."</p>";
}elseif(isset($comb["$top1"])){
    echo nl2br($comb[(string)$top1]);
}else{
    echo "<p>No definida</p>";
}
?>

<br>

<!-- DIAGNOSTICO AUTOMATICO -->
<h3>DIAGNÓSTICO</h3>

<?php
if($r[$top1] >= 21){
    echo "Alto interés en ".$desc[$top1];
}else if($r[$top1] >= 14){
    echo "Interés moderado en ".$desc[$top1];
}else{
    echo "Bajo Interés en ".$desc[$top1];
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

<div style="display:flex; gap:10px;">
<button onclick="window.print()" style="flex:1; padding:10px;">IMPRIMIR</button>
<a href="exportar.php" style="flex:1;" download><button style="width:100%; padding:10px;">DESCARGAR</button></a>
<a href="index.php" style="flex:1;"><button style="width:100%; padding:10px;">NUEVO TEST</button></a>
</div>

</div>