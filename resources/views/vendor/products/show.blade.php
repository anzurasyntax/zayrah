@extends('vendor.layouts.app')

@section('content')
<div>
    <h1 class="text-xl font-bold mb-4">Product Details</h1>
    <div class="mb-4">
        <strong>Name:</strong> {{ $product->name }}
    </div>
    <div class="mb-4">
        <strong>Category:</strong> {{ $product->category->name }}
    </div>
    <div class="mb-4">
        <strong>Description:</strong> {{ $product->description }}
    </div>
    <div class="mb-4">
        <strong>Image:</strong>
        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-32 h-32 rounded-full">
    </div>
    <div class="mb-4">
        <strong>Price:</strong> ${{ $product->price }}
    </div>
    <div class="mb-4">
        <strong>Stock:</strong> {{ $product->stock }}
    </div>
    <div class="mb-4">
        <strong>Status:</strong> 
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->status === 'approved' ? 'bg-green-100 text-green-800' : ($product->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
            {{ ucfirst($product->status) }}
        </span>
    </div>
    <a href="{{ route('vendor.product.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Back to list</a>
</div>
@endsection
