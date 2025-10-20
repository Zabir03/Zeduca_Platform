<?php
// level-2.php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>2nd Year Courses - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.3s, color 0.3s;
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #14b8a6; /* teal-500 */
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .course-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(13, 148, 136, 0.1);
            border-color: #14b8a6;
        }

        .course-card .view-details .fa-arrow-right {
            transition: transform 0.3s ease;
        }

        .course-card:hover .view-details .fa-arrow-right {
            transform: translateX(4px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-700">

    <header class="bg-white/80 backdrop-blur-sm shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="main-page.php" class="text-3xl font-bold text-teal-500">Zeduca</a>
            <div class="hidden md:flex items-center space-x-8">
                <a href="main-page.php#home" class="nav-link text-slate-600 hover:text-teal-500 font-medium transition-colors">Home</a>
                <a href="main-page.php#about" class="nav-link text-slate-600 hover:text-teal-500 font-medium transition-colors">About</a>
                <a href="main-page.php#courses" class="nav-link active text-teal-500 font-semibold">Courses</a>
                <a href="main-page.php#contact" class="nav-link text-slate-600 hover:text-teal-500 font-medium transition-colors">Contact</a>
            </div>
            <a href="dashboard.php" class="hidden md:block bg-teal-500 text-white px-6 py-2 rounded-full hover:bg-teal-600 transition-colors font-semibold">Dashboard</a>
            <button id="mobile-menu-button" class="md:hidden">
                <i class="fas fa-bars text-2xl text-teal-500"></i>
            </button>
        </nav>
        <div id="mobile-menu" class="hidden md:hidden bg-white px-6 pt-2 pb-4">
            <a href="main-page.php#home" class="block py-2 text-slate-600 hover:text-teal-500">Home</a>
            <a href="main-page.php#about" class="block py-2 text-slate-600 hover:text-teal-500">About</a>
            <a href="main-page.php#courses" class="block py-2 text-teal-500 font-semibold">Courses</a>
            <a href="main-page.php#contact" class="block py-2 text-slate-600 hover:text-teal-500">Contact</a>
            <a href="dashboard.php" class="block mt-2 bg-teal-500 text-white text-center px-6 py-2 rounded-full hover:bg-teal-600 transition-colors">Dashboard</a>
        </div>
    </header>

    <main class="py-16 md:py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <a href="main-page.php#courses" class="text-teal-500 hover:text-teal-600 mb-4 inline-block font-semibold transition-transform hover:-translate-x-1"><i class="fas fa-arrow-left mr-2"></i> Back to All Courses</a>
                <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-500 to-cyan-500">2nd Year Curriculum</h1>
                <p class="text-lg text-slate-500 mt-2">Exploring intermediate topics in Semesters III and IV.</p>
            </div>

            <section id="semester-3" class="mb-20">
                <h2 class="text-3xl font-bold text-center mb-8 text-teal-500">Semester III</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="course-card bg-white rounded-lg shadow-md overflow-hidden border border-slate-200/80">
                        <img src="image/op.jpg" alt="Operating Systems" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h4 class="text-xl font-bold mb-2 text-slate-800">Operating Systems</h4>
                            <p class="text-slate-600 mb-4">Learn about process management, memory, and file systems.</p>
                            <a href="Operating-System-Tutorial.html" class="view-details text-teal-600 font-semibold hover:text-teal-700 group">View Details <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                    <div class="course-card bg-white rounded-lg shadow-md overflow-hidden border border-slate-200/80">
                        <img src="image/dbms.jpg" alt="DBMS" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h4 class="text-xl font-bold mb-2 text-slate-800">Database Management</h4>
                            <p class="text-slate-600 mb-4">Explore relational models, SQL, and database design.</p>
                            <a href="DBMS-Tutorial.php" class="view-details text-teal-600 font-semibold hover:text-teal-700 group">View Details <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                    <div class="course-card bg-white rounded-lg shadow-md overflow-hidden border border-slate-200/80">
                        <img src="image/cn.jpg" alt="Computer Networks" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h4 class="text-xl font-bold mb-2 text-slate-800">Computer Networks</h4>
                            <p class="text-slate-600 mb-4">Understand network layers, protocols, and security.</p>
                            <a href="Computer-Network-Tutorial.html" class="view-details text-teal-600 font-semibold hover:text-teal-700 group">View Details <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            </section>

            <section id="semester-4">
                <h2 class="text-3xl font-bold text-center mb-8 text-teal-500">Semester IV</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="course-card bg-white rounded-lg shadow-md overflow-hidden border border-slate-200/80">
                        <img src="image/daa.jpg" alt="DAA" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h4 class="text-xl font-bold mb-2 text-slate-800">Analysis of Algorithms</h4>
                            <p class="text-slate-600 mb-4">Analyze algorithm complexity and design patterns.</p>
                            <a href="DAA-Tutorial.php" class="view-details text-teal-600 font-semibold hover:text-teal-700 group">View Details <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                    <div class="course-card bg-white rounded-lg shadow-md overflow-hidden border border-slate-200/80">
                        <img src="image/se.jpg" alt="Software Engineering" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h4 class="text-xl font-bold mb-2 text-slate-800">Software Engineering</h4>
                            <p class="text-slate-600 mb-4">Learn about software development life cycles and models.</p>
                            <a href="Software-Engineering-Tutorial.html" class="view-details text-teal-600 font-semibold hover:text-teal-700 group">View Details <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                    <div class="course-card bg-white rounded-lg shadow-md overflow-hidden border border-slate-200/80">
                        <img src="image/op.jpg" alt="OOPs" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h4 class="text-xl font-bold mb-2 text-slate-800">Object Oriented Programming</h4>
                            <p class="text-slate-600 mb-4">Advanced concepts in OOP and design patterns.</p>
                            <a href="OOP-Tutorial.php" class="view-details text-teal-600 font-semibold hover:text-teal-700 group">View Details <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    
    

    <footer class="bg-slate-100 border-t border-slate-200 py-12 mt-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4 text-teal-500">Zeduca</h3>
                    <p class="text-slate-600">Your journey to knowledge starts here.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-slate-800">Quick Links</h4>
                    <ul>
                        <li class="mb-2"><a href="main-page.php#about" class="text-slate-600 hover:text-slate-900">About Us</a></li>
                        <li class="mb-2"><a href="main-page.php#courses" class="text-slate-600 hover:text-slate-900">Courses</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-slate-800">Contact Us</h4>
                    <ul class="text-slate-600">
                        <li class="mb-2 flex items-center"><i class="fas fa-map-marker-alt mr-2 text-teal-500"></i> Greater Noida, UP, India</li>
                        <li class="mb-2 flex items-center"><i class="fas fa-envelope mr-2 text-teal-500"></i> contact@zeduca.com</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-slate-800">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-slate-500 hover:text-teal-500 transition-colors"><i class="fab fa-facebook-f text-xl"></i></a>
                        <a href="#" class="text-slate-500 hover:text-teal-500 transition-colors"><i class="fab fa-twitter text-xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-200 mt-8 pt-6 text-center text-slate-500">
                <p>&copy; 2025 Zeduca. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            // Mobile menu toggle
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });

            
        });
    </script>
</body>
</html>