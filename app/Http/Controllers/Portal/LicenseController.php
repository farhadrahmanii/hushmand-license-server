<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueLicenseRequest;
use App\Models\License;
use App\Models\Plan;
use App\Services\LicenseIssuer;
use Illuminate\Http\RedirectResponse;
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
}
