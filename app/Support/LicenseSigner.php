<?php

namespace App\Support;

class LicenseSigner
{
    public function sign(array $payload, string $keyId, string $secretKeyB64): string
    {
        $header = ['alg' => 'EdDSA', 'typ' => 'JWT', 'kid' => $keyId];
        $headerB64 = $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $payloadB64 = $this->base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES));
        $message = $headerB64.'.'.$payloadB64;

        $secret = base64_decode($secretKeyB64, true);
        if ($secret === false || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
            throw new \RuntimeException('LICENSE_SIGNING_SECRET is invalid.');
        }

        $signature = sodium_crypto_sign_detached($message, $secret);

        return $message.'.'.$this->base64UrlEncode($signature);
    }

    /**
     * @return array{0: string, 1: string} [secret_b64, public_b64]
     */
    public static function generateKeyPair(): array
    {
        $pair = sodium_crypto_sign_keypair();

        return [
            base64_encode(sodium_crypto_sign_secretkey($pair)),
            base64_encode(sodium_crypto_sign_publickey($pair)),
        ];
    }

    public static function publicKeyFromSecret(string $secretKeyB64): string
    {
        $secret = base64_decode($secretKeyB64, true);
        if ($secret === false || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
            throw new \RuntimeException('LICENSE_SIGNING_SECRET is invalid.');
        }

        return base64_encode(sodium_crypto_sign_publickey_from_secretkey($secret));
    }

    public function base64UrlEncode(string $raw): string
    {
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }
}
