<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\LicenseActivationService;
use App\Support\LicenseSigner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LicenseApiController extends Controller
{
    public function __construct(private LicenseActivationService $activations) {}

    public function activate(Request $request): JsonResponse
    {
        return $this->run($request, 'activate');
    }

    public function revalidate(Request $request): JsonResponse
    {
        return $this->run($request, 'revalidate');
    }

    public function deactivate(Request $request): JsonResponse
    {
        $validated = $this->validateRequest($request, false);
        $requestId = $this->requestId($request);
        $result = $this->activations->deactivate($validated, $requestId, $request->ip());

        return response()->json($result['body'], $result['status']);
    }

    public function health(): JsonResponse
    {
        try {
            $publicKey = LicenseSigner::publicKeyFromSecret((string) config('license.signing_secret'));
            $ok = true;
        } catch (\Throwable) {
            $publicKey = null;
            $ok = false;
        }

        return response()->json([
            'status' => $ok,
            'message' => 'ok',
            'data' => [
                'ok' => $ok,
                'kid' => (string) config('license.key_id'),
                'public_key' => $publicKey,
                'issuer' => rtrim((string) config('license.issuer'), '/'),
                'product' => 'hushmand-erp',
            ],
            'error' => null,
        ], $ok ? 200 : 503);
    }

    private function run(Request $request, string $action): JsonResponse
    {
        $validated = $this->validateRequest($request, true);
        $requestId = $this->requestId($request);
        $result = $action === 'activate'
            ? $this->activations->activate($validated, $requestId, $request->ip())
            : $this->activations->revalidate($validated, $requestId, $request->ip());

        return response()->json($result['body'], $result['status']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateRequest(Request $request, bool $needDomain): array
    {
        $rules = [
            'license_key' => ['required', 'string', 'max:128'],
            'instance_id' => ['required', 'uuid'],
            'hostname' => ['nullable', 'string', 'max:191'],
            'app_version' => ['nullable', 'string', 'max:32'],
            'app_url' => ['nullable', 'string', 'max:191'],
        ];
        if ($needDomain) {
            $rules['domain'] = ['required', 'string', 'max:191'];
        }

        return $request->validate($rules);
    }

    private function requestId(Request $request): string
    {
        $id = $request->headers->get('X-Request-Id');

        return is_string($id) && $id !== '' ? $id : (string) Str::uuid();
    }
}
