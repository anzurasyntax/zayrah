@extends('admin.layouts.app')

@section('dashboard')
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">User Activity Logs</h2>
                <p class="text-gray-600 mt-1">Track user activities across your platform</p>
            </div>
        </div>

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Page</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Time Spent</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">View</th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @forelse($activities as $activity)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $activity->id }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $activity->user_id ?? 'Guest' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                Session: {{ $activity->session_id }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $activity->page }}</td>
                        <td class="px-6 py-4 text-sm">{{ $activity->action }}</td>
                        <td class="px-6 py-4 text-sm">{{ $activity->ip_address }}</td>
                        <td class="px-6 py-4 text-sm">
                            {{ $activity->city ? $activity->city . ', ' . $activity->country : 'Unknown' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $activity->time_spent ? $activity->time_spent . 's' : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $activity->created_at->diffForHumans() }}
                        </td>
                        <td class="px-6 py-4 text-sm text-center">
                            <a href="{{ route('admin.activity.show', $activity->id) }}"
                               class="text-indigo-600 hover:text-indigo-900" title="View">
                                <i class="fa fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.activity.destroy', $activity->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this activity log? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fa fa-history text-6xl text-gray-400 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No activity logs found</h3>
                                <p class="text-gray-500">User activities will appear here once they start browsing.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination (if needed) --}}
        @if($activities instanceof \Illuminate\Pagination\LengthAwarePaginator && $activities->hasPages())
            <div class="mt-6">
                {{ $activities->links() }}
            </div>
        @endif
    </div>
@endsection
