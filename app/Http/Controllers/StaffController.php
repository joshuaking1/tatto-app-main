<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $staff = Staff::orderBy('role')->orderBy('name')->get();
        return view('staff.index', ['staff' => $staff]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'role' => 'required|in:artist,receptionist,manager,assistant,apprentice,other',
            'specialization' => 'nullable|string|max:255',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'hourly_rate' => 'nullable|numeric|min:0',
            'employee_id' => 'nullable|string|max:50',
            'hire_date' => 'nullable|date',
            'termination_date' => 'nullable|date',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'social_security' => 'nullable|string|max:20',
            'skills' => 'nullable|array',
            'availability' => 'nullable|array',
            'is_active' => 'nullable',
            'can_book_appointments' => 'nullable',
            'can_manage_inventory' => 'nullable',
            'can_manage_finances' => 'nullable',
            'can_manage_staff' => 'nullable',
            // Apprenticeship fields
            'hometown' => 'nullable|string|max:255',
            'parent_guardian_name' => 'nullable|string|max:255',
            'parent_guardian_phone' => 'nullable|string|max:20',
            'parent_guardian_address' => 'nullable|string',
            'education_level' => 'nullable|in:primary,junior_high,senior_high,tertiary,other',
            'apprenticeship_duration' => 'nullable|in:1_week,2_weeks,1_month,2_months,3_months,6_months,1_year,2_years,3_years',
            'apprenticeship_services' => 'nullable|array',
            'apprenticeship_start_date' => 'nullable|date',
            'apprenticeship_end_date' => 'nullable|date',
            'apprenticeship_goals' => 'nullable|string',
            'previous_experience' => 'nullable|string',
        ]);

        // Handle checkbox values (they don't send anything if unchecked)
        $validated['can_book_appointments'] = $request->has('can_book_appointments');
        $validated['can_manage_inventory'] = $request->has('can_manage_inventory');
        $validated['can_manage_finances'] = $request->has('can_manage_finances');
        $validated['can_manage_staff'] = $request->has('can_manage_staff');
        $validated['is_active'] = $request->has('is_active');

        // Set default permissions based on role
        if ($validated['role'] === 'artist') {
            $validated['can_book_appointments'] = true;
        } elseif ($validated['role'] === 'manager') {
            $validated['can_manage_staff'] = true;
            $validated['can_manage_inventory'] = true;
            $validated['can_manage_finances'] = true;
        }

        Staff::create($validated);

        return redirect()->route('staff.index')->with('success', 'Staff member added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff)
    {
        $staff->load(['bookings', 'portfolioImages']);
        return view('staff.show', ['staff' => $staff]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Staff $staff)
    {
        $staff->load('portfolioImages');
        return view('staff.edit', ['staff' => $staff]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('staff')->ignore($staff->id),
            ],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'role' => 'required|in:artist,receptionist,manager,assistant,apprentice,other',
            'specialization' => 'nullable|string|max:255',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'hourly_rate' => 'nullable|numeric|min:0',
            'employee_id' => 'nullable|string|max:50',
            'hire_date' => 'nullable|date',
            'termination_date' => 'nullable|date',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'social_security' => 'nullable|string|max:20',
            'skills' => 'nullable|array',
            'availability' => 'nullable|array',
            'is_active' => 'nullable',
            'can_book_appointments' => 'nullable',
            'can_manage_inventory' => 'nullable',
            'can_manage_finances' => 'nullable',
            'can_manage_staff' => 'nullable',
            // Apprenticeship fields
            'hometown' => 'nullable|string|max:255',
            'parent_guardian_name' => 'nullable|string|max:255',
            'parent_guardian_phone' => 'nullable|string|max:20',
            'parent_guardian_address' => 'nullable|string',
            'education_level' => 'nullable|in:primary,junior_high,senior_high,tertiary,other',
            'apprenticeship_duration' => 'nullable|in:1_week,2_weeks,1_month,2_months,3_months,6_months,1_year,2_years,3_years',
            'apprenticeship_services' => 'nullable|array',
            'apprenticeship_start_date' => 'nullable|date',
            'apprenticeship_end_date' => 'nullable|date',
            'apprenticeship_goals' => 'nullable|string',
            'previous_experience' => 'nullable|string',
        ]);

        // Handle checkbox values (they don't send anything if unchecked)
        $validated['can_book_appointments'] = $request->has('can_book_appointments');
        $validated['can_manage_inventory'] = $request->has('can_manage_inventory');
        $validated['can_manage_finances'] = $request->has('can_manage_finances');
        $validated['can_manage_staff'] = $request->has('can_manage_staff');
        $validated['is_active'] = $request->has('is_active');

        // Set default permissions based on role
        if ($validated['role'] === 'artist') {
            $validated['can_book_appointments'] = true;
        } elseif ($validated['role'] === 'manager') {
            $validated['can_manage_staff'] = true;
            $validated['can_manage_inventory'] = true;
            $validated['can_manage_finances'] = true;
        }

        $staff->update($validated);

        return redirect()->route('staff.index')->with('success', 'Staff member updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Staff member deleted successfully.');
    }

    /**
     * Toggle staff active status.
     */
    public function toggleStatus(Staff $staff)
    {
        $staff->update(['is_active' => !$staff->is_active]);
        
        $status = $staff->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Staff member {$status} successfully.");
    }
}