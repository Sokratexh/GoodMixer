<!DOCTYPE html>
<html>
<head>
	<title>MpesaT</title>
</head>
<body>
	<?php
	include('Transaction.php');
	$MpesaTest = new Transaction();

	$Rsl = $MpesaTest->c2b(10, '258840166268','T12344C', '11114');
//echo $MpesaTest->getBearerToken();
//840166268 |  ThirdPartyReference:  7ZTR6D 

	$response_data = json_decode($Rsl);
	print_r($response_data);
	$user_data = $response_data->output_ThirdPartyReference;


	$stdInstance = json_decode($Rsl);
	echo "<p>Resultado: ". $stdInstance->output_ResponseCode . PHP_EOL;
	$resultado = $stdInstance->output_ResponseCode;
	$valorSucesso = "INS-0";

	if ($resultado === $valorSucesso) {

		//echo "<p>*******Valido*******";
		require_once('../testnet/block_io.php');
		$apiKey = "bb97-734c-8bd8-aa88";
		$version = 2; // API version
		$pin = "JtrdxddfvbmK";
		$block_io = new BlockIo($apiKey, $pin, $version);



	//$newAddressInfo = $block_io->get_new_address();
		$getbalance = $block_io->get_balance();

	//$block_io->get_new_address();
    //echo $newAddressInfo; 
	//var_dump($newAddressInfo);  
		var_dump($getbalance);  
		
	}else{

		echo "*******Invalido*******<p>";
		require_once('../testnet/block_io.php');
		$apiKey = "bb97-734c-8bd8-aa88";
		$version = 2; // API version
		$pin = "JtrdxddfvbmK";
		$block_io = new BlockIo($apiKey, $pin, $version);



	//$newAddressInfo = $block_io->get_new_address();
		$getbalance = $block_io->get_balance();

	//$block_io->get_new_address();
    //echo $newAddressInfo; 
	//var_dump($newAddressInfo);  
		var_dump($getbalance);
	}

/*

if ( output_ResponseCode = INS-0 ){
	require_once ('../testnet/index.php');

}


*/

?>
</body>
</html>