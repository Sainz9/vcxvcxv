<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обой наана, солино, Эмульс хийнэ | Мэргэжлийн засвар</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #d97706; /* Үндсэн шаргал */
            --primary-dark: #b45309;   /* Харанхуй шаргал (hover үед) */
            --primary-gradient: linear-gradient(135deg, #d97706 0%, #fbbf24 100%); /* Гоё уусалт */
            --secondary-color: #0f172a; /* Гүн хар хөх */
            --text-color: #334155;      /* Зөөлөн хар */
            --light-bg: #fffbeb;        /* Маш бүдэг шаргал дэвсгэр */
            --white: #ffffff;
            --success-color: #22c55e;   /* Ногоон (утасны товч) */
            
            /* Сүүдэрнүүд */
            --shadow-sm: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);
            --shadow-md: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.7;
            color: var(--text-color);
            background-color: #fafafa;
        }

        .container {
            max-width: 1150px;
            margin: 0 auto;
            padding: 0 25px;
        }

        /* === HEADER & NAV === */
        header {
            background: rgba(255, 255, 255, 0.95); /* Ялимгүй нэвт харагддаг */
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-sm);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px; /* Өндрийг бага зэрэг нэмсэн */
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--secondary-color);
            text-decoration: none;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--secondary-color);
            margin-left: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            position: relative;
            padding: 5px 0;
            transition: color 0.3s;
        }

        /* Цэсний доогуур зураас гүйх эффект */
        .nav-links a:not(.btn-nav-call)::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 0;
            background-color: var(--primary-color);
            transition: width 0.3s ease-in-out;
            border-radius: 2px;
        }

        .nav-links a:not(.btn-nav-call):hover::after {
            width: 100%;
        }

        .nav-links a:hover { color: var(--primary-color); }

        .btn-nav-call {
            background: var(--primary-gradient);
            color: white !important;
            padding: 12px 24px;
            border-radius: 50px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }
        
        .btn-nav-call:hover { 
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* === HERO BANNER === */
        .hero-banner {
            margin-top: 80px;
            width: 100%;
            position: relative;
            box-shadow: var(--shadow-md);
        }
        
        .hero-banner img {
            width: 100%;
            height: auto;
            max-height: 650px;
            object-fit: cover;
            display: block;
        }

        /* === VIDEO SECTION === */
        .video-section {
            background-color: var(--white);
            padding: 50px 20px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .fb-link-card {
            background: #f8fafc;
            padding: 35px;
            border-radius: 20px;
            max-width: 550px;
            margin: 0 auto;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
        }

        .fb-link-card h3 { color: var(--secondary-color); }

        .btn-fb {
            display: inline-flex;
            align-items: center;
            background: #1877F2;
            color: white;
            padding: 12px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            transition: 0.3s;
            box-shadow: var(--shadow-sm);
        }
        .btn-fb:hover { background: #166fe5; transform: translateY(-2px); box-shadow: var(--shadow-md);}

        /* === INTRO TEXT === */
        .intro-text {
            text-align: center;
            padding: 80px 20px;
            background: var(--light-bg);
            /* Газрын зураг шиг хээтэй дэвсгэр (сонголттой) */
            background-image: radial-gradient(#d97706 0.5px, transparent 0.5px), radial-gradient(#d97706 0.5px, var(--light-bg) 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            opacity: 1;
        }

        .intro-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            line-height: 1.2;
            color: var(--secondary-color);
            margin-bottom: 25px;
        }
        
        .intro-text p {
            font-size: 1.25rem;
            max-width: 750px;
            margin: 0 auto 40px;
            color: #555;
        }

        /* Гол товчлуурын загвар */
        .btn-main {
            display: inline-block;
            padding: 18px 40px;
            background: var(--primary-gradient);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-md);
            letter-spacing: 0.5px;
        }

        .btn-main:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        /* === GENERAL SECTIONS === */
        .section { padding: 100px 0; }
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 60px;
            color: var(--secondary-color);
            font-family: 'Playfair Display', serif;
            position: relative;
            padding-bottom: 20px;
        }
        
        /* Гарчгийн доорх жижиг зураас */
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        /* === SERVICES GRID === */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .service-card {
            background: var(--white);
            padding: 50px 35px;
            text-align: center;
            border-radius: 25px;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s ease;
            border: 1px solid #f1f5f9;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .service-icon {
            font-size: 4rem;
            margin-bottom: 30px;
            display: inline-block;
            background: var(--light-bg);
            padding: 20px;
            border-radius: 50%;
            color: var(--primary-color);
        }
        
        .service-card h3 {
            font-size: 1.5rem;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        /* === PRICING SECTION === */
        .pricing-section {
            background: linear-gradient(to bottom, #f8fafc, #fff);
            border-top: 1px solid #e2e8f0;
        }

        .pricing-grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 35px;
            align-items: center;
        }

        .price-card {
            background: var(--white);
            padding: 45px;
            border-radius: 30px;
            text-align: center;
            box-shadow: var(--shadow-md);
            border: 1px solid #f1f5f9;
            position: relative;
            transition: all 0.4s ease;
            flex: 1;
            min-width: 320px;
            max-width: 420px;
        }

        .price-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-lg);
        }

        /* Онцлох картын загвар */
        .price-card.featured {
            border: 3px solid var(--primary-color);
            transform: scale(1.08);
            box-shadow: var(--shadow-lg);
            z-index: 2;
        }
        .price-card.featured:hover { transform: scale(1.08) translateY(-12px); }

        .popular-badge {
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary-gradient);
            color: white;
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 800;
            letter-spacing: 1px;
            box-shadow: var(--shadow-sm);
        }

        .price-title { 
            font-size: 1.6rem; 
            font-weight: 800; 
            color: var(--secondary-color); 
            margin-bottom: 20px; 
        }
        .price-amount { 
            font-size: 3rem; 
            font-weight: 900; 
            color: var(--primary-color); 
            line-height: 1;
            margin-bottom: 10px; 
        }
        .price-unit { font-size: 1.1rem; color: #64748b; font-weight: 500; }
        
        .price-features { list-style: none; margin: 35px 0; text-align: left; padding: 0 20px; }
        .price-features li {
            margin-bottom: 15px;
            padding-left: 35px;
            position: relative;
            color: var(--text-color);
            font-size: 1.05rem;
        }
        .price-features li::before {
            content: "✓";
            color: var(--white);
            background: var(--success-color);
            position: absolute;
            left: 0;
            top: 2px;
            font-weight: bold;
            font-size: 0.8rem;
            padding: 2px;
            border-radius: 50%;
            width: 24px; height: 24px;
            display: flex; align-items: center; justify-content: center;
        }

        .price-note { font-size: 0.95rem; color: #94a3b8; margin-top: 25px; font-style: italic; }

        /* === PORTFOLIO === */
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 30px;
        }
        .portfolio-item { 
            height: 350px; 
            border-radius: 20px; 
            overflow: hidden; 
            box-shadow: var(--shadow-sm);
            position: relative;
        }
        .portfolio-item img { 
            width: 100%; height: 100%; 
            object-fit: cover; 
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .portfolio-item:hover img { transform: scale(1.1); }
        
        /* Зурган дээрх бүрхүүл (Optional) */
        .portfolio-item::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.4), transparent);
            opacity: 0;
            transition: 0.3s;
        }
        .portfolio-item:hover::after { opacity: 1; }


        /* === FOOTER === */
        footer { 
            background: var(--secondary-color); 
            color: #cbd5e1; 
            text-align: center; 
            padding: 50px 0; 
            margin-top: auto; 
        }
        footer a { color: var(--primary-color); text-decoration: none; font-weight: bold; }
        footer p { margin: 15px 0; }

        /* === MOBILE BUTTON === */
        .mobile-call-btn {
            display: none;
            position: fixed;
            bottom: 30px; right: 30px;
            background: var(--success-color); 
            color: white;
            padding: 18px 35px; 
            border-radius: 50px;
            text-decoration: none; font-weight: bold; font-size: 1.2rem;
            box-shadow: var(--shadow-lg); 
            z-index: 2000;
            align-items: center;
            transition: 0.3s;
        }
        .mobile-call-btn:hover { transform: scale(1.05); }
        
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .mobile-call-btn { display: flex; }
            header { height: 70px; }
            nav { height: 70px; }
            .hero-banner { margin-top: 70px; }
            .intro-text h1 { font-size: 2.2rem; }
            .section-title { font-size: 2rem; }
            .price-card.featured { transform: scale(1); margin: 20px 0; border-width: 2px;}
            .price-card { padding: 35px 25px; }
            .portfolio-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <nav>
                <a href="#" class="logo-text">ЗАСВАР ҮЙЛЧИЛГЭЭ</a>
                <div class="nav-links">
                    <a href="#services">Үйлчилгээ</a>
                    <a href="#pricing">Үнэ тариф</a>
                    <a href="#portfolio">Хийсэн ажлууд</a>
                    <a href="tel:88896270" class="btn-nav-call">📞 8889-6270</a>
                </div>
            </nav>
        </div>
    </header>

    <section class="hero-banner">
        <img src="{{ asset('images/unnamed.png') }}" alt="Обой наалт banner"> 
    </section>

    <section class="video-section">
        <div class="container">
            <div class="fb-link-card">
                <h3>Ажлын явцын бичлэг үзэх</h3>
                <p style="margin-top: 15px; color: #666;">Та манай ажлын явцыг Facebook хуудаснаас дэлгэрэнгүй үзнэ үү.</p>
                <a href="https://www.facebook.com/share/r/16gZo8p6RE/" target="_blank" class="btn-fb">
                    <span style="margin-right: 10px; font-size: 1.2rem;">▶</span> Facebook дээр үзэх
                </a>
            </div>
        </div>
    </section>

    <section class="intro-text">
        <div class="container">
            <h1>Обой наана, солино, Эмульс хийнэ</h1>
            <p>Чанартай материал, мэргэжлийн гүйцэтгэл. Таны гэрийн өнгө үзэмжийг бид хариуцна. Утас: 8889-6270</p>
            <a href="tel:88896270" class="btn-main">Холбогдох</a>
        </div>
    </section>

    <section id="services" class="section">
        <div class="container">
            <h2 class="section-title">Бидний ажил</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">📜</div>
                    <h3>Бүх төрлийн обой наалт</h3>
                    <p>Энгийн, фото, торгон, 3D гээд бүх төрлийн обойг мэргэжлийн түвшинд, зөрүүгүй наана.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🖌️</div>
                    <h3>Эмульс & Будаг</h3>
                    <p>Тааз, ханын эмульс болон бүх төрлийн будгийн ажлыг чанартай гүйцэтгэнэ.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🛠️</div>
                    <h3>Засвар үйлчилгээ</h3>
                    <p>Обой солих, хуулах, хана бэлтгэх, замаск татах зэрэг засварын ажлууд.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="pricing" class="section pricing-section">
        <div class="container">
            <h2 class="section-title">Үнэ тариф</h2>
            <div class="pricing-grid">
                
                <div class="price-card">
                    <div class="price-title">Эмульс & Засвар</div>
                    <div class="price-amount">3,500₮<span class="price-unit"> / мкв-аас</span></div>
                    <ul class="price-features">
                        <li>Ханын замаск татах</li>
                        <li>Грунт хийх</li>
                        <li>Эмульс хийх</li>
                        <li>Хуучин обой хуулах</li>
                    </ul>
                    <a href="tel:88896270" class="btn-main" style="background: var(--secondary-color); font-size: 0.9rem; padding: 15px 30px;">Захиалга өгөх </a>
                </div>

                <div class="price-card featured">
                    <div class="popular-badge">Обой үнэ</div>
                    <div class="price-title">Обой</div>
                    <div class="price-amount">6,000₮<span class="price-unit"> / мкв-аас</span></div>
                    <ul class="price-features">
                        <li>Бүх төрлийн цаасан обой</li>
                        <li>Хээ тааруулж наана</li>
                        <li>Түргэн шуурхай</li>
                        <li>Цэвэрхэн гүйцэтгэл</li>
                        <li>Фото, Торгон обой (Үнэ тохирнo)</li>
                    </ul>
                    <a href="tel:88896270" class="btn-main">Захиалга өгөх </a>
                </div>

            </div>
            <p class="price-note">* Үнэ нь хананы байдал болон ажлын хэмжээнээс шалтгаалж өөрчлөгдөх боломжтой.</p>
        </div>
    </section>

