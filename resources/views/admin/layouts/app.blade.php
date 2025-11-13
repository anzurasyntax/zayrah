<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+HU:wght@100..400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Playwrite+HU:wght@100..400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <title>Zayrah</title>
    <style>
        .font{
            font-family: "Playwrite HU", cursive;
        }
        .font-second{
            font-family: "Oswald", sans-serif;
        }

    </style>
</head>
<body class="bg-[#EDF6F5]">
@include('admin.layouts.header')
<div class="flex">
    <aside class="h-screen w-[18%] bg-gradient-to-b from-white to-blue-50 shadow-lg hidden md:block">
        @include('admin.layouts.sidebar')
    </aside>
    <main class="w-[82%] text-black">
        @yield('dashboard')
    </main>
</div>
</body>

</html>
