<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MariMatcha — The Art of Ceremonial Tea</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --matcha-bg: #fdfdfc;
            --matcha-primary: #8bc34a;
            --matcha-dark: #2d3436;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--matcha-bg);
            color: var(--matcha-dark);
            overflow-x: hidden;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            line-height: 0.85;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .parallax-blob {
            position: absolute;
            filter: blur(80px);
            z-index: -1;
            border-radius: 50%;
            animation: float-blob 20s infinite alternate;
        }

        @keyframes float-blob {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(100px, 50px) scale(1.2); }
        }

        .hover-lift {
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .hover-lift:hover {
            transform: translateY(-10px);
        }

        .stagger-in {
            opacity: 0;
            transform: translateY(30px);
            animation: stagger-in 0.8s forwards;
        }

        @keyframes stagger-in {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="antialiased">
    <!-- Custom Cursor Follower -->
    <div id="cursor-follower" class="fixed w-8 h-8 rounded-full bg-matcha-500/20 border border-matcha-500 pointer-events-none z-[9999] transition-transform duration-100 ease-out"></div>

    <!-- Background Blobs -->
    <div class="parallax-blob w-[500px] h-[500px] bg-matcha-100 top-[-100px] left-[-100px]"></div>
    <div class="parallax-blob w-[400px] h-[400px] bg-yellow-100 bottom-[-100px] right-[-100px]" style="animation-delay: -5s;"></div>

    <!-- Navigation -->
    <nav class="fixed top-8 left-1/2 -translate-x-1/2 z-50 w-[90%] max-w-5xl glass-nav rounded-[32px] px-8 py-4 flex items-center justify-between shadow-2xl shadow-matcha-900/5">
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-10 h-10 bg-matcha-500 rounded-2xl flex items-center justify-center text-white text-xl group-hover:rotate-12 transition-transform shadow-lg shadow-matcha-200">
                <i class="fas fa-leaf"></i>
            </div>
            <span class="text-xl font-black tracking-tighter text-slate-800">MARIMATCHA</span>
        </a>

        <div class="hidden md:flex items-center gap-10">
            <a href="#experience" class="text-sm font-bold text-slate-500 hover:text-matcha-600 transition-colors">Experience</a>
            <a href="#rituals" class="text-sm font-bold text-slate-500 hover:text-matcha-600 transition-colors">Rituals</a>
            <a href="#harvest" class="text-sm font-bold text-slate-500 hover:text-matcha-600 transition-colors">Harvest</a>
        </div>

        <div class="flex items-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('shop.index') }}" class="bg-slate-900 text-white px-6 py-3 rounded-2xl text-sm font-black hover:bg-matcha-600 transition-all shadow-xl shadow-slate-200">Shop Rituals</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-black text-slate-800 hover:text-matcha-600 transition-colors px-4">Login</a>
                    <a href="{{ route('register') }}" class="bg-matcha-500 text-white px-6 py-3 rounded-2xl text-sm font-black hover:bg-matcha-600 transition-all shadow-xl shadow-matcha-200">Join Circle</a>
                @endauth
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen pt-48 pb-20 px-4 flex flex-col items-center justify-center text-center overflow-hidden">
        <div class="max-w-6xl mx-auto relative">
            <!-- Decoration -->
            <div class="absolute -top-24 -left-20 w-40 h-40 bg-matcha-500/10 rounded-full blur-3xl animate-pulse"></div>
            
            <h1 class="hero-title text-[8vw] xl:text-[140px] font-black text-slate-900 mb-8 stagger-in" style="animation-delay: 0.2s">
                Ancient Soul.<br>
                <span class="text-matcha-500 italic">Modern Mind.</span>
            </h1>
            
            <p class="text-xl md:text-2xl text-slate-500 font-medium max-w-3xl mx-auto mb-12 leading-relaxed stagger-in" style="animation-delay: 0.4s">
                Bridging the gap between 12th-century Japanese tea tradition and the fast-paced energy of tomorrow. Pure, ceremonial, and deeply mindful.
            </p>

            <div class="flex flex-col md:flex-row items-center justify-center gap-6 stagger-in" style="animation-delay: 0.6s">
                <a href="{{ route('shop.index') }}" class="group relative bg-matcha-600 text-white px-10 py-6 rounded-[32px] text-lg font-black shadow-2xl shadow-matcha-200 hover:scale-105 transition-all overflow-hidden haptic-pop">
                    <span class="relative z-10 flex items-center gap-3">
                        Start Your Ritual <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                </a>
                
                <div class="flex -space-x-3">
                    @for($i=1; $i<=4; $i++)
                        <img src="https://ui-avatars.com/api/?name=User+{{$i}}&background=8bc34a&color=fff" class="w-12 h-12 rounded-full border-4 border-white shadow-xl">
                    @endfor
                    <div class="w-12 h-12 rounded-full border-4 border-white bg-slate-100 flex items-center justify-center text-[10px] font-black text-slate-400">
                        +12K
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating Products Preview -->
        <div class="mt-32 w-full max-w-7xl mx-auto grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="hover-lift p-8 rounded-[48px] bg-white shadow-xl shadow-matcha-900/5 stagger-in" style="animation-delay: 0.8s">
                <div class="aspect-square bg-matcha-50 rounded-[32px] mb-6 flex items-center justify-center text-6xl">🍵</div>
                <h3 class="font-black text-xl mb-2">Hoshino Grade</h3>
                <p class="text-slate-400 text-sm font-medium">Ultra-premium ceremonial powder.</p>
            </div>
            <div class="hover-lift p-8 rounded-[48px] bg-white shadow-xl shadow-matcha-900/5 mt-12 stagger-in" style="animation-delay: 1.0s">
                <div class="aspect-square bg-yellow-50 rounded-[32px] mb-6 flex items-center justify-center text-6xl">🥢</div>
                <h3 class="font-black text-xl mb-2">Bamboo Whisk</h3>
                <p class="text-slate-400 text-sm font-medium">100-prong artisan creation.</p>
            </div>
            <div class="hover-lift p-8 rounded-[48px] bg-white shadow-xl shadow-matcha-900/5 stagger-in" style="animation-delay: 1.2s">
                <div class="aspect-square bg-slate-50 rounded-[32px] mb-6 flex items-center justify-center text-6xl">🍶</div>
                <h3 class="font-black text-xl mb-2">Ceramic Bowl</h3>
                <p class="text-slate-400 text-sm font-medium">Hand-fired stoneware for heat.</p>
            </div>
            <div class="hover-lift p-8 rounded-[48px] bg-white shadow-xl shadow-matcha-900/5 mt-12 stagger-in" style="animation-delay: 1.4s">
                <div class="aspect-square bg-matcha-50 rounded-[32px] mb-6 flex items-center justify-center text-6xl">🌿</div>
                <h3 class="font-black text-xl mb-2">Culinary Gold</h3>
                <p class="text-slate-400 text-sm font-medium">Perfect for mindful smoothies.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-20 px-8 bg-slate-900 text-white rounded-t-[64px]">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-12">
            <div>
                <h2 class="text-3xl font-black mb-4">MariMatcha</h2>
                <p class="text-slate-400 font-medium">Cultivating mindfulness since 2024.</p>
            </div>
            <div class="flex gap-8">
                <a href="#" class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center hover:bg-matcha-500 transition-colors"><i class="fab fa-instagram"></i></a>
                <a href="#" class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center hover:bg-matcha-500 transition-colors"><i class="fab fa-tiktok"></i></a>
                <a href="#" class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center hover:bg-matcha-500 transition-colors"><i class="fab fa-pinterest"></i></a>
            </div>
            <p class="text-slate-500 text-sm">&copy; 2024 MariMatcha. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Custom Cursor Follower Logic
        const follower = document.getElementById('cursor-follower');
        document.addEventListener('mousemove', (e) => {
            follower.style.transform = `translate(${e.clientX - 16}px, ${e.clientY - 16}px)`;
        });

        // Haptic Feedback Simulation
        document.querySelectorAll('.haptic-pop').forEach(el => {
            el.addEventListener('click', () => {
                if (window.navigator.vibrate) window.navigator.vibrate(20);
                el.style.transform = 'scale(0.95)';
                setTimeout(() => el.style.transform = '', 100);
            });
        });
    </script>
</body>
</html>
