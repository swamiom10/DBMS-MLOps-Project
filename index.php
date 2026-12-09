
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Notes Sharing System</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f8faff;
            color: #172554;
        }

        /* NAVBAR */

        header {
            width: 100%;
            padding: 18px 8%;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 20px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 21px;
            font-weight: 800;
            color: #2449a5;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        nav a {
            text-decoration: none;
            color: #334155;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: #536dfe;
        }

        .nav-btn {
            background: #425bd6;
            color: white !important;
            padding: 11px 22px;
            border-radius: 9px;
        }

        .nav-btn:hover {
            background: #293eac;
        }

        /* HERO SECTION */

        .hero {
            min-height: 570px;
            padding: 90px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            background: linear-gradient(120deg, #eaf0ff, #f5edff, #eef7ff);
        }

        .hero-content {
            max-width: 600px;
        }

        .tag {
            display: inline-block;
            background: #e0e7ff;
            color: #3949ab;
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.25;
            color: #172554;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #536dfe;
        }

        .hero p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            padding: 14px 25px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .primary {
            background: #425bd6;
            color: white;
            box-shadow: 0 8px 18px rgba(66,91,214,0.2);
        }

        .primary:hover {
            background: #293eac;
            transform: translateY(-3px);
        }

        .secondary {
            border: 1px solid #425bd6;
            color: #425bd6;
            background: white;
        }

        .secondary:hover {
            background: #eef1ff;
        }

        /* HERO VISUAL */

        .hero-visual {
            width: 390px;
            height: 340px;
            border-radius: 35px;
            background: linear-gradient(135deg, #627cf4, #8966d9);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            box-shadow: 0 25px 55px rgba(66,91,214,0.2);
        }

        .book {
            background: white;
            width: 210px;
            height: 245px;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transform: rotate(-5deg);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .book .book-icon {
            font-size: 75px;
            margin: 18px 0;
        }

        .book h3 {
            color: #3449ad;
            font-size: 19px;
        }

        .book p {
            color: #64748b;
            font-size: 12px;
            margin-top: 10px;
        }

        .floating {
            position: absolute;
            background: white;
            padding: 13px 18px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            font-size: 14px;
            font-weight: 600;
        }

        .float-one {
            top: 35px;
            left: -35px;
        }

        .float-two {
            bottom: 35px;
            right: -30px;
        }

        /* FEATURES */

        .features {
            padding: 80px 8%;
            text-align: center;
        }

        .section-tag {
            color: #536dfe;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .section-title {
            font-size: 32px;
            margin: 12px 0;
            color: #172554;
        }

        .section-description {
            color: #64748b;
            margin-bottom: 45px;
            font-size: 15px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 30px 22px;
            border-radius: 18px;
            text-align: left;
            box-shadow: 0 5px 25px rgba(0,0,0,0.04);
            transition: 0.3s;
            border: 1px solid #edf0fa;
        }

        .feature-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 15px 30px rgba(66,91,214,0.12);
        }

        .feature-icon {
            width: 58px;
            height: 58px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 15px;
            background: #eef1ff;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        /* ABOUT */

        .about {
            padding: 75px 8%;
            background: white;
            text-align: center;
        }

        .about-box {
            max-width: 780px;
            margin: auto;
        }

        .about h2 {
            font-size: 31px;
            margin-bottom: 18px;
        }

        .about p {
            color: #64748b;
            line-height: 2;
            font-size: 15px;
        }

        /* CTA */

        .cta {
            margin: 65px 8%;
            padding: 55px 25px;
            text-align: center;
            border-radius: 25px;
            background: linear-gradient(120deg, #425bd6, #8060d7);
            color: white;
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 13px;
        }

        .cta p {
            color: #e4e9ff;
            margin-bottom: 25px;
        }

        .cta a {
            display: inline-block;
            background: white;
            color: #425bd6;
            padding: 13px 25px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
        }

        /* FOOTER */

        footer {
            background: #172554;
            color: white;
            padding: 35px 8%;
            text-align: center;
        }

        footer p {
            color: #cbd5e1;
            font-size: 13px;
            margin-top: 10px;
        }

        /* RESPONSIVE */

        @media(max-width: 950px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-content {
                max-width: 700px;
            }

            .buttons {
                justify-content: center;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero-visual {
                max-width: 90%;
            }
        }

        @media(max-width: 600px) {
            header {
                padding: 16px 5%;
                flex-direction: column;
                gap: 15px;
            }

            nav {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav a {
                font-size: 12px;
            }

            .hero {
                padding: 65px 6%;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-visual {
                height: 280px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 26px;
            }

            .cta h2 {
                font-size: 24px;
            }

            .float-one {
                left: -10px;
            }

            .float-two {
                right: -10px;
            }
        }
    </style>
</head>

<body>

<!-- NAVIGATION -->

<header>
    <div class="logo">📚 NoteShare</div>

    <nav>
        <a href="#home">Home</a>
        <a href="#features">Features</a>
        <a href="#about">About</a>
        <a href="login.php">Login</a>
        <a href="register.php" class="nav-btn">Get Started</a>
    </nav>
</header>

<!-- HERO SECTION -->

<section class="hero" id="home">

    <div class="hero-content">

        <div class="tag">🎓 YOUR SMART LEARNING PARTNER</div>

        <h1>
            Learn Better.<br>
            Share More.<br>
            <span>Grow Together.</span>
        </h1>

        <p>
            Discover a smarter way to learn. Upload your study notes,
            explore academic resources and share knowledge with
            students in one simple platform.
        </p>

        <div class="buttons">

            <a href="register.php" class="btn primary">
                Get Started →
            </a>

            <a href="login.php" class="btn secondary">
                Student Login
            </a>

        </div>

    </div>

    <div class="hero-visual">

        <div class="floating float-one">📖 Study Smart</div>

        <div class="book">
            <h3>NoteShare</h3>
            <div class="book-icon">📚</div>
            <p>Share Knowledge<br>Build Your Future</p>
        </div>

        <div class="floating float-two">⭐ Learn Together</div>

    </div>

</section>

<!-- FEATURES -->

<section class="features" id="features">

    <div class="section-tag">WHAT WE OFFER</div>

    <h2 class="section-title">Everything You Need to Study</h2>

    <p class="section-description">
        Simple tools to make your academic journey easier.
    </p>

    <div class="feature-grid">

        <div class="feature-card">
            <div class="feature-icon">📤</div>
            <h3>Upload Notes</h3>
            <p>Upload your PDF study materials and share them with other students.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h3>Explore Notes</h3>
            <p>Search and discover useful academic notes by subject and semester.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">⭐</div>
            <h3>Ratings & Reviews</h3>
            <p>Rate study materials and read feedback from other students.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <h3>Admin Approval</h3>
            <p>Uploaded notes are reviewed by the admin before being published.</p>
        </div>

    </div>

</section>

<!-- ABOUT -->

<section class="about" id="about">

    <div class="about-box">

        <div class="section-tag">ABOUT OUR PLATFORM</div>

        <h2>Knowledge is Better When Shared</h2>

        <p>
            Student Notes Sharing System is an academic platform
            designed to help students exchange study materials.
            Students can upload PDF notes, browse approved resources,
            download useful content and share their feedback.
            Our goal is to make learning more collaborative,
            accessible and organized.
        </p>

    </div>

</section>

<!-- CALL TO ACTION -->

<section class="cta">

    <h2>Ready to Start Learning Smarter?</h2>

    <p>Join the learning community and share your knowledge today.</p>

    <a href="register.php">Create Your Account →</a>

</section>

<!-- FOOTER -->

<footer>

    <h3>📚 NoteShare</h3>

    <p>Student Notes Sharing System | DBMS Mini Project</p>

    <p>Learn Together. Grow Together.</p>

</footer>

</body>
</html>
