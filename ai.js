// Sidebar navigation logic
const sidebarNav = document.getElementById('sidebar-nav');
const contentSections = document.querySelectorAll('.content-section');
const sidebarLinks = document.querySelectorAll('.sidebar-link');

if (sidebarNav) {
    sidebarNav.addEventListener('click', (e) => {
        const clickedLink = e.target.closest('.sidebar-link');
        if (!clickedLink) return; // Only handle clicks on sidebar links

        e.preventDefault();

        const targetId = clickedLink.dataset.target;
        const targetSection = document.getElementById(targetId);

        if (targetSection) {
            // Hide all sections
            contentSections.forEach(section => section.classList.add('hidden'));
            // Show the target section
            targetSection.classList.remove('hidden');

            // Smooth scroll to the target section
            targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Update active link styling
        sidebarLinks.forEach(link => link.classList.remove('active'));
        clickedLink.classList.add('active');
    });
}