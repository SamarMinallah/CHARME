<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function index()
{
    $staff = Staff::with('schedules')
        ->latest()
        ->get();

    $today = now()->format('l');

    foreach ($staff as $member) {

        $member->todaySchedule = $member->schedules
            ->where('day', $today)
            ->first();
    }

    $totalStaff = Staff::count();

    $activeStaff = Staff::where(
        'status',
        'active'
    )->count();

    $vacationStaff = 0;

    $availableStaff = $activeStaff;

    return view(
        'Admin.staffs.index',
        compact(
            'staff',
            'totalStaff',
            'activeStaff',
            'vacationStaff',
            'availableStaff'
        )
    );
}

    // create
    public function create()
    {
        return view('Admin.staffs.create');
    }

    // store
    public function store(Request $request)
    {
        $data = $request->validate([

            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'position' => 'required',
            'bio' => 'required',
            'image' => 'nullable|image',
            'status' => 'required',

        ]);

        $data['image'] =
            $request->has('image');

        if ($request->hasFile('image')) {
            $data['image'] =
            $request->file('image')->store('staffs', 'public');
        }

        Staff::create($data);

        return redirect()
            ->route('staffs.index');
    }

    // edit
    public function edit(Staff $staff)
    {
        return view(
            'Admin.staffs.edit',
            compact('staff')
        );
    }
    // update

    public function update(Request $request, Staff $staff)
    {
        $data = $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'nullable|email|max:255',

            'phone' => 'nullable|string|max:255',

            'position' => 'required|string|max:255',

            'bio' => 'nullable|string',

            'status' => 'required|in:active,inactive',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);

        if ($request->hasFile('image')) {
            if ($staff->image) {
                Storage::disk('public')->delete($staff->image);
            }
            $data['image'] = $request
                ->file('image')
                ->store('staff', 'public');
        }

        $staff->update($data);

        return redirect()
            ->route('staffs.index')
            ->with(
                'success',
                'Staff member updated successfully.'
            );
    }

    // delete
    public function destroy(Staff $staff)
    {
        // Delete profile image if exists
        if ($staff->image) {

            Storage::disk('public')
                ->delete($staff->image);
        }

        // Delete staff record
        $staff->delete();

        return redirect()
            ->route('staffs.index')
            ->with(
                'success',
                'Staff member deleted successfully.'
            );
    }
}
