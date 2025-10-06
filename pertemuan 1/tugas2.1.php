<?php
$jsonobj = '{"Rina": 21, "Kala": 25, "Sasa": 30}';

$obj = json_decode($jsonobj);

//mengakses nilai object
echo $obj->Rina;
echo $obj->Kala;
echo $obj->Sasa;
?>
