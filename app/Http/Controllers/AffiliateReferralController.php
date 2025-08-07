<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AffiliateReferralController extends Controller
{
    /**
     * Show affiliate's own referrals.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = $user->referredEnrollments()
            ->with(['program', 'commission'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enrollments = $query->paginate(15)->withQueryString();

        // Calculate totals
        $stats = [
            'total_referrals' => $user->referredEnrollments()->count(),
            'confirmed_referrals' => $user->referredEnrollments()->where('status', 'confirmed')->count(),
            'pending_referrals' => $user->referredEnrollments()->where('status', 'pending')->count(),
            'total_revenue' => $user->referredEnrollments()->where('status', 'confirmed')->sum('program_price'),
        ];

        return Inertia::render('affiliates/referrals', [
            'enrollments' => $enrollments,
            'stats' => $stats,
            'filters' => [
                'status' => $request->status,
            ],
        ]);
    }
}