<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaffVacation;
use App\Models\Staff;

class StaffVacationController extends Controller
{
    /**
     * Display all vacations
     */
    public function index()
    {
        $vacations = StaffVacation::with('staff')
            ->latest()
            ->get();

        return view(
            'Admin.staffvacation.index',
            compact('vacations')
        );
    }

    /**
     * Show create form
     */
    public function create()
    {
        $staffs = Staff::orderBy('name')
            ->get();

        return view(
            'Admin.staffvacation.create',
            compact('staffs')
        );
    }

    /**
     * Store vacation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id'   => 'required|exists:staffs,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'nullable|string|max:1000',
            'status'     => 'required|in:pending,approved,rejected',
        ]);

        StaffVacation::create($validated);

        return redirect()
            ->route('staff_vacations.index')
            ->with(
                'success',
                'Vacation added successfully.'
            );
    }

    /**
     * Show edit form
     */
public function edit(StaffVacation $staff_vacation)
{
    $staffs = Staff::orderBy('name')->get();

    return view(
        'Admin.staffvacation.edit',
        [
            'vacation' => $staff_vacation,
            'staffs' => $staffs
        ]
    );
}

    /**
     * Update vacation
     */
   public function update(
    Request $request,
    StaffVacation $staff_vacation
)
{
    $validated = $request->validate([
        'staff_id'   => 'required|exists:staffs,id',
        'start_date' => 'required|date',
        'end_date'   => 'required|date|after_or_equal:start_date',
        'reason'     => 'nullable|string|max:1000',
        'status'     => 'required|in:pending,approved,rejected',
    ]);

    $staff_vacation->update($validated);

    return redirect()
        ->route('staff_vacations.index')
        ->with('success', 'Vacation updated successfully.');
}
    /**
     * Delete vacation
     */
   public function destroy($id)
{
    $vacation = StaffVacation::findOrFail($id);

    $vacation->delete();

    return redirect()
        ->route('staff_vacations.index')
        ->with(
            'success',
            'Vacation deleted successfully.'
        );
}
}
