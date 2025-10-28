<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignSpeakersRequest;
use App\Http\Requests\StoreSessionRequest;
use App\Models\Event;
use App\Models\Session;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(Event $event): View
    {
        return view('sessions.create', compact('event'));
    }

    public function store(StoreSessionRequest $request, Event $event): RedirectResponse
    {
        $event->sessions()->create($request->validated());

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Session added successfully!');
    }

    public function assignSpeakers(Session $session): View
    {
        $session->load(['event.speakers', 'speakers']);
        $availableSpeakers = $session->event->speakers;

        return view('sessions.assign-speakers', compact('session', 'availableSpeakers'));
    }

    public function storeAssignedSpeakers(AssignSpeakersRequest $request, Session $session): RedirectResponse
    {
        $session->speakers()->sync($request->input('speaker_ids'));

        return redirect()
            ->route('events.show', $session->event_id)
            ->with('success', 'Speakers assigned successfully!');
    }
}
