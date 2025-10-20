 document.addEventListener('DOMContentLoaded', () => {

            // --- Sticky Navbar ---
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 10) {
                    navbar.classList.add('bg-white/95', 'shadow-lg', 'backdrop-blur-sm');
                } else {
                    navbar.classList.remove('bg-white/95', 'shadow-lg', 'backdrop-blur-sm');
                }
            });

            // --- Mobile Sidebar Logic ---
            const menuToggle = document.getElementById('menu-toggle');
            const menuClose = document.getElementById('menu-close');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuOverlay = document.getElementById('menu-overlay');
            const mobileLinks = mobileMenu.querySelectorAll('a');

            const closeMenu = () => {
                mobileMenu.classList.add('translate-x-full');
                menuOverlay.classList.add('opacity-0', 'pointer-events-none');
                document.body.classList.remove('body-no-scroll');
            };

            const openMenu = () => {
                mobileMenu.classList.remove('translate-x-full');
                menuOverlay.classList.remove('opacity-0', 'pointer-events-none');
                document.body.classList.add('body-no-scroll');
            };
            
            menuToggle.addEventListener('click', openMenu);
            menuClose.addEventListener('click', closeMenu);
            menuOverlay.addEventListener('click', closeMenu);
            mobileLinks.forEach(link => link.addEventListener('click', closeMenu));


            // --- Testimonial Carousel (Swiper.js) ---
            new Swiper('.testimonial-slider', {
                loop: true,
                autoplay: { delay: 5000, disableOnInteraction: false },
                pagination: { el: '.swiper-pagination', clickable: true },
            });
            
            // --- Set Current Year in Footer ---
            document.getElementById('current-year').textContent = new Date().getFullYear();

            // --- Intersection Observer for Animations ---
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        
                        if (entry.target.id === 'counter-section') {
                            const counters = entry.target.querySelectorAll('h3[data-target]');
                            counters.forEach(counter => {
                                if (counter.hasAttribute('data-animated')) return;
                                counter.setAttribute('data-animated', 'true'); 
                                
                                const target = +counter.getAttribute('data-target');
                                let current = 0;
                                const increment = target / 100;

                                const updateCounter = () => {
                                    current += increment;
                                    if (current < target) {
                                        counter.innerText = Math.ceil(current).toLocaleString();
                                        requestAnimationFrame(updateCounter);
                                    } else {
                                        counter.innerText = target.toLocaleString() + (counter.parentElement.innerText.includes('%') ? '%' : '');
                                        if (target === 150000) counter.innerText += "+";
                                    }
                                };
                                updateCounter();
                            });
                        }
                        
                        if (entry.target.id !== 'counter-section') {
                           observer.unobserve(entry.target);
                        }
                    }
                });
            }, { threshold: 0.1 });
            
            document.querySelectorAll('.fade-in, .fade-in-up, .fade-in-left, .fade-in-right, #counter-section').forEach(el => observer.observe(el));
        });