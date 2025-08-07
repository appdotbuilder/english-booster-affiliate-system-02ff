<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AffiliateCommissionController extends Controller
{
    /**
     * Show affiliate's own commissions.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = $user->commissions()
            ->with(['enrollment.program'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commissions = $query->paginate(15)->withQueryString();

        // Calculate totals
        $totals = [
            'total' => $user->commissions()->sum('commission_amount'),
            'pending' => $user->commissions()->where('status', 'pending')->sum('commission_amount'),
            'approved' => $user->commissions()->where('status', 'approved')->sum('commission_amount'),
            'paid' => $user->commissions()->where('status', 'paid')->sum('commission_amount'),
        ];

        return Inertia::render('affiliates/commissions', [
            'commissions' => $commissions,
            'totals' => $totals,
            'filters' => [
                'status' => $request->status,
            ],
        ]);
    }
}