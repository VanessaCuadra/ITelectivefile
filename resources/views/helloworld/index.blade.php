<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Fita Collection</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500&family=Cormorant+Garamond:wght@400&family=Great+Vibes&family=Montserrat:wght@300;400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-cinzel { font-family: 'Cinzel', serif; }
        .font-cormorant { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Great Vibes', cursive; }
        .font-montserrat { font-family: 'Montserrat', sans-serif; }
    </style>
</head>

<body class="relative min-h-screen bg-[#0c0c0c] text-white overflow-hidden select-none antialiased">

    <!-- Background Hero Image & Dark Vignette Overlay -->
    <div 
        class="absolute inset-0 bg-cover bg-center bg-no-repeat grayscale contrast-125 opacity-65"
        style="background-image: url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1920&q=80');"
    ></div>
    <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/40 to-black/60"></div>

    <!-- Main Layout Container -->
    <div class="relative z-10 flex flex-col justify-between min-h-screen px-6 py-8 md:px-14 md:py-10">

        <!-- Top Navigation Bar -->
        <header class="grid grid-cols-3 items-center w-full">
            <!-- Left: Menu Button -->
            <div class="flex items-center">
                <button type="button" class="group flex items-center gap-4 text-xs tracking-[0.2em] text-neutral-300 hover:text-white transition">
                    <span class="flex flex-col gap-1.5 w-6">
                        <span class="block h-[1px] w-full bg-neutral-300 group-hover:bg-white transition"></span>
                        <span class="block h-[1px] w-4 bg-neutral-300 group-hover:w-full group-hover:bg-white transition-all duration-300"></span>
                    </span>
                    <span class="font-montserrat font-light">Menu</span>
                </button>
            </div>

            <!-- Center: Brand Logo -->
            <div class="text-center">
                <a href="{{ route('helloworld') }}" class="inline-block">
                    <span class="block font-cinzel text-lg md:text-xl tracking-[0.22em] text-white font-normal">
                        THE FITA
                    </span>
                    <span class="block font-montserrat text-[9px] tracking-[0.45em] text-neutral-400 mt-0.5 uppercase">
                        Collection
                    </span>
                </a>
            </div>

            <!-- Right: 3D Map + Auth Links -->
            <div class="flex items-center justify-end gap-5 md:gap-7">
                <a href="#map" class="hidden sm:inline-block font-montserrat text-xs font-light tracking-[0.15em] text-neutral-300 hover:text-white transition">
                    3D Map
                </a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-montserrat text-xs font-light tracking-[0.15em] text-neutral-300 hover:text-white transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="font-montserrat text-xs font-light tracking-[0.15em] text-neutral-300 hover:text-white transition">
                            Login
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="font-montserrat text-xs font-light tracking-[0.15em] text-white border border-white/30 px-4 py-1.5 hover:bg-white hover:text-black transition-all duration-300">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </header>


        <!-- Center Editorial Hero Title -->
        <main class="my-auto text-center px-4">
            <h1 class="flex flex-col items-center justify-center">
                <span class="font-script text-4xl sm:text-5xl md:text-6xl text-neutral-200 font-normal -mb-2 md:-mb-3 tracking-wide">
                    The art
                </span>
                <span class="font-cormorant text-3xl sm:text-5xl md:text-6xl lg:text-7xl tracking-[0.18em] uppercase font-normal text-white">
                    OF THE SUBLIME
                </span>
            </h1>
        </main>

        <!-- Bottom Left Scroll Down Indicator -->
        <footer class="flex items-center justify-between">
            <a 
                href="#explore" 
                aria-label="Scroll down"
                class="w-10 h-10 rounded-full border border-white/25 flex items-center justify-center text-neutral-300 hover:text-white hover:border-white/70 hover:translate-y-1 transition-all duration-300"
            >
                <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                </svg>
            </a>
        </footer>

    </div>

</body>
</html>
    