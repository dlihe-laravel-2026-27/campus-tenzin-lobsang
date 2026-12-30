<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClubRequest;
use App\Models\Club;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClubController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $clubs = Club::withCount('events')->orderBy('name')->get();
        return view('clubs.index', compact('clubs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('clubs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClubRequest $request): RedirectResponse
    {
        Club::create($request->validated());

        return redirect()->route('clubs.index')->with('success', 'Club created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Club $club): View
    {
        $club->load('events');
        return view('clubs.show', compact('club'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Club $club): View
    {
        return view('clubs.edit', compact('club'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClubRequest $request, Club $club): RedirectResponse
    {
        $club->update($request->validated());

        return redirect()->route('clubs.show', $club)->with('success', 'Club updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Club $club): RedirectResponse
    {
        $club->delete();

        return redirect()->route('clubs.index')->with('success', 'Club deleted');
    }
}
