<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;
use Illuminate\Support\Facades\Log;
class ConnectIPSService
{
    protected string $baseUrl;
    protected string $merchantId;
    protected string $appId;
    protected string $password;

    public function __construct()
    {
        $this->baseUrl = config('connectips.base_url');
        $this->merchantId = config('connectips.merchant_id');
        $this->appId = config('connectips.app_id');
        $this->password = config('connectips.password'); // Corrected key
    }

    /**
     * Validate a ConnectIPS transaction
     *
     * @param string $referenceId
     * @param float $txnAmt
     * @param string $token
     * @return array
     * @throws Exception
     */
    public function validateTransaction(string $referenceId, float $txnAmt, string $token): array
    {
        $url = rtrim($this->baseUrl, '/') . '/connectipswebws/api/creditor/validatetxn';
          // 🚀 Request log
    Log::info('ConnectIPS ValidateTxn Request', [
        'url' => $url,
        'merchantId' => $this->merchantId,
        'password' => $this->password,
        'appId' => $this->appId,
        'referenceId' => $referenceId,
        'txnAmt' => $txnAmt,
        'token' => $token
    ]);
        $response = Http::withBasicAuth($this->appId, $this->password)
            ->post($url, [
                "merchantId" => $this->merchantId,
                "appId" => $this->appId,
                "referenceId" => $referenceId,
                "txnAmt" => $txnAmt,
                "token" => $token
            ]);

        if ($response->failed()) {
            throw new Exception('ConnectIPS API request failed: ' . $response->body());
        }

        return $response->json();
    }
    
    
    public function ipsDetails(string $referenceId, float $txnAmt, string $token): array
    {
        $url = rtrim($this->baseUrl, '/') . '/connectipswebws/api/creditor/gettxndetail';
          //Request log
    Log::info('ConnectIPS ValidateTxn Request', [
        'url' => $url,
        'merchantId' => $this->merchantId,
        'password' => $this->password,
        'appId' => $this->appId,
        'referenceId' => $referenceId,
        'txnAmt' => $txnAmt,
        'token' => $token
    ]);
        $response = Http::withBasicAuth($this->appId, $this->password)
            ->post($url, [
                "merchantId" => $this->merchantId,
                "appId" => $this->appId,
                "referenceId" => $referenceId,
                "txnAmt" => $txnAmt,
                "token" => $token
            ]);

        if ($response->failed()) {
            throw new Exception('ConnectIPS API request failed: ' . $response->body());
        }

        return $response->json();
    }
}
