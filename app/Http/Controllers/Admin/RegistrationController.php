<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(): View
    {
        $registrations = Registration::with('event')->latest()->paginate(20);
        return view('admin.registrations.index', compact('registrations'));
    }

    public function edit(Registration $registration): View
    {
        return view('admin.registrations.edit', compact('registration'));
    }

    public function update(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string',
        ]);
        $registration->update($data);
        return redirect()->route('admin.registrations.index')->with('status', 'Registration updated');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();
        return back()->with('status', 'Registration deleted');
    }
}

