<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Programming Languages - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .prep-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .prep-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(13, 148, 136, 0.1);
            border-color: #14b8a6; /* teal-500 */
        }
        .card-button .fa-arrow-right {
            transition: transform 0.3s ease;
        }
        .prep-card:hover .card-button .fa-arrow-right {
            transform: translateX(4px);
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
                <a href="dsa.php" class="text-teal-500 hover:text-teal-600 mb-4 inline-block font-semibold transition-transform hover:-translate-x-1"><i class="fas fa-arrow-left mr-2"></i> Back to DSA Hub</a>
                <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-500 to-cyan-500">Programming Language Guides</h1>
                <p class="text-lg text-slate-500 mt-2">Explore foundational and modern languages to build your coding skills.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="prep-card bg-white rounded-xl shadow-lg border border-slate-200/80 p-8 flex flex-col text-center items-center justify-between min-h-[300px]">
                    <div>
                        <div class="bg-teal-100 text-teal-600 rounded-full h-16 w-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-c text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-4">C Language</h2>
                        <p class="text-slate-600 mb-6">The foundational procedural language, essential for understanding systems programming and memory management.</p>
                    </div>
                    <a href="C-lang.html" class="card-button inline-flex items-center group bg-teal-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-teal-600 transition-colors">
                        Explore C <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="prep-card bg-white rounded-xl shadow-lg border border-slate-200/80 p-8 flex flex-col text-center items-center justify-between min-h-[300px]">
                     <div>
                        <div class="bg-teal-100 text-teal-600 rounded-full h-16 w-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-c-plus-plus text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-4">C++</h2>
                        <p class="text-slate-600 mb-6">An extension of C with object-oriented features, widely used in game development and high-performance computing.</p>
                    </div>
                    <a href="c++-programming.html" class="card-button inline-flex items-center group bg-teal-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-teal-600 transition-colors">
                        Explore C++ <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="prep-card bg-white rounded-xl shadow-lg border border-slate-200/80 p-8 flex flex-col text-center items-center justify-between min-h-[300px]">
                     <div>
                        <div class="bg-teal-100 text-teal-600 rounded-full h-16 w-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-java text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-4">Java</h2>
                        <p class="text-slate-600 mb-6">A versatile, class-based, object-oriented language known for its "write once, run anywhere" philosophy.</p>
                    </div>
                    <a href="java.html" class="card-button inline-flex items-center group bg-teal-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-teal-600 transition-colors">
                        Explore Java <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="prep-card bg-white rounded-xl shadow-lg border border-slate-200/80 p-8 flex flex-col text-center items-center justify-between min-h-[300px]">
                     <div>
                        <div class="bg-teal-100 text-teal-600 rounded-full h-16 w-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-python text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-4">Python</h2>
                        <p class="text-slate-600 mb-6">A high-level language praised for its simple syntax, perfect for web development, data science, and automation.</p>
                    </div>
                    <a href="#" class="card-button inline-flex items-center group bg-teal-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-teal-600 transition-colors">
                        Explore Python <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="prep-card bg-white rounded-xl shadow-lg border border-slate-200/80 p-8 flex flex-col text-center items-center justify-between min-h-[300px]">
                     <div>
                        <div class="bg-teal-100 text-teal-600 rounded-full h-16 w-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-js-square text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-4">JavaScript</h2>
                        <p class="text-slate-600 mb-6">The core language of the web, enabling interactive and dynamic content on websites and applications.</p>
                    </div>
                    <a href="#" class="card-button inline-flex items-center group bg-teal-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-teal-600 transition-colors">
                        Explore JavaScript <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="prep-card bg-white rounded-xl shadow-lg border border-slate-200/80 p-8 flex flex-col text-center items-center justify-between min-h-[300px]">
                    <div>
                         <div class="bg-slate-200 text-slate-500 rounded-full h-16 w-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-ellipsis-h text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-4">And More...</h2>
                        <p class="text-slate-600 mb-6">Discover guides for other languages like Go, Rust, and Swift coming soon to our platform.</p>
                    </div>
                    <a href="#" class="inline-block bg-slate-400 text-white px-8 py-3 rounded-full font-semibold cursor-not-allowed">Coming Soon</a>
                </div>

            </div>
        </div>
    </main>
    
    

    <footer class="bg-slate-100 border-t border-slate-200 py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4 text-teal-500">Zeduca</h3>
                    <p class="text-slate-600">Your journey to knowledge starts here. We are committed to providing the best learning experience.</p>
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
                        <li class="mb-2 flex items-center"><i class="fas fa-phone mr-2 text-teal-500"></i> +91 123 456 7890</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-slate-800">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-slate-500 hover:text-teal-500 transition-colors"><i class="fab fa-facebook-f text-xl"></i></a>
                        <a href="#" class="text-slate-500 hover:text-teal-500 transition-colors"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-slate-500 hover:text-teal-500 transition-colors"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="#" class="text-slate-500 hover:text-teal-500 transition-colors"><i class="fab fa-linkedin-in text-xl"></i></a>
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
            // --- Mobile menu toggle ---
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }

            
        });
    </script>
</body>
</html>