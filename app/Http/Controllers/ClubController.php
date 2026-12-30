<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClubRequest;
use App\Models\Club;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClubController extends Controller
{
    public function index(): View
    {
        $clubs = Club::withCount('events')->orderBy('name')->get();
        return view('clubs.index', compact('clubs'));
    }

    public function create(): View
    {
        Gate::authorize('create', Club::class);

        return view('clubs.create');
    }

    public function store(ClubRequest $request): RedirectResponse
    {
        Gate::authorize('create', Club::class);

        Club::create($request->validated());

        return redirect()->route('clubs.index')->with('success', 'Club created');
    }

    public function show(Club $club): View
    {
        $club->load('events');
        return view('clubs.show', compact('club'));
    }

    public function edit(Club $club): View
    {
        Gate::authorize('update', $club);

        return view('clubs.edit', compact('club'));
    }

    public function update(ClubRequest $request, Club $club): RedirectResponse
    {
        Gate::authorize('update', $club);

        $club->update($request->validated());

        return redirect()->route('clubs.show', $club)->with('success', 'Club updated');
    }

    public function destroy(Club $club): RedirectResponse
    {
        Gate::authorize('delete', $club);

        $club->delete();

        return redirect()->route('clubs.index')->with('success', 'Club deleted');
    }
}
