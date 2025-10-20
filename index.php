<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Zeduca - Empowering Learners, Inspiring Innovation</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
    
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js" defer></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'zed-teal': '#14b8a6', // Primary Teal
                        'zed-teal-light': '#ccfbf1', // Light Teal
                        'zed-sky': '#38bdf8', // Primary Sky Blue
                        'zed-sky-light': '#e0f2fe', // Light Sky Blue
                        'zed-text': '#0f172a', // Dark Slate (for text)
                        'zed-text-light': '#64748b', // Lighter Slate
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Hero Background Animation */
        @keyframes floatShape {
            0% { transform: translateY(0px) rotate(0deg); opacity: 0.4; }
            50% { transform: translateY(-30px) rotate(180deg); opacity: 0.2; }
            100% { transform: translateY(0px) rotate(360deg); opacity: 0.4; }
        }
        .shape-1 { animation: floatShape 15s ease-in-out infinite; }
        .shape-2 { animation: floatShape 20s ease-in-out infinite reverse; }
        .shape-3 { animation: floatShape 25s ease-in-out infinite; }

        /* Smooth Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #d4d4d4; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #b0b0b0; }
        
        /* Fade-in Animation Classes */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-message {
            animation: fadeIn 0.5s ease-in-out forwards;
        }
        .fade-in { opacity: 0; transition: opacity 0.8s ease-out; }
        .fade-in.is-visible { opacity: 1; }
        
        .fade-in-up { opacity: 0; transform: translateY(30px); transition: opacity 0.7s ease-out, transform 0.7s ease-out; }
        .fade-in-up.is-visible { opacity: 1; transform: translateY(0); }
        
        .fade-in-left { opacity: 0; transform: translateX(-30px); transition: opacity 0.7s ease-out, transform 0.7s ease-out; }
        .fade-in-left.is-visible { opacity: 1; transform: translateX(0); }
        
        .fade-in-right { opacity: 0; transform: translateX(30px); transition: opacity 0.7s ease-out, transform 0.7s ease-out; }
        .fade-in-right.is-visible { opacity: 1; transform: translateX(0); }

        /* Body no-scroll class */
        .body-no-scroll { overflow: hidden; }
    </style>
</head>

<body class="font-poppins text-zed-text bg-white antialiased">

    <header id="navbar" class="sticky top-0 z-50 w-full transition-all duration-300">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            
            <a href="index.php" class="text-2xl font-bold text-teal-600 hover:text-teal-700 transition-colors tracking-tight drop-shadow-sm">Zeduca</a>

            
            <div class="hidden md:flex items-center space-x-8">
                <a href="#home" class="text-zed-text-light font-medium hover:text-zed-teal transition-colors">Home</a>
                <a href="#courses" class="text-zed-text-light font-medium hover:text-zed-teal transition-colors">Courses</a>
                <a href="#features" class="text-zed-text-light font-medium hover:text-zed-teal transition-colors">Features</a>
                <a href="#about" class="text-zed-text-light font-medium hover:text-zed-teal transition-colors">About</a>
                <a href="#contact" class="text-zed-text-light font-medium hover:text-zed-teal transition-colors">Contact</a>
            </div>
            
            <div class="hidden md:flex items-center space-x-3">
                <a href="login.php" class="text-zed-text font-medium px-5 py-2.5 rounded-full hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-zed-sky-light transition-all">Sign In</a>
                <a href="login.php" class="bg-zed-teal text-white font-medium px-5 py-2.5 rounded-full shadow-lg shadow-zed-teal/30 hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-zed-teal transition-all transform hover:-translate-y-0.5 hover:shadow-zed-teal/50">Join Free</a>
            </div>
            
            <button id="menu-toggle" class="md:hidden text-zed-text text-2xl z-50">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
    </header>

    <div id="mobile-menu" class="md:hidden fixed inset-y-0 right-0 h-full w-4/5 max-w-sm bg-white shadow-2xl z-[60] transform translate-x-full transition-transform duration-300 ease-in-out">
        <button id="menu-close" class="absolute top-6 right-6 text-zed-text-light text-2xl hover:text-zed-text">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="flex flex-col space-y-6 pt-24 p-8 h-full overflow-y-auto">
            <a href="#home" class="hover:text-zed-teal text-xl font-medium">Home</a>
            <a href="#courses" class="hover:text-zed-teal text-xl font-medium">Courses</a>
            <a href="#features" class="hover:text-zed-teal text-xl font-medium">Features</a>
            <a href="#about" class="hover:text-zed-teal text-xl font-medium">About</a>
            <a href="#contact" class="hover:text-zed-teal text-xl font-medium">Contact</a>
            
            <hr class="my-6 border-gray-200">

            <div class="flex flex-col space-y-4">
                <a href="login.php" class="bg-zed-teal text-white font-medium px-5 py-2.5 rounded-full shadow-lg shadow-zed-teal/30 hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-zed-teal transition-all transform hover:-translate-y-0.5 hover:shadow-zed-teal/50">Join Free</a>
                 <a href="login.php" class="text-center w-full bg-gray-100 text-zed-text font-medium px-6 py-3 rounded-full text-lg hover:bg-gray-200">Sign In</a>
            </div>
        </div>
    </div>
    
    <div id="menu-overlay" class="md:hidden fixed inset-0 bg-black/50 z-30 opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out"></div>


    <main>

        <section id="home" class="relative min-h-[90vh] lg:min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-zed-sky-light/30 to-zed-teal-light/30">
            <div class="absolute inset-0 z-0">
                <div class="shape-1 absolute top-10 left-10 w-64 h-64 bg-gradient-to-br from-zed-sky to-zed-teal rounded-full filter blur-2xl opacity-40"></div>
                <div class="shape-2 absolute bottom-10 right-10 w-72 h-72 bg-gradient-to-br from-zed-teal to-zed-sky rounded-full filter blur-2xl opacity-40"></div>
                <div class="shape-3 absolute bottom-1/2 left-1/3 w-56 h-56 bg-gradient-to-br from-white to-zed-sky-light rounded-full filter blur-2xl opacity-40"></div>
            </div>
            
            <div class="relative z-10 container mx-auto px-6 text-center">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-zed-text mb-6 fade-in-up" style="transition-delay: 100ms;">
                    Empowering learners.
                    <span class="block text-2xl sm:text-3xl md:text-5xl font-medium text-zed-text-light mt-2">Inspiring innovation.</span>
                </h1>
                
                <form class="max-w-2xl mx-auto mb-8 fade-in-up" style="transition-delay: 300ms;">
                    <div class="relative flex items-center bg-white shadow-lg shadow-gray-200/50 rounded-full p-2 transition-all duration-300 focus-within:ring-2 focus-within:ring-zed-teal">
                        <div class="pl-4 pr-2">
                            <select class="bg-transparent text-zed-text-light font-medium focus:outline-none cursor-pointer text-sm sm:text-base">
                                <option>Courses</option>
                                <option>Topics</option>
                                <option>Instructors</option>
                            </select>
                        </div>
                        <input type="search" placeholder="Search anything to learn..." class="w-full h-12 pl-4 pr-16 bg-transparent text-base sm:text-lg text-zed-text focus:outline-none">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-14 sm:h-14 bg-zed-teal text-white rounded-full text-lg sm:text-xl hover:bg-opacity-90 transition-all">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 fade-in-up" style="transition-delay: 500ms;">
                    <a href="#courses" class="w-full sm:w-auto inline-block bg-zed-teal text-white font-medium px-8 py-3.5 rounded-full shadow-lg shadow-zed-teal/40 hover:bg-opacity-90 transition-all transform hover:-translate-y-1 hover:shadow-xl hover:shadow-zed-teal/40">Explore Courses</a>
                    <a href="#" class="w-full sm:w-auto inline-block bg-white text-zed-text font-medium px-8 py-3.5 rounded-full shadow-lg shadow-gray-200/60 hover:shadow-xl transition-all transform hover:-translate-y-1">Start Learning</a>
                </div>
            </div>
        </section>
<section id="courses" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16 fade-in-up">
            <span class="text-zed-teal font-semibold text-lg">WHY ZEDUCA?</span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-zed-text mt-3">Learn, Build, and Innovate</h2>
            <p class="text-lg text-zed-text-light mt-5">Go beyond theory. Our platform focuses on practical skills, real-world projects, and collaborative learning.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-zed-teal/20 hover:-translate-y-2 fade-in-up hover:border-zed-teal" style="transition-delay: 100ms;">
                <div class="w-24 h-24 bg-gradient-to-br from-zed-sky-light to-zed-teal-light text-zed-teal rounded-full mx-auto flex items-center justify-center mb-6">
                    <lottie-player src="image/animation/STUDENT.json" background="transparent" speed="1" style="width: 90px; height: 90px;" loop autoplay></lottie-player>
                </div>
                <h3 class="text-2xl font-bold text-zed-text mt-4 text-center">Expert-Led Courses</h3>
                <p class="text-zed-text-light mt-2 mb-4 text-center">Master in-demand skills with courses designed by industry professionals.</p>
                <a href="#" class="group font-medium text-zed-teal hover:text-zed-sky block text-center">
                    Learn More 
                    <i class="fas fa-arrow-right ml-1 text-sm transition-transform duration-300 group-hover:translate-x-1"></i>
                </a>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-zed-teal/20 hover:-translate-y-2 fade-in-up hover:border-zed-teal" style="transition-delay: 300ms;">
                <div class="w-24 h-24 bg-gradient-to-br from-zed-sky-light to-zed-teal-light text-zed-teal rounded-full mx-auto flex items-center justify-center mb-6">
                    <lottie-player src="image/animation/Rocket research.json" background="transparent" speed="1" style="width: 90px; height: 90px;" loop autoplay></lottie-player>
                </div>
                <h3 class="text-2xl font-bold text-zed-text mt-4 text-center">Real-World Projects</h3>
                <p class="text-zed-text-light mt-2 mb-4 text-center">Build a portfolio that proves your skills by completing hands-on projects.</p>
                <a href="#" class="group font-medium text-zed-teal hover:text-zed-sky block text-center">
                    See Projects 
                    <i class="fas fa-arrow-right ml-1 text-sm transition-transform duration-300 group-hover:translate-x-1"></i>
                </a>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-zed-teal/20 hover:-translate-y-2 fade-in-up hover:border-zed-teal" style="transition-delay: 500ms;">
                <div class="w-24 h-24 bg-gradient-to-br from-zed-sky-light to-zed-teal-light text-zed-teal rounded-full mx-auto flex items-center justify-center mb-6">
                    <lottie-player src="image/animation/Online Learning.json" background="transparent" speed="1" style="width: 90px; height: 90px;" loop autoplay></lottie-player>
                </div>
                <h3 class="text-2xl font-bold text-zed-text mt-4 text-center">Vibrant Community</h3>
                <p class="text-zed-text-light mt-2 mb-4 text-center">Connect with peers, get help from mentors, and grow your professional network.</p>
                <a href="#" class="group font-medium text-zed-teal hover:text-zed-sky block text-center">
                    Join Community 
                    <i class="fas fa-arrow-right ml-1 text-sm transition-transform duration-300 group-hover:translate-x-1"></i>
                </a>
            </div>
            
        </div>
    </div>
