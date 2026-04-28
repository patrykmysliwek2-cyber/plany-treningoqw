<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymPlanner — Twój Plan Treningowy</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="navbar_style.css">
</head>
<body>
 <!-- NAWIGACJA -->
<nav class="navbar">
    <div class="nav-logo">GYM<span>PLANNER</span></div>
    <ul class="nav-links">
        <li><a href="index.php" class="active">🏠 Plany</a></li>
        <li><a href="sterydy.php">💉 Sterydy</a></li>
        <li><a href="suplementy.php">💊 Suplementy</a></li>
        <li><a href="witaminy.php">🌿 Witaminy</a></li>
        <li><a href="cykle.php">🔄 Cykle</a></li>
    </ul>
</nav>
<!-- HERO -->
<section class="hero">
    <div class="hero-badge">🔥 Twój Trener Online</div>
    <h1>GYM<br><span>PLANNER</span></h1>
    <p>Wybierz swój plan treningowy i zacznij budować wymarzone ciało już dziś.</p>
</section>
 
<!-- WYBÓR PLANU -->
<section class="plan-selector">
    <div class="plan-card" data-days="2">
        <span class="days-num">2</span>
        <span class="days-label">Dni</span>
        <span class="plan-tag">Beginner</span>
    </div>
    <div class="plan-card" data-days="3">
        <span class="days-num">3</span>
        <span class="days-label">Dni</span>
        <span class="plan-tag">Popularny</span>
    </div>
    <div class="plan-card" data-days="4">
        <span class="days-num">4</span>
        <span class="days-label">Dni</span>
        <span class="plan-tag">Zaawansowany</span>
    </div>
    <div class="plan-card" data-days="5">
        <span class="days-num">5</span>
        <span class="days-label">Dni</span>
        <span class="plan-tag">Elite</span>
    </div>
</section>
 
<!-- LOADER -->
<div id="loader">
    <div class="spinner"></div>
    <span class="loader-text">Ładowanie planu...</span>
</div>
 
<!-- BŁĄD -->
<div id="error-box">
    <div class="error-icon">⚠️</div>
    <p class="error-msg">Wystąpił błąd.</p>
</div>
 
<!-- NAGŁÓWEK PLANU -->
<div id="plan-header" class="plan-header"></div>
 
<!-- STATYSTYKI -->
<div id="stats-bar" class="stats-bar"></div>
 
<!-- ZAKŁADKI DNI -->
<div id="day-tabs" class="day-tabs"></div>
 
<!-- ĆWICZENIA -->
<section id="exercises-section" class="exercises-section"></section>
 
<!-- MODAL -->
<div id="modal-overlay" class="modal-overlay">
    <div class="modal"></div>
</div>
 <!-- SEKCJA O MNIE -->
<section class="about-section">
    <div class="about-inner">
        <div class="about-left">
            <div class="about-avatar">PM</div>
            <div class="about-social">
                <span class="social-pill">💪 Trener</span>
                <span class="social-pill">🏆 Zawodnik</span>
                <span class="social-pill">📍 Polska</span>
            </div>
        </div>
        <div class="about-right">
            <div class="about-badge">ZAŁOŻYCIEL</div>
            <h2 class="about-name">Patryk Myśliwek</h2>
            <p class="about-title">Personal Trainer & Web Developer</p>
            <p class="about-desc">
                Cześć! Jestem Patryk — trener personalny z 6-letnim doświadczeniem 
                w branży fitness. Swoją przygodę z siłownią zacząłem w wieku 16 lat 
                i od tamtej pory sport stał się moją największą pasją. Ukończyłem 
                kurs trenera personalnego oraz dietetyki sportowej. Stworzyłem 
                GymPlanner żeby każdy — bez względu na poziom zaawansowania — 
                mógł mieć dostęp do profesjonalnych planów treningowych za darmo.
            </p>
            <div class="about-stats">
                <div class="about-stat">
                    <span class="as-num">6+</span>
                    <span class="as-label">Lat doświadczenia</span>
                </div>
                <div class="about-stat">
                    <span class="as-num">200+</span>
                    <span class="as-label">Zadowolonych klientów</span>
                </div>
                <div class="about-stat">
                    <span class="as-num">4</span>
                    <span class="as-label">Plany treningowe</span>
                </div>
            </div>
            <div class="about-quote">
                "Nie ma złej pogody na trening — jest tylko słaba motywacja."
            </div>
        </div>
    </div>
</section>
<!-- FOOTER -->
<footer>
    <p>GymPlanner &copy; <?php echo date('Y'); ?> · Zbudowane przez <strong>Ciebie</strong> 💪</p>
</footer>
 
<script src="script.js"></script>
</body>
</html>
