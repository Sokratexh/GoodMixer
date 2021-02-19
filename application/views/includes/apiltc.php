 <?php
header('Content-Type: application/json');
 error_reporting(0);
 ini_set('display_errors', 0); 
 $urlltc = "https://www.bitstamp.net/api/v2/ticker/ltcusd/";
 $fgcltc = file_get_contents($urlltc);
 $jsonltc = json_decode($fgcltc, true);
 $priceltc = $jsonltc["last"]; 

$dataltc = ['ltcpreco' => $priceltc ];
// $dataltc = ['ltcpreco' => (time() % 1000) * 5];
 echo json_encode($dataltc);
 
 ?>
