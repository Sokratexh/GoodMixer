<?php
class Transaction{
	public $name;
	public $eye;
	public $age;
	

	public function c2b(
		float $amount,
		string $msisdn,
		string $reference,
		string $third_party_reference
	)
	{
		$amount = round($amount, 2);
		$payload = [
			'input_ServiceProviderCode' => 171717,
			'input_CustomerMSISDN' => $msisdn,
			'input_Amount' => $amount,
			'input_TransactionReference' => $reference,
			'input_ThirdPartyReference' => $third_party_reference
		];
		$payload = json_encode($payload);
		$request_handle = curl_init(
			'https://' .'api.sandbox.vm.co.mz' . ':18352/ipg/v1x/c2bPayment/singleStage/'
		);
		curl_setopt($request_handle, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($request_handle, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Content-Length: ' . strlen($payload),
			'Origin: ' . 'developer.mpesa.vm.co.mz',
			'Authorization: ' . $this->getBearerToken()
		]);
		curl_setopt($request_handle, CURLOPT_CUSTOMREQUEST, 'POST');
		curl_setopt($request_handle, CURLOPT_POSTFIELDS, $payload);
		$result = curl_exec($request_handle);
	//	$response_data = json_decode($result);
	//	print_r($response_data);
	//	$user_data = $response_data->output_ResponseCode;


		


		return ($result);
	}


	public function b2c(
		float $amount,
		string $msisdn,
		string $reference,
		string $third_party_reference
	)
	{
        //$msisdn = ValidationHelper::normalizeMSISDN($msisdn);
		$amount = round($amount, 2);
		$payload = [
			'input_ServiceProviderCode' => '171717',
			'input_CustomerMSISDN' => $msisdn,
			'input_Amount' => $amount,
			'input_TransactionReference' => $reference,
			'input_ThirdPartyReference' => $third_party_reference
		];
		$payload = json_encode($payload);
		$request_handle = curl_init(
			'https://' . 'api.sandbox.vm.co.mz' . ':18345/ipg/v1x/b2cPayment/'
		);
		curl_setopt($request_handle, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($request_handle, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Content-Length: ' . strlen($payload),
			'Origin: ' . 'developer.mpesa.vm.co.mz',
			'Authorization: ' . $this->getBearerToken()
		]);
		curl_setopt($request_handle, CURLOPT_CUSTOMREQUEST, 'POST');
		curl_setopt($request_handle, CURLOPT_POSTFIELDS, $payload);
		$result = curl_exec($request_handle);
		return ($result);    
	}
	
	public function reversal(
		float $amount,
		string $transaction_id,
		string $third_party_reference
	)
	{
		$amount = round($amount, 2);
		$payload = [
			'input_Amount' => $amount,
			'input_TransactionID' => $transaction_id,
			'input_ThirdPartyReference' => $third_party_reference,
			'input_ServiceProviderCode' => "171717",
			'input_InitiatorIdentifier' => "MPesa2018",
			'input_SecurityCredential' => "Mpesa2019",

		];

		$payload = json_encode($payload);
		$request_handle = curl_init('https://' . 'api.sandbox.vm.co.mz' . ':18354/ipg/v1x/reversal/');
		curl_setopt($request_handle, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($request_handle, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Content-Length: ' . strlen($payload),
			'Origin: ' . 'developer.mpesa.vm.co.mz',
			'Authorization: ' . $this->getBearerToken()
		]);
		curl_setopt($request_handle, CURLOPT_CUSTOMREQUEST, 'PUT');
		curl_setopt($request_handle, CURLOPT_POSTFIELDS, $payload);
		$result = curl_exec($request_handle);
        return $result; //TransactionResponse($result);
    }
    
    public function getBearerToken(): string
    {
    	$key = "-----BEGIN PUBLIC KEY-----\n";
    	$key .= wordwrap('MIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEAmptSWqV7cGUUJJhUBxsMLonux24u+FoTlrb+4Kgc6092JIszmI1QUoMohaDDXSVueXx6IXwYGsjjWY32HGXj1iQhkALXfObJ4DqXn5h6E8y5/xQYNAyd5bpN5Z8r892B6toGzZQVB7qtebH4apDjmvTi5FGZVjVYxalyyQkj4uQbbRQjgCkubSi45Xl4CGtLqZztsKssWz3mcKncgTnq3DHGYYEYiKq0xIj100LGbnvNz20Sgqmw/cH+Bua4GJsWYLEqf/h/yiMgiBbxFxsnwZl0im5vXDlwKPw+QnO2fscDhxZFAwV06bgG0oEoWm9FnjMsfvwm0rUNYFlZ+TOtCEhmhtFp+Tsx9jPCuOd5h2emGdSKD8A6jtwhNa7oQ8RtLEEqwAn44orENa1ibOkxMiiiFpmmJkwgZPOG/zMCjXIrrhDWTDUOZaPx/lEQoInJoE2i43VN/HTGCCw8dKQAwg0jsEXau5ixD0GUothqvuX3B9taoeoFAIvUPEq35YulprMM7ThdKodSHvhnwKG82dCsodRwY428kg2xM/UjiTENog4B6zzZfPhMxFlOSFX4MnrqkAS+8Jamhy1GgoHkEMrsT5+/ofjCx0HjKbT5NuA2V/lmzgJLl3jIERadLzuTYnKGWxVJcGLkWXlEPYLbiaKzbJb2sYxt+Kt5OxQqC1MCAwEAAQ==', 60, "\n", true);
    	$key .= "\n-----END PUBLIC KEY-----";
    	$pk = openssl_get_publickey($key);
    	
    	openssl_public_encrypt('nkgmagpzj0s5mtfx70rsv9stdwhjniuf', $token, $pk, OPENSSL_PKCS1_PADDING);
    	return 'Bearer ' . base64_encode($token);
    }

    
    
}
?>