@extends('admin.layouts.app')

@section('dashboard')
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <a href="{{ route('admin.activity') }}"
                   class="text-gray-600 hover:text-gray-800 mr-4">
                    ← Back to Activity Logs
                </a>
                <h2 class="text-2xl font-bold text-gray-800">Activity Details</h2>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">

                <!-- Left Column (Main Info) -->
                <div class="space-y-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">
                            Activity #{{ $activity->id }}
                        </h3>
                        <p class="text-gray-600">
                            User: {{ $activity->user_id ?? 'Guest' }}
                        </p>
                        <p class="text-gray-500 text-sm">
                            Session: {{ $activity->session_id }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Page -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Page</h4>
                            <p class="text-lg font-semibold text-gray-900 mt-1">
                                {{ $activity->page ?? '-' }}
                            </p>
                        </div>

                        <!-- Action -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Action</h4>
                            <p class="text-lg font-semibold text-gray-900 mt-1">
                                {{ $activity->action ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- IP -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">IP Address</h4>
                            <p class="text-gray-900 mt-1">{{ $activity->ip_address ?? 'N/A' }}</p>
                        </div>

                        <!-- Time Spent -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Time Spent</h4>
                            <p class="text-gray-900 mt-1">{{ $activity->time_spent ? $activity->time_spent . 's' : '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Extra Info) -->
                <div class="space-y-6">
                    <!-- Location -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Location</h4>
                        <p class="text-gray-900 mt-1">
                            {{ $activity->city ?? 'Unknown' }}, {{ $activity->country ?? '' }}
                        </p>
                        @if($activity->latitude && $activity->longitude)
                            <p class="text-xs text-gray-500">
                                (Lat: {{ $activity->latitude }}, Lng: {{ $activity->longitude }})
                            </p>
                        @endif
                    </div>

                    <!-- User Agent -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">User Agent</h4>
                        <p class="text-xs text-gray-700 mt-1 break-all">
                            {{ $activity->user_agent }}
                        </p>
                    </div>

                    <!-- Metadata -->
                    @if($activity->metadata)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Metadata</h4>
                            <pre class="text-xs text-gray-700 mt-1 bg-gray-100 p-2 rounded">
{{ json_encode($activity->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}
                            </pre>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Footer with timestamps -->
            <div class="border-t px-6 py-4 bg-gray-50 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-500">Created:</span>
                    <p class="text-gray-900">{{ $activity->created_at->format('M d, Y \a\t h:i A') }}</p>
                </div>
                <div>
                    <span class="font-medium text-gray-500">Last Updated:</span>
                    <p class="text-gray-900">{{ $activity->updated_at->format('M d, Y \a\t h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
