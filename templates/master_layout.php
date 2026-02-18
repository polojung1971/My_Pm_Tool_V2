<?php
require_once 'security.php';
$security = new Security();
$csrf_token = $security->getToken();
?>
<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antigravity - Template</title>

    <!-- Tailwind CSS (CDN for Dev) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Design System Configuration -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        deepVoid: '#0f172a',      // Main 1: Primary BG (Dark)
                        electricViolet: '#7c3aed', // Main 2: Primary Action
                        emeraldShine: '#10b981',   // Accent
                        mistGray: '#94a3b8',       // Neutral
                        stardustWhite: '#f8fafc',  // Light: Primary BG (Light)
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Bootstrap CSS (Only if needed, mostly for components like modals) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* Custom Styles to Override Bootstrap or Add Specific Polish */
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s, color 0.3s;
        }

        /* Glassmorphism Utility */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            /* Light transparency */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dark .glass {
            background: rgba(15, 23, 42, 0.6);
            /* Darker transparency */
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Bootstrap Override for Dark Mode Compatibility */
        .btn-primary {
            background-color: #7c3aed !important;
            /* Electric Violet */
            border-color: #7c3aed !important;
        }

        .btn-primary:hover {
            background-color: #6d28d9 !important;
            border-color: #6d28d9 !important;
        }
    </style>
</head>

<body class="bg-stardustWhite dark:bg-deepVoid text-slate-800 dark:text-mistGray min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="glass sticky top-0 z-50 px-6 py-4 flex justify-between items-center shadow-lg">
        <div class="flex items-center gap-4">
            <span
                class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-electricViolet to-emeraldShine">
                Antigravity
            </span>
        </div>

        <div class="flex items-center gap-4">
            <!-- Dark Mode Toggle -->
            <button id="theme-toggle"
                class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-800 transition-colors">
                <!-- Sun Icon -->
                <svg id="theme-toggle-light-icon" class="hidden w-6 h-6 text-yellow-500" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path
                        d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z"
                        fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
                <!-- Moon Icon -->
                <svg id="theme-toggle-dark-icon" class="hidden w-6 h-6 text-electricViolet" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-6 py-12">

        <!-- Hero Section -->
        <section class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6 tracking-tight dark:text-white">
                Build with <span class="text-electricViolet">Speed</span> & <span
                    class="text-emeraldShine">Style</span>.
            </h1>
            <p class="text-xl dark:text-mistGray mb-8 max-w-2xl mx-auto">
                A modern PHP template pre-configured with Tailwind, Bootstrap, and Security best practices.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#"
                    class="px-8 py-3 rounded-xl bg-electricViolet text-white font-semibold shadow-lg shadow-electricViolet/50 hover:bg-violet-700 transition transform hover:-translate-y-1">
                    Get Started
                </a>
                <a href="design_guideline.md"
                    class="px-8 py-3 rounded-xl glass font-semibold dark:text-white hover:bg-white/10 transition">
                    Read Guidelines
                </a>
            </div>
        </section>

        <!-- Feature Grid (Glassmorphism Example) -->
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="glass p-8 rounded-2xl shadow-xl hover:shadow-2xl transition duration-300">
                <div class="w-12 h-12 rounded-lg bg-electricViolet/20 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-electricViolet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2 dark:text-white">Fast & Modern</h3>
                <p class="dark:text-mistGray">Powered by Tailwind CSS for rapid UI development and minimal bundle sizes.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="glass p-8 rounded-2xl shadow-xl hover:shadow-2xl transition duration-300">
                <div class="w-12 h-12 rounded-lg bg-emeraldShine/20 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-emeraldShine" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2 dark:text-white">Secure by Default</h3>
                <p class="dark:text-mistGray">CSRF protection included out of the box. Always sanitize your inputs.</p>
            </div>

            <!-- Card 3 -->
            <div class="glass p-8 rounded-2xl shadow-xl hover:shadow-2xl transition duration-300">
                <div class="w-12 h-12 rounded-lg bg-blue-500/20 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2 dark:text-white">Easy Config</h3>
                <p class="dark:text-mistGray">Check <code>Instruction.md</code> and use the "Tae Start" command to
                    verify your setup.</p>
            </div>
        </div>

        <!-- CSRF Token Example (Hidden) -->
        <input type="hidden" id="csrf_token" value="<?php echo $csrf_token; ?>">
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-deepVoid py-8">
        <div class="container mx-auto px-6 text-center dark:text-mistGray">
            <p>&copy;
                <?php echo date('Y'); ?> Antigravity Template. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
        crossorigin="anonymous"></script>

    <!-- Theme Toggle Script -->
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');

        // Check local storage or system preference
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            lightIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            darkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function () {
            // Toggle icons
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');

            // If is set in local storage
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
</body>

</html>