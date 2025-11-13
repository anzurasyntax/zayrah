@extends('admin.layouts.app')

@section('dashboard')
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <a href="{{ route('admin.deals.index') }}" 
                   class="text-gray-600 hover:text-gray-800 mr-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h2 class="text-3xl font-bold text-gray-800">Deal Details</h2>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.deals.edit', $deal) }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Deal
                </a>
                <form action="{{ route('admin.deals.toggle-status', $deal) }}" method="POST" class="inline-block">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md {{ $deal->is_active ? 'text-white bg-red-600 hover:bg-red-700' : 'text-white bg-green-600 hover:bg-green-700' }} transition duration-200">
                        @if($deal->is_active)
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Deactivate
                        @else
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M12 5a9 9 0 019 9 9 9 0 01-9 9 9 9 0 01-9-9 9 9 0 019-9z"/>
                            </svg>
                            Activate
                        @endif
                    </button>
                </form>
            </div>
        </div>

        <!-- Status Badge -->
        <div class="mb-6">
            <span class="px-3 py-1 text-sm font-medium rounded-full 
                @if($deal->status_color == 'green') bg-green-100 text-green-800
                @elseif($deal->status_color == 'blue') bg-blue-100 text-blue-800
                @elseif($deal->status_color == 'yellow') bg-yellow-100 text-yellow-800
                @elseif($deal->status_color == 'red') bg-red-100 text-red-800
                @else bg-gray-100 text-gray-800
                @endif">
                {{ $deal->status_text }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Deal Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Deal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Deal Title</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $deal->title }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Deal Date</label>
                            <p class="text-lg text-gray-900">{{ $deal->deal_date->format('F j, Y') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Start Time</label>
                            <p class="text-lg text-gray-900">{{ $deal->start_time->format('g:i A') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">End Time</label>
                            <p class="text-lg text-gray-900">{{ $deal->end_time->format('g:i A') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Product Information</h3>
                    <div class="flex items-start space-x-4">
                        <img src="{{ $deal->product->image_url ?? asset('images/product-placeholder.jpg') }}" 
                             alt="{{ $deal->product->name }}" 
                             class="h-20 w-20 object-cover rounded-lg">
                        <div class="flex-1">
                            <h4 class="text-lg font-semibold text-gray-900">{{ $deal->product->name }}</h4>
                            <p class="text-sm text-gray-500">Category: {{ $deal->product->category->name ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-500">Vendor: {{ $deal->product->vendor->business_name ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-500">Regular Price: ${{ number_format($deal->product->price, 2) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pricing Information -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Pricing Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <label class="block text-sm font-medium text-gray-500 mb-1">Original Price</label>
                            <p class="text-2xl font-bold text-gray-500 line-through">${{ number_format($deal->original_price, 2) }}</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <label class="block text-sm font-medium text-gray-500 mb-1">Deal Price</label>
                            <p class="text-2xl font-bold text-green-600">${{ number_format($deal->deal_price, 2) }}</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <label class="block text-sm font-medium text-gray-500 mb-1">Discount</label>
                            <p class="text-2xl font-bold text-orange-600">{{ $deal->discount_percentage }}% OFF</p>
                        </div>
                    </div>
                    <div class="mt-4 text-center">
                        <p class="text-lg text-green-600 font-semibold">
                            You save: ${{ number_format($deal->original_price - $deal->deal_price, 2) }}
                        </p>
                    </div>
                </div>

                <!-- Description -->
                @if($deal->description)
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Description</h3>
                    <p class="text-gray-700 whitespace-pre-line">{{ $deal->description }}</p>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Deal Image -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Deal Image</h3>
                    <img src="{{ $deal->image_url }}" 
                         alt="{{ $deal->title }}" 
                         class="w-full h-64 object-cover rounded-lg">
                </div>

                <!-- Quantity Information -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Quantity Information</h3>
                    <div class="space-y-3">
                        @if($deal->max_quantity)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Maximum Quantity</label>
                                <p class="text-lg font-semibold text-gray-900">{{ number_format($deal->max_quantity) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Sold Quantity</label>
                                <p class="text-lg font-semibold text-gray-900">{{ number_format($deal->sold_quantity) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Remaining</label>
                                <p class="text-lg font-semibold text-green-600">{{ number_format($deal->remaining_quantity) }}</p>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full" 
                                     style="width: {{ ($deal->sold_quantity / $deal->max_quantity) * 100 }}%"></div>
                            </div>
                            <p class="text-sm text-gray-500 text-center">
                                {{ round(($deal->sold_quantity / $deal->max_quantity) * 100, 1) }}% sold
                            </p>
                        @else
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Quantity Limit</label>
                                <p class="text-lg font-semibold text-gray-900">Unlimited</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Sold Quantity</label>
                                <p class="text-lg font-semibold text-gray-900">{{ number_format($deal->sold_quantity) }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Deal Status -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Deal Status</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Active Status</label>
                            <p class="text-lg font-semibold {{ $deal->is_active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $deal->is_active ? 'Active' : 'Inactive' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Running Status</label>
                            <p class="text-lg font-semibold {{ $deal->isRunning() ? 'text-green-600' : 'text-gray-600' }}">
                                {{ $deal->isRunning() ? 'Currently Running' : 'Not Running' }}
                            </p>
                        </div>
                        @if($deal->isSoldOut())
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Availability</label>
                            <p class="text-lg font-semibold text-red-600">Sold Out</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Timestamps</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created</label>
                            <p class="text-sm text-gray-900">{{ $deal->created_at->format('M j, Y g:i A') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                            <p class="text-sm text-gray-900">{{ $deal->updated_at->format('M j, Y g:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
