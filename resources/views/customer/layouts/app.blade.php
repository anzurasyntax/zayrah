<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+HU:wght@100..400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Playwrite+HU:wght@100..400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    <!-- Extra Tailwind Animations -->

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 1s ease-out forwards;
        }
        .animate-fadeUp {
            animation: fadeUp 1s ease-out forwards;
        }
        /* Delay utility for bounce dots */
        .shimmer-text {
            background: linear-gradient(90deg, #222222 0%, #666 20%, #222222 40%, #222222 100%);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: shimmer 2s linear infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }


    </style>
</head>
<body class="{{ request()->is('/') ? 'bg-[#D5C9B4]' : 'bg-[#EDF6F5]' }}">

<div id="loader" class="fixed inset-0 flex flex-col items-center justify-center backdrop-blur-md bg-white/60 z-50">
    <!-- Spinner -->
    <div class="w-14 h-14 border-4 border-[#222222]/30 border-t-[#222222] rounded-full animate-spin mb-6"></div>

    <!-- Shimmering Brand Name -->
    <h1 class="font-second text-4xl font-bold text-[#222222] relative overflow-hidden">
        <span class="shimmer-text">Zayrah</span>
    </h1>
</div>



@include('customer.layouts.header')
@yield('content')
@include('customer.layouts.footer')

<script>
    window.addEventListener("load", () => {
        const loader = document.getElementById("loader");
        loader.classList.add("opacity-0", "transition-opacity", "duration-700");

        // Remove completely after fade-out
        setTimeout(() => {
            loader.style.display = "none";
        }, 700);
    });
</script>

<script>
    // 🔹 Track session start
    const startTime = Date.now();
    const clicks = [];
    let locationData = null;

    // 🔹 Generate or retrieve persistent visitor ID
    let visitorId = localStorage.getItem("visitor_id");
    if (!visitorId) {
        visitorId = "visitor_" + Date.now() + "_" + Math.floor(Math.random() * 10000);
        localStorage.setItem("visitor_id", visitorId);
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // 🔹 Track all button & link clicks
    document.querySelectorAll("button, a").forEach(el => {
        el.addEventListener("click", () => {
            clicks.push(el.innerText || el.getAttribute("id"));
        });
    });

    // 🔹 Track geolocation once
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            pos => {
                locationData = {
                    latitude: pos.coords.latitude,
                    longitude: pos.coords.longitude
                };
            },
            err => console.warn("Geolocation error:", err)
        );
    }

    // 🔹 Send all data on page unload
    window.addEventListener("beforeunload", () => {
        const timeSpent = Math.round((Date.now() - startTime) / 1000);

        const payload = {
            page: window.location.pathname,
            action: "page_exit",
            time_spent: timeSpent,
            latitude: locationData?.latitude ?? null,
            longitude: locationData?.longitude ?? null,
            visitor_id: visitorId,
            metadata: {
                clicks: clicks,
                browser: navigator.userAgent,
                screen: `${window.screen.width}x${window.screen.height}`,
                language: navigator.language
            }
        };

        // Use navigator.sendBeacon for reliability on page unload
        const url = "/api/track";
        const blob = new Blob([JSON.stringify(payload)], { type: "application/json" });
        navigator.sendBeacon(url, blob);
    });
</script>

</body>
</html>
