@extends('admin.layouts.app')

@section('dashboard')
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <a href="{{ route('admin.product.index') }}" 
                   class="text-gray-600 hover:text-gray-800 mr-4">
                    ← Back to Products
                </a>
                <h2 class="text-2xl font-bold text-gray-800">Product Details</h2>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.product.edit', $product) }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    Edit Product
                </a>
                <form action="{{ route('admin.product.destroy', $product) }}" 
                      method="POST" 
                      class="inline-block"
                      onsubmit="return confirm('Are you sure you want to delete this product?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200">
                        Delete Product
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
                <!-- Product Image -->
                <div class="flex justify-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="max-w-full h-auto rounded-lg shadow-md">
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <div class="text-center">
                                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-gray-500 mt-2">No Image Available</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Product Information -->
                <div class="space-y-6">
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600">Product ID: #{{ $product->id }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Price -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Price</h4>
                            <p class="text-2xl font-bold text-green-600 mt-1">${{ number_format($product->price, 2) }}</p>
                        </div>

                        <!-- Stock -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Stock</h4>
                            <div class="flex items-center mt-1">
                                <p class="text-2xl font-bold text-gray-900">{{ $product->stock }}</p>
                                <span class="ml-2 px-2 py-1 text-xs rounded-full 
                                    {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : 
                                       ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $product->stock > 10 ? 'In Stock' : 
                                       ($product->stock > 0 ? 'Low Stock' : 'Out of Stock') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="border-t pt-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Product Information</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-gray-500">Created:</span>
                                <p class="text-gray-900">{{ $product->created_at->format('M d, Y \a\t h:i A') }}</p>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500">Last Updated:</span>
                                <p class="text-gray-900">{{ $product->updated_at->format('M d, Y \a\t h:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Overview -->
                    <div class="border-t pt-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Status Overview</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    @if($product->stock > 0)
                                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                    @else
                                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    @endif
                                </div>
                                <span class="ml-2 text-sm text-gray-600">
                                    {{ $product->stock > 0 ? 'Available for Sale' : 'Currently Unavailable' }}
                                </span>
                            </div>
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                </div>
                                <span class="ml-2 text-sm text-gray-600">Active Product</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
