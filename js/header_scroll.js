document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('header');
    // Store the last scroll position
    let lastScrollY = window.scrollY;

    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;

        // --- 1. Blur effect on scroll ---
        // Add the blur class if scrolled more than 50px, otherwise remove it.
        if (currentScrollY > 50) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }

        // --- 2. Auto-hide header on scroll ---
        // Hide header when scrolling down, show when scrolling up.
        // We add a check to not hide it near the top of the page.
        if (lastScrollY < currentScrollY && currentScrollY > 150) {
            // Scrolled down
            header.classList.add('header-hidden');
        } else {
            // Scrolled up
            header.classList.remove('header-hidden');
        }

        // Update the last scroll position for the next scroll event
        lastScrollY = currentScrollY;
    });
});