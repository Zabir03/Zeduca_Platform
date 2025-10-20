<?php
// header.php
// Assumes session_start() is already called
?>
<header class="bg-white/55 backdrop-blur-lg sticky top-0 z-50 shadow-md py-5 px-6 md:px-12 flex justify-between items-center border-b border-teal-100/70">
    
    <a href="main-page.php" class="text-2xl font-bold text-teal-600 hover:text-teal-700 transition-colors tracking-tight drop-shadow-sm">Zeduca</a>

    <nav class="hidden md:flex items-center space-x-8">
        <a href="#home" class="text-gray-700 hover:text-teal-600 transition-all font-medium relative group">
            Home
            <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-teal-500 origin-left transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
        </a>
        <a href="#about" class="text-gray-700 hover:text-teal-600 transition-all font-medium relative group">
            About
            <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-teal-500 origin-left transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
        </a>
        <a href="#courses" class="text-gray-700 hover:text-teal-600 transition-all font-medium relative group">
            Courses
            <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-teal-500 origin-left transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
        </a>
        <a href="#contact" class="text-gray-700 hover:text-teal-600 transition-all font-medium relative group">
            Contact
            <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-teal-500 origin-left transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
        </a>
    </nav>

    <div class="flex items-center space-x-4">
        <div class="hidden md:flex items-center">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="relative">
                    <button id="user-dropdown-toggle" class="flex items-center space-x-2 focus:outline-none rounded-full hover:bg-teal-50 p-1 transition-colors">
                        <img src="uploads/<?php echo htmlspecialchars($_SESSION['profile_picture']); ?>" alt="Profile" class="w-8 h-8 rounded-full border-2 border-teal-500 object-cover">
                        <span class="hidden lg:inline text-gray-700 text-sm font-medium"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div id="user-menu" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg py-2 border border-gray-100 z-50 transform origin-top-right transition-all duration-200 ease-out scale-95 opacity-0">
                        <a href="view_profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-600 transition-colors">My Profile</a>
                        <a href="my-courses.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-600 transition-colors">My Courses</a>
                        <a href="dashboard.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-600 transition-colors">Dashboard</a>
                        <div class="border-t border-gray-200 my-1"></div>
                        <a href="logout.php" class="block px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition-colors">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="text-sm bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-semibold py-2 px-4 rounded-full shadow-md shadow-teal-500/30 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 transform">
                    Get Started
                </a>
            <?php endif; ?>
        </div>

        <div class="md:hidden">
            <button id="mobile-menu-button" class="text-gray-700 focus:outline-none p-2 rounded-lg hover:bg-gray-100 transition">
                <svg id="mobile-menu-open-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M7 18h9"></path>
                </svg>
                <svg id="mobile-menu-close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
</header>

<div id="mobile-menu" class="fixed right-0 top-0 h-full w-64 bg-white/80 backdrop-blur-lg shadow-2xl z-[60] transform translate-x-full transition-transform duration-300 md:hidden p-6 flex flex-col justify-between">
    
    <div>
        <div class="flex justify-end mb-6">
            <button id="mobile-menu-close-sidebar" class="text-gray-700 focus:outline-none p-2 rounded-lg hover:bg-gray-100 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="flex flex-col space-y-1 mb-6">
            <a href="#home" class="mobile-menu-link text-gray-700 hover:bg-teal-50 hover:text-teal-600 rounded-lg p-2 transition-colors font-medium">Home</a>
            <a href="#about" class="mobile-menu-link text-gray-700 hover:bg-teal-50 hover:text-teal-600 rounded-lg p-2 transition-colors font-medium">About</a>
            <a href="#courses" class="mobile-menu-link text-gray-700 hover:bg-teal-50 hover:text-teal-600 rounded-lg p-2 transition-colors font-medium">Courses</a>
            <a href="#contact" class="mobile-menu-link text-gray-700 hover:bg-teal-50 hover:text-teal-600 rounded-lg p-2 transition-colors font-medium">Contact</a>
        </nav>

        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="border-t border-gray-200 pt-4">
                    <div class="flex items-center space-x-3 mb-4 p-1">
                        <img src="uploads/<?php echo htmlspecialchars($_SESSION['profile_picture']); ?>" alt="Profile" class="w-10 h-10 rounded-full border-2 border-teal-500 object-cover">
                        <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                    <div class="flex flex-col space-y-1">
                        <a href="view_profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-600 rounded-lg transition-colors">My Profile</a>
                        <a href="my-courses.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-600 rounded-lg transition-colors">My Courses</a>
                        <a href="dashboard.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-600 rounded-lg transition-colors">Dashboard</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="block w-full text-center text-base bg-gradient-to-r from-teal-600 to-emerald-600 text-white font-bold py-2.5 px-5 rounded-full shadow-lg shadow-teal-500/50 hover:from-teal-700 hover:to-emerald-700 transition-all duration-300 mt-4">
                    Get Started
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="pt-4 border-t border-gray-200">
            <a href="logout.php" class="block w-full text-center py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors font-medium">Logout</a>
        </div>
    <?php endif; ?>
