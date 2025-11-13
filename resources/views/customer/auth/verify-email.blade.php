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
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-2xl">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100">
                <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-[#222222] font-second">
                Verify Your Email
            </h2>
            @auth('customer')
                <p class="mt-2 text-center text-sm text-gray-600">
                    We've sent a verification link to <strong>{{ auth('customer')->user()->email }}</strong>
                </p>
            @else
                <p class="mt-2 text-center text-sm text-gray-600">
                    Please verify your email address to continue using Zayrah.
                </p>
            @endauth
        </div>

        <div class="mt-8 space-y-6">
            <div class="rounded-md bg-yellow-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1.003.978l.002 3.044a1 1 0 102 0l.002-3.044A1 1 0 0010 5z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">
                            Please check your email
                        </h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>Click the verification link in your email to activate your account. If you don't see the email, check your spam folder.</p>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('customer.verification.resend') }}">
                @csrf
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-[#222222] bg-gray-100 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#222222] transition duration-300">
                    Resend Verification Email
                </button>
            </form>

            <div class="text-center">
                <form method="POST" action="{{ route('customer.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-gray-600 hover:text-[#222222] transition duration-300">
                        Sign out and use a different account
                    </button>
                </form>
            </div>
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
