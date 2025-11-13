@extends('admin.layouts.app')

@section('dashboard')
<div class="container mx-auto px-4">
    <div class="flex flex-wrap">
        <div class="w-full">
            <div class="bg-white shadow-md rounded my-6">
                <div class="flex justify-between items-center border-b px-6 py-4">
                    <h3 class="text-lg font-semibold">Vendor Details: {{ $vendor->name }}</h3>
                    <div>
                        <a href="{{ route('admin.vendor.edit', $vendor) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.vendor.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 ml-2">
                            <i class="fas fa-arrow-left"></i> Back to Vendors
                        </a>
                    </div>
                </div>
                <div class="px-6 py-4">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mb-4 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4">
                            <table class="min-w-full bg-white">
                                <tbody class="bg-white">
                                    <tr>
                                        <th class="text-left px-4 py-2">Name:</th>
                                        <td class="px-4 py-2">{{ $vendor->name }}</td>
                                    </tr>
                                    <tr class="bg-gray-100">
                                        <th class="text-left px-4 py-2">Email:</th>
                                        <td class="px-4 py-2">{{ $vendor->email }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2">Phone:</th>
                                        <td class="px-4 py-2">{{ $vendor->phone ?? 'N/A' }}</td>
                                    </tr>
                                    <tr class="bg-gray-100">
                                        <th class="text-left px-4 py-2">Company:</th>
                                        <td class="px-4 py-2">{{ $vendor->company_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2">Status:</th>
                                        <td class="px-4 py-2">
                                            <span class="inline-block px-3 py-1 text-sm font-semibold text-white rounded-full {{ $vendor->status === 'approved' ? 'bg-green-500' : ($vendor->status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
                                                {{ ucfirst($vendor->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr class="bg-gray-100">
                                        <th class="text-left px-4 py-2">Active:</th>
                                        <td class="px-4 py-2">
                                            <span class="inline-block px-3 py-1 text-sm font-semibold text-white rounded-full {{ $vendor->is_active ? 'bg-green-500' : 'bg-gray-500' }}">
                                                {{ $vendor->is_active ? 'Yes' : 'No' }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-left px-4 py-2">Created:</th>
                                        <td class="px-4 py-2">{{ $vendor->created_at->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                    <tr class="bg-gray-100">
                                        <th class="text-left px-4 py-2">Updated:</th>
                                        <td class="px-4 py-2">{{ $vendor->updated_at->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="w-full md:w-1/2 px-4">
                            <h5 class="text-lg font-semibold mt-4">Address</h5>
                            <p class="bg-gray-100 p-4 rounded">
                                {{ $vendor->address ?? 'No address provided' }}
                            </p>

                            @if($vendor->status === 'pending')
                            <div class="mt-8">
                                <h5 class="text-lg font-semibold">Actions</h5>
                                <form method="POST" action="{{ route('admin.vendor.approve', $vendor) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded mt-2 hover:bg-green-600" onclick="return confirm('Approve this vendor?')">
                                        <i class="fas fa-check"></i> Approve Vendor
                                    </button>
                                </form>
                                <button type="button" class="bg-red-500 text-white px-4 py-2 rounded mt-2 hover:bg-red-600 ml-2" data-toggle="modal" data-target="#rejectModal">
                                    <i class="fas fa-times"></i> Reject Vendor
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>

                    <hr class="my-6">

                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4">
                            <h5 class="text-lg font-semibold">Categories ({{ $vendor->categories->count() }})</h5>
                            @if($vendor->categories->count() > 0)
                                <div class="overflow-x-auto mt-4">
                                    <table class="min-w-full bg-white">
                                        <thead>
                                            <tr class="text-left">
                                                <th class="px-4 py-2">Name</th>
                                                <th class="px-4 py-2">Status</th>
                                                <th class="px-4 py-2">Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vendor->categories->take(5) as $category)
                                                <tr class="bg-gray-100">
                                                    <td class="px-4 py-2">{{ $category->name }}</td>
                                                    <td class="px-4 py-2">
                                                        <span class="inline-block px-3 py-1 text-sm font-semibold text-white rounded-full {{ $category->status === 'approved' ? 'bg-green-500' : ($category->status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
                                                            {{ ucfirst($category->status) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-2">{{ $category->created_at->format('Y-m-d') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-600">No categories created yet.</p>
                            @endif
                        </div>
                        <div class="w-full md:w-1/2 px-4">
                            <h5 class="text-lg font-semibold">Products ({{ $vendor->products->count() }})</h5>
                            @if($vendor->products->count() > 0)
                                <div class="overflow-x-auto mt-4">
                                    <table class="min-w-full bg-white">
                                        <thead>
                                            <tr class="text-left">
                                                <th class="px-4 py-2">Name</th>
                                                <th class="px-4 py-2">Status</th>
                                                <th class="px-4 py-2">Price</th>
                                                <th class="px-4 py-2">Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vendor->products->take(5) as $product)
                                                <tr class="bg-gray-100">
                                                    <td class="px-4 py-2">{{ $product->name }}</td>
                                                    <td class="px-4 py-2">
                                                        <span class="inline-block px-3 py-1 text-sm font-semibold text-white rounded-full {{ $product->status === 'approved' ? 'bg-green-500' : ($product->status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
                                                            {{ ucfirst($product->status) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-2">${{ $product->price }}</td>
                                                    <td class="px-4 py-2">{{ $product->created_at->format('Y-m-d') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-600">No products created yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if($vendor->status === 'pending')
<div class="fixed z-10 inset-0 overflow-y-auto" id="rejectModal">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-lg shadow-lg">
            <form method="POST" action="{{ route('admin.vendor.reject', $vendor) }}">
                @csrf
                @method('PATCH')
                <div class="bg-gray-100 border-b px-4 py-2 rounded-t-lg">
                    <h5 class="font-semibold">Reject Vendor</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span class="text-gray-600">&times;</span>
                    </button>
                </div>
                <div class="p-4">
                    <p>Are you sure you want to reject vendor: <strong>{{ $vendor->name }}</strong>?</p>
                    <div class="mt-4">
                        <label class="block text-sm font-bold mb-2">Rejection Reason:</label>
                        <textarea name="rejection_reason" class="w-full px-3 py-2 text-sm border rounded-lg focus:outline-none focus:shadow-outline" rows="3" required></textarea>
                    </div>
                </div>
                <div class="bg-gray-50 border-t px-4 py-2 rounded-b-lg flex justify-end">
                    <button type="button" class="bg-gray-500 text-white px-4 py-2 rounded mr-2 hover:bg-gray-600" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    $('#rejectModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const vendorName = button.data('vendor-name');
        const modal = $(this);
        modal.find('.modal-body strong').text(vendorName);
    });
</script>
@endpush



<!-- Add any additional scripts if necessary -->
