<?php
// my-courses.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Explore Courses - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            max-width: 1900px; /* Limit for PC view */
            margin: 0 auto;
            background-color: #f8fafc; /* Light background */
            padding: 20px; /* Reduced for mobile */
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        /* Responsive container styling */
        .container {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
        }

        .course-card {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 25px 35px;
            margin-bottom: 30px;
            border-radius: 0.75rem; /* Rounded corners */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); /* Subtle shadow */
            border: 1px solid #cbd5e1; /* gray-300 */
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .course-card:hover {
            transform: translateY(-8px);
            border-color: #14b8a6; /* teal-500 */
            box-shadow: 0 0 25px rgba(20, 184, 166, 0.3); /* Teal glow */
        }

        .gradient-text {
            background-image: linear-gradient(to right, #14b8a6, #3b82f6); /* teal to blue */
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        #toast-notification {
            position: fixed;
            bottom: -100px;
            left: 50%;
            transform: translateX(-50%);
            padding: 1rem 1.5rem;
            background-color: #14b8a6; /* teal-500 */
            color: #1e293b; /* gray-800 */
            border-radius: 0.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            font-weight: 500;
            z-index: 1000;
            transition: bottom 0.5s ease-in-out;
            text-align: center;
            width: calc(100% - 1rem);
            max-width: 400px;
        }
        #toast-notification.show {
            bottom: 20px;
        }

        .unenroll-btn {
            opacity: 0.7;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .unenroll-btn:hover {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }

        /* Form styling (for buttons) */
        .course-action-btn {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            color: #1e293b;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.3s ease, transform 0.2s ease;
        }
        .course-action-btn:hover {
            transform: translateY(-2px);
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2);
        }

        /* Responsive adjustments */
        @media (min-width: 1600px) {
            body {
                padding: 40px;
            }
            .course-card {
                padding: 35px 50px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 10px; /* Less padding on mobile */
            }
            .course-card {
                padding: 15px;
                margin-bottom: 20px;
            }
            h1 {
                font-size: 2.5rem;
            }
            h2 {
                font-size: 1.75rem;
            }
            .course-action-btn {
                font-size: 0.9rem;
                padding: 0.75rem 1rem;
            }
            #toast-notification {
                width: calc(100% - 1rem);
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
            .grid-cols-1.sm\\:grid-cols-2,
            .grid-cols-1.md\\:grid-cols-3 {
                grid-template-columns: 1fr; /* Stack on mobile */
            }
        }
    </style>
