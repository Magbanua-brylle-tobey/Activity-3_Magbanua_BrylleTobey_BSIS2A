<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity 3: Grade Evaluator</title>
</head>
<body>
    
</body>
</html>

<?php

$magbanua_DSA = 59;
$magbanua_IM = 59;
$magbanua_DCN = 59;
$magbanua_MAD = 59;
$magbanua_WA = 59;
$magbanua_RLW = 59;
$magbanua_STS = 59;
$magbanua_PE = 59;

$magbanua_average = ($magbanua_DSA + $magbanua_IM + $magbanua_DCN + $magbanua_MAD + $magbanua_WA + $magbanua_RLW + $magbanua_STS + $magbanua_PE) / 8;

if ($magbanua_average >= 74.5) {
    $magbanua_remark = "<i><span style='color: green'>Passed</span></i>";
} else {
    $magbanua_remark = "<i><span style='color: red'>Failed</span></i>";
}

if ($magbanua_average >= 90) {
   $magbanua_letter_grade  = "<i><span style='color: green'>A</span></i>";
} else if ($magbanua_average >= 80) {
   $magbanua_letter_grade  = "<i><span style='color: green'>B</span></i>";
} else if ($magbanua_average >= 70) {
    $magbanua_letter_grade  = "<i><span style='color: yellow'>C</span></i>";
}  else if ($magbanua_average >= 60) {
    $magbanua_letter_grade  = "<i><span style='color: yellow'>D</span></i>";
} else {
    $magbanua_letter_grade  = "<i><span style='color: red'>F</span></i>";
}

echo "<h2><span style='color: green'><i><b>Grade Evaluator<br></i></b></span></h2>";

echo "<b>----------------------------------<br></b>";

echo "<i><b>Brylle Tobey G. Magbanua<br></b></i>";
echo "<i><b>BSIS-2A<br></b></i>";

echo "<b>----------------------------------<br></b>";

echo "<b>CC-DSA:</b> $magbanua_DSA<br>";
echo "<b>CC-IM:</b> $magbanua_IM<br>";
echo "<b>CC-DCN:</b> $magbanua_DCN<br>";
echo "<b>CT-MAD:</b> $magbanua_MAD<br>";
echo "<b>CT-WA:</b> $magbanua_WA<br>";
echo "<b>GE-RLW:</b> $magbanua_RLW<br>";
echo "<b>GE-STS:</b> $magbanua_STS<br>";
echo "<b>PE:</b> $magbanua_PE<br>";

echo "<b>----------------------------------<br></b>";

echo "<b>Average Grade:</b> $magbanua_average<br>";
echo "<b>Remark:</b> $magbanua_remark <br>";
echo "<b>Letter Grade:</b> $magbanua_letter_grade<br>"

?>