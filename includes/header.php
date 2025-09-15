<?php
// includes/header.php
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($profile['full_name'] ?? 'Portfolio'); ?> - <?php echo htmlspecialchars($profile['title'] ?? 'Developer'); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Portfolio website of <?php echo htmlspecialchars($profile['full_name'] ?? 'Developer'); ?>, <?php echo htmlspecialchars($profile['title'] ?? 'Professional'); ?>">
    <meta name="keywords" content="developer, web developer, portfolio, <?php echo htmlspecialchars($profile['full_name'] ?? ''); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($profile['full_name'] ?? ''); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($profile['full_name'] ?? 'Portfolio'); ?> - <?php echo htmlspecialchars($profile['title'] ?? 'Developer'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($profile['bio'] ?? 'Professional portfolio website'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="/assets/images/<?php echo htmlspecialchars($profile['profile_image'] ?? 'default.jpg'); ?>">
    
    <!-- External Scripts & Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&family=Montserrat+Alternates:wght@800&display=swap" rel="stylesheet">
    
    <style>
        /* ========================================= */
        /* BASE TYPOGRAPHY                          */
        /* ========================================= */
        body { 
            font-family: 'Inter', sans-serif; 
        }
        .font-brand { font-family: 'Montserrat Alternates', sans-serif; }
        
        /* Layer 0: Latar Belakang Utama dengan Gambar Noise */
        #home {
            background-image: url('/assets/images/noise-bg.png');
            background-size: cover;
            background-position: center;
        }

        
        /* Noise Texture Effect */
        .noise-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25px 25px, rgba(0,0,0,.1) 2%, transparent 2%), 
                radial-gradient(circle at 75px 75px, rgba(0,0,0,.05) 2%, transparent 2%);
            background-size: 100px 100px;
            background-position: 0 0, 50px 50px;
            opacity: 0.4;
            z-index: 1;
        }
        
        /* Yellow Gradient Background */
        .yellow-gradient {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 35%, #fff9c4 100%);
        }
        
        /* Backdrop Blur Effect */
        .text-blur-bg {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        
        /* ========================================= */
        /* NAVIGATION STYLING                       */
        /* ========================================= */
        .nav-pill {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .nav-pill a.active {
            background: rgba(255, 255, 255, 0.2);
        }
        
        /* ========================================= */
        /* SCROLL DOWN ANIMATION                    */
        /* ========================================= */
        .scroll-down-mouse {
            width: 28px;
            height: 48px;
            border: 2px solid #18181b;
            border-radius: 60px;
            position: relative;
        }
        
        .scroll-down-mouse::before {
            content: '';
            width: 6px;
            height: 6px;
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #18181b;
            border-radius: 50%;
            opacity: 1;
            animation: scroll-animation 2s infinite;
        }

        @keyframes scroll-animation {
            0% {
                opacity: 1;
                transform: translate(-50%, 0);
            }
            100% {
                opacity: 0;
                transform: translate(-50%, 20px);
            }
        }
        
        /* ========================================= */
        /* FAQ ACCORDION                            */
        /* ========================================= */
        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .faq-content.active {
            max-height: 200px;
        }
        
        /* ========================================= */
        /* RESPONSIVE UTILITIES                     */
        /* ========================================= */
        @media (max-width: 768px) {
            .hero-text {
                font-size: clamp(3rem, 12vw, 6rem);
            }
        }
        
        /* ========================================= */
        /* SMOOTH SCROLL BEHAVIOR                   */
        /* ========================================= */
        html {
            scroll-behavior: smooth;
        }
        
        /* CSS BARU UNTUK ANIMASI HALUS */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            opacity: 0; /* Mulai dari transparan */
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .animate-fade-in-up-delay {
            opacity: 0; /* Mulai dari transparan */
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.3s; /* Delay sebelum animasi dimulai */
        }
        .text-stroke {
            color: transparent;
            -webkit-text-stroke: 1px rgba(0, 0, 0, 0.1);
            text-stroke: 1px rgba(0, 0, 0, 0.1);
        }
    </style>

</head>
<body class="bg-white text-zinc-800">
    <!-- ========================================= -->
    <!-- NAVIGATION HEADER                        -->
    <!-- ========================================= -->
   <header class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50">
    <nav class="nav-pill rounded-full px-2 py-2">
        <div class="flex space-x-1">
            <?php
            // Mendapatkan nama file dari URL saat ini, contoh: "about.php"
            $currentPage = basename($_SERVER['SCRIPT_NAME']);
            ?>

            <!-- Link Home/Index -->
            <a href="/" class="nav-link text-white py-2 px-6 rounded-full text-sm font-medium hover:bg-white/20 transition-all duration-300 <?php echo ($currentPage == 'index.php' || $_SERVER['REQUEST_URI'] == '/') ? 'active' : ''; ?>">
                <span class="flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span>Home</span>
                </span>
            </a>

            <!-- Link About -->
            <a href="/pages/about.php" class="nav-link text-white py-2 px-6 rounded-full text-sm font-medium hover:bg-white/20 transition-all duration-300 <?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>">
                About
            </a>

            <!-- Link Projects -->
            <a href="/pages/projects.php" class="nav-link text-white py-2 px-6 rounded-full text-sm font-medium hover:bg-white/20 transition-all duration-300 <?php echo ($currentPage == 'projects.php' || $currentPage == 'project-detail.php') ? 'active' : ''; ?>">
                Projects
            </a>

            <!-- Link Testimonials (jika ada halamannya) -->
            <!-- <a href="/pages/testimonials.php" class="nav-link text-white py-2 px-6 rounded-full text-sm font-medium hover:bg-white/20 transition-all duration-300 <?php echo ($currentPage == 'testimonials.php') ? 'active' : ''; ?>">
                Testimonials
            </a> -->

            <!-- Link Contact -->
            <a href="/pages/contact.php" class="nav-link text-white py-2 px-6 rounded-full text-sm font-medium hover:bg-white/20 transition-all duration-300 <?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>">
                Contact
            </a>
        </div>
    </nav>
</header>

    <!-- JavaScript for Navigation Active State -->
    <script>
        // Update active navigation based on scroll position
        window.addEventListener('scroll', function() {
            const sections = ['home', 'about', 'services', 'projects', 'testimonials', 'contact'];
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    const rect = element.getBoundingClientRect();
                    if (rect.top <= 100 && rect.bottom >= 100) {
                        current = section;
                    }
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });

        // FAQ Toggle Function
        function toggleFAQ(element) {
            const content = element.nextElementSibling;
            const icon = element.querySelector('.faq-icon');
            
            content.classList.toggle('active');
            icon.style.transform = content.classList.contains('active') ? 'rotate(45deg)' : 'rotate(0deg)';
        }
    </script>