</section>

        <section id="about" class="py-16 lg:py-24 bg-gray-50 overflow-hidden">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="fade-in-left flex items-center justify-center">
                        <div class="relative w-72 h-72 sm:w-96 sm:h-96">
                            <div class="absolute top-0 left-0 sm:left-10 w-48 h-48 sm:w-64 sm:h-64 bg-zed-sky-light rounded-full flex items-center justify-center shadow-lg transition-transform duration-300 hover:scale-105">
                                <i class="fas fa-brain text-zed-sky text-6xl sm:text-8xl opacity-70"></i>
                            </div>
                            <div class="absolute bottom-0 right-0 sm:right-10 w-40 h-40 sm:w-56 sm:h-56 bg-zed-teal-light rounded-full flex items-center justify-center shadow-lg transition-transform duration-300 hover:scale-105">
                                <i class="fas fa-lightbulb text-zed-teal text-5xl sm:text-7xl opacity-70"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="fade-in-right">
                        <span class="text-zed-teal font-semibold text-lg">OUR PHILOSOPHY</span>
                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-zed-text mt-3 mb-8">Future-Ready Learning for Everyone</h2>
                        
                        <div class="space-y-8">
                            <div class="flex items-start space-x-5">
                                <div class="flex-shrink-0 w-16 h-16 bg-zed-sky-light text-zed-sky rounded-2xl flex items-center justify-center text-3xl">
                                    <i class="fa-regular fa-eye"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-zed-text">Our Vision</h3>
                                    <p class="text-lg text-zed-text-light mt-2">To redefine education through technology and innovation, making quality learning accessible and engaging for all.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-5">
                                <div class="flex-shrink-0 w-16 h-16 bg-zed-teal-light text-zed-teal rounded-2xl flex items-center justify-center text-3xl">
                                    <i class="fa-solid fa-bullseye"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-zed-text">Our Mission</h3>
                                    <p class="text-lg text-zed-text-light mt-2">To empower students with the practical skills and critical thinking needed to thrive in a future-ready world.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="py-16 lg:py-24 bg-white overflow-hidden">
            <div class="container mx-auto px-6">
                <div class="lg:grid lg:grid-cols-3 lg:gap-20 items-start">
                    <div class="lg:col-span-1 lg:sticky lg:top-32 h-max mb-12 lg:mb-0 fade-in-left">
                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-zed-text">A Smarter Way to Learn</h2>
                        <p class="text-lg text-zed-text-light mt-5">Our platform is loaded with features designed to personalize your learning path and maximize your potential.</p>
                    </div>
                    
                    <div class="lg:col-span-2 grid grid-cols-1 gap-10">
                        <div class="flex items-start p-6 bg-white border border-gray-100 rounded-2xl shadow-xl shadow-gray-100/50 transition-all duration-300 hover:shadow-2xl hover:shadow-zed-teal/20 hover:-translate-y-2 fade-in-up hover:border-zed-teal">
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-zed-teal to-zed-sky text-white rounded-xl flex items-center justify-center text-2xl">
                                <i class="fa-solid fa-robot"></i>
                            </div>
                            <div class="ml-5">
                                <h3 class="text-2xl font-bold text-zed-text">AI Course Recommendations</h3>
                                <p class="text-zed-text-light mt-2">Our AI analyzes your goals and skills to suggest the perfect courses for you.</p>
                            </div>
                        </div>
                        <div class="flex items-start p-6 bg-white border border-gray-100 rounded-2xl shadow-xl shadow-gray-100/50 transition-all duration-300 hover:shadow-2xl hover:shadow-zed-teal/20 hover:-translate-y-2 fade-in-up hover:border-zed-teal" style="transition-delay: 150ms;">
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-zed-teal to-zed-sky text-white rounded-xl flex items-center justify-center text-2xl">
                                <i class="fa-solid fa-chart-pie"></i>
                            </div>
                            <div class="ml-5">
                                <h3 class="text-2xl font-bold text-zed-text">Personalized Dashboard</h3>
                                <p class="text-zed-text-light mt-2">Your entire learning journey, all in one place. Track courses, projects, and achievements.</p>
                            </div>
                        </div>
                        <div class="flex items-start p-6 bg-white border border-gray-100 rounded-2xl shadow-xl shadow-gray-100/50 transition-all duration-300 hover:shadow-2xl hover:shadow-zed-teal/20 hover:-translate-y-2 fade-in-up hover:border-zed-teal" style="transition-delay: 300ms;">
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-zed-teal to-zed-sky text-white rounded-xl flex items-center justify-center text-2xl">
                                <i class="fa-solid fa-list-check"></i>
                            </div>
                            <div class="ml-5">
                                <h3 class="text-2xl font-bold text-zed-text">Real-time Progress Tracking</h3>
                                <p class="text-zed-text-light mt-2">Instantly see your progress, quiz scores, and next steps to stay motivated.</p>
                            </div>
                        </div>
                        <div class="flex items-start p-6 bg-white border border-gray-100 rounded-2xl shadow-xl shadow-gray-100/50 transition-all duration-300 hover:shadow-2xl hover:shadow-zed-teal/20 hover:-translate-y-2 fade-in-up hover:border-zed-teal" style="transition-delay: 450ms;">
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-zed-teal to-zed-sky text-white rounded-xl flex items-center justify-center text-2xl">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div class="ml-5">
                                <h3 class="text-2xl font-bold text-zed-text">Community & Mentorship</h3>
                                <p class="text-zed-text-light mt-2">Get unstuck with 24/7 support from a global community and expert mentors.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="testimonials" class="py-16 lg:py-24 bg-gradient-to-br from-zed-sky-light/30 to-zed-teal-light/30 overflow-hidden">
            <div class="container mx-auto px-6">
                <div id="counter-section" class="mb-16 sm:mb-20 grid grid-cols-2 md:grid-cols-4 gap-8 text-center fade-in-up">
                    <div>
                        <h3 class="text-4xl sm:text-5xl font-extrabold text-zed-teal" data-target="150000">0</h3>
                        <p class="text-base sm:text-lg text-zed-text-light mt-2">Students Enrolled</p>
                    </div>
                    <div>
                        <h3 class="text-4xl sm:text-5xl font-extrabold text-zed-teal" data-target="1200">0</h3>
                        <p class="text-base sm:text-lg text-zed-text-light mt-2">Courses Available</p>
                    </div>
                    <div>
                        <h3 class="text-4xl sm:text-5xl font-extrabold text-zed-teal" data-target="800">0</h3>
                        <p class="text-base sm:text-lg text-zed-text-light mt-2">Expert Mentors</p>
                    </div>
                    <div>
                        <h3 class="text-4xl sm:text-5xl font-extrabold text-zed-teal" data-target="98">0</h3>
                        <p class="text-base sm:text-lg text-zed-text-light mt-2">Satisfaction Rate (%)</p>
                    </div>
                </div>
                
                <div class="max-w-3xl mx-auto text-center mb-8 fade-in-up" style="transition-delay: 200ms;">
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-zed-text">Loved by Learners Worldwide</h2>
                </div>
                
                <div class="swiper testimonial-slider max-w-3xl mx-auto fade-in-up" style="transition-delay: 400ms;">
                    <div class="swiper-wrapper pb-16">
                        <div class="swiper-slide">
                            <div class="bg-white p-6 sm:p-10 rounded-3xl shadow-2xl shadow-gray-200/50 text-center m-4 border border-transparent hover:border-zed-teal transition-all duration-300">
                                <img src="image/avater.svg" alt="Student Sarah Chen" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full mx-auto mb-6 border-4 border-zed-teal-light">
                                <p class="text-lg sm:text-xl text-zed-text-light italic leading-relaxed">"Zeduca's AI-powered dashboard is a game-changer. It helped me identify my weak spots and suggested the perfect modules to get me job-ready."</p>
                                <h4 class="text-xl font-bold text-zed-text mt-6">Sarah Chen</h4>
                                <span class="text-zed-text-light">Full-Stack Developer</span>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="bg-white p-6 sm:p-10 rounded-3xl shadow-2xl shadow-gray-200/50 text-center m-4 border border-transparent hover:border-zed-teal transition-all duration-300">
                                <img src="image/avater.svg" alt="Student Michael B." class="w-20 h-20 sm:w-24 sm:h-24 rounded-full mx-auto mb-6 border-4 border-zed-teal-light">
                                <p class="text-lg sm:text-xl text-zed-text-light italic leading-relaxed">"The community and mentorship are unmatched. I was never stuck for long, and the project-based learning built my confidence."</p>
                                <h4 class="text-xl font-bold text-zed-text mt-6">Michael B.</h4>
                                <span class="text-zed-text-light">Data Scientist</span>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="bg-white p-6 sm:p-10 rounded-3xl shadow-2xl shadow-gray-200/50 text-center m-4 border border-transparent hover:border-zed-teal transition-all duration-300">
                                <img src="image/avater.svg" alt="Student Emily Rodriguez" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full mx-auto mb-6 border-4 border-zed-teal-light">
                                <p class="text-lg sm:text-xl text-zed-text-light italic leading-relaxed">"I landed my dream job in UI/UX design after completing the Zeduca bootcamp. The portfolio I built was the main talking point in my interviews."</p>
                                <h4 class="text-xl font-bold text-zed-text mt-6">Emily Rodriguez</h4>
                                <span class="text-zed-text-light">UI/UX Designer</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="bg-gradient-to-r from-zed-sky to-zed-teal text-white p-8 sm:p-14 rounded-3xl text-center shadow-2xl shadow-zed-sky/30 relative overflow-hidden fade-in-up">
                    <div class="absolute -top-10 -left-10 w-40 h-40 border-4 border-white/20 rounded-full opacity-50"></div>
                    <div class="absolute -bottom-16 -right-10 w-56 h-56 border-8 border-white/20 rounded-full opacity-50"></div>
                    
                    <div class="relative z-10">
                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-5">Start your journey with Zeduca today!</h2>
                        <p class="text-lg sm:text-xl text-white/90 max-w-2xl mx-auto mb-10">Join thousands of learners who are building their future, one skill at a time. Sign up is free.</p>
                        <a href="#" class="inline-block bg-white text-zed-teal font-bold text-lg px-10 py-4 rounded-full shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
                            Join for Free
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- EDITED: New Footer Section -->
        <footer id="contact" class="pt-16 lg:pt-20 pb-8 bg-gradient-to-t from-gray-100 to-white border-t border-gray-200">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
                    <div class="lg:col-span-2 text-center md:text-left">
                        <a href="index.php" class="text-2xl font-bold text-teal-600 hover:text-teal-700 transition-colors tracking-tight drop-shadow-sm">Zeduca</a>

                        <p class="text-zed-text-light mt-4 max-w-xs mx-auto md:mx-0">Making quality education accessible, engaging, and future-ready for every student.</p>
                        <div class="flex space-x-4 mt-6 justify-center md:justify-start">
                            <a href="#" class="w-10 h-10 bg-gray-200 text-zed-text-light rounded-full flex items-center justify-center transition-all duration-300 hover:bg-zed-teal hover:text-white hover:scale-110"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="w-10 h-10 bg-gray-200 text-zed-text-light rounded-full flex items-center justify-center transition-all duration-300 hover:bg-zed-teal hover:text-white hover:scale-110"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="w-10 h-10 bg-gray-200 text-zed-text-light rounded-full flex items-center justify-center transition-all duration-300 hover:bg-zed-teal hover:text-white hover:scale-110"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="w-10 h-10 bg-gray-200 text-zed-text-light rounded-full flex items-center justify-center transition-all duration-300 hover:bg-zed-teal hover:text-white hover:scale-110"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    
                    <div class="text-center md:text-left">
                        <h4 class="text-lg font-bold text-zed-text mb-4">Explore</h4>
                        <ul class="space-y-3">
                            <li><a href="#courses" class="text-zed-text-light hover:text-zed-teal">Courses</a></li>
                            <li><a href="#features" class="text-zed-text-light hover:text-zed-teal">Features</a></li>
                            <li><a href="#" class="text-zed-text-light hover:text-zed-teal">Mentorship</a></li>
                            <li><a href="#" class="text-zed-text-light hover:text-zed-teal">Blog</a></li>
                        </ul>
                    </div>
                    
                    <div class="text-center md:text-left">
                        <h4 class="text-lg font-bold text-zed-text mb-4">Company</h4>
                        <ul class="space-y-3">
                            <li><a href="#about" class="text-zed-text-light hover:text-zed-teal">About Us</a></li>
                            <li><a href="#" class="text-zed-text-light hover:text-zed-teal">Careers</a></li>
                            <li><a href="#" class="text-zed-text-light hover:text-zed-teal">Privacy Policy</a></li>
                            <li><a href="#" class="text-zed-text-light hover:text-zed-teal">Terms of Service</a></li>
                        </ul>
                    </div>
                    
                    <div class="lg:col-span-1 text-center md:text-left">
                        <h4 class="text-lg font-bold text-zed-text mb-4">Contact Us</h4>
                        <p class="text-zed-text-light mb-4">Have a question? We'd love to hear from you.</p>
                        <div id="formContainer">
                           <a href="mailto:contactzeduca@gmail.com" 
                               class="inline-block w-full max-w-xs mx-auto md:mx-0 bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:from-teal-600 hover:to-emerald-600 transition-all duration-300 ease-in-out transform hover:-translate-y-1 flex items-center justify-center space-x-2">
                                <i class="fas fa-envelope"></i>
                                <span>Send us an Email</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-300 mt-12 pt-6 text-center text-zed-text-light">
                    &copy; <span id="current-year"></span> Zeduca. All Rights Reserved.
                </div>
            </div>
        </footer>

    </main>

    <!-- Chatbase Script -->
    <script>
        (function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="_QZKHSxdPNo1JVYq507wB";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
    </script>
    
    <!-- Custom Page JavaScript -->
    <script src="js/index.js"> </script>
</body>
</html>