</div>

<div id="mobile-menu-backdrop" class="fixed inset-0 bg-black/50 z-50 hidden md:hidden"></div>


<script>
// We wrap the script in a function to avoid conflicts if it's included multiple times.
function initializeHeader() {
    // Check if the script has already run to prevent duplicate event listeners
    if (document.body.dataset.headerScriptLoaded === 'true') {
        return;
    }
    document.body.dataset.headerScriptLoaded = 'true';

    // -------------------------------------------
    // --- Mobile Menu (Sidebar) Logic ---
    // -------------------------------------------
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuCloseSidebar = document.getElementById('mobile-menu-close-sidebar');
    const backdrop = document.getElementById('mobile-menu-backdrop');
    const mobileMenuLinks = document.querySelectorAll('.mobile-menu-link');
    const body = document.body;

    const toggleSidebar = (show) => {
        const isCurrentlyOpen = !mobileMenu.classList.contains('translate-x-full');
        
        if (show === undefined) {
            show = !isCurrentlyOpen;
        }

        if (show) {
            // Show menu (slide in)
            mobileMenu.classList.remove('translate-x-full');
            backdrop.classList.remove('hidden');
            body.style.overflow = 'hidden'; // Prevent scrolling on the body
        } else {
            // Hide menu (slide out)
            mobileMenu.classList.add('translate-x-full');
            
            // Hide backdrop only after the transition completes
            setTimeout(() => {
                 backdrop.classList.add('hidden');
                 body.style.overflow = ''; // Restore scrolling
            }, 300); // Matches transition-duration-300
        }
    };

    if(mobileMenuButton && mobileMenu) {
        // Open menu button
        mobileMenuButton.addEventListener('click', () => toggleSidebar(true));
        
        // Close menu button inside sidebar
        if(mobileMenuCloseSidebar) {
            mobileMenuCloseSidebar.addEventListener('click', () => toggleSidebar(false));
        }

        // Close menu when backdrop is clicked
        backdrop.addEventListener('click', () => toggleSidebar(false));

        // Close menu when a link is clicked
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => toggleSidebar(false));
        });
    }

    // -------------------------------------------
    // --- User Dropdown Menu Logic (Unchanged) ---
    // -------------------------------------------
    const userDropdownToggle = document.getElementById('user-dropdown-toggle');
    const userMenu = document.getElementById('user-menu');

    const toggleUserMenu = (show) => {
        if (show) {
            userMenu.classList.remove('hidden');
            void userMenu.offsetWidth; 
            userMenu.classList.remove('scale-95', 'opacity-0');
            userMenu.classList.add('scale-100', 'opacity-100');
        } else {
            userMenu.classList.remove('scale-100', 'opacity-100');
            userMenu.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                if(userMenu.classList.contains('opacity-0')) {
                    userMenu.classList.add('hidden');
                }
            }, 300);
        }
    };

    if (userDropdownToggle && userMenu) {
        userDropdownToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = userMenu.classList.contains('hidden');
            toggleUserMenu(isHidden);
        });

        document.addEventListener('click', (event) => {
            if (!userDropdownToggle.contains(event.target) && !userMenu.contains(event.target)) {
                if (!userMenu.classList.contains('hidden')) {
                     toggleUserMenu(false);
                }
            }
        });
    }

    // --- Theme Toggle Logic (Removed as elements are not in this code block) ---
    // You can re-add the theme toggle logic if you include the necessary HTML elements.
}

// Run the script after the DOM is fully loaded.
document.addEventListener('DOMContentLoaded', initializeHeader);
</script>