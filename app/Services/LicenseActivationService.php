<?php

namespace App\Services;

use App\Models\Installation;
use App\Models\License;
use App\Models\ValidationEvent;
use App\Support\LicenseSigner;
use Illuminate\Support\Str;

class LicenseActivationService
{
    public function __construct(private LicenseSigner $signer) {}

    /**
     * @param  array<string, mixed>  $input
     * @return array{status:int, body:array<string, mixed>}
     */
    public function activate(array $input, string $requestId, ?string $ip): array
    {
        return $this->issue($input, $requestId, $ip, 'activate');
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array{status:int, body:array<string, mixed>}
     */
    public function revalidate(array $input, string $requestId, ?string $ip): array
    {
        return $this->issue($input, $requestId, $ip, 'revalidate');
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array{status:int, body:array<string, mixed>}
     */
    public function deactivate(array $input, string $requestId, ?string $ip): array
    {
        $license = $this->findLicense((string) ($input['license_key'] ?? ''));
        if ($license === null) {
            return $this->fail(401, 'invalid_key', 'deactivate', $requestId, $ip, $input);
        }

        $installation = Installation::query()
            ->where('license_id', $license->id)
            ->where('instance_id', $input['instance_id'])
            ->first();

        if ($installation === null) {
            $this->log($license->id, null, $input, $requestId, $ip, 'deactivate', 'rejected', 'instance_mismatch');

            return $this->error(403, 'instance_mismatch');
        }

        $installation->status = 'deactivated';
        $installation->deactivated_at = now();
        $installation->save();

        $this->log($license->id, $installation->id, $input, $requestId, $ip, 'deactivate', 'success', null);

        return [
            'status' => 200,
            'body' => [
                'status' => true,
                'message' => 'Deactivated.',
                'data' => null,
                'error' => null,
                'request_id' => $requestId,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array{status:int, body:array<string, mixed>}
     */
    private function issue(array $input, string $requestId, ?string $ip, string $eventType): array
    {
        $license = $this->findLicense((string) ($input['license_key'] ?? ''));
        if ($license === null) {
            $this->log(null, null, $input, $requestId, $ip, $eventType, 'rejected', 'invalid_key');

            return $this->error(401, 'invalid_key');
        }

        $statusError = $this->licenseStatusError($license);
        if ($statusError !== null) {
            $this->log($license->id, null, $input, $requestId, $ip, $eventType, 'rejected', $statusError);

            return $this->error(403, $statusError);
        }

        $instanceId = (string) $input['instance_id'];

        // One ERP install UUID is unique globally. Trial → enterprise (or any key
        // change) reuses that UUID, so activate must move the row to the new license.
        $installation = Installation::query()->where('instance_id', $instanceId)->first();

        if ($eventType === 'revalidate') {
            if ($installation === null || (int) $installation->license_id !== (int) $license->id) {
                $this->log($license->id, $installation?->id, $input, $requestId, $ip, $eventType, 'rejected', 'instance_mismatch');

                return $this->error(403, 'instance_mismatch');
            }
            if ($installation->status !== 'active') {
                $this->log($license->id, $installation->id, $input, $requestId, $ip, $eventType, 'rejected', 'installation_inactive');

                return $this->error(403, 'installation_inactive');
            }
        }

        if ($installation !== null && (int) $installation->license_id !== (int) $license->id) {
            if ($eventType !== 'activate') {
                $this->log($license->id, $installation->id, $input, $requestId, $ip, $eventType, 'rejected', 'instance_mismatch');

                return $this->error(403, 'instance_mismatch');
            }

            $activeOnNew = Installation::query()
                ->where('license_id', $license->id)
                ->where('status', 'active')
                ->count();
            if ($activeOnNew >= (int) $license->max_activations) {
                $this->log($license->id, $installation->id, $input, $requestId, $ip, $eventType, 'rejected', 'limit_exceeded');

                return $this->error(403, 'limit_exceeded');
            }

            $this->log(
                (int) $installation->license_id,
                $installation->id,
                $input,
                $requestId,
                $ip,
                'transfer',
                'success',
                'moved_to_new_license',
            );

            $installation->license_id = $license->id;
            $installation->status = 'active';
            $installation->deactivated_at = null;
            $installation->activated_at = now();
        } elseif ($installation === null) {
            $activeCount = Installation::query()->where('license_id', $license->id)->where('status', 'active')->count();
            if ($activeCount >= (int) $license->max_activations) {
                $this->log($license->id, null, $input, $requestId, $ip, $eventType, 'rejected', 'limit_exceeded');

                return $this->error(403, 'limit_exceeded');
            }

            $installation = new Installation;
            $installation->uuid = (string) Str::uuid();
            $installation->license_id = $license->id;
            $installation->instance_id = $instanceId;
            $installation->activated_at = now();
        } elseif ($installation->status !== 'active') {
            $activeCount = Installation::query()->where('license_id', $license->id)->where('status', 'active')->count();
            if ($activeCount >= (int) $license->max_activations) {
                $this->log($license->id, $installation->id, $input, $requestId, $ip, $eventType, 'rejected', 'limit_exceeded');

                return $this->error(403, 'limit_exceeded');
            }
            $installation->status = 'active';
            $installation->deactivated_at = null;
            $installation->activated_at = now();
        }

        $domain = $this->resolveDomain((string) ($input['domain'] ?? ''), (string) ($input['app_url'] ?? ''));
        $input['domain'] = $domain !== '' ? $domain : ($input['domain'] ?? null);
        if ($license->bind_domain && $installation->exists && $installation->domain && $domain !== '' && $installation->domain !== $domain) {
            $this->log($license->id, $installation->id, $input, $requestId, $ip, $eventType, 'rejected', 'domain_mismatch');

            return $this->error(403, 'domain_mismatch');
        }

        $installation->domain = $domain !== '' ? $domain : $installation->domain;
        $installation->app_url = $this->resolveAppUrl((string) ($input['app_url'] ?? ''), $domain) ?: $installation->app_url;
        $installation->hostname = $input['hostname'] ?? $installation->hostname;
        $installation->ip = $ip;
        $installation->app_version = $input['app_version'] ?? $installation->app_version;
        $installation->status = 'active';
        $installation->last_seen_at = now();
        $jti = (string) Str::uuid();
        $installation->current_token_jti = $jti;
        $installation->save();

        $this->log($license->id, $installation->id, $input, $requestId, $ip, $eventType, 'success', null);

        $token = $this->makeToken($license, $installation, $jti);

        return [
            'status' => 200,
            'body' => [
                'status' => true,
                'message' => $eventType === 'activate' ? 'Activated.' : 'Revalidated.',
                'data' => [
                    'signed_document' => $token,
                    'license_uuid' => $license->uuid,
                    'installation_uuid' => $installation->uuid,
                    'key_prefix' => $license->key_prefix,
                    'expires_at' => now()->addSeconds((int) config('license.token_ttl'))->toIso8601String(),
                    'license_expires_at' => $license->expires_at?->toIso8601String(),
                ],
                'error' => null,
                'request_id' => $requestId,
            ],
        ];
    }

    private function findLicense(string $key): ?License
    {
        if ($key === '') {
            return null;
        }

        return License::query()->where('key_hash', hash('sha256', $key))->first();
    }

    private function licenseStatusError(License $license): ?string
    {
        if ($license->status === 'revoked') {
            return 'revoked';
        }
        if ($license->status === 'suspended') {
            return 'suspended';
        }
        if ($license->status !== 'active') {
            return 'invalid_key';
        }
        if ($license->expires_at !== null && $license->expires_at->isPast()) {
            return 'expired';
        }

        return null;
    }

    private function resolveDomain(string $domain, string $appUrl): string
    {
        $host = $this->hostFromValue($domain);
        if ($host !== '') {
            return $host;
        }

        return $this->hostFromValue($appUrl);
    }

    private function resolveAppUrl(string $appUrl, string $domain): string
    {
        $appUrl = rtrim(trim($appUrl), '/');
        if ($appUrl !== '') {
            return $appUrl;
        }

        return $domain !== '' ? 'https://'.$domain : '';
    }

    private function hostFromValue(string $value): string
    {
        $value = strtolower(trim($value));
        if ($value === '') {
            return '';
        }

        if (! str_contains($value, '://')) {
            $value = 'https://'.$value;
        }

        $host = parse_url($value, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return '';
        }

        return str_ends_with($host, '.') ? substr($host, 0, -1) : $host;
    }

    private function makeToken(License $license, Installation $installation, string $jti): string
    {
        $now = time();
        $ttl = (int) config('license.token_ttl', 8 * 86400);
        $features = $license->features()->pluck('feature_key')->all();
        if (! in_array('administration', $features, true)) {
            $features[] = 'administration';
        }

        $payload = [
            'iss' => rtrim((string) config('license.issuer'), '/'),
            'aud' => 'hushmand-erp',
            'sub' => $license->uuid,
            'jti' => $jti,
            'iat' => $now,
            'nbf' => $now - 5,
            'exp' => $now + $ttl,
            'instance_id' => $installation->instance_id,
            'product' => 'hushmand-erp',
            'features' => array_values($features),
            'license_exp' => $license->expires_at?->getTimestamp(),
            'term' => $license->term,
            'max_users' => $license->max_users,
            'max_activations' => $license->max_activations,
            'max_domains' => $license->max_domains,
            'key_prefix' => $license->key_prefix,
            'domain' => $installation->domain,
        ];

        return $this->signer->sign(
            $payload,
            (string) config('license.key_id'),
            (string) config('license.signing_secret'),
        );
    }

    /**
     * @param  array<string, mixed>  $input
     */
    private function log(?int $licenseId, ?int $installationId, array $input, string $requestId, ?string $ip, string $type, string $result, ?string $reason): void
    {
        ValidationEvent::query()->create([
            'license_id' => $licenseId,
            'installation_id' => $installationId,
            'instance_id' => $input['instance_id'] ?? null,
            'request_id' => $requestId,
            'event_type' => $type,
            'result' => $result,
            'reason_code' => $reason,
            'domain' => $input['domain'] ?? null,
            'ip' => $ip,
            'created_at' => now(),
        ]);
    }

    /**
     * @return array{status:int, body:array<string, mixed>}
     */
    private function error(int $status, string $code): array
    {
        return [
            'status' => $status,
            'body' => [
                'status' => false,
                'message' => 'License request rejected.',
                'data' => null,
                'error' => $code,
                'request_id' => request()->headers->get('X-Request-Id'),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array{status:int, body:array<string, mixed>}
     */
    private function fail(int $status, string $code, string $type, string $requestId, ?string $ip, array $input): array
    {
        $this->log(null, null, $input, $requestId, $ip, $type, 'rejected', $code);
        $result = $this->error($status, $code);
        $result['body']['request_id'] = $requestId;

        return $result;
    }
}
