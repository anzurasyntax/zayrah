@extends('vendor.layouts.app')

@section('content')
<div>
    <h1 class="text-xl font-bold mb-4">Category Details</h1>
    <div class="mb-4">
        <strong>Name:</strong> {{ $category->name }}
    </div>
    <div class="mb-4">
        <strong>Description:</strong> {{ $category->description }}
    </div>
    <div class="mb-4">
        <strong>Image:</strong>
        <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-32 h-32 rounded-full">
    </div>
    <div class="mb-4">
        <strong>Status:</strong> 
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $category->status === 'approved' ? 'bg-green-100 text-green-800' : ($category->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
            {{ ucfirst($category->status) }}
        </span>
    </div>
    <a href="{{ route('vendor.category.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Back to list</a>
</div>
@endsection
