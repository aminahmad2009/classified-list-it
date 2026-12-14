<?php

namespace App\Http\Controllers;

use App\Models\AdminAuditLog;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use App\Models\VerificationRequest;
use App\Services\ModerationService;
use App\Services\VerificationService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'listingsCount' => Listing::count(),
            'liveCount' => Listing::where('status', Listing::STATUS_LIVE)->count(),
            'usersCount' => User::count(),
            'reportsOpen' => Report::where('status', Report::STATUS_OPEN)->count(),
            'flagged' => Listing::where('status', Listing::STATUS_FLAGGED)->with(['user', 'category'])->latest()->limit(10)->get(),
            'listings' => Listing::with(['user', 'category'])->latest()->paginate(20),
            'users' => User::latest()->limit(20)->get(),
            'reports' => Report::with(['reporter', 'listing', 'reportedUser'])->where('status', Report::STATUS_OPEN)->latest()->limit(20)->get(),
            'categories' => Category::withCount('listings')->orderBy('sort_order')->get(),
            'featured' => Listing::where('is_featured', true)->with(['user', 'category'])->latest()->limit(10)->get(),
            'verificationRequests' => VerificationRequest::with('user')->where('status', VerificationRequest::STATUS_PENDING)->latest()->limit(20)->get(),
            'auditLogs' => AdminAuditLog::with('admin')->latest()->limit(20)->get(),
            'flaggedMessages' => \App\Models\Message::with(['chat.listing', 'sender'])->where('flagged_for_review', true)->latest()->limit(20)->get(),
        ]);
    }

    public function flag(Request $request, Listing $listing, ModerationService $moderation)
    {
        $moderation->flag($listing);
        $moderation->audit($request->user(), 'listing_flagged', Listing::class, $listing->id, 'Flagged from admin.');
        return back()->with('status', 'Listing flagged and hidden from browse.');
    }

    public function approve(Request $request, Listing $listing, ModerationService $moderation)
    {
        $moderation->approve($listing);
        $moderation->audit($request->user(), 'listing_approved', Listing::class, $listing->id, 'Approved from admin.');
        return back()->with('status', 'Listing approved and live.');
    }

    public function remove(Request $request, Listing $listing, ModerationService $moderation)
    {
        $data = $request->validate(['reason' => 'nullable|string|max:500']);
        $moderation->remove($listing, $request->user(), $data['reason'] ?? '');
        return back()->with('status', 'Listing removed from browse.');
    }

    public function toggleFeatured(Request $request, Listing $listing, ModerationService $moderation)
    {
        $listing->update(['is_featured' => ! $listing->is_featured]);
        $moderation->audit($request->user(), 'listing_featured_toggled', Listing::class, $listing->id,
            $listing->is_featured ? 'Featured.' : 'Unfeatured.');
        return back()->with('status', $listing->is_featured ? 'Listing is now featured.' : 'Listing is no longer featured.');
    }

    public function resolveReport(Request $request, Report $report, ModerationService $moderation)
    {
        $data = $request->validate([
            'outcome' => 'nullable|string|in:no_action,listing_flagged,listing_removed,user_warned,user_suspended',
            'details' => 'nullable|string|max:500',
        ]);
        $data['outcome'] = $data['outcome'] ?? 'no_action';
        $moderation->actionReport($report, $request->user(), $data['outcome'], $data['details'] ?? null);
        if ($data['outcome'] === 'listing_flagged' && $report->listing) {
            $moderation->flag($report->listing);
        }
        if ($data['outcome'] === 'listing_removed' && $report->listing) {
            $moderation->remove($report->listing, $request->user(), $data['details'] ?? '');
        }
        if ($data['outcome'] === 'user_warned' && $report->reportedUser) {
            $moderation->warn($request->user(), $report->reportedUser, $data['details'] ?? 'Warning from moderation.');
        }
        if ($data['outcome'] === 'user_suspended' && $report->reportedUser) {
            $moderation->suspend($request->user(), $report->reportedUser, $data['details'] ?? 'Suspended by moderation.');
        }
        return back()->with('status', 'Report actioned: ' . $data['outcome'] . '.');
    }

    public function warnUser(Request $request, User $user, ModerationService $moderation)
    {
        $data = $request->validate(['reason' => 'required|string|max:500']);
        $moderation->warn($request->user(), $user, $data['reason']);
        return back()->with('status', 'User warned.');
    }

    public function suspendUser(Request $request, User $user, ModerationService $moderation)
    {
        $data = $request->validate(['reason' => 'required|string|max:500']);
        $moderation->suspend($request->user(), $user, $data['reason']);
        return back()->with('status', 'User suspended.');
    }

    public function unsuspendUser(Request $request, User $user, ModerationService $moderation)
    {
        $moderation->unsuspend($request->user(), $user);
        return back()->with('status', 'User unsuspended.');
    }

    public function approveVerification(Request $request, VerificationRequest $verificationRequest, VerificationService $verification)
    {
        $user = $verificationRequest->user;
        $verificationRequest->update(['status' => VerificationRequest::STATUS_APPROVED, 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        $user->update(['verification_manual' => true]);
        $verification->refresh($user);
        app(ModerationService::class)->audit($request->user(), 'verification_approved', User::class, $user->id, 'Manual verification approved.');
        return back()->with('status', 'Verification approved for ' . $user->name . '.');
    }

    public function rejectVerification(Request $request, VerificationRequest $verificationRequest)
    {
        $data = $request->validate(['notes' => 'nullable|string|max:1000']);
        $verificationRequest->update([
            'status' => VerificationRequest::STATUS_REJECTED,
            'notes' => $data['notes'] ?? $verificationRequest->notes,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);
        app(ModerationService::class)->audit($request->user(), 'verification_rejected', User::class, $verificationRequest->user_id, $data['notes'] ?? '');
        return back()->with('status', 'Verification request rejected.');
    }
}
