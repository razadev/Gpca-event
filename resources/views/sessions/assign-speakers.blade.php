@extends('layouts.app')

@section('title', 'Assign Speakers')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('events.show', $session->event) }}" class="text-indigo-600 hover:text-indigo-700 text-sm">
            ← Back to {{ $session->event->name }}
        </a>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Assign Speakers</h1>
    <p class="text-gray-600 mb-6">Session: {{ $session->title }}</p>

    <div class="bg-white rounded-lg shadow p-6">
        @if($availableSpeakers->isEmpty())
            <div class="text-center py-8">
                <p class="text-gray-500 mb-4">No speakers available for this event.</p>
                <a href="{{ route('speakers.create', $session->event) }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                    Add a speaker first →
                </a>
            </div>
        @else
            <form action="{{ route('sessions.store-assigned-speakers', $session) }}" method="POST">
                @csrf
                <div class="mb-6">
                    <p class="text-sm font-medium text-gray-700 mb-3">Select Speakers *</p>
                    
                    @error('speaker_ids')
                        <div class="mb-3 p-3 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="space-y-2 max-h-96 overflow-y-auto border border-gray-200 rounded-lg p-4">
                        @foreach($availableSpeakers as $speaker)
                            <label class="flex items-start p-3 hover:bg-gray-50 rounded cursor-pointer">
                            <input type="hidden" name="event_id" value="{{ $speaker->event_id }}"/>
                                <input type="checkbox" 
                                       name="speaker_ids[]" 
                                       value="{{ $speaker->id }}"
                                       {{ in_array($speaker->id, old('speaker_ids', $session->speakers->pluck('id')->toArray())) ? 'checked' : '' }}
                                       class="mt-1 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <div class="ml-3 flex-1">
                                    <span class="block font-medium text-gray-900">{{ $speaker->name }}</span>
                                    <span class="block text-sm text-gray-600">{{ $speaker->email }}</span>
                                    @if($speaker->bio)
                                        <span class="block text-xs text-gray-500 mt-1">{{ Str::limit($speaker->bio, 100) }}</span>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('events.show', $session->event) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Assign Speakers
                    </button>
                </div>
            </form>
        @endif
    </div>

    @if($session->speakers->isNotEmpty())
        <div class="mt-6 bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Currently Assigned Speakers</h2>
            <div class="space-y-2">
                @foreach($session->speakers as $speaker)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">{{ $speaker->name }}</p>
                            <p class="text-sm text-gray-600">{{ $speaker->email }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection