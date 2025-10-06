<?php
$jsonobj = '{"Rina": 21, "Kala": 25, "Sasa": 30}';

$arr = json_decode($jsonobj, true);

//mengakses nilai object
echo $arr["Rina"];
echo $arr["Kala"];
echo $arr["Sasa"];
?>
