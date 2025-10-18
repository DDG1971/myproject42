<?php

namespace App\Http\Controllers;

use App\Models\Facade;
use Illuminate\Http\Request;

class FacadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facades = Facade::all();
        return view('pages.facades.index', compact('facades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.facades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'material' => 'required|string|max:255',
            'color_catalog' => 'required|string|max:255',
            'color_number' => 'required|string|max:255',
            'coating_type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        Facade::create($validated);

        return redirect()->route('facades.index')->with('success', 'Фасад добавлен!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facade $facade)
    {
        return view('pages.facades.edit', compact('facade'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facade $facade)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'material' => 'required|string',
            'color_catalog' => 'required|string',
            'color_number' => 'required|string',
            'coating_type' => 'required|string',
            'price' => 'required|numeric',
        ]);

        $facade->update($validated);

        return redirect()->route('facades.index')->with('success', 'Фасад обновлён');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facade $facade)
    {
        $facade->delete();
        return redirect()->route('facades.index')->with('success', 'Фасад удалён');
    }
}
