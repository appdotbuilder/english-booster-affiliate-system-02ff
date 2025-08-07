<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentEnrollmentRequest;
use App\Models\Commission;
use App\Models\Program;
use App\Models\ReferralCode;
use App\Models\StudentEnrollment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentEnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StudentEnrollment::with(['program', 'affiliate', 'referralCode'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by program
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        // Search by student name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('student_email', 'like', "%{$search}%");
            });
        }

        $enrollments = $query->paginate(15)->withQueryString();
        $programs = Program::active()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('admin/enrollments/index', [
            'enrollments' => $enrollments,
            'programs' => $programs,
            'filters' => [
                'status' => $request->status,
                'program_id' => $request->program_id,
                'search' => $request->search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $programs = Program::active()->orderBy('name')->get();
        $referralCode = $request->query('ref');
        
        return Inertia::render('enrollments/create', [
            'programs' => $programs,
            'referralCode' => $referralCode,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentEnrollmentRequest $request)
    {
        $program = Program::findOrFail($request->program_id);
        $referralCode = null;
        $affiliate = null;

        // Check if referral code is provided and valid
        if ($request->filled('referral_code')) {
            $referralCode = ReferralCode::where('code', $request->referral_code)
                ->available()
                ->first();

            if ($referralCode) {
                $affiliate = $referralCode->affiliate;
                // Increment usage count
                $referralCode->increment('usage_count');
            }
        }

        // Create enrollment
        $enrollment = StudentEnrollment::create([
            'student_name' => $request->student_name,
            'student_email' => $request->student_email,
            'student_phone' => $request->student_phone,
            'student_address' => $request->student_address,
            'program_id' => $program->id,
            'affiliate_id' => $affiliate?->id,
            'referral_code_id' => $referralCode?->id,
            'program_price' => $program->price,
            'referral_source' => $referralCode ? 'code' : 'direct',
        ]);

        return redirect()->route('enrollments.show', $enrollment)
            ->with('success', 'Student enrollment created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentEnrollment $enrollment)
    {
        $enrollment->load(['program', 'affiliate', 'referralCode', 'commission']);

        return Inertia::render('admin/enrollments/show', [
            'enrollment' => $enrollment,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentEnrollment $enrollment)
    {
        $enrollment->load(['program', 'affiliate', 'referralCode']);
        $programs = Program::active()->orderBy('name')->get();

        return Inertia::render('admin/enrollments/edit', [
            'enrollment' => $enrollment,
            'programs' => $programs,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentEnrollment $enrollment)
    {
        $validated = $request->validate([
            'student_name' => 'sometimes|string|max:255',
            'student_email' => 'sometimes|email|max:255',
            'student_phone' => 'sometimes|string|max:20',
            'student_address' => 'nullable|string',
            'status' => 'sometimes|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $enrollment->update($validated);

        return redirect()->route('enrollments.show', $enrollment)
            ->with('success', 'Student enrollment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentEnrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Student enrollment deleted successfully.');
    }




}