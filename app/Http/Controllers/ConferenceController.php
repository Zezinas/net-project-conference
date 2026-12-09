<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ConferenceController extends Controller
{
    public function index(): View
    {
        $conferences = Conference::query()
            ->orderBy('date')
            ->get();

        return view('conferences.index', [
            'conferences' => $conferences,
        ]);
    }

    public function create(): View
    {
        return view('conferences.create');
    }

    public function store(ConferenceRequest $request): RedirectResponse
    {
        Conference::query()->create($request->validated());

        return redirect()->route('conferences.index');
    }

    public function show(Conference $conference): View
    {
        return view('conferences.show', [
            'conference' => $conference,
        ]);
    }

    public function edit(Conference $conference): View
    {
        return view('conferences.edit', [
            'conference' => $conference,
        ]);
    }

    public function update(
        ConferenceRequest $request,
        Conference $conference
    ): RedirectResponse {
        $conference->update($request->validated());

        return redirect()->route('conferences.index');
    }

    public function destroy(Conference $conference): RedirectResponse
    {
        $conference->delete();

        return redirect()->route('conferences.index');
    }
}
