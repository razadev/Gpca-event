@extends('layouts.app')

@section('title', 'All Events')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Events</h1>
    <a href="{{ route('events.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
        Create New Event
    </a>
</div>

@if($events->isEmpty())
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <p class="text-gray-500 mb-4">No events found. Create your first event!</p>
        <a href="{{ route('events.create') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
            Create Event
        </a>
    </div>
@else
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($events as $event)
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">
                        {{ $event->name }}
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ $event->description ?: 'No description' }}
                    </p>
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $event->start_date->format('M d, Y') }} - {{ $event->end_date->format('M d, Y') }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $event->location }}
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t">
                        <div class="flex space-x-4 text-sm text-gray-500">
                            <span>{{ $event->speakers_count }} Speakers</span>
                            <span>{{ $event->sessions_count }} Sessions</span>
                        </div>
                        <a href="{{ route('events.show', $event) }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                            View Details →
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection