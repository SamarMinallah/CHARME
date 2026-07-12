<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Support\Facades\Storage;
class ServiceController extends Controller
{
     public function index()
{
    $services = Service::latest()->get();

    $totalServices = Service::count();

    $featuredServices = Service::where('featured',true)->count();

    $publishedServices = Service::where('status','published')->count();

    $draftServices = Service::where('status','draft' )->count();

    return view('Admin.services.index', compact(
        'services',
        'totalServices',
        'featuredServices',
        'publishedServices',
        'draftServices'
    ));
}
public function create()
{
    $staffs = Staff::orderBy('name')
        ->get();

    return view(
        'Admin.services.create',
        compact('staffs')
    );
}
//   store
public function store(Request $request)
{
    $validated = $request->validate([

        'name' => 'required',

        'price' => 'required|numeric',

        'duration' => 'required',

        'description' => 'nullable',

        'status' => 'required',

        'staffs' => 'nullable|array',

    ]);

    $service = Service::create($validated);

    $service->staffs()->sync(
        $request->staffs ?? []
    );

    return redirect()
        ->route('services.index')
        ->with(
            'success',
            'Service created successfully.'
        );
}
// edit 
public function edit(Service $service)
{
    $staffs = Staff::orderBy('name')
        ->get();

    return view(
        'Admin.services.edit',
        compact(
            'service',
            'staffs'
        )
    );
}
// update
public function update(
    Request $request,
    Service $service
)
{
    $validated = $request->validate([

        'name' => 'required',

        'price' => 'required|numeric',

        'duration' => 'required',

        'description' => 'nullable',

        'status' => 'required',

        'staffs' => 'nullable|array',

    ]);

    $service->update($validated);

    $service->staffs()->sync(
        $request->staffs ?? []
    );

    return redirect()
        ->route('services.index')
        ->with(
            'success',
            'Service updated successfully.'
        );
}

// delete
public function destroy(Service $service)
{
    // Delete image if exists
    if ($service->image) {

        Storage::disk('public')
            ->delete($service->image);
    }

    // Delete service record
    $service->delete();

    return redirect()
        ->route('services.index')
        ->with(
            'success',
            'Service deleted successfully.'
        );
}


}
