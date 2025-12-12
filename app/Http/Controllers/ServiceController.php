<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return inertia('Services', [
            'services' => Service::orderBy('id', 'desc')->get()
        ]);
    }

    public function create()
    {
        return inertia('Services/CreateService');
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        Service::create([
            'item_name' => $request->item_name,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->route('services.index');
    }

    public function edit(Service $service)
    {
        return inertia('Services/EditService', [
            'service' => $service
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $service->update([
            'item_name' => $request->item_name,
            'description' => $request->description,
            'price' => $request->price
        ]);

        return redirect()->route('services.index');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('services.index');
    }
}
