document.addEventListener('DOMContentLoaded', () => {
        // --- Render LaTeX ---
        renderMathInElement(document.body, {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false}
            ]
        });

        // --- Theme Toggle Logic ---
        const themeToggleBtn = document.getElementById('theme-toggle');
        const sunIcon = document.getElementById('theme-toggle-sun');
        const moonIcon = document.getElementById('theme-toggle-moon');
        
        const applyTheme = (theme) => {
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                if(sunIcon) sunIcon.classList.add('hidden');
                if(moonIcon) moonIcon.classList.remove('hidden');
            } else {
                document.documentElement.classList.remove('dark');
                if(sunIcon) sunIcon.classList.remove('hidden');
                if(moonIcon) moonIcon.classList.add('hidden');
            }
        };

        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        if (savedTheme) {
            applyTheme(savedTheme);
        } else {
            applyTheme(prefersDark ? 'dark' : 'light');
        }

        if(themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                const isDark = document.documentElement.classList.contains('dark');
                const newTheme = isDark ? 'light' : 'dark';
                localStorage.setItem('theme', newTheme);
                applyTheme(newTheme);
            });
        }

        // --- Mobile Menu Logic ---
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        if(mobileMenuButton) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // --- Sidebar Accordion Logic for Mobile ---
        const sidebarToggleButton = document.getElementById('sidebar-toggle-button');
        const sidebarMenu = document.getElementById('sidebar-menu');
        const sidebarIcon = document.getElementById('sidebar-icon');
        if (sidebarToggleButton) {
            sidebarToggleButton.addEventListener('click', () => {
                sidebarMenu.classList.toggle('hidden');
                sidebarIcon.classList.toggle('rotate-180');
            });
        }

        // --- Timer Logic ---
        const timerDisplay = document.getElementById('timer-display');
        const sectionNameEl = document.getElementById('section-name');
        const timeSpentEl = document.getElementById('time-spent');
        let timerInterval;
        let seconds = 0;

        function formatTime(totalSeconds) {
            const minutes = Math.floor(totalSeconds / 60).toString().padStart(2, '0');
            const secs = (totalSeconds % 60).toString().padStart(2, '0');
            return `${minutes}:${secs}`;
        }

        function startTimer(sectionName) {
            if (timerInterval) clearInterval(timerInterval);
            seconds = 0;
            sectionNameEl.textContent = sectionName;
            timeSpentEl.textContent = formatTime(seconds);
            timerDisplay.classList.remove('hidden');

            timerInterval = setInterval(() => {
                seconds++;
                timeSpentEl.textContent = formatTime(seconds);
            }, 1000);
        }

        // --- Sidebar Navigation Logic ---
        const sidebarNav = document.getElementById('sidebar-nav');
        const contentSections = document.querySelectorAll('.content-section');
        const sidebarLinks = document.querySelectorAll('.sidebar-link');
        const mainContent = document.getElementById('main-content');

        if(sidebarNav) {
            const initialActiveLink = document.querySelector('.sidebar-link.active');
            if (initialActiveLink) {
                startTimer(initialActiveLink.textContent.trim());
            }

            sidebarNav.addEventListener('click', (e) => {
                const clickedLink = e.target.closest('.sidebar-link');
                if (!clickedLink) return;
                
                e.preventDefault();

                const targetId = clickedLink.dataset.target;
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    contentSections.forEach(section => section.classList.add('hidden'));
                    targetSection.classList.remove('hidden');
                }

                sidebarLinks.forEach(link => link.classList.remove('active'));
                clickedLink.classList.add('active');
                startTimer(clickedLink.textContent.trim());

                if (window.innerWidth < 768) {
                    sidebarMenu.classList.add('hidden');
                    sidebarIcon.classList.remove('rotate-180');
                    mainContent.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    });