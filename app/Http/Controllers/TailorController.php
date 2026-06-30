<?php

namespace App\Http\Controllers;

use App\Models\Tailor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TailorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tailors = Tailor::latest()->paginate(10);

        return view('tailors.index', compact('tailors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tailors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shop_name'   => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        Tailor::create($validated);

        return redirect()
            ->route('tailors.index')
            ->with('success', 'Tailor created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tailor $tailor)
    {
        return view('tailors.show', compact('tailor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tailor $tailor)
    {
        return view('tailors.edit', compact('tailor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tailor $tailor)
    {
        $validated = $request->validate([
            'shop_name'   => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $tailor->update($validated);

        return redirect()
            ->route('tailors.index')
            ->with('success', 'Tailor updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tailor $tailor)
    {
        $tailor->delete();

        return redirect()
            ->route('tailors.index')
            ->with('success', 'Tailor deleted successfully.');
    }
}
