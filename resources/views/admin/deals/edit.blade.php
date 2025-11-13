@extends('admin.layouts.app')

@section('dashboard')
    <div class="p-6">
        <div class="flex items-center mb-6">
            <a href="{{ route('admin.deals.index') }}" 
               class="text-gray-600 hover:text-gray-800 mr-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h2 class="text-3xl font-bold text-gray-800">Edit Deal</h2>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.deals.update', $deal) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Product Selection -->
                    <div class="md:col-span-2">
                        <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Product <span class="text-red-500">*</span>
                        </label>
                        <select id="product_id" 
                                name="product_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('product_id') border-red-500 @enderror"
                                required>
                            <option value="">Select a product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id', $deal->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->category->name ?? 'N/A' }}) - ${{ number_format($product->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deal Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Deal Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $deal->title) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                               placeholder="Enter deal title"
                               required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deal Date -->
                    <div>
                        <label for="deal_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Deal Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="deal_date" 
                               name="deal_date" 
                               value="{{ old('deal_date', $deal->deal_date->format('Y-m-d')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('deal_date') border-red-500 @enderror"
                               required>
                        @error('deal_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Original Price -->
                    <div>
                        <label for="original_price" class="block text-sm font-medium text-gray-700 mb-2">
                            Original Price <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="original_price" 
                               name="original_price" 
                               value="{{ old('original_price', $deal->original_price) }}"
                               step="0.01"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('original_price') border-red-500 @enderror"
                               placeholder="0.00"
                               required>
                        @error('original_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deal Price -->
                    <div>
                        <label for="deal_price" class="block text-sm font-medium text-gray-700 mb-2">
                            Deal Price <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="deal_price" 
                               name="deal_price" 
                               value="{{ old('deal_price', $deal->deal_price) }}"
                               step="0.01"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('deal_price') border-red-500 @enderror"
                               placeholder="0.00"
                               required>
                        @error('deal_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Start Time -->
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">
                            Start Time <span class="text-red-500">*</span>
                        </label>
                        <input type="time" 
                               id="start_time" 
                               name="start_time" 
                               value="{{ old('start_time', $deal->start_time->format('H:i')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('start_time') border-red-500 @enderror"
                               required>
                        @error('start_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- End Time -->
                    <div>
                        <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">
                            End Time <span class="text-red-500">*</span>
                        </label>
                        <input type="time" 
                               id="end_time" 
                               name="end_time" 
                               value="{{ old('end_time', $deal->end_time->format('H:i')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('end_time') border-red-500 @enderror"
                               required>
                        @error('end_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Quantity -->
                    <div>
                        <label for="max_quantity" class="block text-sm font-medium text-gray-700 mb-2">
                            Max Quantity (Optional)
                        </label>
                        <input type="number" 
                               id="max_quantity" 
                               name="max_quantity" 
                               value="{{ old('max_quantity', $deal->max_quantity) }}"
                               min="1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('max_quantity') border-red-500 @enderror"
                               placeholder="Leave empty for unlimited">
                        @error('max_quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                              placeholder="Enter deal description">{{ old('description', $deal->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deal Image -->
                <div class="mt-6">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        Deal Image (Optional)
                    </label>
                    @if($deal->image)
                        <div class="mb-3">
                            <img src="{{ $deal->image_url }}" alt="Current deal image" class="h-20 w-20 object-cover rounded-lg">
                            <p class="text-sm text-gray-500 mt-1">Current image</p>
                        </div>
                    @endif
                    <div class="flex items-center space-x-4">
                        <div class="flex-1">
                            <input type="file" 
                                   id="image" 
                                   name="image" 
                                   accept="image/*"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('image') border-red-500 @enderror">
                            <p class="mt-1 text-sm text-gray-500">Upload deal image (JPG, PNG, GIF - Max: 2MB){{ $deal->image ? '. Leave empty to keep current image.' : '. Leave empty to use product image.' }}</p>
                            @error('image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div id="product-image-preview">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Product Image Preview</label>
                            <img id="image-preview" src="{{ $deal->product->image_url }}" alt="Product preview" class="h-20 w-20 object-cover rounded-lg border">
                        </div>
                    </div>
                </div>

                <!-- Is Active -->
                <div class="mt-6">
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="is_active" 
                               name="is_active" 
                               value="1"
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                               {{ old('is_active', $deal->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="ml-2 text-sm text-gray-600">
                            Mark deal as active
                        </label>
                    </div>
                </div>

                <!-- Discount Preview -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Deal Preview</h4>
                    <div id="deal-preview" class="text-sm text-gray-600">
                        Enter original and deal prices to see discount percentage
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('admin.deals.index') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-teal-500 hover:bg-teal-600 text-white rounded-md transition duration-200">
                        Update Deal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Calculate discount percentage preview
        function updatePreview() {
            const originalPrice = document.getElementById('original_price').value;
            const dealPrice = document.getElementById('deal_price').value;
            const previewDiv = document.getElementById('deal-preview');
            
            if (originalPrice && dealPrice && parseFloat(originalPrice) > 0 && parseFloat(dealPrice) > 0) {
                const discount = ((parseFloat(originalPrice) - parseFloat(dealPrice)) / parseFloat(originalPrice)) * 100;
                const savings = parseFloat(originalPrice) - parseFloat(dealPrice);
                
                if (discount > 0) {
                    previewDiv.innerHTML = `
                        <div class="flex items-center space-x-4">
                            <div>
                                <span class="text-lg font-bold text-green-600">$${parseFloat(dealPrice).toFixed(2)}</span>
                                <span class="text-sm text-gray-500 line-through ml-2">$${parseFloat(originalPrice).toFixed(2)}</span>
                            </div>
                            <div class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">
                                ${Math.round(discount)}% OFF
                            </div>
                            <div class="text-green-600 font-medium">
                                Save $${savings.toFixed(2)}
                            </div>
                        </div>
                    `;
                } else {
                    previewDiv.innerHTML = '<span class="text-red-600">Deal price must be less than original price</span>';
                }
            } else {
                previewDiv.innerHTML = 'Enter original and deal prices to see discount percentage';
            }
        }
        
        // Auto-populate original price and show product image when product is selected
        document.getElementById('product_id').addEventListener('change', function() {
            const productId = this.value;
            const originalPriceField = document.getElementById('original_price');
            const imagePreview = document.getElementById('image-preview');
            
            if (productId) {
                fetch(`/admin/deals/product/${productId}/details`)
                    .then(response => response.json())
                    .then(data => {
                        originalPriceField.value = data.price;
                        imagePreview.src = data.image_url;
                        updatePreview();
                    })
                    .catch(error => {
                        console.error('Error fetching product details:', error);
                    });
            }
        });
        
        document.getElementById('original_price').addEventListener('input', updatePreview);
        document.getElementById('deal_price').addEventListener('input', updatePreview);
        
        // Initial preview update
        updatePreview();
    </script>
@endsection
