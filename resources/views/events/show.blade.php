@extends('layouts.app')

@section('title', $event->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('events.index') }}" class="text-indigo-600 hover:text-indigo-700 text-sm">
        ← Back to Events
    </a>
</div>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $event->name }}</h1>
    
    <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-600 mb-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>{{ $event->start_date->format('F d, Y') }} - {{ $event->end_date->format('F d, Y') }}</span>
        </div>
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>{{ $event->location }}</span>
        </div>
    </div>

    @if($event->description)
        <p class="text-gray-700">{{ $event->description }}</p>
    @endif
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Speakers Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-900">Speakers</h2>
            <a href="{{ route('speakers.create', $event) }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded text-sm hover:bg-indigo-700">
                Add Speaker
            </a>
        </div>
        <div class="p-6">
            @if($event->speakers->isEmpty())
                <p class="text-gray-500 text-center py-8">No speakers added yet.</p>
            @else
                <div class="space-y-4">
                    @foreach($event->speakers as $speaker)
                        <div class="border rounded-lg p-4 hover:bg-gray-50">
                            <h3 class="font-semibold text-gray-900">{{ $speaker->name }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $speaker->email }}</p>
                            @if($speaker->bio)
                                <p class="text-sm text-gray-700 mt-2">{{ $speaker->bio }}</p>
                            @endif
                            <p class="text-xs text-gray-500 mt-2">
                                Sessions: {{ $speaker->sessions->count() }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Sessions Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-900">Sessions</h2>
            <a href="{{ route('sessions.create', $event) }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded text-sm hover:bg-indigo-700">
                Add Session
            </a>
        </div>
        <div class="p-6">
            @if($event->sessions->isEmpty())
                <p class="text-gray-500 text-center py-8">No sessions added yet.</p>
            @else
                <div class="space-y-4">
                    @foreach($event->sessions as $session)
                        <div class="border rounded-lg p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-semibold text-gray-900">{{ $session->title }}</h3>
                                <a href="{{ route('sessions.assign-speakers', $session) }}" 
                                   class="text-xs text-indigo-600 hover:text-indigo-700">
                                    Assign Speakers
                                </a>
                            </div>
                            @if($session->description)
                                <p class="text-sm text-gray-700 mb-2">{{ $session->description }}</p>
                            @endif
                            <div class="text-xs text-gray-600 mb-2">
                                {{ $session->start_time->format('M d, Y H:i') }} - {{ $session->end_time->format('H:i') }}
                            </div>
                            @if($session->speakers->isNotEmpty())
                                <div class="mt-2 pt-2 border-t">
                                    <p class="text-xs text-gray-500 mb-1">Speakers:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($session->speakers as $speaker)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-indigo-100 text-indigo-800">
                                                {{ $speaker->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <p class="text-xs text-gray-500 mt-2 italic">No speakers assigned</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection