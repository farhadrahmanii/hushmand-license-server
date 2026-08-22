<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Installation;
use App\Services\LicenseAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InstallationController extends Controller
{
    public function revoke(Request $request, Installation $installation, LicenseAdminService $admin): RedirectResponse
    {
        $admin->revokeInstallation(
            $installation,
            $request->user()?->id,
            'Revoked from license portal',
        );

        return redirect()
            ->route('licenses.index')
            ->with('success', 'Installation revoked. ERP revalidate will reject this install.');
    }
}
