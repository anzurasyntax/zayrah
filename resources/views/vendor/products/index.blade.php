@extends('vendor.layouts.app')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-xl font-bold">Products</h1>
    <a href="{{ route('vendor.product.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Product</a>
</div>
<table class="min-w-full bg-white">
    <thead class="bg-gray-800 text-white">
        <tr>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Name</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Category</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Price</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Status</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Actions</th>
        </tr>
    </thead>
    <tbody class="text-gray-700">
        @foreach ($products as $product)
        <tr>
            <td class="text-left py-3 px-4">{{ $product->name }}</td>
            <td class="text-left py-3 px-4">{{ $product->category->name }}</td>
            <td class="text-left py-3 px-4">PKR {{ number_format($product->price, 2) }}</td>
            <td class="text-left py-3 px-4">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->status === 'approved' ? 'bg-green-100 text-green-800' : ($product->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                    {{ ucfirst($product->status) }}
                </span>
            </td>
            <td class="text-left py-3 px-4">
                <a href="{{ route('vendor.product.show', $product->id) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                |
                <a href="{{ route('vendor.product.edit', $product->id) }}" class="text-orange-600 hover:text-orange-900">Edit</a>
                |
                <form action="{{ route('vendor.product.destroy', $product->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
