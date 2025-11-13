<!-- Testing Banner -->
<div class="w-full bg-yellow-100 border-b border-yellow-300 text-yellow-800 text-center py-2 text-sm font-medium">
    Open only for testing and Collecting the data
</div>

<!-- Header -->
<header class="relative grid grid-cols-1 lg:grid-cols-2 bg-white gap-3 h-24 lg:h-20 mt-0 shadow-xl px-6 lg:px-16 border-b border-gray-200 overflow-visible">
    <div class="flex justify-center lg:justify-start items-center font-bold">
        <a href="{{ url('/') }}" class="text-4xl text-[#222222] cursor-pointer hover:scale-105 transition duration-300">
            Zayrah
        </a>
    </div>
    <div class="flex justify-center lg:justify-end items-center gap-6">
        <a href="{{ route('products.all') }}" class="fa font-normal text-[#222222] text-xl cursor-pointer rotate-90 hover:scale-150 transition duration-300" title="Search Products">&#xf002;</a>
        <i class="fa font-normal text-[#222222] text-xl cursor-pointer hover:scale-150 transition duration-300">&#xf08a;</i>
        <a href="{{ route('cart.index') }}" class="relative inline-block">
            <i class="fa font-normal text-[#222222] text-xl cursor-pointer hover:scale-150 transition duration-300">&#xf07a;</i>
            <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold" style="display: none;">0</span>
        </a>
        @auth('customer')
            <div class="relative group">
                <button class="flex items-center gap-2 text-[#222222] hover:text-gray-700 transition duration-300">
                    <i class="fa text-xl">&#xf2be;</i>
                    <span class="hidden lg:block font-medium">{{ auth('customer')->user()->name }}</span>
                </button>
                <div class="absolute top-full right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[9999] transform translate-y-2 group-hover:translate-y-0">
                    <div class="py-2">
                        @if(!auth('customer')->user()->hasVerifiedEmail())
                            <a href="{{ route('customer.verification.notice') }}" class="block px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 border-b border-yellow-200">
                                <i class="fa fa-exclamation-triangle mr-2"></i>Verify Email
                            </a>
                        @endif
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Profile</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Order History</a>
                        <hr class="my-1">
                        <form action="{{ route('customer.logout') }}" method="POST" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <a href="{{ route('customer.login.form') }}" class="fa font-normal text-[#222222] text-xl cursor-pointer hover:scale-150 transition duration-300" title="Login">&#xf2be;</a>
        @endauth
    </div>
</header>

<script>
// Update cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

function updateCartCount() {
    fetch('{{ route('cart.count') }}')
        .then(response => response.json())
        .then(data => {
            const cartCountElement = document.getElementById('cart-count');
            if (data.cart_count > 0) {
                cartCountElement.textContent = data.cart_count;
                cartCountElement.style.display = 'flex';
            } else {
                cartCountElement.style.display = 'none';
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Make updateCartCount globally available
window.updateCartCount = updateCartCount;
</script>
