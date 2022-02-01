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
			'input_ServiceProviderCode' => '900098',
			'input_CustomerMSISDN' => $msisdn,
			'input_Amount' => $amount,
			'input_TransactionReference' => $reference,
			'input_ThirdPartyReference' => $third_party_reference
		];
		$payload = json_encode($payload);
		$request_handle = curl_init(
			'https://' .'api.vm.co.mz' . ':18352/ipg/v1x/c2bPayment/singleStage/'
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
        //var_dump($result);      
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
            'input_ServiceProviderCode' => "900098",
            'input_InitiatorIdentifier' => "MPesa2018",
            'input_SecurityCredential' => "Mpesa2019",

        ];

        $payload = json_encode($payload);
        $request_handle = curl_init('https://' . 'api.vm.co.mz' . ':18354/ipg/v1x/reversal/');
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

    /**
     * Initiates a transaction Query on the M-Pesa API.
     * @param string $query_reference
     * @param string $third_party_reference
     * @return TransactionResponseInterface
     */
    public function query(
        string $query_reference,
        string $third_party_reference
    ): TransactionResponseInterface
    {
        $payload = [
            'input_QueryReference' => $query_reference,
            'input_ServiceProviderCode' => $this->config->getServiceProviderCode(),
            'input_ThirdPartyReference' => $third_party_reference
        ];
        $payload = http_build_query($payload);
        $request_handle = curl_init(
            'https://' . $this->config->getApiHost() . ':18353/ipg/v1x/queryTransactionStatus/?' . $payload
        );
        curl_setopt($request_handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($request_handle, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Origin: ' . $this->config->getOrigin(),
            'Authorization: ' . $this->config->getBearerToken()
        ]);
        $result = curl_exec($request_handle);
        return new TransactionResponse($result);
    }
	
	public function getBearerToken(): string
	{
		$key = "-----BEGIN PUBLIC KEY-----\n";
		$key .= wordwrap('MIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEAyrOP7fgXIJgJyp6nP/Vtlu8kW94Qu+gJjfMaTNOSd/mQJChqXiMWsZPH8uOoZGeR/9m7Y8vAU83D96usXUaKoDYiVmxoMBkfmw8DJAtHHt/8LWDdoAS/kpXyZJ5dt19Pv+rTApcjg7AoGczT+yIU7xp4Ku23EqQz70V5Rud+Qgerf6So28Pt3qZ9hxgUA6lgF7OjoYOIAKPqg07pHp2eOp4P6oQW8oXsS+cQkaPVo3nM1f+fctFGQtgLJ0y5VG61ZiWWWFMOjYFkBSbNOyJpQVcMKPcfdDRKq+9r5DFLtFGztPYIAovBm3a1Q6XYDkGYZWtnD8mDJxgEiHWCzog0wZqJtfNREnLf1g2ZOanTDcrEFzsnP2MQwIatV8M6q/fYrh5WejlNm4ujnKUVbnPMYH0wcbXQifSDhg2jcnRLHh9CF9iabkxAzjbYkaG1qa4zG+bCidLCRe0cEQvt0+/lQ40yESvpWF60omTy1dLSd10gl2//0v4IMjLMn9tgxhPp9c+C2Aw7x2Yjx3GquSYhU6IL41lrURwDuCQpg3F30QwIHgy1D8xIfQzno3XywiiUvoq4YfCkN9WiyKz0btD6ZX02RRK6DrXTFefeKjWf0RHREHlfwkhesZ4X168Lxe9iCWjP2d0xUB+lr10835ZUpYYIr4Gon9NTjkoOGwFyS5ECAwEAAQ==', 60, "\n", true);
		$key .= "\n-----END PUBLIC KEY-----";
		$pk = openssl_get_publickey($key);
		openssl_public_encrypt('jjxvwyerlfwb7mzf0gasn6w121vh5vnc', $token, $pk, OPENSSL_PKCS1_PADDING);
		return 'Bearer ' . base64_encode($token);
	}

	
	
}
?>