<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->where('is_published', true)
            ->orderBy('starts_at')
            ->with('club')
            ->paginate(10);

        return view('public.events.index', compact('events'));
    }

    public function show(string $slug): View
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->with('club')
            ->firstOrFail();

        return view('public.events.show', compact('event'));
    }

    public function register(Request $request, string $slug): RedirectResponse
    {
        $event = Event::where('slug', $slug)->where('is_published', true)->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['event_id'] = $event->id;
        Registration::create($data);

        return back()->with('status', 'Thanks! Your registration is received.');
    }
}

