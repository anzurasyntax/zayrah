<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Vendor Dashboard</title>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col">
        <nav class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4">
            <div class="container mx-auto px-4 flex justify-between items-center">
                <div class="text-lg font-semibold">
                    Vendor Dashboard
                </div>
                <div>
                    <span class="mr-4">{{ Auth::guard('vendor')->user() ? Auth::guard('vendor')->user()->name : 'Guest' }}</span>
                    <form method="POST" action="{{ route('vendor.logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <div class="flex flex-grow">
            <!-- Sidebar -->
            <aside class="bg-white shadow-md w-1/4 py-6 px-4">
                <ul class="space-y-4">
                    <li>
                        <a href="{{ route('vendor.dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 {{ request()->is('vendor/dashboard') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
                            <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('vendor.category.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 {{ request()->is('vendor/category*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
                            <i class="fas fa-folder mr-3"></i>Categories
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('vendor.product.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 {{ request()->is('vendor/product*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700' }}">
                            <i class="fas fa-box mr-3"></i>Products
                        </a>
                    </li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                <div class="container mx-auto">
                    @if(session('success'))
                        <div class="bg-green-100 border-t border-b border-green-500 text-green-700 px-4 py-3" role="alert">
                            <p class="font-bold">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border-t border-b border-red-500 text-red-700 px-4 py-3" role="alert">
                            <p class="font-bold">{{ session('error') }}</p>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>

