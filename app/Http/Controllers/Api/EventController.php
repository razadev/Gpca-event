<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function index(): JsonResponse
    {
        $events = Event::with(['speakers', 'sessions'])->get();

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }
	public function store(StoreEventRequest $request): JsonResponse
	{
		// Server-side validation
		$validated = $request->validate([
			'name' => ['required', new \App\Rules\ValidEvent],
			'description' => ['required',new \App\Rules\ValidEvent],
			'start_date' => ['required', 'date'],
			'end_date' => ['required', 'date', 'after_or_equal:start_date'],
			'location' => ['required', new \App\Rules\ValidEvent],
		]);

		// Optional: prevent overlapping events at same location
		$exists = Event::where('location', $request->location)
			->where(function ($query) use ($request) {
				$query->whereBetween('start_date', [$request->start_date, $request->end_date])
					  ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
			})
			->exists();

		if ($exists) {
			return response()->json([
				'message' => 'An event already exists at this location and time.',
			], 422);
		}

		$event = Event::create($validated);

		return response()->json([
			'success' => true,
			'message' => 'Event created successfully!',
			'data' => $event,
		], 201);
	}
    public function show(Event $event): JsonResponse
    {
        $event->load(['speakers', 'sessions.speakers']);

        return response()->json([
            'success' => true,
            'data' => $event,
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): JsonResponse
    {
        $event->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Event updated successfully',
        ]);
    }

    public function destroy(Event $event): JsonResponse
    {
        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully',
        ]);
    }
}