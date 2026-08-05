<?php

namespace App\Http\Controllers;

use App\Models\Series;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    public function index()
    {
        $series = Series::orderBy('name')->get();
        return view('series.index', compact('series'));
    }

    public function create()
    {
        return view('series.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255|unique:series,name',
            'sizes'          => 'required|string|max:255',
            'pieces_per_pack'=> 'required|integer|min:1|max:127',
        ]);

        Series::create($validated);

        return redirect()->route('series.index')
            ->with('success', 'Series created successfully.');
    }

    public function show(Series $series)
    {
        return redirect()->route('series.index');
    }

    public function edit(Series $series)
    {
        return view('series.edit', compact('series'));
    }

    public function update(Request $request, Series $series)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255|unique:series,name,' . $series->id,
            'sizes'          => 'required|string|max:255',
            'pieces_per_pack'=> 'required|integer|min:1|max:127',
        ]);

        $series->update($validated);

        return redirect()->route('series.index')
            ->with('success', 'Series updated successfully.');
    }

    public function destroy(Series $series)
    {
        $series->delete();

        return redirect()->route('series.index')
            ->with('success', 'Series deleted successfully.');
    }
}
