<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueLicenseRequest;
use App\Models\License;
use App\Models\Plan;
use App\Services\LicenseAdminService;
use App\Services\LicenseIssuer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class LicenseController extends Controller
{
    public function index(): View
    {
        $licenses = License::query()
            ->with(['customer', 'plan', 'installations'])
            ->latest('id')
            ->get();

        return view('licenses.index', compact('licenses'));
    }

    public function create(): View
    {
        $plans = Plan::query()->where('is_active', true)->orderBy('name')->get();

        return view('licenses.create', compact('plans'));
    }

    public function store(IssueLicenseRequest $request, LicenseIssuer $issuer): RedirectResponse
    {
        try {
            $issued = $issuer->issue(
                (string) $request->validated('customer'),
                (string) $request->validated('email'),
                (string) $request->validated('plan'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['plan' => $e->getMessage()]);
        }

        return redirect()
            ->route('licenses.index')
            ->with('issued_key', $issued['raw_key'])
            ->with('issued_prefix', $issued['license']->key_prefix)
            ->with('success', 'License issued. Copy the key now — it will not be shown again.');
    }

    public function revoke(Request $request, License $license, LicenseAdminService $admin): RedirectResponse
    {
        $admin->revokeLicense($license, $request->user()?->id, 'Revoked from license portal');

        return redirect()
            ->route('licenses.index')
            ->with('success', 'License revoked. Active ERP installs will fail on next revalidate.');
    }

    public function suspend(Request $request, License $license, LicenseAdminService $admin): RedirectResponse
    {
        $admin->suspendLicense($license, $request->user()?->id, 'Suspended from license portal');

        return redirect()
            ->route('licenses.index')
            ->with('success', 'License suspended.');
    }

    public function reactivate(Request $request, License $license, LicenseAdminService $admin): RedirectResponse
    {
        $admin->reactivateLicense($license, $request->user()?->id, 'Reactivated from license portal');

        return redirect()
            ->route('licenses.index')
            ->with('success', 'License reactivated.');
    }
}
