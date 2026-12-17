<?php
session_start();
$active_form = $_SESSION['active_form'] ?? '';

if (empty($active_form)) {
    if (isset($_GET['active']) && $_GET['active'] === 'register') {
        $active_form = 'register';
    } else {
        $active_form = 'login';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poultry Production, Inventory, Sales Tracking & Ordering System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #212529;
            background-color: #fEF8E9;
        }

        header {
            background: linear-gradient(135deg, #F9E816 10%, #FFCC0F 80%);
            color: #009563;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
            gap: 1rem;
        }

        .logo-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #009563;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
        }

        .logo-img:hover {
            transform: scale(1.05) rotate(5deg);
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, #009563, #00bb64);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: #009563;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .hero {
            background: linear-gradient(135deg, #F9E816 80%, #FFCC0F 20%);
            background-size: cover;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #009563;
            margin-top: 80px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease-out;
            background: linear-gradient(45deg, #009563, #00bb64);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin: 0 auto 2rem auto;
            max-width: 800px;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .cta-btn {
            background: #009563;
            color: #F9E816;
            padding: 1.2rem 3rem;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 10px 30px rgba(253, 126, 20, 0.4);
            transition: all 0.4s;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .cta-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(253, 126, 20, 0.6);
        }

        section {
            padding: 6rem 2rem;
            /* max-width: 1200px; */
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            font-size: 2.8rem;
            margin-bottom: 1rem;
            color: #28a745;
        }

        .subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 4rem;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
        }

        .feature-card {
            background: #ffffff;
            padding: 3rem 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.4s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 4.5rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: #28a745;
        }

        .feature-list {
            list-style: none;
            text-align: left;
        }

        .feature-list li {
            padding: 0.8rem 0;
            padding-left: 2rem;
            position: relative;
        }

        .feature-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .stats {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            text-align: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2.5rem;
        }

        .stat {
            font-size: 3.5rem;
            color: #28a745;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .benefits {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .benefit-card {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: #ffffff;
            padding: 2.5rem;
            border-radius: 15px;
            text-align: center;
        }
        .faq {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            margin-bottom: 1.5rem;
            border: 2px solid #eee;
            border-radius: 10px;
            overflow: hidden;
        }

        .faq-question {
            background: #28a745;
            color: #ffffff;
            padding: 1.5rem;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .faq-question:hover {
            background: #20c997
        }

        .faq-answer {
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s;
        }

        .faq-answer.active {
            padding: 1.5rem;
            max-height: 200px;
            background: #f8f9fa;
        }

        footer {
            background: #212529;
            color: #ffffff;
            text-align: center;
            padding: 3rem 2rem;
        }

        .auth-dropdown {
            position: relative;
        }

        .auth-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #ffffff;
            min-width: 180px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
            z-index: 1001;
        }

        .auth-dropdown:hover .auth-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .auth-menu a {
            display: block;
            padding: 1rem 1.5rem;
            color: #212529;
            text-decoration: none;
            border-bottom: 1px solid #eee;
        }

        .auth-menu a:last-child {
            border-bottom: none;
        }

        .auth-menu a:hover {
            background: #f8f9fa;
            color: #28a745;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            section {
                padding: 4rem 1rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <div class="logo-img">
                    <img src="./system/images/logo.png" alt="PoultryPro"
                        style="width:100%; height:100%; border-radius: inherit; object-fit: cover;">
                </div>
                <span class="logo-text">PoultryPro System</span>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#benefits">Benefits</a></li>
                <li><a href="./system/index.php?active=login">Login</a></li>
                <li><a href="./system/index.php?active=register">Register</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Complete Poultry Business Management System</h1>
            <p>Transform your poultry operations with our integrated platform that tracks every aspect from production
                to delivery. Real-time data, automated workflows, and actionable insights to maximize profitability and
                efficiency.</p>
            <a href="#features" class="cta-btn">Discover More</a>
        </div>
    </section>

    <section id="features">
        <h2>Comprehensive Feature Set</h2>
        <p class="subtitle">Powerful tools designed specifically for modern poultry businesses of all sizes</p>
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">🐔</div>
                <h3>Advanced Poultry Production Tracking</h3>
                <ul class="feature-list">
                    <li>Daily egg production monitoring </li>
                    <li>Layer performance metrics </li>
                    <li>Mortality rate tracking and alerts</li>
                </ul>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Smart Inventory Management</h3>
                <ul class="feature-list">
                    <li>Real-time poultry stock levels by category and age</li>
                    <li>Automatic low-stock reorder notifications</li>
                    <li>Supplier price comparison and order history</li>
                </ul>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Intelligent Sales Tracking</h3>
                <ul class="feature-list">
                    <li>Live sales dashboard with real-time revenue tracking</li>
                    <li>Sales trend analysis by product and period</li>
                    <li>Payment gateway integration</li>

                </ul>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Streamlined Ordering System</h3>
                <ul class="feature-list">
                    <li>Customer order portal with real-time availability check</li>
                    <li>Automated order confirmation and status updates</li>
                    <li>Multi-location inventory allocation</li>
                </ul>
            </div>
        </div>
    </section>

    <section id="benefits" class="stats">
        <h2>Key Benefits & Proven Results</h2>
        <p class="subtitle">Transform your poultry business with measurable outcomes</p>
        <div class="stats-grid">
            <div>
                <div class="stat">47%</div>
                <p>Increased Production Efficiency</p>
            </div>
            <div>
                <div class="stat">99.5%</div>
                <p>Inventory Accuracy</p>
            </div>
            <div>
                <div class="stat">68%</div>
                <p>Reduced Manual Work</p>
            </div>
            <div>
                <div class="stat">$240K</div>
                <p>Average Annual Savings</p>
            </div>
        </div>
        <div class="benefits">
            <div class="benefit-card">
                <h3>Reduced Waste</h3>
                <p>Eliminate overstocking and spoilage with precise inventory forecasting.</p>
            </div>
            <div class="benefit-card">
                <h3>Maximized Revenue</h3>
                <p>Dynamic pricing and demand forecasting optimize every transaction.</p>
            </div>
            <div class="benefit-card">
                <h3>Compliance Ready</h3>
                <p>Complete audit trails for food safety and production traceability.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 PoultryPro System | Optimized for Poultry Success | Trusted by 500+ farms worldwide</p>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', e => {
                e.preventDefault();
                const target = document.querySelector(anchor.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });

        document.querySelectorAll('.faq-question').forEach(q => {
            q.addEventListener('click', () => q.nextElementSibling.classList.toggle('active'));
        });

        const stats = document.querySelectorAll('.stat');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    stats.forEach(stat => {
                        const target = parseFloat(stat.textContent);
                        let start = 0;
                        const timer = setInterval(() => {
                            start += target / 50;
                            if (start >= target) {
                                stat.textContent = target.toFixed(1) + '%';
                                clearInterval(timer);
                            } else stat.textContent = start.toFixed(1);
                        }, 20);
                    });
                }
            });
        });
        observer.observe(document.querySelector('.stats'));
    </script>
</body>

</html>