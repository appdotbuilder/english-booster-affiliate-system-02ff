<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Program::query();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by active status
        if ($request->filled('status')) {
            $active = $request->status === 'active';
            $query->where('is_active', $active);
        }

        // Search by name or category
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $programs = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/programs/index', [
            'programs' => $programs,
            'filters' => [
                'type' => $request->type,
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
        return Inertia::render('admin/programs/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProgramRequest $request)
    {
        $program = Program::create($request->validated());

        return redirect()->route('programs.show', $program)
            ->with('success', 'Program created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Program $program)
    {
        // Get program statistics
        $stats = [
            'total_enrollments' => $program->enrollments()->count(),
            'confirmed_enrollments' => $program->enrollments()->where('status', 'confirmed')->count(),
            'pending_enrollments' => $program->enrollments()->where('status', 'pending')->count(),
            'total_revenue' => $program->enrollments()->where('status', 'confirmed')->sum('program_price'),
            'active_referral_codes' => $program->referralCodes()->where('is_active', true)->count(),
        ];

        // Get recent enrollments
        $recent_enrollments = $program->enrollments()
            ->with(['affiliate', 'referralCode'])
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('admin/programs/show', [
            'program' => $program,
            'stats' => $stats,
            'recent_enrollments' => $recent_enrollments,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Program $program)
    {
        return Inertia::render('admin/programs/edit', [
            'program' => $program,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProgramRequest $request, Program $program)
    {
        $program->update($request->validated());

        return redirect()->route('programs.show', $program)
            ->with('success', 'Program updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Program $program)
    {
        $program->delete();

        return redirect()->route('programs.index')
            ->with('success', 'Program deleted successfully.');
    }


}