<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Aptitude Preparation - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-link { transition: background-color 0.2s ease, color 0.2s ease, padding-left 0.2s ease; }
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
        .sidebar-category {
            font-size: 1rem;
            font-weight: 700;
            padding-bottom: 0.25rem;
            border-bottom: 1px solid #e2e8f0; /* slate-200 */
            color: #0d9488; /* teal-600 */
        }
        .dark .sidebar-category {
            color: #5eead4;
            border-bottom-color: #334155;
        }
        .content-section h2 {
            border-left: 4px solid #14b8a6;
            padding-left: 1rem;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        code {
            background-color: #e2e8f0; /* slate-200 */
            color: #1e293b; /* slate-800 */
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.9em;
        }
        .dark code {
            background-color: #334155; /* slate-700 */
            color: #e2e8f0; /* slate-200 */
        }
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
<body class="bg-slate-50 text-slate-700 dark:bg-slate-900 dark:text-slate-200">

    <div class="container mx-auto px-4 sm:px-6 py-8 md:py-12 flex flex-col md:flex-row gap-8">
        
        <aside class="w-full md:w-1/4 lg:w-1/5">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-4 sticky top-4 md:top-24 shadow-sm border border-slate-200/80 dark:border-slate-700/50">
                <button id="sidebar-toggle-button" class="md:hidden flex justify-between items-center w-full text-left">
                    <h2 class="text-xl font-bold text-slate-800 dark:text-white">Aptitude Topics</h2>
                    <i id="sidebar-icon" class="fas fa-chevron-down text-slate-500 transition-transform"></i>
                </button>
                <h2 class="hidden md:block text-xl font-bold text-slate-800 dark:text-white mb-4">Aptitude Topics</h2>
                <div id="sidebar-menu" class="hidden md:block mt-4 md:mt-0">
                    <nav id="sidebar-nav" class="flex flex-col space-y-2">
                        <div>
                            <div class="sidebar-category px-3 pt-2">Logical Reasoning</div>
                            <a href="#" class="sidebar-link sub-item block p-2 rounded-md active" data-target="coding-decoding">Coding-Decoding</a>
                            <a href="#" class="sidebar-link sub-item block p-2 rounded-md" data-target="blood-relations">Blood Relations</a>
                            <a href="#" class="sidebar-link sub-item block p-2 rounded-md" data-target="direction-sense">Direction Sense</a>
                        </div>
                        <div>
                            <div class="sidebar-category px-3 pt-4">Verbal Ability</div>
                            <a href="#" class="sidebar-link sub-item block p-2 rounded-md" data-target="synonyms-antonyms">Synonyms & Antonyms</a>
                            <a href="#" class="sidebar-link sub-item block p-2 rounded-md" data-target="reading-comp">Reading Comprehension</a>
                        </div>
                        <div>
                            <div class="sidebar-category px-3 pt-4">Quantitative Aptitude</div>
                            <a href="#" class="sidebar-link sub-item block p-2 rounded-md" data-target="time-work">Time & Work</a>
                            <a href="#" class="sidebar-link sub-item block p-2 rounded-md" data-target="percentages">Percentages</a>
                        </div>
                    </nav>
                </div>
            </div>
        </aside>

        <main id="main-content" class="w-full md:w-3/4 lg:w-4/5">
             <div class="text-left mb-12">
                <a href="main-page.php#courses" class="text-teal-500 hover:text-teal-600 dark:text-teal-400 dark:hover:text-teal-300 mb-4 inline-block font-semibold"><i class="fas fa-arrow-left mr-2"></i> Back to Courses</a>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white">The Complete Guide to Aptitude</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 mt-2">From logical reasoning to quantitative problems, master the skills for success.</p>
            </div>
            
            <div id="content-container" class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl p-8 md:p-12 border border-slate-200/80 dark:border-slate-700/50">
                
                <div id="coding-decoding" class="content-section space-y-8">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Coding-Decoding</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">This is a method of encrypting a message. Mastering this topic is key for analytical reasoning.</p>
                    <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-teal-500 dark:text-teal-400 mb-4"><i class="fas fa-brain mr-2"></i>Core Concepts & Strategy</h3>
                        <ul class="space-y-3 text-slate-600 dark:text-slate-300">
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Observe & Analyze:</strong> Carefully examine the given code and its corresponding word/message.</span></li>
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Identify the Pattern:</strong> Find the rule. Common patterns include letter shifting, reversing, or substitution.</span></li>
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Use Positional Values (EJOTY):</strong> Remember letter positions (A=1). The mnemonic <code class="px-2 py-1 rounded">EJOTY</code> helps recall: E=5, J=10, O=15, T=20, Y=25.</span></li>
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Check for Opposites:</strong> Letters can be coded with their opposite pair (e.g., A↔Z, B↔Y).</span></li>
                        </ul>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-teal-500 dark:text-teal-400 pt-6 mt-8">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40 transition-opacity group-hover:bg-opacity-20">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="blood-relations" class="content-section hidden space-y-8">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Blood Relations</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">These questions test your ability to work out relationships between family members. The key is to create a visual family tree.</p>
                    <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-teal-500 dark:text-teal-400 mb-4"><i class="fas fa-sitemap mr-2"></i>Core Concepts & Strategy</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-slate-600 dark:text-slate-300">
                            <div>
                                <h4 class="font-semibold text-slate-800 dark:text-white mb-2">Symbols for Gender:</h4>
                                <ul class="space-y-2">
                                    <li><code class="px-2 py-1 rounded">[ + ] or □</code> : Male</li>
                                    <li><code class="px-2 py-1 rounded">[ - ] or ○</code> : Female</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 dark:text-white mb-2">Symbols for Relationships:</h4>
                                <ul class="space-y-2">
                                    <li><code class="px-2 py-1 rounded">A = B</code> : Married Couple</li>
                                    <li><code class="px-2 py-1 rounded">A — B</code> : Siblings</li>
                                    <li><code class="px-2 py-1 rounded">A | B</code> : Parent-Child (A is parent)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-teal-500 dark:text-teal-400 pt-6 mt-8">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40 transition-opacity group-hover:bg-opacity-20">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="direction-sense" class="content-section hidden space-y-8">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Direction Sense Test</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">These questions test your ability to trace a path of movement. Success depends on a clear understanding of directions and visualizing the path.</p>
                    <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-teal-500 dark:text-teal-400 mb-4"><i class="fas fa-compass mr-2"></i>Core Concepts & Strategy</h3>
                        <p class="text-slate-600 dark:text-slate-400 mb-4">The best strategy is to draw a diagram. Assume North is facing upwards.</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-slate-600 dark:text-slate-300">
                             <div>
                                <h4 class="font-semibold text-slate-800 dark:text-white mb-2">The 8 Directions:</h4>
                                <ul class="list-disc list-inside mt-2 space-y-1 text-slate-600 dark:text-slate-400">
                                    <li>North (N), South (S), East (E), West (W)</li>
                                    <li>North-East (NE), North-West (NW), etc.</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 dark:text-white mb-2">Concept of Turns:</h4>
                                <ul class="list-disc list-inside mt-2 space-y-1 text-slate-600 dark:text-slate-400">
                                    <li>A <strong>right turn</strong> is a 90° clockwise turn.</li>
                                    <li>A <strong>left turn</strong> is a 90° anti-clockwise turn.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="mt-6">
                            <h4 class="font-semibold text-slate-800 dark:text-white mb-2">Shortest Distance:</h4>
                            <p class="text-slate-600 dark:text-slate-400">Use the Pythagoras Theorem: <code class="px-2 py-1 rounded">$a^2 + b^2 = c^2$</code> for right-angled paths.</p>
                        </div>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-teal-500 dark:text-teal-400 pt-6 mt-8">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40 transition-opacity group-hover:bg-opacity-20">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                 <div id="synonyms-antonyms" class="content-section hidden space-y-8">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Synonyms & Antonyms</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">A <strong>synonym</strong> is a word with a similar meaning. An <strong>antonym</strong> is a word with the opposite meaning. This section tests your vocabulary.</p>
                    <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-teal-500 dark:text-teal-400 mb-4"><i class="fas fa-book-reader mr-2"></i>Core Concepts & Strategy</h3>
                        <ul class="space-y-4 text-slate-600 dark:text-slate-300">
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Analyze Root Words:</strong> Break down words. 'Bene-' means 'good' (benefit), 'mal-' means 'bad' (malice).</span></li>
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Consider the Context:</strong> The surrounding words in a sentence provide clues to a word's meaning.</span></li>
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Use Elimination:</strong> If unsure, eliminate the options you know are incorrect to increase your chances.</span></li>
                        </ul>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-teal-500 dark:text-teal-400 pt-6 mt-8">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40 transition-opacity group-hover:bg-opacity-20">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>
                
                <div id="reading-comp" class="content-section hidden space-y-8">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Reading Comprehension</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">This tests your ability to read a passage of text, understand its meaning, and answer questions based on what is stated or implied.</p>
                    <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-teal-500 dark:text-teal-400 mb-4"><i class="fas fa-glasses mr-2"></i>Core Concepts & Strategy</h3>
                        <ul class="space-y-3 text-slate-600 dark:text-slate-300">
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Read the Questions First:</strong> Skim the questions before reading the passage. This helps you know what to look for.</span></li>
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Identify the Main Idea:</strong> As you read, try to determine the central theme or main point the author is trying to convey.</span></li>
                            <li class="flex items-start"><i class="fas fa-check-circle text-green-500 dark:text-green-400 mt-1 mr-3"></i><span><strong>Focus on Facts, Not Assumptions:</strong> Answer questions based only on the information provided in the passage, not your prior knowledge.</span></li>
                        </ul>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-teal-500 dark:text-teal-400 pt-6 mt-8">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40 transition-opacity group-hover:bg-opacity-20">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="time-work" class="content-section hidden space-y-8">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Time & Work</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">These problems involve calculating the time taken by individuals or groups to complete a piece of work, often working at different rates.</p>
                    <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-teal-500 dark:text-teal-400 mb-4"><i class="fas fa-calculator mr-2"></i>Core Concepts & Strategy</h3>
                        <p class="text-slate-600 dark:text-slate-400 mb-2">The fundamental concept is the rate of work.</p>
                        <ul class="list-disc list-inside space-y-2 text-slate-600 dark:text-slate-300">
                            <li>If a person can do a piece of work in 'n' days, then the work done by them in one day is <code class="px-2 py-1 rounded">1/n</code>.</li>
                            <li>If A's one-day work is <code class="px-2 py-1 rounded">1/x</code> and B's is <code class="px-2 py-1 rounded">1/y</code>, their combined one-day work is <code class="px-2 py-1 rounded">1/x + 1/y</code>.</li>
                            <li>Total Work = Rate of Work × Time Taken.</li>
                        </ul>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-teal-500 dark:text-teal-400 pt-6 mt-8">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40 transition-opacity group-hover:bg-opacity-20">
                            <i class="fas fa-play-circle text-6xl text-white opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>

                <div id="percentages" class="content-section hidden space-y-8">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Percentages</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">A percentage is a number or ratio expressed as a fraction of 100. It is a fundamental concept used in profit & loss, interest, and data interpretation.</p>
                    <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-teal-500 dark:text-teal-400 mb-4"><i class="fas fa-percentage mr-2"></i>Core Concepts & Strategy</h3>
                        <p class="text-slate-600 dark:text-slate-400 mb-2">Memorize common fraction-to-percentage conversions.</p>
                        <ul class="list-disc list-inside space-y-2 text-slate-600 dark:text-slate-300">
                            <li>To convert a fraction to a percentage, multiply by 100. (e.g., <code class="px-2 py-1 rounded">1/4 = 25%</code>)</li>
                            <li>To calculate 'x'% of 'y': <code class="px-2 py-1 rounded">(x/100) * y</code>.</li>
                            <li>Percentage Change = <code class="px-2 py-1 rounded">((New Value - Old Value) / Old Value) * 100</code>.</li>
                        </ul>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-teal-500 dark:text-teal-400 pt-6 mt-8">Video Explanation</h3>
                    <div class="aspect-video bg-black rounded-lg overflow-hidden relative group cursor-pointer">
                        <img src="https://placehold.co/1280x720/1e293b/5eead4?text=Watch+Tutorial" alt="Video Placeholder" class="w-full h-full object-cover">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40 transition-opacity group-hover:bg-opacity-20">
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