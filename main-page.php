<?php
session_start();
require_once 'php/db_connect.php'; 
// Assuming $pdo is available for database interaction, if needed later for dynamic courses
// For this example, we'll focus on the frontend logic.

// Dummy data for example purposes (replace with actual DB query if you implement dynamic users)
$user_name = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zeduca - Learn, Grow, Succeed</title>
    <link rel="icon" type="image/svg" href="image/al.svg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/main-page.css" /> 
    
    <style>
    /* Custom styles to override or enhance the new Tailwind theme */
    body {
        font-family: 'Poppins', sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Hero section specific styles for the light theme */
    .hero-container {
        background-color: #f8fafc; /* slate-50 */
        overflow: hidden;
        position: relative;
    }

    /* --- GLOBAL COLOR DEFINITIONS (Teal Scheme) --- */
    :root {
        --zeduca-teal: #00bcd4; 
        --zeduca-teal-dark: #0097a7;
        --zeduca-gray-icon-bg: #e0f7fa; 
        
        /* NEW PRIMARY COLOR: #14b8a6 (teal-500) */
        --teal-500: #14b8a6;
        --teal-700: #0d9488;
        --teal-100: #ccfbf1;
    }

    /* Custom primary color utility (Teal) */
    .primary-text {
        color: var(--teal-500); 
    }
    .primary-bg {
        background-color: var(--teal-500); 
    }
    .primary-hover:hover {
        background-color: var(--teal-700); 
    }
    
    .gradient-text {
        background-image: linear-gradient(to right, var(--teal-700), var(--teal-500)); 
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
    }

    /* Feature Card Styling */
    .feature-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        background-color: white; 
        padding: 2rem;
        border-radius: 1rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease-in-out;
        border-top: 5px solid transparent; 
    }

    .feature-card:hover {
        transform: translateY(-5px) scale(1.05); 
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1), 0 10px 30px rgba(0, 0, 0, 0.15); 
        border-top-color: var(--teal-500);
    }
    
    /* Custom Icon Circle */
    .icon-circle-custom {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 6rem;
        height: 6rem;
        border-radius: 50%;
        margin-bottom: 1.5rem;
        background-color: var(--zeduca-gray-icon-bg); 
        color: var(--zeduca-teal); 
        border: 2px solid var(--zeduca-teal); 
        transition: all 0.3s ease-in-out;
    }

    .feature-card:hover .icon-circle-custom {
        background-color: var(--zeduca-teal); 
        color: white; 
        box-shadow: 0 0 0 5px rgba(0, 189, 212, 0.3); 
    }

    /* CTA button style */
    .cta-button {
        /* ... existing styles ... */
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.75rem;
        border-radius: 9999px;
        font-weight: 600;
        color: white;
        background-image: linear-gradient(to right, var(--teal-700), var(--teal-500)); 
        box-shadow: 0 10px 15px -3px rgba(20, 184, 166, 0.5), 0 4px 6px -2px rgba(20, 184, 166, 0.25);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .cta-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 20px -5px rgba(20, 184, 166, 0.7);
    }
    /* ... (rest of cta-button styles) ... */

    /* Course Card for light theme */
    .course-card {
        background-color: white;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .course-card-image {
        transition: transform 0.5s ease;
    }
    .course-card:hover .course-card-image {
        transform: scale(1.05);
    }
    .learn-more-link {
        color: var(--teal-500); 
        transition: all 0.3s;
    }
    .learn-more-link:hover {
        color: var(--teal-700); 
    }
    .arrow-icon {
        transition: transform 0.3s;
    }
    .learn-more-link:hover .arrow-icon {
        transform: translateX(4px);
    }

    /* To-do List Container */
    .task-container {
        background-color: white;
        border-radius: 1rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        padding: 2rem;
    }
    
    /* Footer */
    .footer-bg {
        background-color: #1e293b; /* slate-800 for contrast, keeping a dark footer */
    }
    
    /* Back-to-Top button position */
    #back-to-top {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s;
    }
    #back-to-top.visible {
        opacity: 1;
        visibility: visible;
    }

    /* Custom Scrollbar for To-Do List */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #94a3b8; /* slate-400 */
        border-radius: 3px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background-color: #f1f5f9; /* slate-100 */
    }
    
    /* Custom style for the to-do list items */
    .todo-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        background-color: #f8fafc; /* slate-50 */
        border: 1px solid #e2e8f0; /* slate-200 */
        transition: all 0.3s;
    }
    .todo-item:hover {
        background-color: #f0f8ff; /* Lightest blue on hover */
    }
    .todo-item.completed .todo-text {
        text-decoration: line-through;
        color: #94a3b8; /* slate-400 */
    }
    .delete-btn {
        color: #ef4444; /* red-500 */
        opacity: 0.7;
        transition: opacity 0.2s;
    }
    .delete-btn:hover {
        opacity: 1;
        color: #dc2626; /* red-600 */
    }

    /* ================================================= */
    /* ======== MOBILE AND RESPONSIVE STYLING ======== */
    /* ================================================= */

    /* Ensure good spacing on small screens */
    .container {
        padding-left: 1rem; /* p-4 equivalent */
        padding-right: 1rem; /* p-4 equivalent */
    }
    

    /* Hero Section Adjustments */
    @media (max-width: 767px) {
        .hero-container {
            padding-top: 5rem; /* More compact top padding */
            padding-bottom: 5rem;
        }

        .hero-content h1 {
            font-size: 2.5rem; /* Smaller H1 for mobile */
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1rem; /* Smaller body text */
        }
        
        .hero-content .cta-button {
            padding: 0.6rem 1.5rem; /* Smaller CTA button */
            font-size: 0.9rem;
        }

        /* Hide large desktop background elements if they cause issues */
        .decorative-blob {
            display: none;
        }
        .particles-bg {
            display: none;
        }

        .floating-image {
            max-width: 80%; /* Ensure the image doesn't stretch too wide */
            margin-top: 2rem; /* Add some separation */
        }
        
        /* Center text on mobile (Tailwind already mostly handles this with text-center) */
        .text-center.lg\:text-left {
            text-align: center;
        }
    }

    /* Feature Card Adjustments */
    @media (max-width: 767px) {
        .feature-card {
            padding: 1.5rem; /* Slightly smaller padding */
        }
    }

    /* About Section Image Adjustments */
    @media (max-width: 1023px) { /* Up to large screens */
        .about-section-bg .image-frame {
            margin-bottom: 2rem;
        }
        .about-section-bg .lg\:w-1\/2 {
            width: 100%;
        }
    }

    /* Stats Grid Adjustments */
    @media (max-width: 639px) { /* Up to small screens (sm) */
        .about-section-bg .grid-cols-3 {
            grid-template-columns: repeat(1, minmax(0, 1fr)); /* Stack stats vertically */
            gap: 0.5rem;
            border-bottom: 1px solid #e2e8f0; /* Separator for stacked items */
        }
        .stat-item {
            padding: 0.75rem 0;
            border: none !important; /* Remove vertical separators on mobile */
        }
        .stat-item:not(:last-child) {
            border-bottom: 1px solid #e2e8f0 !important;
        }
    }

    /* To-Do List Adjustments */
    @media (max-width: 767px) {
        .task-container {
            padding: 1.5rem;
        }
        .task-container .flex.gap-2 {
            flex-direction: column; /* Stack input and button */
            gap: 0.75rem;
        }
        #add-todo-btn {
            width: 100%; /* Full width button */
        }
        .todo-item .todo-text {
            font-size: 1rem;
        }
        .todo-item {
            padding: 0.5rem 0.75rem;
        }
        #welcome-corner-message {
            position: static; /* Move to flow */
            text-align: center;
            margin-bottom: 1rem;
        }
    }

    /* Footer Adjustments */
    @media (max-width: 767px) {
        .footer-bg .grid-cols-1 > div {
            margin-bottom: 2rem; /* Add spacing between stacked columns */
        }
        .footer-bg form.flex {
            max-width: 100%;
        }
    }

    </style>
