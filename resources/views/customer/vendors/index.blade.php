@extends('customer.layouts.app')

@section('content')
<div class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="font-second text-4xl md:text-5xl font-bold text-[#222222] mb-4">
                All Vendors
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-[#222222] to-gray-400 mx-auto mb-6"></div>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Browse all our trusted vendors below and explore their amazing products.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            @forelse ($vendors as $vendor)
                <a href="{{ route('vendors.show', $vendor->id) }}" class="block group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-500 overflow-hidden">
                    <div class="relative overflow-hidden h-48">
                        <img src="{{ asset('storage/' . $vendor->image) }}" alt="{{ $vendor->company_name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-0 left-0 p-4">
                            <h3 class="text-white text-xl font-bold">{{ $vendor->company_name }}</h3>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-700 text-sm mb-2 line-clamp-2">{{ Str::limit($vendor->description, 70) }}</p>
                        <span class="text-gray-500 text-xs block mb-1">{{ $vendor->products_count }} products</span>
                    </div>
                </a>
            @empty
                <div class="col-span-4 text-center text-gray-400">No vendors found.</div>
            @endforelse
        </div>
        <div class="mt-8">
            {{ $vendors->links() }}
        </div>
    </div>
</div>
@endsection

