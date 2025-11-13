@extends('admin.layouts.app')
@section('dashboard')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.category.index') }}"
               class="text-gray-600 hover:text-gray-800 mr-4">
                <i class="fa fa-arrow-left"></i>
            </a>
            <h2 class="text-3xl font-bold text-gray-800">Category Details</h2>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.category.edit', $category) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fa fa-edit mr-2"></i> Edit Category
            </a>
            @if($category->status === 'pending')
                <form action="{{ route('admin.category.approve', $category) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center"
                            onclick="return confirm('Are you sure you want to approve this category?')">
                        <i class="fa fa-check mr-2"></i> Approve
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Category Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Category Name</label>
                    <p class="text-gray-900 font-medium">{{ $category->name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                    @if($category->status === 'approved')
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            <i class="fa fa-check-circle mr-1"></i> Approved
                        </span>
                    @elseif($category->status === 'pending')
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            <i class="fa fa-clock-o mr-1"></i> Pending
                        </span>
                    @else
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            <i class="fa fa-times-circle mr-1"></i> Rejected
                        </span>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Active Status</label>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Created By</label>
                    @if($category->vendor)
                        <p class="text-gray-900">{{ $category->vendor->name }}</p>
                        <p class="text-sm text-gray-500">{{ $category->vendor->company_name }}</p>
                    @else
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            Admin Created
                        </span>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Created Date</label>
                    <p class="text-gray-900">{{ $category->created_at->format('M d, Y') }}</p>
                    <p class="text-sm text-gray-500">{{ $category->created_at->diffForHumans() }}</p>
                </div>

                @if($category->approved_at)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Approved Date</label>
                    <p class="text-gray-900">{{ $category->approved_at->format('M d, Y') }}</p>
                    @if($category->approvedBy)
                        <p class="text-sm text-gray-500">by {{ $category->approvedBy->name }}</p>
                    @endif
                </div>
                @endif
            </div>

            @if($category->description)
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-500 mb-2">Description</label>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-700">{{ $category->description }}</p>
                </div>
            </div>
            @endif

            @if($category->status === 'rejected' && $category->rejection_reason)
            <div class="mt-6">
                <label class="block text-sm font-medium text-red-500 mb-2">Rejection Reason</label>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-red-700">{{ $category->rejection_reason }}</p>
                </div>
            </div>
            @endif
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Category Image</h3>
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}"
                         alt="{{ $category->name }}"
                         class="w-full h-48 object-cover rounded-lg">
                @else
                    <div class="w-full h-48 bg-gray-100 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <i class="fa fa-image text-4xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500">No image uploaded</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistics</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Products</span>
                        <span class="font-semibold text-lg text-blue-600">{{ $category->products->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Approved Products</span>
                        <span class="font-semibold text-lg text-green-600">{{ $category->products->where('status', 'approved')->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Pending Products</span>
                        <span class="font-semibold text-lg text-yellow-600">{{ $category->products->where('status', 'pending')->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($category->products->count() > 0)
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-800">Recent Products</h3>
            <a href="{{ route('admin.product.index') }}?category={{ $category->id }}"
               class="text-blue-600 hover:text-blue-800 text-sm">
                View all products
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($category->products->take(5) as $product)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($product->image)
                                    <img class="h-8 w-8 rounded-full object-cover mr-3" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <i class="fa fa-cube text-gray-600 text-xs"></i>
                                    </div>
                                @endif
                                <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ number_format($product->price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $product->stock }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($product->status === 'approved')
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Approved
                                </span>
                            @elseif($product->status === 'pending')
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>
                            @else
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Rejected
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.product.show', $product) }}" class="text-indigo-600 hover:text-indigo-900">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
