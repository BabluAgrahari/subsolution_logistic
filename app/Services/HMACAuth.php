<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HMACAuth
{
    protected string $secretKey;
    protected string $algorithm;
    protected string $headerName = 'X-Wallet-Signature';
    protected string $timestampHeader = 'X-Timestamp';

    public function __construct(?string $secretKey = null, string $algorithm = 'sha256')
    {
        $this->secretKey = $secretKey ?? env('HMAC_SECRET_KEY', 'production-hmac-secret-key-256-bit-minimum-ultra-secure-change-me');
        $this->algorithm = $algorithm;
    }

    public function sha256Hash(string $input): string
    {
        return strtolower(hash('sha256', $input));
    }

    public function createPayload(string $method, string $uri, string $body, int $timestamp): string
    {
        $payload = strtoupper($method) . ':' . $uri . ':' . $timestamp;

        if (!empty(trim($body))) {
            $bodyHash = $this->sha256Hash($body);
            $payload .= ':' . $bodyHash;
        }

        return $payload;
    }

    public function generateSignatureWithTimestamp(string $payload, int $timestamp): string
    {
        $timestampedPayload = $timestamp . ':' . $payload;
        return base64_encode(hash_hmac($this->algorithm, $timestampedPayload, $this->secretKey, true));
    }

    public function generateSignature(string $method, string $uri, string $body = ''): array
    {
        $timestamp = time();
        $payload = $this->createPayload($method, $uri, $body, $timestamp);
        $signature = $this->generateSignatureWithTimestamp($payload, $timestamp);
        $formattedHeader = "t={$timestamp},v1={$signature}";

        return [
            'signature' => $signature,
            'timestamp' => $timestamp,
            'formattedHeader' => $formattedHeader,
        ];
    }

    
    public function generateAuthHeaders(string $method, string $uri, string $body = ''): array
    {
        $result = $this->generateSignature($method, $uri, $body);

        if (app()->isLocal()) {
            Log::debug('🔐 HMAC Debug:', [
                'method' => strtoupper($method),
                'uri' => $uri,
                'body' => strlen($body) > 100 ? substr($body, 0, 100) . '...' : $body,
                'timestamp' => $result['timestamp'],
                'signature' => substr($result['signature'], 0, 20) . '...',
                'formattedHeader' => substr($result['formattedHeader'], 0, 50) . '...',
                'secretKey' => substr($this->secretKey, 0, 10) . '...',
            ]);
        }

        return [
            $this->headerName => $result['formattedHeader'],
            $this->timestampHeader => (string) $result['timestamp'],
            'Content-Type' => 'application/json',
        ];
    }

}