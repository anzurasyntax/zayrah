@extends('vendor.layouts.app')

@section('content')
<div>
    <h1 class="text-xl font-bold mb-4">Edit Category</h1>
    <form action="{{ route('vendor.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="name" id="name" type="text" value="{{ $category->name }}">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="description" id="description">{{ $category->description }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Category Image</label>
            @if($category->image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $category->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded-md border">
                    <p class="text-sm text-gray-600 mt-1">Current image</p>
                </div>
            @endif
            <input type="file" 
                   name="image" 
                   id="image" 
                   accept="image/*"
                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="text-gray-500 text-sm mt-1">Choose a new image to replace the current one (optional)</p>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
    </form>
</div>
@endsection
