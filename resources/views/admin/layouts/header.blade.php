<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <?php
    $logoImagePath = storage_path('Images' . DIRECTORY_SEPARATOR . 'login logo.png');
    $profileImagePath = storage_path('Images' . DIRECTORY_SEPARATOR . 'defprofile.jpg');
    
    $logoImageData = null;
    if (file_exists($logoImagePath)) {
        $logoImageData = 'data:image/png;base64,' . base64_encode(file_get_contents($logoImagePath));
    }
    
    $profileImageData = null;
    if (file_exists($profileImagePath)) {
        $profileImageData = 'data:image/jpg;base64,' . base64_encode(file_get_contents($profileImagePath));
    }
    ?>

    <!-- Header -->
    <header class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo Section -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <?php if ($logoImageData): ?>
                            <img src="<?php echo $logoImageData; ?>" alt="Logo" class="h-10 w-auto" />
                        <?php else: ?>
                            <div class="text-xl font-bold text-gray-800">Logo</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex space-x-8">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                        Home
                    </a>
                    
                    <!-- Visitors Dropdown -->
                    <div class="relative group">
                                            <div class="relative group">
                        <button class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 flex items-center">
                            Visitors
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-1">
                                <a href="{{ route('admin.visitors.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600">
                                    Visitor List
                                </a>
                            </div>
                        </div>
                    </div>
                    </div>
                    <!-- Residents Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 flex items-center">
                            Resident
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <!-- Dropdown Menu -->
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-1">
                                <a href="<?php echo e(route('admin.residents.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600">
                                    Resident List
                                </a>
                                <a href="<?php echo e(route('admin.residents.create')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600">
                                    Resident Registration
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Facilities Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 flex items-center">
                            Facilities
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-1">
                                <a href="<?php echo e(route('admin.facilities.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600">
                                    Facilities List
                                </a>
                                <a href="<?php echo e(route('admin.facilities.add')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600">
                                    Add Facility
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <a href="<?php echo e(route('admin.guards.index')); ?>" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                        Guard
                    </a>
                    <a href="<?php echo e(route('admin.bulk.add.form')); ?>" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                        Bulk Add
                    </a>
                </nav>

                <!-- User Profile Section -->
                <div class="hidden md:flex items-center space-x-4">
                    <!-- User Info -->
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-medium text-gray-900 pb-1">{{ $user->name ?? 'Admin User' }}</p>
                        
                        {{-- <p class="text-xs text-gray-500">{{ $user->email ?? 'admin@example.com' }}</p> --}}
                        <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                            {{ ucfirst($user->role ?? 'admin') }}
                        </span>
                    </div>
                    
                    <!-- Profile Avatar -->
                    <div class="relative" id="profile-dropdown">
                        <button id="profile-button" class="flex items-center space-x-2 text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 hover:ring-2 hover:ring-blue-300 transition-all duration-200">
                            <?php if ($profileImageData): ?>
                                <img src="<?php echo $profileImageData; ?>" alt="Profile" class="h-8 w-8 rounded-full object-cover border-2 border-gray-300 hover:border-blue-400 transition-colors duration-200" />
                            <?php else: ?>
                                <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center hover:bg-gray-400 transition-colors duration-200">
                                    <svg class="h-5 w-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </button>
                        
                        <!-- Profile Dropdown -->
                        <div id="profile-menu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-200 opacity-0 invisible transition-all duration-200 z-50">
                            <div class="py-1">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600 transition-colors duration-150">
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Edit Profile
                                    </div>
                                </a>
                                <hr class="my-1 border-gray-200">
                                <form method="POST" action="<?php echo e(route('custom.logout')); ?>" class="block">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 hover:text-red-700 transition-colors duration-150">
                                        <div class="flex items-center">
                                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                            </svg>
                                            Logout
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile controls: profile + hamburger -->
                <div class="md:hidden flex items-center gap-3">
                    <!-- Mobile Profile Avatar -->
                    <div class="relative" id="mobile-profile-dropdown">
                        <button id="mobile-profile-button" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <?php if ($profileImageData): ?>
                                <img src="<?php echo $profileImageData; ?>" alt="Profile" class="h-8 w-8 rounded-full object-cover border-2 border-gray-300" />
                            <?php else: ?>
                                <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </button>
                        <!-- Mobile Profile Dropdown -->
                        <div id="mobile-profile-menu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-200 opacity-0 invisible transition-all duration-200 z-50">
                            <div class="py-1">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profile</a>
                                <hr class="my-1 border-gray-200">
                                <form method="POST" action="<?php echo e(route('custom.logout')); ?>" class="block">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile menu button -->
                    <button type="button" class="text-gray-700 hover:text-blue-600 focus:outline-none focus:text-blue-600" id="mobile-menu-button">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Menu -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-gray-50 border-t">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium" onclick="document.getElementById('mobile-menu').classList.add('hidden')">
                        Home
                    </a>
                    <div class="space-y-1">
                        <button class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium w-full text-left">
                            Visitors
                        </button>
                        <div class="pl-4 space-y-1">
                            <a href="#" class="text-gray-600 hover:text-blue-600 block px-3 py-2 rounded-md text-sm">
                                Visitor List
                            </a>
                            <a href="#" class="text-gray-600 hover:text-blue-600 block px-3 py-2 rounded-md text-sm">
                                Visitor Registration
                            </a>
                            <a href="#" class="text-gray-600 hover:text-blue-600 block px-3 py-2 rounded-md text-sm">
                                Visitor History
                            </a>
                        </div>
                    </div>
                    <!-- Resident (mobile) -->
                    <div class="space-y-1">
                        <button class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium w-full text-left">
                            Resident
                        </button>
                        <div class="pl-4 space-y-1">
                            <a href="<?php echo e(route('admin.residents.index')); ?>" class="text-gray-600 hover:text-blue-600 block px-3 py-2 rounded-md text-sm">
                                Resident List
                            </a>
                            <a href="<?php echo e(route('admin.residents.create')); ?>" class="text-gray-600 hover:text-blue-600 block px-3 py-2 rounded-md text-sm">
                                Resident Registration
                            </a>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <button class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium w-full text-left">
                            Facilities
                        </button>
                        <div class="pl-4 space-y-1">
                            <a href="<?php echo e(route('admin.facilities.index')); ?>" class="text-gray-600 hover:text-blue-600 block px-3 py-2 rounded-md text-sm">
                                Facilities List
                            </a>
                            <a href="<?php echo e(route('admin.facilities.add')); ?>" class="text-gray-600 hover:text-blue-600 block px-3 py-2 rounded-md text-sm">
                                Add Facility
                            </a>
                        </div>
                    </div>
                    <a href="<?php echo e(route('admin.guards.index')); ?>" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">
                        Guard
                    </a>
                    <a href="<?php echo e(route('admin.bulk.add.form')); ?>" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">
                        Bulk Add
                    </a>
                </div>
            </div>
        </div>
    </header>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Profile dropdown toggle
        document.getElementById('profile-button').addEventListener('click', function(e) {
            e.stopPropagation();
            const profileMenu = document.getElementById('profile-menu');
            const isVisible = !profileMenu.classList.contains('invisible');
            
            if (isVisible) {
                // Hide dropdown
                profileMenu.classList.add('opacity-0', 'invisible');
            } else {
                // Show dropdown
                profileMenu.classList.remove('opacity-0', 'invisible');
            }
        });

        // Mobile profile dropdown toggle
        document.getElementById('mobile-profile-button').addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = document.getElementById('mobile-profile-menu');
            const isVisible = !menu.classList.contains('invisible');
            if (isVisible) {
                menu.classList.add('opacity-0', 'invisible');
            } else {
                menu.classList.remove('opacity-0', 'invisible');
            }
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const profileDropdown = document.getElementById('profile-dropdown');
            const profileMenu = document.getElementById('profile-menu');
            const mobileProfileDropdown = document.getElementById('mobile-profile-dropdown');
            const mobileProfileMenu = document.getElementById('mobile-profile-menu');
            
            // Close mobile menu when clicking outside
            if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                mobileMenu.classList.add('hidden');
            }
            
            // Close profile dropdown when clicking outside
            if (!profileDropdown.contains(event.target)) {
                profileMenu.classList.add('opacity-0', 'invisible');
            }
            if (!mobileProfileDropdown.contains(event.target)) {
                mobileProfileMenu.classList.add('opacity-0', 'invisible');
            }
        });

        // Close profile dropdown when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const profileMenu = document.getElementById('profile-menu');
                profileMenu.classList.add('opacity-0', 'invisible');
                const mobileProfileMenu = document.getElementById('mobile-profile-menu');
                mobileProfileMenu.classList.add('opacity-0', 'invisible');
            }
        });
    </script>
</body>
</html>