<section id="portfolio" class="section portfolio">
        <div class="container">
            <h2 class="section-title">Хийсэн ажлуудаас</h2>
            <div class="portfolio-grid">
                <div class="portfolio-item">
                    <img src="https://scontent.fuln8-1.fna.fbcdn.net/v/t39.30808-6/286124536_725256182013579_1990562888468737058_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=ckUSYfX58jgQ7kNvwFmp31C&_nc_oc=AdmHK5RcaIwdRlgNAX_Lcfd_4HhfyQ1NBlvl5S9b2XOC77ultq_iXoDvOBdcEhQ6Jik&_nc_zt=23&_nc_ht=scontent.fuln8-1.fna&_nc_gid=ejhrmtp3KU1_QNncNnmz-w&oh=00_AfrnFYsJOOC-BHsZedIBDHQ5P78qqMXWK18LZ7iiqxC1MQ&oe=696F85E1" alt="Фото обой наах явц">
                </div>
                
                <div class="portfolio-item">
                    <img src="https://scontent.fuln8-1.fna.fbcdn.net/v/t39.30808-6/476836923_1312065913332600_9080851566776822814_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=833d8c&_nc_ohc=qjUKSd_V4zsQ7kNvwEm9QKk&_nc_oc=AdmFrEYSFXBFoJqMiirsShVaWrVWPBcGiTCg1WuYxtEaB2kkTk8N0XW8M2D7mQKQ2m4&_nc_zt=23&_nc_ht=scontent.fuln8-1.fna&_nc_gid=f6XchLrRGl9HkWUVyNlyig&oh=00_AfoMIC-lkg-HwUkPjsuvPKc_5fiU7Cd0X7Xpw87kAsq7Xw&oe=696F6A60"alt="Жишээ ажил 1">
                </div>
                <div class="portfolio-item">
                    <img src="https://scontent.fuln2-2.fna.fbcdn.net/v/t39.30808-6/476437611_1312066113332580_8723974551271622822_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=833d8c&_nc_ohc=Ntx7mLh6aI8Q7kNvwF7Vkbq&_nc_oc=AdmNO9bc1PsyBWcLzf8XjBsrce8-Dycr3UektOx-zOutGQgFjnDJ9vfiULcC09sY2-w&_nc_zt=23&_nc_ht=scontent.fuln2-2.fna&_nc_gid=ZTk9vt7xm9sZYELKlQWEhQ&oh=00_AfrV09A0zKnSXZVmM0h3egIkZ8D8u4XDorTVsZJhgdpBvg&oe=696F639D" alt="Жишээ ажил 2">
                </div>
                <div class="portfolio-item">
                    <img src="https://scontent.fuln8-1.fna.fbcdn.net/v/t39.30808-6/476800119_1312065896665935_8479127039944322315_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=833d8c&_nc_ohc=sGk3ln-EWy0Q7kNvwEhw_D8&_nc_oc=Adm6q8AEVi3oxEjyyTCaxRuDT64_xv0XMKcyh2Vm5i7dq_lXzxUVsCa_7-k_i9YaXpU&_nc_zt=23&_nc_ht=scontent.fuln8-1.fna&_nc_gid=oIctwApDosVQYxX-_3CKkA&oh=00_Afo0SZ1bbZMfbmJSSqDWYsK4vmGUoa0IgoTgcBZXfF-xHw&oe=696F778C"  alt="Жишээ ажил 2">
                </div>
            </div>
        </div>
    </section>


    <footer>
        <div class="container">
            <p>Холбогдох утас: <a href="tel:88896270">8889-6270</a></p>
            <p>Мэргэжлийн обой наалт, засварын үйлчилгээ.</p>
            <p>&copy; {{ date('Y') }} Бүх эрх хуулиар хамгаалагдсан.</p>
        </div>
    </footer>

    <a href="tel:88896270" class="mobile-call-btn">
        <span style="margin-right: 10px;">📞</span> Залгах: 8889-6270
    </a>

</body>
</html>