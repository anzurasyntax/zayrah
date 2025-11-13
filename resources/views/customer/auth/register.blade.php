@extends('customer.layouts.app')

@section('content')
<!-- Success/Error Messages -->
@if(session('success'))
    <div class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg">
        {{ session('error') }}
    </div>
@endif
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#EDF6F5] to-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-xl w-full space-y-8 bg-white p-10 rounded-2xl shadow-2xl">
        <div>
            <h2 class="mt-6 text-center text-4xl font-extrabold text-[#222222] font-second">
                Create Your Account
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Join the Zayrah family and discover a world of style.
            </p>
        </div>
        <form class="mt-8 space-y-6" action="{{ route('customer.register') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="sr-only">Full Name</label>
                    <input id="name" name="name" type="text" autocomplete="name" required class="appearance-none rounded-md relative block w-full px-3 py-3 border @error('name') border-red-500 @else border-gray-300 @enderror placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-[#222222] focus:border-[#222222] focus:z-10 sm:text-sm" placeholder="Full Name" value="{{ old('name') }}">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email-address" class="sr-only">Email address</label>
                    <input id="email-address" name="email" type="email" autocomplete="email" required class="appearance-none rounded-md relative block w-full px-3 py-3 border @error('email') border-red-500 @else border-gray-300 @enderror placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-[#222222] focus:border-[#222222] focus:z-10 sm:text-sm" placeholder="Email address" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="appearance-none rounded-md relative block w-full px-3 py-3 border @error('password') border-red-500 @else border-gray-300 @enderror placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-[#222222] focus:border-[#222222] focus:z-10 sm:text-sm" placeholder="Password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password-confirm" class="sr-only">Confirm Password</label>
                    <input id="password-confirm" name="password_confirmation" type="password" autocomplete="new-password" required class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-[#222222] focus:border-[#222222] focus:z-10 sm:text-sm" placeholder="Confirm Password">
                </div>
                <div class="md:col-span-2">
                    <label for="phone" class="sr-only">Phone Number</label>
                    <input id="phone" name="phone" type="tel" autocomplete="tel" class="appearance-none rounded-md relative block w-full px-3 py-3 border @error('phone') border-red-500 @else border-gray-300 @enderror placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-[#222222] focus:border-[#222222] focus:z-10 sm:text-sm" placeholder="Phone Number (Optional)" value="{{ old('phone') }}">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="sr-only">Address</label>
                    <textarea id="address" name="address" rows="3" class="appearance-none rounded-md relative block w-full px-3 py-3 border @error('address') border-red-500 @else border-gray-300 @enderror placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-[#222222] focus:border-[#222222] focus:z-10 sm:text-sm" placeholder="Address (Optional)">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-start">
                <p class="text-xs text-gray-500">
                    By creating an account, you agree to our 
                    <a href="#" class="font-medium text-[#222222] hover:text-gray-700">Terms of Service</a> and 
                    <a href="#" class="font-medium text-[#222222] hover:text-gray-700">Privacy Policy</a>.
                </p>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-gradient-to-r from-[#222222] to-gray-700 hover:from-gray-700 hover:to-[#222222] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#222222]">
                    Create Account
                </button>
            </div>
        </form>
        <div class="text-center">
            <p class="text-sm text-gray-600">
                Already have an account? 
                <a href="{{ route('customer.login.form') }}" class="font-medium text-[#222222] hover:text-gray-700">
                    Sign in
                </a>
            </p>
        </div>
    </div>
</div>

<script>
// Auto-hide notifications after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const notifications = document.querySelectorAll('.fixed.top-4.right-4');
    notifications.forEach(function(notification) {
        setTimeout(function() {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(function() {
                notification.remove();
            }, 300);
        }, 5000);
    });
});
</script>
@endsection

