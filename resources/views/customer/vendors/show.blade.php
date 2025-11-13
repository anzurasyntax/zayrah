@extends('customer.layouts.app')

@section('content')
<div class="bg-white py-12">
    <div class="container mx-auto px-6">
        <div class="md:flex md:items-center md:justify-between mb-12">
            <div class="flex items-center mb-6 md:mb-0">
                <img src="{{ asset('storage/' . $vendor->image) }}" alt="{{ $vendor->company_name }}" class="w-24 h-24 rounded-full object-cover mr-6 shadow-md">
                <div>
                    <h1 class="text-3xl font-bold text-[#222222]">{{ $vendor->company_name }}</h1>
                    <p class="text-gray-500">{{ $vendor->products->count() }} products</p>
                </div>
            </div>
            <div class="text-gray-600 max-w-lg">
                {{ $vendor->description }}
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#222222] mb-6">Products from this vendor</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse ($products as $product)
                    <a href="{{ route('product.show', $product->id) }}" class="block group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-500 overflow-hidden">
                        <div class="relative overflow-hidden h-64">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute top-4 left-4">
                                <span class="bg-[#222222] text-white px-3 py-1 rounded-full text-xs font-medium">{{ $product->category->name ?? 'Uncategorized' }}</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-[#222222] mb-2">{{ $product->name }}</h3>
                            <div class="text-xl font-bold text-[#222222]">PKR {{ number_format($product->price, 2) }}</div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-4 text-center text-gray-400">No products found for this vendor.</div>
                @endforelse
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

