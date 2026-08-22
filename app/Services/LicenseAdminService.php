<?php

namespace App\Services;

use App\Models\Installation;
use App\Models\License;
use App\Models\LicenseStatusEvent;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LicenseAdminService
{
    public function revokeLicense(License $license, ?int $actorUserId = null, ?string $reason = null): void
    {
        $this->transitionLicense($license, 'revoked', $actorUserId, $reason);

        Installation::query()
            ->where('license_id', $license->id)
            ->where('status', 'active')
            ->update([
                'status' => 'deactivated',
                'deactivated_at' => now(),
            ]);
    }

    public function suspendLicense(License $license, ?int $actorUserId = null, ?string $reason = null): void
    {
        $this->transitionLicense($license, 'suspended', $actorUserId, $reason);
    }

    public function reactivateLicense(License $license, ?int $actorUserId = null, ?string $reason = null): void
    {
        if ($license->status === 'active') {
            return;
        }

        $this->transitionLicense($license, 'active', $actorUserId, $reason);
    }

    public function revokeInstallation(Installation $installation, ?int $actorUserId = null, ?string $reason = null): void
    {
        if ($installation->status !== 'active') {
            return;
        }

        $installation->status = 'deactivated';
        $installation->deactivated_at = now();
        if ($reason !== null && $reason !== '') {
            $metadata = is_array($installation->metadata) ? $installation->metadata : [];
            $metadata['revoked_by_admin'] = $reason;
            $installation->metadata = $metadata;
        }
        $installation->save();
    }

    private function transitionLicense(License $license, string $toStatus, ?int $actorUserId, ?string $reason): void
    {
        if (! in_array($toStatus, ['active', 'suspended', 'revoked'], true)) {
            throw new InvalidArgumentException('Invalid license status.');
        }

        $fromStatus = (string) $license->status;
        if ($fromStatus === $toStatus) {
            return;
        }

        DB::transaction(function () use ($license, $fromStatus, $toStatus, $actorUserId, $reason): void {
            $license->status = $toStatus;
            $license->suspended_at = $toStatus === 'suspended' ? now() : null;
            $license->revoked_at = $toStatus === 'revoked' ? now() : null;
            if ($toStatus === 'active') {
                $license->suspended_at = null;
                $license->revoked_at = null;
            }
            $license->save();

            LicenseStatusEvent::query()->create([
                'license_id' => $license->id,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'reason' => $reason,
                'actor_user_id' => $actorUserId,
                'created_at' => now(),
            ]);
        });
    }
}
