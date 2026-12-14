<?php

namespace App\Services;

use App\Models\User;
use App\Models\VerificationRequest;

// Verified Seller rules, locked in Phase 2:
// phone verified + email verified + member for at least 30 days +
// at least 1 completed sale, OR a manual admin review approval.
// verified_at is the cached badge: it is set when the rules pass or an
// admin approves manually, and cleared when they stop passing and there
// is no manual approval.
class VerificationService
{
    public function evaluate(User $user): array
    {
        $checks = [
            'email_verified' => $user->email_verified_at !== null,
            'phone_verified' => $user->phone_verified_at !== null,
            'member_30_days' => $user->created_at !== null && $user->created_at->lte(now()->subDays(30)),
            'completed_sale' => ((int) $user->items_sold) >= 1
                || $user->listings()->where('status', 'sold')->exists(),
            'manual_review' => (bool) $user->verification_manual,
        ];
        $auto = $checks['email_verified'] && $checks['phone_verified']
            && $checks['member_30_days'] && $checks['completed_sale'];
        return ['passed' => $auto || $checks['manual_review'], 'auto' => $auto, 'checks' => $checks];
    }

    public function refresh(User $user): bool
    {
        $result = $this->evaluate($user);
        if ($result['passed'] && $user->verified_at === null) {
            $user->update(['verified_at' => now()]);
        } elseif (! $result['passed'] && $user->verified_at !== null) {
            $user->update(['verified_at' => null]);
        }
        return $result['passed'];
    }

    public function requestManualReview(User $user, ?string $notes = null): VerificationRequest
    {
        $user->update(['verification_requested_at' => now()]);
        return VerificationRequest::firstOrCreate(
            ['user_id' => $user->id, 'status' => VerificationRequest::STATUS_PENDING],
            ['notes' => $notes]
        );
    }
}
