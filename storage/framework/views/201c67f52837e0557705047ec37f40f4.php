<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>USMS | University Sports Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { 
            font-family: 'Figtree', sans-serif; 
            overflow: hidden; /* Prevent scrolling */
            height: 100vh; /* Full viewport height */
        }
        .glass-sidebar { 
            background: rgba(248, 250, 252, 0.8); 
            backdrop-filter: blur(10px); 
        }
        .custom-shadow { 
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.1); 
        }
        .main-container {
            height: 100vh;
            display: flex;
            flex-direction: row;
        }
        .content-area {
            height: 100vh;
            overflow-y: auto; /* Allow internal scrolling if content overflows */
            padding: 2rem 3.5rem;
        }
        .sidebar-area {
            height: 100vh;
            overflow-y: auto; /* Allow internal scrolling if content overflows */
        }
        /* Hide scrollbar for cleaner look but keep functionality */
        .content-area::-webkit-scrollbar, .sidebar-area::-webkit-scrollbar {
            width: 4px;
        }
        .content-area::-webkit-scrollbar-track, .sidebar-area::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .content-area::-webkit-scrollbar-thumb, .sidebar-area::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 4px;
        }
        .content-area::-webkit-scrollbar-thumb:hover, .sidebar-area::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="antialiased bg-white text-gray-800">

    <div class="main-container">
        
        <!-- Left Content Area -->
        <div class="w-full md:w-3/4 content-area flex flex-col">
            
            <header class="flex items-center justify-between mb-8" data-aos="fade-down">
                <div class="flex items-center gap-3 group cursor-pointer" id="logo">
                    <div class="bg-blue-600 text-white p-2 rounded-2xl h-12 w-12 flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-black text-gray-900 tracking-tighter">USMS</span>
                </div>

                <?php if(Route::has('login')): ?>
                <nav class="flex items-center gap-6">
                    <a href="<?php echo e(route('public.events')); ?>" class="inline-flex items-center justify-center px-5 py-2 bg-blue-600 text-white text-xs font-bold rounded-full shadow-md hover:bg-blue-700 transition uppercase tracking-widest">
                    View Events
                    </a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="text-sm font-bold text-gray-600 hover:text-blue-600 transition">DASHBOARD</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="px-8 py-3 bg-gray-900 hover:bg-blue-600 text-white text-xs font-bold rounded-full transition-all duration-300 shadow-xl hover:shadow-blue-500/40 uppercase tracking-widest">LOGIN</a>
                        <?php if(Route::has('register')): ?>
                            <a href="<?php echo e(route('register')); ?>" class="px-8 py-3 bg-green-900 hover:bg-blue-600 text-white text-xs font-bold rounded-full transition-all duration-300 shadow-xl hover:shadow-blue-500/40 uppercase tracking-widest">
                                REGISTER
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </nav>
                <?php endif; ?>
            </header>

            <main class="flex-1">
                <h2 class="text-5xl md:text-7xl font-bold text-gray-900 mb-4 leading-[1.1]" data-aos="fade-right" data-aos-delay="200">
                    The Pulse of <br> <span class="text-blue-600">University Sports.</span>
                </h2>
                <p class="text-xl text-gray-500 leading-relaxed mb-6" data-aos="fade-right" data-aos-delay="400">
                    Empowering athletes and organizers with a unified ecosystem for tournament scheduling, live analytics, and performance tracking.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <!-- Student Hub Card -->
                    <div class="feature-card p-6 rounded-3xl border border-gray-100 bg-white custom-shadow group hover:bg-blue-600 transition-colors duration-500" data-aos="zoom-in-up" data-aos-delay="600">
                        <div class="mb-4 inline-block p-3 bg-blue-50 rounded-2xl group-hover:bg-white/20 transition-colors">
                            <span class="text-2xl">🏆</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2 group-hover:text-white transition-colors">Student Hub</h3>
                        <p class="text-sm text-gray-500 group-hover:text-blue-100 transition-colors">Discover local trials, manage your team roster, and view real-time bracket updates.</p>
                    </div>

                    <!-- Admin Portal Card -->
                    <div class="feature-card p-6 rounded-3xl border border-gray-100 bg-white custom-shadow group hover:bg-gray-900 transition-colors duration-500" data-aos="zoom-in-up" data-aos-delay="800">
                        <div class="mb-4 inline-block p-3 bg-gray-50 rounded-2xl group-hover:bg-white/20 transition-colors">
                            <span class="text-2xl">📊</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2 group-hover:text-white transition-colors">Admin Portal</h3>
                        <p class="text-sm text-gray-500 group-hover:text-gray-300 transition-colors">Advanced dashboard for league management, officiating tools, and financial reporting.</p>
                    </div>
                </div>

                
            </main>
        </div>

        <!-- Right Sidebar -->
        <aside class="w-full md:w-1/4 glass-sidebar border-l border-gray-200 p-8 sidebar-area flex flex-col">
            <div class="flex items-center gap-3 mb-6">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">LIVE NOW</span>
            </div>
            
            <h4 class="text-2xl font-bold text-gray-900 mb-3">Game On.</h4>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed">USMS is currently supporting university leagues with over registered athletes.</p>

            <div class="space-y-3 mb-8">
                <div class="p-4 rounded-2xl bg-white border border-gray-100 flex items-center gap-3 hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold text-sm">01</div>
                    <span class="font-bold text-gray-800 text-sm">Match Schedules</span>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-gray-100 flex items-center gap-3 hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-10 h-10 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center font-bold text-sm">02</div>
                    <span class="font-bold text-gray-800 text-sm">League Standings</span>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-gray-100 flex items-center gap-3 hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-10 h-10 bg-green-50 text-green-600 rounded-xl flex items-center justify-center font-bold text-sm">03</div>
                    <span class="font-bold text-gray-800 text-sm">Player Statistics</span>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-gray-100 flex items-center gap-3 hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center font-bold text-sm">04</div>
                    <span class="font-bold text-gray-800 text-sm">Team Rosters</span>
                </div>
            </div>

            

            <!-- Quick Stats Section 
            <div class="mt-auto pt-4 border-t border-gray-200">
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-white/60 rounded-xl p-3 text-center">
                        <span class="text-xl font-bold text-blue-600">50+</span>
                        <p class="text-xs text-gray-500">Universities</p>
                    </div>
                    <div class="bg-white/60 rounded-xl p-3 text-center">
                        <span class="text-xl font-bold text-blue-600">200+</span>
                        <p class="text-xs text-gray-500">Teams</p>
                    </div>
                    <div class="bg-white/60 rounded-xl p-3 text-center">
                        <span class="text-xl font-bold text-blue-600">1.5k</span>
                        <p class="text-xs text-gray-500">Athletes</p>
                    </div>
                    <div class="bg-white/60 rounded-xl p-3 text-center">
                        <span class="text-xl font-bold text-blue-600">24/7</span>
                        <p class="text-xs text-gray-500">Support</p>
                    </div>
                </div>
            </div> -->
        </aside>
    </div>

    <script>
        // Initialize AOS (Animate on Scroll)
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-quad'
        });

        // GSAP Logo Animation on Hover
        const logo = document.getElementById('logo');
        logo.addEventListener('mouseenter', () => {
            gsap.to(logo.querySelector('div'), { rotation: 360, duration: 0.8, ease: "back.out(1.7)" });
        });
        logo.addEventListener('mouseleave', () => {
            gsap.to(logo.querySelector('div'), { rotation: 0, duration: 0.5 });
        });

        // GSAP Hover effect for feature cards
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                gsap.to(card, { y: -8, scale: 1.02, duration: 0.4, ease: "power2.out" });
            });
            card.addEventListener('mouseleave', () => {
                gsap.to(card, { y: 0, scale: 1, duration: 0.4, ease: "power2.out" });
            });
        });
    </script>
</body>
</html><?php /**PATH D:\university-sports\resources\views/welcome.blade.php ENDPATH**/ ?>