</head>

<script>
// Chatbase script remains the same
(function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="_QZKHSxdPNo1JVYq507wB";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
</script>

<body class="bg-gray-50 text-gray-800">

    <?php include 'header.php'; // Ensure header.php is also responsive ?>

    <main>
        
        <section id="home" class="hero-container py-20 lg:py-32">

            <div class="decorative-blob blob-1"></div>
            <div class="decorative-blob blob-2"></div>
            <div class="particles-bg">
                <div class="particle" style="width: 2px; height: 2px; left: 10%; animation-duration: 12s;"></div>
                <div class="particle" style="width: 3px; height: 3px; left: 25%; animation-duration: 8s; animation-delay: 2s;"></div>
                <div class="particle" style="width: 1px; height: 1px; left: 50%; animation-duration: 15s; animation-delay: 5s;"></div>
                <div class="particle" style="width: 2px; height: 2px; left: 75%; animation-duration: 9s; animation-delay: 1s;"></div>
                <div class="particle" style="width: 3px; height: 3px; left: 90%; animation-duration: 7s; animation-delay: 4s;"></div>
            </div>

            <div class="hero-content container mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-12">
                    
                    <div class="text-center lg:text-left">
                        <span class="primary-text font-bold tracking-widest uppercase animate-fade-in-up" style="animation-delay: 100ms;">Start Your Journey</span>
                        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 leading-tight my-4 animate-fade-in-up" style="animation-delay: 300ms;">
                            Learn with <span class="typing-effect gradient-text">Zeduca</span>
                        </h1>
                        <p class="text-lg md:text-xl text-gray-600 max-w-lg mx-auto lg:mx-0 mb-8 animate-fade-in-up" style="animation-delay: 500ms;">
                            Explore our expert-led courses designed for the modern learner. Gain in-demand skills at your own pace, anytime, anywhere.
                        </p>
                        <div class="animate-fade-in-up" style="animation-delay: 700ms;">
                            <a href="#courses" class="cta-button">
                                <span>Explore Courses</span>
                                <i class="fas fa-arrow-right icon"></i>
                            </a>
                        </div>
                    </div>

                    <div class="hidden lg:flex justify-center animate-fade-in-up" style="animation-delay: 400ms;">
                        <img src="image/a1.png" alt="A student engaged in online learning" class="floating-image w-full max-w-md">
                    </div>

                </div>
            </div>
        </section>


        <section id="features" class="py-16 md:py-20 bg-white">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-2 text-gray-900">Why Choose Zeduca?</h2>
                <p class="text-md md:text-lg text-gray-600 mb-10 md:mb-12">We provide the best tools for your learning journey.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12">
                    <div class="feature-card animate-on-scroll">
                        <div class="icon-circle-custom">
                            <i class="fas fa-user-tie text-3xl"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-2 text-gray-900">Skilled Instructors</h3>
                        <p class="text-gray-600">Learn from industry experts who are passionate about teaching.</p>
                    </div>

                    <div class="feature-card animate-on-scroll" style="transition-delay: 200ms;">
                        <div class="icon-circle-custom">
                            <i class="fas fa-laptop-code text-3xl"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-2 text-gray-900">Online Classes</h3>
                        <p class="text-gray-600">Access your courses from anywhere in the world.</p>
                    </div>

                    <div class="feature-card animate-on-scroll" style="transition-delay: 400ms;">
                        <div class="icon-circle-custom">
                            <i class="fas fa-infinity text-3xl"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-2 text-gray-900">Lifetime Access</h3>
                        <p class="text-gray-600">Get unlimited access to your courses for a lifetime.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="about-section-bg py-16 md:py-24 relative overflow-hidden">
    <div class="decorative-blob blob-about-1 hidden lg:block"></div>
    <div class="decorative-blob blob-about-2 hidden lg:block"></div>

    <div class="container mx-auto px-6 relative z-10 max-w-7xl">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
            
            <div class="lg:w-1/2 w-full animate-fade-in-right">
                <div class="image-frame p-4 bg-white rounded-xl shadow-xl transition duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-2xl">
                    <img src="image/a2.png" alt="Zeduca Team collaborating" class="about-image w-full rounded-lg object-cover">
                </div>
            </div>
            
            <div class="lg:w-1/2 animate-fade-in-left" style="animation-delay: 200ms;">
                <h2 class="text-3xl md:text-4xl font-bold mb-3 text-gray-900 leading-tight">
                    Pioneering the <span class="gradient-text">Future of Education</span>
                </h2>
                <div class="w-16 h-1 primary-bg mb-8 rounded-full"></div>
                
                <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                    At Zeduca, we are dedicated to providing high-quality, accessible online education. Our mission is to empower learners worldwide by connecting them with <span class="teal-text font-semibold">industry-leading experts</span> and cutting-edge course material.
                </p>
                
                <ul class="space-y-3 mb-10">
                    <li class="flex items-center text-gray-700 p-2 rounded-lg transition duration-300 transform hover:translate-x-1 hover:shadow-sm">
                        <i class="fas fa-check-circle fa-lg primary-text mr-3 flex-shrink-0"></i>
                        <span>Expert-Led Courses</span>
                    </li>
                    <li class="flex items-center text-gray-700 p-2 rounded-lg transition duration-300 transform hover:translate-x-1 hover:shadow-sm">
                        <i class="fas fa-check-circle fa-lg primary-text mr-3 flex-shrink-0"></i>
                        <span>Flexible Learning</span>
                    </li>
                    <li class="flex items-center text-gray-700 p-2 rounded-lg transition duration-300 transform hover:translate-x-1 hover:shadow-sm">
                        <i class="fas fa-check-circle fa-lg primary-text mr-3 flex-shrink-0"></i>
                        <span>Career Growth</span>
                    </li>
                </ul>
                
                <div class="grid grid-cols-3 sm:grid-cols-3 gap-4 p-6 bg-white border border-gray-200 rounded-xl shadow-inner">
                    <div class="stat-item text-center">
                        <span class="text-3xl md:text-4xl font-extrabold primary-text stat-number" data-target="150">0</span><span class="text-2xl primary-text">+</span>
                        <p class="stat-label text-gray-500 text-sm mt-1 uppercase tracking-wider">Courses</p>
                    </div>
                    <div class="stat-item text-center border-l border-r border-gray-200">
                        <span class="text-3xl md:text-4xl font-extrabold primary-text stat-number" data-target="25000">0</span><span class="text-2xl primary-text">+</span>
                        <p class="stat-label text-gray-500 text-sm mt-1 uppercase tracking-wider">Students</p>
                    </div>
                    <div class="stat-item text-center">
                        <span class="text-3xl md:text-4xl font-extrabold primary-text stat-number" data-target="50">0</span><span class="text-2xl primary-text">+</span>
                        <p class="stat-label text-gray-500 text-sm mt-1 uppercase tracking-wider">Instructors</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <section id="progress-tracker" class="py-16 md:py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-8">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Manage Your Day</h2>
                    <p class="text-md md:text-lg text-gray-600 mt-2">Use this simple to-do list to keep track of your tasks.</p>
                </div>
                
                <div class="flex justify-center">
                    <div class="task-container relative w-full md:w-2/3 lg:w-1/2 xl:w-1/2">
                        
                        <?php if ($user_name): ?>
                            <div id="welcome-corner-message" class="absolute top-5 right-6 text-sm text-gray-400">
                                Welcome, **<?php echo $user_name; ?>**!
                            </div>
                        <?php endif; ?>

                        <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-list-check mr-3 primary-text"></i>Daily To-Do List
                        </h3>
                        <div class="flex gap-2 mb-4">
                            <input type="text" id="todo-input" placeholder="Add a personal task..." class="flex-grow bg-gray-100 text-gray-800 rounded-lg px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                            <button id="add-todo-btn" class="primary-bg text-white px-5 py-3 rounded-lg primary-hover transition-colors font-semibold shadow-md hover:shadow-lg">Add</button>
                        </div>
                        <div id="todo-list" class="space-y-3 mt-6 max-h-80 overflow-y-auto pr-2 custom-scrollbar">
                            <p id="todo-empty-state" class="text-gray-400 text-center py-4">Your to-do list is empty! Start adding tasks.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="courses" class="py-16 md:py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12 md:mb-16">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900">Our Popular Courses</h2>
                    <p class="text-md md:text-lg text-gray-600 mt-2">Explore our wide range of courses tailored for your success.</p>
                </div>
                
                <div class="mb-12 md:mb-16">
                    <h3 class="category-title text-2xl md:text-3xl font-bold text-center mb-8 md:mb-12 text-gray-800 border-b-2 border-teal-200 pb-4 inline-block">Academic Courses</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        <div class="course-card animate-on-scroll">
                            <div class="overflow-hidden">
                                <img src="image/1.jpg" alt="1st Year" class="w-full h-40 md:h-48 object-cover course-card-image">
                            </div>
                            <div class="p-4 md:p-6">
                                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Level I</h4>
                                <p class="text-gray-600 mb-4 text-sm md:text-base">Foundation courses covering Semesters I & II.</p>
                                <a href="level-1.php" class="learn-more-link font-semibold text-sm md:text-base">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
                            </div>
                        </div>
                        <div class="course-card animate-on-scroll" style="transition-delay: 100ms;">
                            <div class="overflow-hidden"><img src="image/2.jpg" alt="2nd Year" class="w-full h-40 md:h-48 object-cover course-card-image"></div>
                            <div class="p-4 md:p-6">
                                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Level II</h4>
                                <p class="text-gray-600 mb-4 text-sm md:text-base">Intermediate topics from Semesters III & IV.</p>
                                <a href="level-2.php" class="learn-more-link font-semibold text-sm md:text-base">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
                            </div>
                        </div>
                        <div class="course-card animate-on-scroll" style="transition-delay: 200ms;">
                            <div class="overflow-hidden"><img src="image/3.jpg" alt="3rd Year" class="w-full h-40 md:h-48 object-cover course-card-image"></div>
                            <div class="p-4 md:p-6">
                                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Level III</h4>
                                <p class="text-gray-600 mb-4 text-sm md:text-base">Advanced subjects for Semesters V & VI.</p>
                                <a href="level-3.php" class="learn-more-link font-semibold text-sm md:text-base">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
                            </div>
                        </div>
                        <div class="course-card animate-on-scroll" style="transition-delay: 300ms;">
                            <div class="overflow-hidden"><img src="image/4.jpg" alt="4th Year" class="w-full h-40 md:h-48 object-cover course-card-image"></div>
                            <div class="p-4 md:p-6">
                                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Level IV</h4>
                                <p class="text-gray-600 mb-4 text-sm md:text-base">Final projects and prep for Semesters VII & VIII.</p>
                                <a href="level-4.php" class="learn-more-link font-semibold text-sm md:text-base">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container mx-auto px-6">
    <!-- Category Title - Centered by parent's text-center class -->
    <h3 class="category-title text-2xl md:text-3xl font-bold mb-8 md:mb-12 text-gray-800 border-b-2 border-teal-200 pb-4 inline-block">Placement Preparation</h3>
    
    <!-- Course Cards Grid - Now uses xl:grid-cols-4 -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <div class="course-card animate-on-scroll shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-300">
            <div class="overflow-hidden"><img src="image/p1.png" alt="Computer Network" class="w-full h-40 md:h-48 object-cover course-card-image transition-transform duration-300 hover:scale-105"></div>
            <div class="p-4 md:p-6 text-left">
                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Computer Networks</h4>
                <p class="text-gray-600 mb-4 text-sm md:text-base">Master the fundamentals of networking and protocols.</p>
                <a href="CN-view.php" class="learn-more-link font-semibold text-sm md:text-base text-teal-600 hover:text-teal-800 transition-colors">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
            </div>
        </div>
        <div class="course-card animate-on-scroll shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-300" style="transition-delay: 100ms;">
            <div class="overflow-hidden"><img src="image/p2.png" alt="Operating System" class="w-full h-40 md:h-48 object-cover course-card-image transition-transform duration-300 hover:scale-105"></div>
            <div class="p-4 md:p-6 text-left">
                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Operating System</h4>
                <p class="text-gray-600 mb-4 text-sm md:text-base">Understand the core concepts behind modern OS.</p>
                <a href="operatingSystem-view.php" class="learn-more-link font-semibold text-sm md:text-base text-teal-600 hover:text-teal-800 transition-colors">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
            </div>
        </div>
        <div class="course-card animate-on-scroll shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-300" style="transition-delay: 200ms;">
            <div class="overflow-hidden"><img src="image/p3.png" alt="DBMS" class="w-full h-40 md:h-48 object-cover course-card-image transition-transform duration-300 hover:scale-105"></div>
            <div class="p-4 md:p-6 text-left">
                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">DBMS</h4>
                <p class="text-gray-600 mb-4 text-sm md:text-base">Learn to manage and query databases effectively.</p>
                <a href="dbms-view.php" class="learn-more-link font-semibold text-sm md:text-base text-teal-600 hover:text-teal-800 transition-colors">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
            </div>
        </div>
        <div class="course-card animate-on-scroll shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-300" style="transition-delay: 300ms;">
            <div class="overflow-hidden"><img src="image/p4.png" alt="DSA" class="w-full h-40 md:h-48 object-cover course-card-image transition-transform duration-300 hover:scale-105"></div>
            <div class="p-4 md:p-6 text-left">
                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Data Structures & Algo</h4>
                <p class="text-gray-600 mb-4 text-sm md:text-base">Crack coding interviews with strong DSA skills.</p>
                <a href="DSA.php" class="learn-more-link font-semibold text-sm md:text-base text-teal-600 hover:text-teal-800 transition-colors">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
            </div>
        </div>
        <div class="course-card animate-on-scroll shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-300" style="transition-delay: 400ms;">
            <div class="overflow-hidden"><img src="image/p5.png" alt="OOP" class="w-full h-40 md:h-48 object-cover course-card-image transition-transform duration-300 hover:scale-105"></div>
            <div class="p-4 md:p-6 text-left">
                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Object Oriented Programming</h4>
                <p class="text-gray-600 mb-4 text-sm md:text-base">Crack coding interviews with strong OOP's skills.</p>
                <a href="oop-view.php" class="learn-more-link font-semibold text-sm md:text-base text-teal-600 hover:text-teal-800 transition-colors">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
            </div>
        </div>
        <div class="course-card animate-on-scroll shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-300" style="transition-delay: 500ms;">
            <div class="overflow-hidden"><img src="image/at.jpg" alt="Aptitude" class="w-full h-40 md:h-48 object-cover course-card-image transition-transform duration-300 hover:scale-105"></div>
            <div class="p-4 md:p-6 text-left">
                <h4 class="text-lg md:text-xl font-bold mb-2 text-gray-900">Aptitude</h4>
                <p class="text-gray-600 mb-4 text-sm md:text-base">Boost your problem-solving skills.</p>
                <a href="aptitude-toturial.php" class="learn-more-link font-semibold text-sm md:text-base text-teal-600 hover:text-teal-800 transition-colors">Learn More <i class="fas fa-arrow-right ml-1 arrow-icon"></i></a>
            </div>
        </div>
    </div>
</div>

            </div>
        </section>
    
        <section id="cta-teal" class="py-16 md:py-20 bg-sky-50">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-4 text-gray-900">Ready to Elevate Your Skills?</h2>
                <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                    Join thousands of successful students and gain in-demand certifications today. Choose your path to success!
                </p>
               <div class="animate-fade-in-up" style="animation-delay: 100ms;">
    <a href="#courses" class="
        inline-flex items-center justify-center 
        bg-gradient-to-r from-teal-500 to-emerald-500 
        text-white font-bold text-lg 
        py-3 px-8 rounded-full 
        shadow-lg shadow-teal-500/40 
        hover:from-teal-600 hover:to-emerald-600 
        hover:shadow-xl hover:shadow-teal-600/50 
        transform hover:scale-105 
        transition-all duration-300 ease-in-out 
        focus:outline-none focus:ring-4 focus:ring-teal-300 focus:ring-opacity-75
    ">
        <span>Start Learning Now!</span>
        <svg class="ml-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
        </svg>
    </a>
</div>
            </div>
        </section>

    </main>

    <a href="#home" id="back-to-top" class="primary-bg text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg primary-hover transition-all">
        <i class="fas fa-arrow-up text-xl"></i>
    </a>

    <footer id="contact" class="bg-white py-12 md:py-16 text-gray-700 shadow-xl">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 md:gap-16">
            
            <!-- Column 1: Brand & Newsletter -->
            <div>
                <h3 class="text-2xl font-extrabold mb-4 text-gray-900 tracking-wide drop-shadow-sm">Zeduca</h3>
                <p class="text-gray-600 mb-6 text-sm md:text-base leading-relaxed">Your journey to knowledge starts here. We are committed to providing the best learning experience.</p>
                
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Stay Updated</h4>
                <p class="text-zed-text-light mb-4">Have a question? We'd love to hear from you.</p>
                        <div id="formContainer">
                           <a href="mailto:contactzeduca@gmail.com" 
                               class="inline-block w-full max-w-xs mx-auto md:mx-0 bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:from-teal-600 hover:to-emerald-600 transition-all duration-300 ease-in-out transform hover:-translate-y-1 flex items-center justify-center space-x-2">
                                <i class="fas fa-envelope"></i>
                                <span>Send us an Email</span>
                            </a>
                        </div>
            </div>
            
            <!-- Column 2: Quick Links -->
            <div>
                <h4 class="text-xl font-semibold text-gray-800 mb-5 border-b border-teal-500/30 pb-2">Quick Links</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="#about" class="text-gray-600 hover:text-teal-500 transition-colors duration-200 hover:ml-1 block">About Us</a></li>
                    <li><a href="#courses" class="text-gray-600 hover:text-teal-500 transition-colors duration-200 hover:ml-1 block">Courses</a></li>
                    <li><a href="#" class="text-gray-600 hover:text-teal-500 transition-colors duration-200 hover:ml-1 block">Privacy Policy</a></li>
                    <li><a href="#" class="text-gray-600 hover:text-teal-500 transition-colors duration-200 hover:ml-1 block">Terms of Service</a></li>
                    <!-- <li><a href="feedback.html" class="text-gray-600 hover:text-teal-500 transition-colors duration-200 hover:ml-1 block">Feedback</a></li> -->
                </ul>
            </div>
            
            <!-- Column 3: Contact Us -->
            <div>
                <h4 class="text-xl font-semibold text-gray-800 mb-5 border-b border-teal-500/30 pb-2">Contact Us</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start">
                        <!-- Converted icon to SVG and styled it with text-teal-500 -->
                        <svg class="w-5 h-5 mt-1 mr-3 text-teal-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <a href="https://maps.google.com/?q=Knowledge+Park+3,+Greater+Noida" target="_blank" class="text-gray-600 hover:text-gray-900 transition-colors">Knowledge Park 3, Greater Noida, 201310</a>
                    </li>
                    <li class="flex items-center">
                         <!-- Converted icon to SVG and styled it with text-teal-500 -->
                        <svg class="w-5 h-5 mr-3 text-teal-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <a href="mailto:contactzeduca@gmail.com" class="text-gray-600 hover:text-gray-900 transition-colors">contactzeduca@gmail.com</a>
                    </li>
                </ul>
            </div>
            
            <!-- Column 4: Connect & Logo -->
            <div>
                <h4 class="text-xl font-semibold text-gray-800 mb-5 border-b border-teal-500/30 pb-2">Connect</h4>
                <div class="flex space-x-3 mb-6">
                    <!-- Social Icons with circular, hover-to-teal effect -->
                    <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 text-gray-600 hover:text-white hover:bg-teal-500 transition-all duration-300 transform hover:scale-110" aria-label="Facebook">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24h11.459v-9.294h-3.14V11.16h3.14V8.406c0-3.116 1.89-4.816 4.672-4.816 1.332 0 2.477.1 2.813.145v3.25l-1.928.001c-1.507 0-1.8.718-1.8 1.777v2.333h3.587l-.467 3.548h-3.12V24h6.116c.732 0 1.325-.593 1.325-1.325V1.325C24 .593 23.407 0 22.675 0z"/></svg>
                    </a>
                    <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 text-gray-600 hover:text-white hover:bg-teal-500 transition-all duration-300 transform hover:scale-110" aria-label="Twitter">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.795-1.574 2.164-2.722-.951.564-2.005.974-3.127 1.195-.899-.957-2.188-1.554-3.6-1.554-2.71 0-4.91 2.2-4.91 4.91 0 .385.044.758.128 1.114-4.085-.205-7.71-2.162-10.134-5.148-.423.725-.667 1.572-.667 2.476 0 1.7.868 3.197 2.188 4.072-.806-.025-1.568-.246-2.23-.615v.06c0 2.376 1.692 4.358 3.931 4.815-.412.112-.847.171-1.284.171-.313 0-.616-.031-.912-.087.625 1.947 2.438 3.364 4.58 3.403-1.68 1.32-3.804 2.107-6.102 2.107-.397 0-.79-.023-1.18-.069 2.17 1.397 4.767 2.213 7.545 2.213 9.058 0 14.01-7.502 14.01-14.01 0-.174-.004-.347-.012-.519.96-.694 1.79-1.564 2.455-2.553z"/></svg>
                    </a>
                    <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 text-gray-600 hover:text-white hover:bg-teal-500 transition-all duration-300 transform hover:scale-110" aria-label="Instagram">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.772 1.912 4.974 4.316.202 2.404.202 3.012.202 8.016 0 5.005-.001 5.613-.202 8.017-.202 2.403-1.722 4.167-4.974 4.316-1.266.06-1.646.075-4.85.075-3.204 0-3.584-.015-4.85-.075-3.252-.149-4.772-1.912-4.974-4.316-.202-2.404-.202-3.012-.202-8.017 0-5.004.001-5.613.202-8.016.202-2.404 1.722-4.167 4.974-4.316 1.266-.06 1.646-.07 4.85-.07zm0-2.163c-3.259 0-3.667.014-4.944.074-3.784.173-5.756 2.138-5.968 5.968-.06 1.277-.076 1.685-.076 4.944s.016 3.667.076 4.944c.212 3.83 2.184 5.795 5.968 5.968 1.277.06 1.685.076 4.944.076s3.667-.016 4.944-.076c3.784-.173 5.756-2.138 5.968-5.968.06-1.277.076-1.685.076-4.944s-.016-3.667-.076-4.944c-.212-3.83-2.184-5.795-5.968-5.968-1.277-.06-1.685-.076-4.944-.076zm0 7.291c-2.483 0-4.498 2.015-4.498 4.498s2.015 4.498 4.498 4.498 4.498-2.015 4.498-4.498-2.015-4.498-4.498-4.498zm0 7.374c-1.597 0-2.894-1.298-2.894-2.894s1.298-2.894 2.894-2.894 2.894 1.298 2.894 2.894-1.298 2.894-2.894 2.894zm5.021-9.756c0 .736-.597 1.333-1.333 1.333-.736 0-1.333-.597-1.333-1.333s.597-1.333 1.333-1.333c.736 0 1.333.597 1.333 1.333z"/></svg>
                    </a>
                    <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 text-gray-600 hover:text-white hover:bg-teal-500 transition-all duration-300 transform hover:scale-110" aria-label="LinkedIn">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-9.457c0-2.261-1.025-3.411-2.946-3.411-1.18 0-1.782.66-2.193 1.325-.261.439-.344.979-.344 1.564v9.979h-3.555s.047-9.403 0-10.428v10.428h-3.555v-10.428h3.555v1.488l.02.033c.515-.873 1.558-1.487 3.326-1.487 2.454 0 4.254 1.679 4.254 5.234v9.192h3.554v-9.293c0-4.417-2.31-6.841-5.787-6.841-3.177 0-4.664 1.708-5.426 2.887v-2.484h-3.555v10.428zM4.337 6.44c-1.189.001-2.158-.962-2.159-2.152 0-1.189.97-2.158 2.16-2.158 1.189 0 2.158.969 2.159 2.158 0 1.19-.969 2.153-2.159 2.152z"/></svg>
                    </a>
                </div>
                <!-- Assuming image/ze-white.svg exists -->
                <img src="image/ze-white.svg" alt="Zeduca Logo" class="w-20 h-auto mt-4 opacity-70" onerror="this.onerror=null;this.src='https://placehold.co/80x30/ffffff/4b5563?text=Zeduca+Logo';" />
            </div>
        </div>
        
        <!-- Copyright Section -->
        <div class="mt-10 md:mt-16 pt-6 border-t border-gray-200 text-center text-gray-500 text-sm">
            © <?php echo date('Y'); ?> Zeduca. All rights reserved. Built with passion.
        </div>
    </div>
</footer>
    <script>
    // --- To-Do List Functionality ---
    const todoInput = document.getElementById('todo-input');
    const addTodoBtn = document.getElementById('add-todo-btn');
    const todoList = document.getElementById('todo-list');
    const todoEmptyState = document.getElementById('todo-empty-state');
    
    // Load tasks from Local Storage
    let tasks = JSON.parse(localStorage.getItem('zeduca_todos')) || [];

    const saveTasks = () => {
        localStorage.setItem('zeduca_todos', JSON.stringify(tasks));
        renderTasks();
    };

    const toggleEmptyState = () => {
        todoEmptyState.style.display = tasks.length === 0 ? 'block' : 'none';
    };

    const renderTasks = () => {
        todoList.innerHTML = '';
        tasks.forEach((task, index) => {
            const todoItem = document.createElement('div');
            // Added shadow-sm for a cleaner look on mobile
            todoItem.className = `todo-item shadow-sm ${task.completed ? 'completed' : ''}`;
            todoItem.setAttribute('data-index', index);
            
            todoItem.innerHTML = `
                <div class="flex items-center flex-grow">
                    <input type="checkbox" class="form-checkbox h-5 w-5 text-teal-500 rounded border-gray-300 focus:ring-teal-500 cursor-pointer" 
                           ${task.completed ? 'checked' : ''} onchange="toggleTask(${index})">
                    <span class="todo-text ml-3 text-sm md:text-lg text-gray-700">${task.text}</span>
                </div>
                <button class="delete-btn ml-4" onclick="deleteTask(${index})">
                    <i class="fas fa-trash-alt"></i>
                </button>
            `;
            todoList.appendChild(todoItem);
        });
        toggleEmptyState();
    };

    const addTask = () => {
        const text = todoInput.value.trim();
        if (text) {
            tasks.push({ text, completed: false });
            todoInput.value = '';
            saveTasks();
        }
    };

    const toggleTask = (index) => {
        tasks[index].completed = !tasks[index].completed;
        saveTasks();
    };

    const deleteTask = (index) => {
        tasks.splice(index, 1);
        saveTasks();
    };

    addTodoBtn.addEventListener('click', addTask);
    todoInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            addTask();
        }
    });

    // Initial render
    renderTasks();


    // --- Stats Counter Animation ---
    const statNumbers = document.querySelectorAll('.stat-number');
    let hasAnimated = false;

    const animateStat = (el) => {
        const target = parseInt(el.getAttribute('data-target'));
        const start = 0;
        const duration = 2000; 
        let current = start;
        const step = Math.ceil(target / (duration / 10)); // Increment every 10ms

        const timer = setInterval(() => {
            current += step;
            if (current > target) {
                current = target;
                clearInterval(timer);
            }
            // Use Intl.NumberFormat for thousands separator
            el.textContent = new Intl.NumberFormat('en-US').format(current);
        }, 10);
    };

    const checkStatsVisibility = () => {
        if (hasAnimated) return;
        
        const statsSection = document.getElementById('about');
        const rect = statsSection.getBoundingClientRect();
        
        // If 75% of the stats section is visible
        if (rect.top <= window.innerHeight * 0.75 && rect.bottom >= 0) {
            statNumbers.forEach(animateStat);
            hasAnimated = true;
        }
    };

    // --- Back-to-Top Button ---
    const backToTopButton = document.getElementById('back-to-top');

    const toggleBackToTop = () => {
        if (window.scrollY > 300) {
            backToTopButton.classList.add('visible');
        } else {
            backToTopButton.classList.remove('visible');
        }
    };

    // --- Event Listeners for Scroll Effects ---
    window.addEventListener('scroll', () => {
        checkStatsVisibility();
        toggleBackToTop();
    });

    // Run on load in case the section is visible
    window.addEventListener('load', () => {
        checkStatsVisibility();
        toggleBackToTop();
    });

    // Enable smooth scrolling behavior for all internal anchor links (href="#id")
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            // Get the target ID from the anchor's href attribute
            const targetId = this.getAttribute('href');
            
            // Ensure the link points to a section ID within the page (not just '#')
            if (targetId.length > 1) { 
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    e.preventDefault(); // Stop the default jump behavior
                    
                    // Use the built-in smooth scroll function
                    targetElement.scrollIntoView({
                        behavior: 'smooth' 
                    });
                }
            }
        });
    });
    </script>

</body>
</html>