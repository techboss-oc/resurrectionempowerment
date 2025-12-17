<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet" />
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#36e27b",
                        "primary-hover": "#2bc968",
                        "background-light": "#f6f8f7",
                        "background-dark": "#0a1218",
                        "surface-dark": "#13232f",
                        "glass-border": "rgba(255, 255, 255, 0.08)",
                        "glass-bg": "rgba(255, 255, 255, 0.03)",
                    },
                    fontFamily: {
                        "display": ["Spline Sans", "sans-serif"],
                        "body": ["Spline Sans", "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "1rem",
                        "lg": "1.5rem",
                        "xl": "2rem",
                        "2xl": "2.5rem",
                        "full": "9999px"
                    },
                    boxShadow: {
                        "neon": "0 0 20px -5px rgba(54, 226, 123, 0.4)",
                        "glass": "0 8px 32px 0 rgba(0, 0, 0, 0.37)",
                    }
                },
            },
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Spline Sans', sans-serif;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-nav {
            background: rgba(10, 18, 24, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #b0bec5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-gradient-primary {
            background: linear-gradient(135deg, #36e27b 0%, #25a15b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.8s ease-out forwards;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .hover-glow:hover {
            box-shadow: 0 0 25px rgba(54, 226, 123, 0.25);
            border-color: rgba(54, 226, 123, 0.4);
        }
    </style>
</head>

<body class="bg-background-dark text-white overflow-x-hidden selection:bg-primary selection:text-background-dark">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="<?php echo BASE_URL; ?>" class="flex items-center gap-2 group cursor-pointer">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-primary to-green-800 flex items-center justify-center text-background-dark">
                    <span class="material-symbols-outlined text-[20px] font-bold">trending_up</span>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-white group-hover:text-primary transition-colors">Resurrection<span class="font-light text-gray-400">Empowerment</span></h1>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors" href="<?php echo BASE_URL; ?>">Home</a>
                <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors" href="<?php echo BASE_URL; ?>/#how-it-works">How it Works</a>
                <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors" href="<?php echo BASE_URL; ?>/#calculator">Calculators</a>
                <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors" href="<?php echo BASE_URL; ?>/#faqs">FAQs</a>
            </div>

            <div class="flex items-center gap-3">
                <?php if (is_logged_in()): ?>
                    <a href="<?php echo BASE_URL; ?>/user/dashboard.php" class="bg-primary hover:bg-primary-hover text-background-dark text-sm font-bold px-6 py-2.5 rounded-full shadow-neon transition-all hover:scale-105 active:scale-95 flex items-center gap-1">
                        Dashboard
                        <span class="material-symbols-outlined text-[18px]">dashboard</span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/login.php" class="hidden sm:flex text-sm font-bold text-white px-5 py-2.5 rounded-full hover:bg-white/5 transition-colors">
                        Login
                    </a>
                    <a href="<?php echo BASE_URL; ?>/register.php" class="hidden md:flex bg-primary hover:bg-primary-hover text-background-dark text-sm font-bold px-6 py-2.5 rounded-full shadow-neon transition-all hover:scale-105 active:scale-95 items-center gap-1">
                        Sign Up
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                <?php endif; ?>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-white hover:text-primary transition-colors p-1">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden absolute top-full left-0 w-full bg-surface-dark/95 backdrop-blur-xl border-b border-white/5 p-6 flex flex-col gap-4 shadow-2xl border-t border-white/5">
            <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors py-2 border-b border-white/5" href="<?php echo BASE_URL; ?>">Home</a>
            <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors py-2 border-b border-white/5" href="<?php echo BASE_URL; ?>/#how-it-works">How it Works</a>
            <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors py-2 border-b border-white/5" href="<?php echo BASE_URL; ?>/#calculator">Calculators</a>
            <a class="text-sm font-medium text-gray-300 hover:text-white transition-colors py-2" href="<?php echo BASE_URL; ?>/#faqs">FAQs</a>
            <?php if (!is_logged_in()): ?>
                <a href="<?php echo BASE_URL; ?>/login.php" class="sm:hidden text-sm font-medium text-gray-300 hover:text-white transition-colors py-2 border-t border-white/5">Login</a>
                <a href="<?php echo BASE_URL; ?>/register.php" class="text-sm font-bold text-primary hover:text-white transition-colors py-2 border-t border-white/5 flex items-center justify-between">
                    Sign Up
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            <?php endif; ?>
        </div>

        <script>
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                const icon = mobileMenuBtn.querySelector('span');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.textContent = 'menu';
                } else {
                    icon.textContent = 'close';
                }
            });
        </script>
    </nav>