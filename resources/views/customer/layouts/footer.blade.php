<footer class="bg-gray-900 text-white py-16">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div>
                <h3 class="text-2xl font-bold mb-4">Zayrah</h3>
                <p class="text-gray-400 mb-4">Your trusted e-commerce platform offering premium products from verified vendors worldwide.</p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('products.all') }}" class="text-gray-400 hover:text-white transition-colors">All Products</a></li>
                    <li><a href="{{ route('categories.all') }}" class="text-gray-400 hover:text-white transition-colors">Categories</a></li>
                    <li><a href="{{ route('vendors.all') }}" class="text-gray-400 hover:text-white transition-colors">Vendors</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Customer Service</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Help Center</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Shipping Info</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Returns & Exchanges</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Size Guide</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Track Your Order</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Contact Info</h4>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-3"></i>
                        <span class="text-gray-400">Multan, Pakistan</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone text-gray-400 mr-3"></i>
                        <span class="text-gray-400">+92 (325) 1299931</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-gray-400 mr-3"></i>
                        <span class="text-gray-400">zayrah017@gmail.com</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="border-t border-gray-800 mt-12 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h5 class="text-sm font-semibold mb-2">We Accept</h5>
                    <div class="flex space-x-4">
                        <div class="bg-white text-gray-800 px-3 py-1 rounded text-sm font-semibold">VISA</div>
                        <div class="bg-white text-gray-800 px-3 py-1 rounded text-sm font-semibold">MC</div>
                        <div class="bg-white text-gray-800 px-3 py-1 rounded text-sm font-semibold">AMEX</div>
                        <div class="bg-white text-gray-800 px-3 py-1 rounded text-sm font-semibold">PayPal</div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="flex items-center space-x-4 text-gray-400">
                        <i class="fas fa-shield-alt"></i>
                        <span class="text-sm">Secure Checkout</span>
                        <i class="fas fa-truck"></i>
                        <span class="text-sm">Free Shipping</span>
                        <i class="fas fa-undo"></i>
                        <span class="text-sm">Easy Returns</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-800 mt-8 pt-8 text-center">
            <p class="text-gray-400">&copy; {{ date('Y') }} Zayrah. All rights reserved. |
                <a href="#" class="hover:text-white transition-colors">Design and develop by Anas Shahzad</a> |
                <a href="#" class="hover:text-white transition-colors"></a>
            </p>
        </div>
    </div>
</footer>