</head>
<body>
    <main class="container mx-auto px-4 sm:px-6 py-8 sm:py-12">
        <a href="main-page.php#courses" class="text-teal-500 hover:text-teal-600 mb-6 sm:mb-8 inline-block transition-colors"><i class="fas fa-arrow-left mr-2"></i> Back to Home</a>
        
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mb-8 sm:mb-12 text-center gradient-text">Explore Our Courses</h1>

        <section id="development-courses" class="mb-12 sm:mb-20">
            <h2 class="text-2xl sm:text-3xl font-bold text-teal-500 mb-6 sm:mb-8 border-b-2 border-teal-500/30 pb-3">Development</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                
                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">C Programming Language</h3>
                        <p class="text-gray-600 mb-4">Master the fundamentals of C, a powerful and efficient language for system programming.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fas fa-layer-group text-teal-500 mr-3 w-5 text-center"></i> Fundamentals</li>
                            <li class="flex items-center"><i class="fas fa-terminal text-teal-500 mr-3 w-5 text-center"></i> System Programming</li>
                            <li class="flex items-center"><i class="fas fa-user-friends text-teal-500 mr-3 w-5 text-center"></i> Beginner Friendly</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="c-programming" data-course-name="C Programming" data-course-url="c_tutorial.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>

                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">C++ Programming</h3>
                        <p class="text-gray-600 mb-4">Dive into Object-Oriented Programming, data structures, and algorithms with C++.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fas fa-cube text-teal-500 mr-3 w-5 text-center"></i> OOP Concepts</li>
                            <li class="flex items-center"><i class="fas fa-code-branch text-teal-500 mr-3 w-5 text-center"></i> Data Structures</li>
                            <li class="flex items-center"><i class="fas fa-gamepad text-teal-500 mr-3 w-5 text-center"></i> Game Dev & Systems</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="cpp-programming" data-course-name="C++ Programming" data-course-url="cpp_tutorial.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>

                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">Python Development</h3>
                        <p class="text-gray-600 mb-4">Learn Python for web development, data science, automation, and more. A versatile language!</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fab fa-python text-teal-500 mr-3 w-5 text-center"></i> Versatile Language</li>
                            <li class="flex items-center"><i class="fas fa-globe text-teal-500 mr-3 w-5 text-center"></i> Web & Data Science</li>
                            <li class="flex items-center"><i class="fas fa-robot text-teal-500 mr-3 w-5 text-center"></i> AI/ML Integration</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="python-development" data-course-name="Python Development" data-course-url="python_tutorial.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
                
                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">Java Programming</h3>
                        <p class="text-gray-600 mb-4">Build robust and scalable applications with Java, from enterprise to mobile development.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fab fa-java text-teal-500 mr-3 w-5 text-center"></i> Enterprise Solutions</li>
                            <li class="flex items-center"><i class="fas fa-mobile-alt text-teal-500 mr-3 w-5 text-center"></i> Android Development</li>
                            <li class="flex items-center"><i class="fas fa-server text-teal-500 mr-3 w-5 text-center"></i> Backend Systems</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="java-programming" data-course-name="Java Programming" data-course-url="java_tutorial.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
            </div>
        </section>

        <section id="ai-ml-courses" class="mb-12 sm:mb-20">
            <h2 class="text-2xl sm:text-3xl font-bold text-teal-500 mb-6 sm:mb-8 border-b-2 border-teal-500/30 pb-3">Machine Learning & AI</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                
                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">Machine Learning Fundamentals</h3>
                        <p class="text-gray-600 mb-4">Learn the core concepts of ML, including supervised, unsupervised learning, and model evaluation.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fas fa-brain text-teal-500 mr-3 w-5 text-center"></i> Core Algorithms</li>
                            <li class="flex items-center"><i class="fas fa-chart-line text-teal-500 mr-3 w-5 text-center"></i> Data Analysis</li>
                            <li class="flex items-center"><i class="fab fa-python text-teal-500 mr-3 w-5 text-center"></i> Python & Scikit-learn</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="ml-fundamentals" data-course-name="ML Fundamentals" data-course-url="ml_fundamentals.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>

                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">Deep Learning with TensorFlow</h3>
                        <p class="text-gray-600 mb-4">Build and train neural networks using TensorFlow for image recognition, NLP, and more.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fas fa-network-wired text-teal-500 mr-3 w-5 text-center"></i> Neural Networks</li>
                            <li class="flex items-center"><i class="fas fa-image text-teal-500 mr-3 w-5 text-center"></i> Computer Vision</li>
                            <li class="flex items-center"><i class="fas fa-file-alt text-teal-500 mr-3 w-5 text-center"></i> NLP</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="deep-learning-tf" data-course-name="Deep Learning" data-course-url="dl_tensorflow.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>

                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">AI for Beginners</h3>
                        <p class="text-gray-600 mb-4">An intro to the broad field of AI, its applications, and ethical considerations.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fas fa-lightbulb text-teal-500 mr-3 w-5 text-center"></i> AI Concepts</li>
                            <li class="flex items-center"><i class="fas fa-flask text-teal-500 mr-3 w-5 text-center"></i> Practical Applications</li>
                            <li class="flex items-center"><i class="fas fa-shield-alt text-teal-500 mr-3 w-5 text-center"></i> Ethics in AI</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="ai-beginners" data-course-name="AI for Beginners" data-course-url="ai_beginners.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
            </div>
        </section>

        <section id="web-designing-courses" class="mb-12 sm:mb-20">
            <h2 class="text-2xl sm:text-3xl font-bold text-teal-500 mb-6 sm:mb-8 border-b-2 border-teal-500/30 pb-3">Web Designing</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                
                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">HTML & CSS Fundamentals</h3>
                        <p class="text-gray-600 mb-4">Build the foundation of web pages with semantic HTML5 and beautiful designs using CSS3.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fab fa-html5 text-teal-500 mr-3 w-5 text-center"></i> Semantic HTML</li>
                            <li class="flex items-center"><i class="fab fa-css3-alt text-teal-500 mr-3 w-5 text-center"></i> Responsive CSS</li>
                            <li class="flex items-center"><i class="fas fa-palette text-teal-500 mr-3 w-5 text-center"></i> Modern Web Design</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="html-css" data-course-name="HTML & CSS" data-course-url="html_css_tutorial.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>

                <div class="course-card bg-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3">JavaScript for Web Dev</h3>
                        <p class="text-gray-600 mb-4">Add interactivity and dynamic features to your websites with modern JavaScript.</p>
                        <ul class="text-gray-600 text-sm space-y-2 mb-4">
                            <li class="flex items-center"><i class="fab fa-js-square text-teal-500 mr-3 w-5 text-center"></i> DOM Manipulation</li>
                            <li class="flex items-center"><i class="fas fa-bolt text-teal-500 mr-3 w-5 text-center"></i> Asynchronous JS</li>
                            <li class="flex items-center"><i class="fas fa-code text-teal-500 mr-3 w-5 text-center"></i> Frontend Frameworks</li>
                        </ul>
                    </div>
                    <div class="mt-4 sm:mt-6 relative">
                        <button data-course-id="javascript-web" data-course-name="JavaScript" data-course-url="javascript_tutorial.php" class="course-action-btn"></button>
                        <span class="unenroll-btn absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 text-gray-500 hover:text-gray-800 cursor-pointer hidden" title="Unenroll"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
            </div>
        </section>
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
    
    <div id="toast-notification"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const courseActionButtons = document.querySelectorAll('.course-action-btn');
            const storageKey = 'zeducaEnrolledCourses';
            let enrolledCourses = JSON.parse(localStorage.getItem(storageKey)) || [];

            const toastElement = document.getElementById('toast-notification');
            let toastTimeout;

            function showToast(message, isSuccess = true) {
                clearTimeout(toastTimeout);
                toastElement.textContent = message;
                toastElement.style.backgroundColor = isSuccess ? '#14b8a6' : '#f87171'; // teal-500 for success, red-400 for other
                toastElement.classList.add('show');
                toastTimeout = setTimeout(() => {
                    toastElement.classList.remove('show');
                }, 3000);
            }

            courseActionButtons.forEach(button => {
                const courseId = button.dataset.courseId;
                const courseName = button.dataset.courseName;
                const courseUrl = button.dataset.courseUrl;
                const unenrollBtn = button.nextElementSibling;

                function updateButtonState() {
                    if (enrolledCourses.includes(courseId)) {
                        button.textContent = 'Start Learning';
                        button.className = `course-action-btn text-left bg-gradient-to-r from-teal-500 to-blue-500 hover:from-teal-600 hover:to-blue-600 hover:scale-105`;
                        unenrollBtn.classList.remove('hidden');
                    } else {
                        button.textContent = 'Enroll Now';
                        button.className = `course-action-btn text-center bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 hover:scale-105`;
                        unenrollBtn.classList.add('hidden');
                    }
                }

                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (enrolledCourses.includes(courseId)) {
                        window.location.href = courseUrl;
                    } else {
                        enrolledCourses.push(courseId);
                        localStorage.setItem(storageKey, JSON.stringify(enrolledCourses));
                        showToast(`Successfully enrolled in ${courseName}!`);
                        updateButtonState();
                    }
                });

                if (unenrollBtn) {
                    unenrollBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        enrolledCourses = enrolledCourses.filter(id => id !== courseId);
                        localStorage.setItem(storageKey, JSON.stringify(enrolledCourses));
                        showToast(`You have unenrolled from ${courseName}.`, false);
                        updateButtonState();
                    });
                }
                updateButtonState();
            });
        });
    </script>
</body>
</html>