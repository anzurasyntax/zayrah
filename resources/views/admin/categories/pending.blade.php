@extends('admin.layouts.app')
@section('dashboard')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Pending Categories</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.category.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fa fa-list mr-2"></i>All Categories
            </a>
        </div>
    </div>
    @if($categories->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($category->image)
                                    <img class="h-10 w-10 rounded-full object-cover mr-3" src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <i class="fa fa-folder text-gray-600"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        <i class="fa fa-clock-o mr-1"></i> Pending
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($category->vendor)
                                <div class="text-sm text-gray-900">{{ $category->vendor->name }}</div>
                                <div class="text-sm text-gray-500">{{ $category->vendor->company_name }}</div>
                            @else
                                <span class="text-sm text-gray-500">Admin Created</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-500">{{ Str::limit($category->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $category->created_at->diffForHumans() }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <form action="{{ route('admin.category.approve', $category->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-xs" onclick="return confirm('Are you sure you want to approve this category?')">
                                        <i class="fa fa-check mr-1"></i> Approve
                                    </button>
                                </form>
                                <button type="button" class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-xs" onclick="openRejectModal({{ $category->id }}, '{{ $category->name }}')">
                                    <i class="fa fa-times mr-1"></i> Reject
                                </button>
                                <a href="{{ route('admin.category.show', $category->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">
                                    <i class="fa fa-eye mr-1"></i> View
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $categories->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fa fa-check-circle text-6xl text-green-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Pending Categories</h3>
            <p class="text-gray-500 mb-4">All categories have been reviewed. Great job!</p>
            <a href="{{ route('admin.category.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                View All Categories
            </a>
        </div>
    @endif
</div>

<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Reject Category</h3>
            <p class="text-sm text-gray-500 mb-4">Please provide a reason for rejecting this category:</p>

            <form id="rejectForm" method="POST">
                @csrf
                @method('PATCH')
                <textarea name="rejection_reason" id="rejection_reason" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Enter rejection reason..." required></textarea>

                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        Reject Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openRejectModal(categoryId, categoryName) {
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectForm').action = `/admin/category/${categoryId}/reject`;
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejection_reason').value = '';
}
</script>
@endsection
