<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ClubController extends Controller
{
    public function index(): View
    {
        $clubs = Club::latest()->paginate(15);
        return view('admin.clubs.index', compact('clubs'));
    }

    public function create(): View
    {
        return view('admin.clubs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:clubs,slug',
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        Club::create($data);
        return redirect()->route('admin.clubs.index')->with('status', 'Club created');
    }

    public function edit(Club $club): View
    {
        return view('admin.clubs.edit', compact('club'));
    }

    public function update(Request $request, Club $club): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:clubs,slug,' . $club->id,
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email',
        ]);
        $club->update($data);
        return redirect()->route('admin.clubs.index')->with('status', 'Club updated');
    }

    public function destroy(Club $club): RedirectResponse
    {
        $club->delete();
        return redirect()->route('admin.clubs.index')->with('status', 'Club deleted');
    }
}

