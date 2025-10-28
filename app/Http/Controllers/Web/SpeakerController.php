<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSpeakerRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SpeakerController extends Controller
{
    public function create(Event $event): View
    {
        return view('speakers.create', compact('event'));
    }

    public function store(StoreSpeakerRequest $request, Event $event): RedirectResponse
    {
        $event->speakers()->create($request->validated());

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Speaker added successfully!');
    }
}
