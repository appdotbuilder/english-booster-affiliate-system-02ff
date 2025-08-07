<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAffiliateProfileRequest;
use App\Http\Requests\UpdateAffiliateProfileRequest;
use App\Models\AffiliateProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AffiliateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AffiliateProfile::with(['user', 'approvedBy'])
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected', 'deactivated')")
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $affiliates = $query->paginate(15)->withQueryString();

        return Inertia::render('admin/affiliates/index', [
            'affiliates' => $affiliates,
            'filters' => [
                'status' => $request->status,
                'search' => $request->search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('affiliates/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAffiliateProfileRequest $request)
    {
        // Create affiliate profile for current user
        $affiliateProfile = AffiliateProfile::create([
            'user_id' => auth()->id(),
            'phone' => $request->phone,
            'address' => $request->address,
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'bank_account_name' => $request->bank_account_name,
        ]);

        // Assign affiliate role
        $affiliateRole = Role::where('name', 'affiliate')->first();
        auth()->user()->roles()->syncWithoutDetaching([$affiliateRole->id]);

        return redirect()->route('dashboard')
            ->with('success', 'Affiliate application submitted successfully! Please wait for admin approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AffiliateProfile $affiliate)
    {
        $affiliate->load(['user', 'approvedBy']);
        
        // Get affiliate statistics
        $stats = [
            'total_referrals' => $affiliate->user->referredEnrollments()->count(),
            'confirmed_referrals' => $affiliate->user->referredEnrollments()->where('status', 'confirmed')->count(),
            'total_commissions' => $affiliate->user->commissions()->sum('commission_amount'),
            'pending_commissions' => $affiliate->user->commissions()->where('status', 'pending')->sum('commission_amount'),
            'paid_commissions' => $affiliate->user->commissions()->where('status', 'paid')->sum('commission_amount'),
        ];

        // Get recent enrollments
        $recent_enrollments = $affiliate->user->referredEnrollments()
            ->with(['program', 'commission'])
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('admin/affiliates/show', [
            'affiliate' => $affiliate,
            'stats' => $stats,
            'recent_enrollments' => $recent_enrollments,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AffiliateProfile $affiliate)
    {
        $affiliate->load('user');
        
        return Inertia::render('admin/affiliates/edit', [
            'affiliate' => $affiliate,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAffiliateProfileRequest $request, AffiliateProfile $affiliate)
    {
        $data = $request->validated();

        // If status is being approved
        if (isset($data['status']) && $data['status'] === 'approved' && $affiliate->status !== 'approved') {
            $data['approved_at'] = now();
            $data['approved_by'] = auth()->id();
        }

        $affiliate->update($data);

        return redirect()->route('affiliates.show', $affiliate)
            ->with('success', 'Affiliate profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AffiliateProfile $affiliate)
    {
        // Remove affiliate role from user
        $affiliateRole = Role::where('name', 'affiliate')->first();
        $affiliate->user->roles()->detach($affiliateRole->id);

        $affiliate->delete();

        return redirect()->route('affiliates.index')
            ->with('success', 'Affiliate profile deleted successfully.');
    }


}