<?php

namespace App\Helpers;

use Exception;

class ConnectIPSToken
{
    /**
     * Generate ConnectIPS token from PFX/PEM file
     *
     * @param string $merchantId
     * @param string $appId
     * @param string $appPassword
     * @param string $referenceId
     * @param string|float $txnAmt
     * @return string Base64 encoded signature
     * @throws Exception
     */
    public static function generateToken($merchantId, $appId, $referenceId, $txnAmt)
    {
        // Include app password in the data string
        $data = "MERCHANTID={$merchantId},APPID={$appId},REFERENCEID={$referenceId},TXNAMT={$txnAmt}";

        // Path to your PEM (converted from PFX)
        $certFile = storage_path('app/certificates/CREDITOR.pem');
        $certPassword = env('CONNECT_IPS_CERT_PASSWORD', null); // optional for PEM

        try {
            if (!file_exists($certFile)) {
                throw new Exception("PFX/PEM file not found at: {$certFile}");
            }

            $certContent = file_get_contents($certFile);
            if ($certContent === false) {
                throw new Exception("Unable to read certificate file. Check permissions.");
            }

            // Extract private key
            $privateKey = openssl_pkey_get_private($certContent, $certPassword);
            if (!$privateKey) {
                throw new Exception("Failed to extract private key from certificate. Check password.");
            }

            // Sign the data
            $signature = '';
            if (!openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
                throw new Exception("Failed to sign data with private key.");
            }

            openssl_free_key($privateKey); // release key resource

            return base64_encode($signature);

        } catch (Exception $e) {
            throw new Exception("ConnectIPSToken Error: " . $e->getMessage(), $e->getCode(), $e);
        }
    }
}
