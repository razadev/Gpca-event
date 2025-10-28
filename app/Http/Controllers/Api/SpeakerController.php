<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSpeakerRequest;
use App\Http\Requests\UpdateSpeakerRequest;
use App\Models\Event;
use App\Models\Speaker;
use Illuminate\Http\JsonResponse;

class SpeakerController extends Controller
{
    public function index(): JsonResponse
    {
        $speakers = Speaker::with('event')->get();

        return response()->json([
            'success' => true,
            'data' => $speakers,
        ]);
    }

    public function eventSpeakers(Event $event): JsonResponse
    {
        $speakers = $event->speakers;

        return response()->json([
            'success' => true,
            'data' => $speakers,
        ]);
    }

    public function store(StoreSpeakerRequest $request, Event $event): JsonResponse
    {
        $speaker = $event->speakers()->create($request->validated());

        return response()->json([
            'success' => true,
            'data' => $speaker,
            'message' => 'Speaker created successfully',
        ], 201);
    }

    public function update(UpdateSpeakerRequest $request, Speaker $speaker): JsonResponse
    {
        $speaker->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $speaker,
            'message' => 'Speaker updated successfully',
        ]);
    }

    public function destroy(Speaker $speaker): JsonResponse
    {
        $speaker->delete();

        return response()->json([
            'success' => true,
            'message' => 'Speaker deleted successfully',
        ]);
    }
}
