// ... (The rest of your initializeHeader function code remains the same) ...

    // -------------------------------------------
    // --- User Dropdown Menu Logic (UPDATED FOR ANIMATION) ---
    // -------------------------------------------
    const userDropdownToggle = document.getElementById('user-dropdown-toggle');
    const userMenu = document.getElementById('user-menu');

    const toggleUserMenu = (show) => {
        if (show) {
            userMenu.classList.remove('hidden');
            // Force reflow/repaint for CSS transition to work on first show
            void userMenu.offsetWidth; 
            userMenu.classList.remove('scale-95', 'opacity-0');
            userMenu.classList.add('scale-100', 'opacity-100');
        } else {
            userMenu.classList.remove('scale-100', 'opacity-100');
            userMenu.classList.add('scale-95', 'opacity-0');
            // Hide element fully after the transition finishes (300ms is safe)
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

        // Close dropdown when clicking outside
        document.addEventListener('click', (event) => {
            if (!userDropdownToggle.contains(event.target) && !userMenu.contains(event.target)) {
                if (!userMenu.classList.contains('hidden')) {
                     toggleUserMenu(false);
                }
            }
        });
    }

// Run the script after the DOM is fully loaded.
document.addEventListener('DOMContentLoaded', initializeHeader);
