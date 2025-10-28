<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignSpeakersRequest;
use App\Http\Requests\StoreSessionRequest;
use App\Http\Requests\UpdateSessionRequest;
use App\Models\Event;
use App\Models\Session;
use Illuminate\Http\JsonResponse;

class SessionController extends Controller
{
    public function index(): JsonResponse
    {
        $sessions = Session::with(['event', 'speakers'])->get();

        return response()->json([
            'success' => true,
            'data' => $sessions,
        ]);
    }

    public function eventSessions(Event $event): JsonResponse
    {
        $sessions = $event->sessions()->with('speakers')->get();

        return response()->json([
            'success' => true,
            'data' => $sessions,
        ]);
    }

    public function store(StoreSessionRequest $request, Event $event): JsonResponse
    {
        $session = $event->sessions()->create($request->validated());

        return response()->json([
            'success' => true,
            'data' => $session,
            'message' => 'Session created successfully',
        ], 201);
    }

    public function update(UpdateSessionRequest $request, Session $session): JsonResponse
    {
        $session->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $session,
            'message' => 'Session updated successfully',
        ]);
    }

    public function destroy(Session $session): JsonResponse
    {
        $session->delete();

        return response()->json([
            'success' => true,
            'message' => 'Session deleted successfully',
        ]);
    }

    public function assignSpeakers(AssignSpeakersRequest $request, Session $session): JsonResponse
    {
        $session->speakers()->sync($request->input('speaker_ids'));
        $session->load('speakers');

        return response()->json([
            'success' => true,
            'data' => $session,
            'message' => 'Speakers assigned successfully',
        ]);
    }

    public function removeSpeaker(Session $session, Speaker $speaker): JsonResponse
    {
        if ($session->event_id !== $speaker->event_id) {
            return response()->json([
                'success' => false,
                'message' => 'Speaker does not belong to the same event as this session',
            ], 422);
        }

        $session->speakers()->detach($speaker->id);

        return response()->json([
            'success' => true,
            'message' => 'Speaker removed from session successfully',
        ]);
    }
}
