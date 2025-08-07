<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\ReferralCode;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class ReferralCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = $user->referralCodes()
            ->with('program')
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $active = $request->status === 'active';
            $query->where('is_active', $active);
        }

        $referralCodes = $query->paginate(15)->withQueryString();
        $programs = Program::active()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('affiliates/referral-codes/index', [
            'referralCodes' => $referralCodes,
            'programs' => $programs,
            'filters' => [
                'status' => $request->status,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::active()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('affiliates/referral-codes/create', [
            'programs' => $programs,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:general,program-specific',
            'program_id' => 'nullable|exists:programs,id',
            'custom_code' => 'nullable|string|max:20|unique:referral_codes,code',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
        ]);

        // Generate code if not provided
        $code = $validated['custom_code'] ?? $this->generateUniqueCode();

        // Validate program requirement for program-specific codes
        if ($validated['type'] === 'program-specific' && !$validated['program_id']) {
            return back()->withErrors(['program_id' => 'Program is required for program-specific codes.']);
        }

        ReferralCode::create([
            'affiliate_id' => auth()->id(),
            'code' => strtoupper($code),
            'type' => $validated['type'],
            'program_id' => $validated['type'] === 'program-specific' ? $validated['program_id'] : null,
            'usage_limit' => $validated['usage_limit'],
            'expires_at' => $validated['expires_at'],
        ]);

        return redirect()->route('referral-codes.index')
            ->with('success', 'Referral code created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReferralCode $referralCode)
    {
        // Check if user owns this referral code
        if ($referralCode->affiliate_id !== auth()->id()) {
            abort(403);
        }

        $programs = Program::active()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('affiliates/referral-codes/edit', [
            'referralCode' => $referralCode->load('program'),
            'programs' => $programs,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReferralCode $referralCode)
    {
        // Check if user owns this referral code
        if ($referralCode->affiliate_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
            'is_active' => 'sometimes|boolean',
        ]);

        $referralCode->update($validated);

        return redirect()->route('referral-codes.index')
            ->with('success', 'Referral code updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferralCode $referralCode)
    {
        // Check if user owns this referral code
        if ($referralCode->affiliate_id !== auth()->id()) {
            abort(403);
        }

        // Check if code has been used
        if ($referralCode->usage_count > 0) {
            return redirect()->back()
                ->withErrors(['error' => 'Cannot delete a referral code that has been used.']);
        }

        $referralCode->delete();

        return redirect()->route('referral-codes.index')
            ->with('success', 'Referral code deleted successfully!');
    }

    /**
     * Generate a unique referral code.
     */
    protected function generateUniqueCode(): string
    {
        do {
            $code = strtoupper(auth()->user()->name[0] . Str::random(6));
        } while (ReferralCode::where('code', $code)->exists());

        return $code;
    }


}