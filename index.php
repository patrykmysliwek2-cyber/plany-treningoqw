<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymPlanner — Twój Plan Treningowy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 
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
 
<!-- FOOTER -->
<footer>
    <p>GymPlanner &copy; <?php echo date('Y'); ?> · Zbudowane przez <strong>Ciebie</strong> 💪</p>
</footer>
 
<script src="script.js"></script>
</body>
</html>
