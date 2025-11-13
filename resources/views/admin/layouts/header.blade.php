<header class="bg-gradient-to-r from-white to-blue-50 shadow-lg h-16 flex items-center justify-between px-6 border-b border-blue-100">
    <h1 class="text-2xl font-bold text-gray-800 tracking-wide font-second">Dashboard</h1>

    <div class="flex items-center space-x-4">
        <div class="text-right">
            @if(Auth::guard('admin')->check())
                <p class="text-sm text-gray-700 font-medium">{{ Auth::guard('admin')->user()->name }}</p>
                <p class="text-xs text-gray-500">{{ Auth::guard('admin')->user()->email }}</p>
            @endif
        </div>
        <div class="flex justify-center items-center w-10 h-10 rounded-full">
            <i style="font-size:38px" class="fa text-gray-300 hover:scale-120 transition-transform duration-300 shadow-sm rounded-full">&#xf2be;</i>
        </div>
    </div>
</header>
