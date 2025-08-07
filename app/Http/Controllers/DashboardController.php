<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AffiliateProfile;
use App\Models\Commission;
use App\Models\Program;
use App\Models\ReferralCode;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard based on user role.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isAffiliate()) {
            return $this->affiliateDashboard();
        } else {
            // Regular user - show affiliate application form or general info
            return $this->guestDashboard();
        }
    }

    /**
     * Admin Dashboard.
     */
    protected function adminDashboard()
    {
        // Admin statistics
        $stats = [
            'total_affiliates' => AffiliateProfile::count(),
            'pending_affiliates' => AffiliateProfile::where('status', 'pending')->count(),
            'approved_affiliates' => AffiliateProfile::where('status', 'approved')->count(),
            'total_programs' => Program::count(),
            'active_programs' => Program::where('is_active', true)->count(),
            'total_enrollments' => StudentEnrollment::count(),
            'confirmed_enrollments' => StudentEnrollment::where('status', 'confirmed')->count(),
            'pending_enrollments' => StudentEnrollment::where('status', 'pending')->count(),
            'total_commissions' => Commission::sum('commission_amount'),
            'pending_commissions' => Commission::where('status', 'pending')->sum('commission_amount'),
            'paid_commissions' => Commission::where('status', 'paid')->sum('commission_amount'),
        ];

        // Recent activities
        $recent_affiliates = AffiliateProfile::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recent_enrollments = StudentEnrollment::with(['program', 'affiliate'])
            ->latest()
            ->take(10)
            ->get();

        $recent_commissions = Commission::with(['affiliate', 'enrollment.program'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Monthly statistics
        $monthly_enrollments = StudentEnrollment::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthly_revenue = StudentEnrollment::selectRaw('MONTH(created_at) as month, SUM(program_price) as revenue')
            ->where('status', 'confirmed')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return Inertia::render('admin/dashboard', [
            'stats' => $stats,
            'recent_affiliates' => $recent_affiliates,
            'recent_enrollments' => $recent_enrollments,
            'recent_commissions' => $recent_commissions,
            'monthly_enrollments' => $monthly_enrollments,
            'monthly_revenue' => $monthly_revenue,
        ]);
    }

    /**
     * Affiliate Dashboard.
     */
    protected function affiliateDashboard()
    {
        $user = auth()->user();
        $affiliateProfile = $user->affiliateProfile;

        if (!$affiliateProfile) {
            return redirect()->route('affiliates.create');
        }

        // Check if approved
        if ($affiliateProfile->status !== 'approved') {
            return Inertia::render('affiliates/pending', [
                'status' => $affiliateProfile->status,
                'profile' => $affiliateProfile,
            ]);
        }

        // Affiliate statistics
        $stats = [
            'total_referrals' => $user->referredEnrollments()->count(),
            'confirmed_referrals' => $user->referredEnrollments()->where('status', 'confirmed')->count(),
            'pending_referrals' => $user->referredEnrollments()->where('status', 'pending')->count(),
            'total_commissions' => $user->commissions()->sum('commission_amount'),
            'pending_commissions' => $user->commissions()->where('status', 'pending')->sum('commission_amount'),
            'approved_commissions' => $user->commissions()->where('status', 'approved')->sum('commission_amount'),
            'paid_commissions' => $user->commissions()->where('status', 'paid')->sum('commission_amount'),
            'active_referral_codes' => $user->referralCodes()->where('is_active', true)->count(),
        ];

        // Recent activities
        $recent_enrollments = $user->referredEnrollments()
            ->with(['program', 'commission'])
            ->latest()
            ->take(10)
            ->get();

        $recent_commissions = $user->commissions()
            ->with(['enrollment.program'])
            ->latest()
            ->take(10)
            ->get();

        $referral_codes = $user->referralCodes()
            ->with('program')
            ->where('is_active', true)
            ->latest()
            ->get();

        // Available programs for promotion
        $programs = Program::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'category', 'price', 'commission_rate']);

        return Inertia::render('affiliates/dashboard', [
            'stats' => $stats,
            'recent_enrollments' => $recent_enrollments,
            'recent_commissions' => $recent_commissions,
            'referral_codes' => $referral_codes,
            'programs' => $programs,
            'affiliate_profile' => $affiliateProfile,
        ]);
    }

    /**
     * Guest Dashboard - for users who haven't applied as affiliates.
     */
    protected function guestDashboard()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'category', 'price', 'description']);

        return Inertia::render('dashboard', [
            'programs' => $programs,
        ]);
    }
}