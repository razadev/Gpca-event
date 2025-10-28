<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::withCount(['speakers', 'sessions'])->latest()->get();
        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated());

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event created successfully!');
    }

    public function show(Event $event): View
    {
        $event->load(['speakers', 'sessions.speakers']);
        return view('events.show', compact('event'));
    }
}
