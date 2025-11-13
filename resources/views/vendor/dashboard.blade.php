@extends('vendor.layouts.app')

@section('content')
<div class="w-full">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Vendor Dashboard</h1>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Total Categories</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $vendor->categories->count() }}</p>
                </div>
                <div class="text-blue-500">
                    <i class="fas fa-folder text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-green-600 uppercase tracking-wide">Approved Categories</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $vendor->categories->where('status', 'approved')->count() }}</p>
                </div>
                <div class="text-green-500">
                    <i class="fas fa-check-circle text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wide">Total Products</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $vendor->products->count() }}</p>
                </div>
                <div class="text-indigo-500">
                    <i class="fas fa-box text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-yellow-600 uppercase tracking-wide">Pending Approvals</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $vendor->products->where('status', 'pending')->count() + $vendor->categories->where('status', 'pending')->count() }}</p>
                </div>
                <div class="text-yellow-500">
                    <i class="fas fa-clock text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Recent Categories</h3>
                <a href="{{ route('vendor.category.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white text-sm px-3 py-1 rounded">View All</a>
            </div>
            <div class="p-4">
                @if($vendor->categories->count() > 0)
                    @foreach($vendor->categories->sortByDesc('created_at')->take(5) as $category)
                        <div class="flex items-center mb-3 pb-3 border-b border-gray-200 last:border-b-0">
                            <div class="mr-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $category->status === 'approved' ? 'bg-green-100 text-green-800' : ($category->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($category->status) }}
                                </span>
                            </div>
                            <div class="flex-grow">
                                <h6 class="text-sm font-medium text-gray-800">{{ $category->name }}</h6>
                                <p class="text-xs text-gray-500">{{ $category->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-500">No categories created yet. <a href="{{ route('vendor.category.create') }}" class="text-blue-500 hover:underline">Create your first category</a></p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Recent Products</h3>
                <a href="{{ route('vendor.product.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white text-sm px-3 py-1 rounded">View All</a>
            </div>
            <div class="p-4">
                @if($vendor->products->count() > 0)
                    @foreach($vendor->products->sortByDesc('created_at')->take(5) as $product)
                        <div class="flex items-center mb-3 pb-3 border-b border-gray-200 last:border-b-0">
                            <div class="mr-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $product->status === 'approved' ? 'bg-green-100 text-green-800' : ($product->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </div>
                            <div class="flex-grow">
                                <h6 class="text-sm font-medium text-gray-800">{{ $product->name }}</h6>
                                <p class="text-xs text-gray-500">PKR {{ number_format($product->price) }} - {{ $product->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-500">No products created yet. <a href="{{ route('vendor.product.create') }}" class="text-blue-500 hover:underline">Create your first product</a></p>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('vendor.category.create') }}" class="flex flex-col items-center justify-center p-6 border-2 border-blue-200 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition duration-200">
                    <i class="fas fa-plus-circle text-3xl text-blue-500 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Add Category</span>
                </a>
                <a href="{{ route('vendor.product.create') }}" class="flex flex-col items-center justify-center p-6 border-2 border-green-200 rounded-lg hover:border-green-400 hover:bg-green-50 transition duration-200">
                    <i class="fas fa-box text-3xl text-green-500 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Add Product</span>
                </a>
                <a href="{{ route('vendor.category.index') }}" class="flex flex-col items-center justify-center p-6 border-2 border-indigo-200 rounded-lg hover:border-indigo-400 hover:bg-indigo-50 transition duration-200">
                    <i class="fas fa-list text-3xl text-indigo-500 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Manage Categories</span>
                </a>
                <a href="{{ route('vendor.product.index') }}" class="flex flex-col items-center justify-center p-6 border-2 border-yellow-200 rounded-lg hover:border-yellow-400 hover:bg-yellow-50 transition duration-200">
                    <i class="fas fa-boxes text-3xl text-yellow-500 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Manage Products</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
