<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>C++ & OOP - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-link { transition: background-color 0.2s ease, color 0.2s ease; }
        .sidebar-link.active {
            background-color: #14b8a6; /* teal-500 */
            color: white;
            font-weight: 600;
        }
        .sidebar-link:not(.active):hover { background-color: #f1f5f9; /* slate-100 */ }
        .dark .sidebar-link.active, .dark .sidebar-link:hover {
             background-color: #14b8a6;
             color: white;
        }
        .dark .sidebar-link:not(.active) {
            background-color: transparent;
            color: #cbd5e1;
        }
        .content-section h3 {
            border-left: 3px solid #14b8a6; /* teal-500 */
            padding-left: 0.75rem;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .aspect-video {
            position: relative;
            padding-top: 56.25%; /* 16:9 Aspect Ratio */
        }
        .aspect-video > * {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-700 dark:bg-slate-900 dark:text-slate-300">

    <div class="container mx-auto px-4 sm:px-6 py-8 md:py-12 flex flex-col md:flex-row gap-8">
        
        <aside class="w-full md:w-1/4 lg:w-1/5">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-4 sticky top-4 md:top-24 shadow-sm border border-slate-200/80 dark:border-slate-700/50">
                <button id="sidebar-toggle-button" class="md:hidden flex justify-between items-center w-full text-left">
                    <h2 class="text-xl font-bold text-slate-800 dark:text-white">C++ & OOP Topics</h2>
                    <i id="sidebar-icon" class="fas fa-chevron-down text-slate-500 transition-transform"></i>
                </button>
                <h2 class="hidden md:block text-xl font-bold text-slate-800 dark:text-white mb-4">C++ & OOP Topics</h2>
                <div id="sidebar-menu" class="hidden md:block mt-4 md:mt-0">
                    <nav id="sidebar-nav" class="flex flex-col space-y-1">
                        <a href="#" class="sidebar-link active w-full text-left p-3 rounded-md" data-target="intro-oop">Introduction to OOP</a>
                        <a href="#" class="sidebar-link w-full text-left p-3 rounded-md" data-target="classes-oop">Classes & Objects</a>
                        <a href="#" class="sidebar-link w-full text-left p-3 rounded-md" data-target="encapsulation-oop">Encapsulation</a>
                        <a href="#" class="sidebar-link w-full text-left p-3 rounded-md" data-target="inheritance-oop">Inheritance</a>
                        <a href="#" class="sidebar-link w-full text-left p-3 rounded-md" data-target="polymorphism-oop">Polymorphism</a>
                        <a href="#" class="sidebar-link w-full text-left p-3 rounded-md" data-target="abstraction-oop">Abstraction</a>
                    </nav>
                </div>
            </div>
        </aside>

        <main id="main-content" class="w-full md:w-3/4 lg:w-4/5">
            <a href="level-2.php" class="text-teal-500 hover:text-teal-600 dark:text-teal-400 dark:hover:text-teal-300 mb-6 inline-block font-semibold"><i class="fas fa-arrow-left mr-2"></i> Back to 2nd Year</a>
            
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6 md:p-12 border border-slate-200/80 dark:border-slate-700/50">
                
                <div id="intro-oop" class="content-section space-y-6">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Introduction to Object-Oriented Programming</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">Object-Oriented Programming (OOP) is a programming paradigm based on the concept of "objects", which can contain data (attributes) and code (methods).</p>
                    <h3 class="text-xl md:text-2xl font-bold text-teal-500 dark:text-teal-400 pt-2">Core Principles</h3>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-400 space-y-2">
                        <li><strong>Modularity:</strong> Encapsulation enables objects to be self-contained, making troubleshooting easier.</li>
                        <li><strong>Reusability:</strong> Inheritance allows code to be reused, saving time.</li>
                        <li><strong>Flexibility:</strong> Polymorphism allows a single function to adapt to the class it is in.</li>
                    </ul>
                    <h3 class="text-xl md:text-2xl font-bold text-teal-500 dark:text-teal-400 pt-4 mt-6">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover opacity-70 group-hover:opacity-50 transition-opacity">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="classes-oop" class="content-section hidden space-y-6">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Classes & Objects</h2>
                    <p class="text-slate-600 dark:text-slate-400">A <strong>class</strong> is a blueprint for creating objects. An <strong>object</strong> is an instance of a class. The class defines the attributes (data) and methods (behavior) that all objects of that type will have.</p>
                    <h3 class="text-xl md:text-2xl font-bold text-teal-500 dark:text-teal-400 pt-4 mt-6">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover opacity-70 group-hover:opacity-50 transition-opacity">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="encapsulation-oop" class="content-section hidden space-y-6">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Encapsulation</h2>
                    <p class="text-slate-600 dark:text-slate-400">Encapsulation is the bundling of data with the methods that operate on that data. It's used to hide the internal state of an object from the outside, preventing unauthorized direct access.</p>
                    <h3 class="text-xl md:text-2xl font-bold text-teal-500 dark:text-teal-400 pt-4 mt-6">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover opacity-70 group-hover:opacity-50 transition-opacity">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="inheritance-oop" class="content-section hidden space-y-6">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Inheritance</h2>
                    <p class="text-slate-600 dark:text-slate-400">Inheritance is a mechanism in which one class acquires the properties of another class. It promotes code reusability and establishes a relationship between a superclass and a subclass.</p>
                    <h3 class="text-xl md:text-2xl font-bold text-teal-500 dark:text-teal-400 pt-4 mt-6">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover opacity-70 group-hover:opacity-50 transition-opacity">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>
                
                <div id="polymorphism-oop" class="content-section hidden space-y-6">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Polymorphism</h2>
                    <p class="text-slate-600 dark:text-slate-400">Polymorphism allows methods to do different things based on the object it is acting upon, even if they share the same name. This is achieved through method overloading (compile-time) and method overriding (run-time).</p>
                    <h3 class="text-xl md:text-2xl font-bold text-teal-500 dark:text-teal-400 pt-4 mt-6">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover opacity-70 group-hover:opacity-50 transition-opacity">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="abstraction-oop" class="content-section hidden space-y-6">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Abstraction</h2>
                    <p class="text-slate-600 dark:text-slate-400">Abstraction means displaying only essential information and hiding the complex implementation details. This is achieved using abstract classes and interfaces.</p>
                    <h3 class="text-xl md:text-2xl font-bold text-teal-500 dark:text-teal-400 pt-4 mt-6">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover opacity-70 group-hover:opacity-50 transition-opacity">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="timer-display" class="hidden fixed bottom-5 right-5 bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2 rounded-lg shadow-2xl border border-slate-300 dark:border-teal-500/50">
        <p class="text-sm">Time on <strong id="section-name" class="text-teal-600 dark:text-teal-400"></strong>: <span id="time-spent" class="font-mono font-bold"></span></p>
    </div>

    <footer class="bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 py-12 mt-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4 text-teal-500">Zeduca</h3>
                    <p class="text-slate-600 dark:text-slate-400">Your journey to knowledge starts here.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-slate-800 dark:text-white">Quick Links</h4>
                    <ul>
                        <li class="mb-2"><a href="main-page.php#about" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">About Us</a></li>
                        <li class="mb-2"><a href="main-page.php#courses" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">Courses</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-slate-800 dark:text-white">Contact Us</h4>
                    <ul class="text-slate-600 dark:text-slate-400">
                        <li class="mb-2 flex items-center"><i class="fas fa-map-marker-alt mr-2 text-teal-500"></i> Greater Noida, UP</li>
                        <li class="mb-2 flex items-center"><i class="fas fa-envelope mr-2 text-teal-500"></i> contact@zeduca.com</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-slate-800 dark:text-white">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white"><i class="fab fa-facebook-f text-xl"></i></a>
                        <a href="#" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white"><i class="fab fa-twitter text-xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-200 dark:border-slate-700 mt-8 pt-6 text-center text-slate-500">
                <p>&copy; 2025 Zeduca. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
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
    </script>
</body>
</html>