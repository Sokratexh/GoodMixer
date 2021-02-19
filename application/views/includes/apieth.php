 <?php
 header('Content-Type: application/json');
 error_reporting(0);
 ini_set('display_errors', 0); 
 $urlltc = "https://www.bitstamp.net/api/v2/ticker/ethusd/";
 $fgcltc = file_get_contents($urlltc);
 $jsonltc = json_decode($fgcltc, true);
 $ethprice = $jsonltc["last"]; 

 $dataeth = ['ethpreco' => $ethprice ];
 //$dataeth = ['ethpreco' => (time() % 1000) * 5];
 echo json_encode($dataeth);
 
 ?>
