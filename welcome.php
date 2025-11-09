<?php
session_start();
require_once 'config.php';

$logged_in = isset($_SESSION['user_id']);
$username = $logged_in ? $_SESSION['username'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="sq">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Math Challenge</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            line-height: 1.6;
        }

        /* Header & Navigation */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }

        .logo span:first-child {
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .nav-links a:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 2rem;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .hero p {
            font-size: 1.3rem;
            max-width: 800px;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            line-height: 1.8;
            position: relative;
            z-index: 1;
        }

        .cta-button {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1;
        }

        .cta-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Features Section */
        .features {
            padding: 6rem 0;
            background: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.2rem;
            color: #666;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* About Section */
        .about {
            padding: 6rem 0;
            background: white;
        }

        .about-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-text h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 2rem;
        }

        .about-text p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }

        .about-image {
            text-align: center;
        }

        .about-image span {
            font-size: 8rem;
            opacity: 0.8;
        }

        /* Footer */
        footer {
            background: #2d3748;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }

        .footer-content .logo {
            justify-content: center;
            margin-bottom: 2rem;
            color: white;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #cbd5e0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: white;
        }

        .copyright {
            color: #a0aec0;
            font-size: 0.9rem;
            border-top: 1px solid #4a5568;
            padding-top: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .about-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .about-image span {
                font-size: 6rem;
            }

            .footer-links {
                flex-direction: column;
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .feature-card, .about-content, .hero > * {
            animation: fadeInUp 0.6s ease-out;
        }

        /* User Info Section */
        .user-welcome {
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .user-welcome h3 {
            color: white;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .user-welcome p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 0;
        }

        .user-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 1rem;
        }

        .user-actions .btn {
            padding: 0.8rem 1.5rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .user-actions .btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav>
            <div class="logo">
                <span>🧮</span>
                <span>Math Challenge</span>
            </div>
            <div class="nav-links">
                <a href="game.php">Loja</a>
                <a href="#features">Karakteristikat</a>
                <a href="#about">Rreth Nesh</a>
                <?php if ($logged_in): ?>
                    <a href="logout.php">Dil</a>
                <?php else: ?>
                    <a href="login.php">Dil</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <?php if ($logged_in): ?>
            <div class="user-welcome">
                <h3>Mirë se erdhe, <?php echo htmlspecialchars($username); ?>! 👋</h3>
                <p>Gati për të filluar sfidën matematikore?</p>
                <div class="user-actions">
                    <a href="game.php" class="btn">Vazhdo Lojen</a>
                </div>
            </div>
        <?php endif; ?>

        <h1>Mirësevini në Math Challenge</h1>
        <p>"Sfida Matematike" është një lojë interaktive logjike e krijuar për të testuar dhe zhvilluar aftësitë e mendimit matematikor. Loja kombinon argëtimin me mësimin, duke e bërë matematikën më të lehtë dhe më tërheqëse për çdo përdorues.</p>
        <a href="<?php echo $logged_in ? 'game.php' : 'game.php'; ?>" class="cta-button">
            <?php echo $logged_in ? 'Vazhdo të Luash' : 'Filloni Tani'; ?>
        </a>
    </section>

    <!-- Features Section -->  
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Pse të zgjidhni Math Challenge?</h2>
                <p>Zbuloni karakteristikat unike që e bëjnë këtë lojë të veçantë</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Nivele të Ndryshme Vështirësie</h3>
                    <p>Zgjidhni midis niveleve të lehta, mesatare dhe të vështira sipas aftësive tuaja.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⏱️</div>
                    <h3>Sfidë Kundër Kohës</h3>
                    <p>Testoni shpejtësinë tuaj të mendimit me kufizime kohe për çdo pyetje.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Gjurmim i Progresit</h3>
                    <p>Shikoni progresin tuaj nëpërmjet një sistemi pikësh dhe statistikash të hollësishme.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏆</div>
                    <h3>Sistem Shpërblimesh</h3>
                    <p>Fitoni çmime, trofe dhe pozicione në tabelën e liderëve.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Konkurrim me Miq</h3>
                    <p>Sfidoni miqtë tuaj dhe shikoni kush është më i shpejtë në matematikë.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Design Responsiv</h3>
                    <p>Luaj në çdo pajisje - kompjuter, tablet ose telefon.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Rreth Krijuesit</h2>
                    <p>Math Challenge është krijuar nga një ekip i apasionuar pas edukimit dhe teknologjisë, me qëllim të bërjes së të mësuarit të matematikës më të lehtë dhe më argëtuese për të gjithë.</p>
                    <p>Ne besojmë se matematika është thelbësore për zhvillimin e të menduarit kritik dhe zgjidhjen e problemeve, dhe synojmë ta bëjmë atë të arritshme për të gjithë nëpërmjet lojërave interaktive.</p>
                    <p>Loja jonë është e përshtatur për të gjitha moshat dhe nivelet e njohurive, duke ofruar një udhëtim të mëtejshëm në botën magjike të matematikës.</p>
                    <?php if (!$logged_in): ?>
                        <p><strong>Bashkohuni me ne sot dhe filloni aventurën tuaj matematikore!</strong></p>
                    <?php endif; ?>
                </div>
                <div class="about-image">
                    <span>🧠</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section (only for logged in users) -->
    <?php if ($logged_in): ?>
    <section class="features" style="background: #e8f4f8;">
        <div class="container">
            <div class="section-title">
                <h2>Progresi Juaj</h2>
                <p>Shikoni se si po përparoni në sfidat matematikore</p>
            </div>
            <div class="features-grid">
                <div class="feature-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                    <div class="feature-icon">⭐</div>
                    <h3>Niveli Aktual</h3>
                    <p style="font-size: 2rem; font-weight: bold; margin: 0;">1</p>
                    <p>Fillestar</p>
                </div>
                <div class="feature-card" style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white;">
                    <div class="feature-icon">🏆</div>
                    <h3>Pikët e Grumbulluara</h3>
                    <p style="font-size: 2rem; font-weight: bold; margin: 0;">0</p>
                    <p>Pikë totale</p>
                </div>
                <div class="feature-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white;">
                    <div class="feature-icon">✅</div>
                    <h3>Sfida të Përfunduara</h3>
                    <p style="font-size: 2rem; font-weight: bold; margin: 0;">0</p>
                    <p>Sfida të kryera</p>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="logo">
                <span>🧮</span>
                <span>Math Challenge</span>
            </div>
            <div class="footer-links">
                <a href="welcome.php">Kryefaqja</a>
                <a href="game.php">Loja</a>
                <a href="#features">Karakteristikat</a>
                <a href="#about">Rreth Nesh</a>
                <a href="#">Kontakt</a>
                <?php if ($logged_in): ?>
                    <a href="logout.php">Dil</a>
                <?php endif; ?>
            </div>
            <p class="copyright">© <?php echo date('Y'); ?> Math Challenge. Të gjitha të drejtat e rezervuara.</p>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease-out forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card, .about-content').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>