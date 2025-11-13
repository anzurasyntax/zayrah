<div class="bg-white rounded-2xl h-full shadow-md overflow-hidden group
            hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 hover:scale-[1.02]">

    <!-- Product Image -->
    <div class="relative overflow-hidden">
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}"
             class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">

        <!-- Category Badge -->
        <div class="absolute top-4 left-4">
            <span class="bg-gradient-to-r from-[#222222] to-gray-700 text-white px-3 py-1
                         rounded-full text-xs font-medium shadow-lg">
                {{ $product->category->name ?? 'Featured' }}
            </span>
        </div>

        <!-- Floating Overlay with Glassmorphism -->
        <div class="absolute inset-0 backdrop-blur-md bg-black/40 opacity-0
                    group-hover:opacity-100 transition-all duration-500 flex items-center justify-center">
            <a href="{{ route('product.show', $product->id) }}"
               class="bg-white text-[#222222] px-6 py-2 rounded-lg font-semibold shadow-md
                      hover:bg-[#222222] hover:text-white transition-all duration-300 transform hover:scale-105">
                View Product
            </a>
        </div>
    </div>

    <!-- Product Info -->
    <div class="p-6 relative">
        <!-- Floating Highlight Bar -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#222222] to-gray-500"></div>

        <h3 class="text-lg font-bold mb-2 text-gray-800 group-hover:text-[#222222] transition-colors duration-300">
            {{ $product->name }}
        </h3>
        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
            {{ Str::limit($product->description, 80) }}
        </p>

        <div class="flex items-center justify-between mb-4">
            <span class="text-2xl font-extrabold text-[#222222]">PKR {{ number_format($product->price, 2) }}</span>
        </div>

        <!-- Add to Cart Button with Glow -->
        <button onclick="addToCart({{ $product->id }}, 1)"
                class="w-full bg-gradient-to-r from-[#222222] cursor-pointer to-gray-800 text-white py-2.5 rounded-lg font-semibold
                       hover:from-gray-900 hover:to-black transition-all duration-500 shadow-lg hover:shadow-2xl
                       relative overflow-hidden group">
            <span class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
            <span class="relative">Add to Cart</span>
        </button>
    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<script>
    function addToCart(productId, quantity = 1) {
        fetch('{{ route('cart.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    showNotification(data.error, 'error');
                    return;
                }

                showNotification(data.success, 'success');
                updateCartCount();
            })
            .catch(error => {
                console.error('Error adding to cart:', error);
                showNotification('Error adding item to cart', 'error');
            });
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg text-white font-semibold transform translate-x-full transition-transform duration-300`;
        switch (type) {
            case 'success':
                notification.classList.add('bg-green-500');
                break;
            case 'error':
                notification.classList.add('bg-red-500');
                break;
            case 'warning':
                notification.classList.add('bg-yellow-500');
                break;
            default:
                notification.classList.add('bg-blue-500');
        }

        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.remove('translate-x-full');
            notification.classList.add('translate-x-0');
        }, 100);

        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(notification);
                window.location.href = "/cart"; // or "{{ route('cart.index') }}" in Blade
            }, 300);
        }, 3000);
    }


</script>
