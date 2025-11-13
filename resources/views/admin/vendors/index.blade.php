@extends('admin.layouts.app')

@section('dashboard')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Vendors Management</h2>
            <p class="text-gray-600 mt-1">Manage vendor accounts and their approval status</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.vendor.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fa fa-plus mr-2"></i> Add New Vendor
            </a>
        </div>
    </div>
    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statistics</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($vendors as $vendor)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $vendor->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full overflow-hidden bg-gray-300 flex items-center justify-center mr-3">
                                @if($vendor->image)
                                    <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }} Logo" class="h-full w-full object-cover">
                                @else
                                    <i class="fa fa-user text-gray-600"></i>
                                @endif
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $vendor->name }}</div>
                                <div class="text-sm text-gray-500">ID: {{ $vendor->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $vendor->email }}</div>
                        @if($vendor->phone)
                            <div class="text-sm text-gray-500">{{ $vendor->phone }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $vendor->company_name ?? 'N/A' }}</div>
                        @if($vendor->address)
                            <div class="text-sm text-gray-500">{{ Str::limit($vendor->address, 30) }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($vendor->status === 'approved')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <i class="fa fa-check-circle mr-1"></i> Approved
                            </span>
                        @elseif($vendor->status === 'pending')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fa fa-clock-o mr-1"></i> Pending
                            </span>
                        @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                <i class="fa fa-times-circle mr-1"></i> Rejected
                            </span>
                        @endif
                        @if(!$vendor->is_active)
                            <br><span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 mt-1">
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div class="text-sm text-gray-900">{{ $vendor->categories->count() }} Categories</div>
                        <div class="text-sm text-gray-500">{{ $vendor->products->count() }} Products</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $vendor->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('admin.vendor.show', $vendor) }}" 
                               class="text-indigo-600 hover:text-indigo-900" title="View">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.vendor.edit', $vendor) }}" 
                               class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            @if($vendor->status === 'pending')
                                <form action="{{ route('admin.vendor.approve', $vendor) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-900" title="Approve" 
                                            onclick="return confirm('Are you sure you want to approve this vendor?')">
                                        <i class="fa fa-check"></i>
                                    </button>
                                </form>
                                <button type="button" class="text-red-600 hover:text-red-900" title="Reject" 
                                        onclick="openRejectModal({{ $vendor->id }}, '{{ $vendor->name }}')">
                                    <i class="fa fa-times"></i>
                                </button>
                            @endif
                            <form action="{{ route('admin.vendor.destroy', $vendor) }}" method="POST" class="inline" 
                                  onsubmit="return confirm('Are you sure you want to delete this vendor? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fa fa-users text-6xl text-gray-400 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No vendors found</h3>
                                <p class="text-gray-500 mb-4">Get started by adding your first vendor.</p>
                                <a href="{{ route('admin.vendor.create') }}" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    <i class="fa fa-plus mr-2"></i> Add Vendor
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($vendors->hasPages())
        <div class="mt-6">
            {{ $vendors->links() }}
        </div>
    @endif
</div>

<!-- Rejection Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Reject Vendor</h3>
            <p class="text-sm text-gray-500 mb-4">Please provide a reason for rejecting this vendor:</p>
            
            <form id="rejectForm" method="POST">
                @csrf
                @method('PATCH')
                <textarea name="rejection_reason" id="rejection_reason" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" 
                          placeholder="Enter rejection reason..." required></textarea>
                
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" onclick="closeRejectModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        Reject Vendor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openRejectModal(vendorId, vendorName) {
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectForm').action = `/admin/vendor/${vendorId}/reject`;
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejection_reason').value = '';
}
</script>
@endsection
