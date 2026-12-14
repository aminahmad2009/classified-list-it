<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;

class ModerationService
{
    public function __construct(protected NotificationService $notifications)
    {
    }

    public function flag(Listing $listing, string $reason = 'Flagged by moderator'): void
    {
        $listing->update(['status' => Listing::STATUS_FLAGGED]);
    }

    public function approve(Listing $listing): void
    {
        $listing->update(['status' => Listing::STATUS_LIVE]);
        $this->notifications->notifyListingStatus($listing->user, $listing, 'approved');
    }

    public function remove(Listing $listing, User $admin, string $reason = ''): void
    {
        $listing->update(['status' => Listing::STATUS_FLAGGED]);
        $this->audit($admin, 'listing_removed', Listing::class, $listing->id,
            'Listing "' . $listing->title . '" removed from browse. ' . $reason);
        $this->notifications->notifyListingStatus($listing->user, $listing, 'flagged');
    }

    public function reportCount(Listing $listing): int
    {
        return Report::where('listing_id', $listing->id)->where('status', Report::STATUS_OPEN)->count();
    }

    public function actionReport(Report $report, User $admin, string $outcome, ?string $details = null): void
    {
        $report->update(['status' => Report::STATUS_ACTIONED]);
        $this->audit($admin, 'report_actioned', Report::class, $report->id,
            'Outcome: ' . $outcome . '. ' . ($details ?? ''));
        $this->notifications->notifyReportActioned($report->reporter, $outcome, $report->listing_id);
    }

    public function warn(User $admin, User $target, string $reason): void
    {
        $this->audit($admin, 'user_warned', User::class, $target->id, $reason);
        $this->notifications->notify($target, 'account_warning', 'Warning from ListIt moderation',
            'Your account received a warning: ' . $reason . '.',
            ['user_id' => $target->id]);
    }

    public function suspend(User $admin, User $target, string $reason): void
    {
        $target->update(['suspended_at' => now(), 'verified_at' => null]);
        $this->audit($admin, 'user_suspended', User::class, $target->id, $reason);
        $this->notifications->notify($target, 'account_suspended', 'Your ListIt account was suspended',
            'Your account was suspended: ' . $reason . '.',
            ['user_id' => $target->id]);
    }

    public function unsuspend(User $admin, User $target): void
    {
        $target->update(['suspended_at' => null]);
        $this->audit($admin, 'user_unsuspended', User::class, $target->id, '');
    }

    public function audit(User $admin, string $action, ?string $targetType, ?int $targetId, string $details): AdminAuditLog
    {
        return AdminAuditLog::create([
            'admin_id' => $admin->id,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'details' => $details,
        ]);
    }
}
