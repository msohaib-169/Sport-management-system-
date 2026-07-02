<?php if(Auth::check() && Auth::user()->isAdmin()): ?>
<!-- Admin Sidebar -->
<div x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
     x-init="window.addEventListener('resize', () => { sidebarOpen = window.innerWidth >= 1024 })">
    <aside class="fixed left-0 top-0 z-40 h-screen border-r border-gray-200 shadow-lg transition-transform duration-300 ease-in-out lg:translate-x-0 w-64 sm:w-60 md:w-64"
           :class="{ '-translate-x-full': !sidebarOpen }"
           style="background-color: #573273;">
        <div class="flex flex-col h-full w-full overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
        <!-- Logo and Admin Info -->
        <div class="flex flex-col items-center px-4 sm:px-5 md:px-6 py-6 sm:py-7 md:py-8 border-b border-gray-200">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="w-16 h-16 sm:w-18 md:w-20 md:h-20 rounded-full flex items-center justify-center mb-3 sm:mb-4 overflow-hidden transition-transform duration-200 hover:scale-105">
                <img src="<?php echo e(asset('images/university logo.avif')); ?>" alt="Logo" class="w-full h-full object-cover cursor-pointer">
            </a>
            <div class="text-center">
                <h2 class="text-base sm:text-sm md:text-lg font-semibold text-white truncate max-w-full px-2"><?php echo e(Auth::user()->name); ?></h2>
                <p class="text-xs sm:text-xs md:text-sm text-gray-300 truncate max-w-full px-2"><?php echo e(Auth::user()->email); ?></p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="px-3 sm:px-3.5 md:px-4 py-4 sm:py-5 md:py-6 space-y-1.5 sm:space-y-2 scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100 overflow-x-hidden">        
            <a href="<?php echo e(route('admin.users.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.users.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.users.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                Users
            </a>          
        
            <a href="<?php echo e(route('admin.departments.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.departments.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.departments.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Departments
            </a>
            <a href="<?php echo e(route('admin.teams.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.teams.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.teams.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                Teams
            </a>
            <a href="<?php echo e(route('admin.notifications.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.notifications.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.notifications.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM15 17V7a2 2 0 00-2-2H8a2 2 0 00-2 2v10a2 2 0 002 2h5a2 2 0 002-2z"></path>
                </svg>
                Notifications
            </a>
            <a href="<?php echo e(route('admin.venues.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.venues.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.venues.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Venues
            </a>
            <a href="<?php echo e(route('admin.leagues.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.leagues.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.leagues.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                Leagues
            </a>
            <a href="<?php echo e(route('admin.sports.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.sports.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.sports.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                Sports
            </a>
            <a href="<?php echo e(route('admin.feedbacks.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.feedbacks.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.feedbacks.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                Feedbacks
            </a>
            <a href="<?php echo e(route('admin.sport-registrations.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.sport-registrations.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.sport-registrations.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Sports Registrations
            </a>
            <a href="<?php echo e(route('admin.events.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.events.*') || request()->routeIs('admin.schedules.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.events.*') || request()->routeIs('admin.schedules.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                Events/Schedules
            </a>
            <a href="<?php echo e(route('admin.performance.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.performance.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.performance.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Performance 
            </a>
            <a href="<?php echo e(route('admin.data-collection.index')); ?>" class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.data-collection.*') ? 'bg-white text-black border-r-2 border-white' : 'text-white hover:bg-white hover:text-black'); ?>" style="background-color: <?php echo e(request()->routeIs('admin.data-collection.*') ? 'white' : '#573273'); ?>;">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Data Collection
            </a>
        </nav>

        <!-- User Section with Profile and Logout -->
        <div class="border-t border-gray-200 p-4" style="border-color: rgba(255,255,255,0.2);">
            <div class="space-y-2">
                <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center px-2 py-2 text-sm font-medium rounded-lg transition-colors duration-200 text-white hover:bg-white hover:text-black">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Profile
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center w-full px-2 py-2 text-sm font-medium rounded-lg transition-colors duration-200 text-white hover:bg-white hover:text-black">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

    <!-- Mobile overlay -->
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-30 bg-black bg-opacity-50 lg:hidden"></div>

    <!-- Mobile menu button -->
    <button @click="sidebarOpen = !sidebarOpen"
            class="fixed top-4 left-4 z-50 lg:hidden p-2 rounded-md shadow-md text-white hover:bg-white hover:text-black focus:outline-none focus:ring-2 focus:ring-white transition-colors duration-200"
            style="background-color: #573273;">
        <svg x-show="!sidebarOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg x-show="sidebarOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>
<?php endif; ?><?php /**PATH D:\university-sports\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>