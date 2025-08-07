<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CommissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Commission::with(['affiliate', 'enrollment.program'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by affiliate
        if ($request->filled('affiliate_id')) {
            $query->where('affiliate_id', $request->affiliate_id);
        }

        // Search by affiliate name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('affiliate', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $commissions = $query->paginate(15)->withQueryString();

        return Inertia::render('admin/commissions/index', [
            'commissions' => $commissions,
            'filters' => [
                'status' => $request->status,
                'affiliate_id' => $request->affiliate_id,
                'search' => $request->search,
            ],
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Commission $commission)
    {
        $commission->load(['affiliate', 'enrollment.program', 'approvedBy', 'paidBy']);

        return Inertia::render('admin/commissions/show', [
            'commission' => $commission,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commission $commission)
    {
        $validated = $request->validate([
            'commission_amount' => 'sometimes|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $commission->update($validated);

        return redirect()->route('commissions.show', $commission)
            ->with('success', 'Commission updated successfully.');
    }




}