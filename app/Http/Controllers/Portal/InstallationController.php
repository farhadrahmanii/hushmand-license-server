<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmAdminPasswordRequest;
use App\Models\Installation;
use App\Services\LicenseAdminService;
use Illuminate\Http\RedirectResponse;

class InstallationController extends Controller
{
    public function revoke(ConfirmAdminPasswordRequest $request, Installation $installation, LicenseAdminService $admin): RedirectResponse
    {
        $admin->revokeInstallation(
            $installation,
            $request->user()?->id,
            'Revoked from license portal',
        );

        return redirect()
            ->route('licenses.show', $installation->license_id)
            ->with('success', 'Installation revoked. ERP revalidate will reject this install.');
    }
}
