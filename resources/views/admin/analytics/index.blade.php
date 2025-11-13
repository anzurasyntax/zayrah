@extends('admin.layouts.app')

@section('dashboard')
    <h2 class="text-xl font-bold mb-4">Analytics Dashboard</h2>

    <div class="bg-white shadow rounded p-4">
        <h3 class="text-lg font-semibold mb-2">Page Views</h3>
        <ul class="list-disc pl-6">
            @foreach($analytics['page_views'] as $page => $count)
                <li>{{ $page }} → {{ $count }} views</li>
            @endforeach
        </ul>
    </div>
@endsection
