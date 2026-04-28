<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sterydy — GymPlanner</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="navbar_style.css">
    <style>
        .product-card { padding: 0; overflow: hidden; }

        .steroid-banner {
            width: 100%;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 28px;
            position: relative;
            overflow: hidden;
        }
        .steroid-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0.15;
        }
        .sb-red    { background: linear-gradient(135deg, #1a0505, #3a0a0a); border-bottom: 2px solid #ef4444; }
        .sb-orange { background: linear-gradient(135deg, #1a0e05, #3a2005); border-bottom: 2px solid #f97316; }
        .sb-blue   { background: linear-gradient(135deg, #050a1a, #0a1a3a); border-bottom: 2px solid #3b82f6; }
        .sb-green  { background: linear-gradient(135deg, #051a0a, #0a3a14); border-bottom: 2px solid #22c55e; }
        .sb-purple { background: linear-gradient(135deg, #0f0518, #1e0a30); border-bottom: 2px solid #a855f7; }
        .sb-yellow { background: linear-gradient(135deg, #1a1505, #3a2e05); border-bottom: 2px solid #eab308; }
        .sb-cyan   { background: linear-gradient(135deg, #051518, #0a2e30); border-bottom: 2px solid #06b6d4; }
        .sb-pink   { background: linear-gradient(135deg, #1a0510, #3a0a20); border-bottom: 2px solid #ec4899; }

        .banner-left { position: relative; z-index: 1; }
        .banner-emoji { font-size: 56px; display: block; margin-bottom: 4px; }
        .banner-type {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
        }
        .banner-right {
            position: relative;
            z-index: 1;
            text-align: right;
        }
        .banner-score {
            font-family: var(--font-head);
            font-size: 52px;
            line-height: 1;
            color: rgba(255,255,255,0.15);
        }
        .banner-score-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
        }

        .product-card-body { padding: 24px 28px 28px; }

        .history-box {
            background: rgba(255,77,0,0.06);
            border: 1px solid rgba(255,77,0,0.2);
            border-radius: var(--radius-sm);
            padding: 14px 16px;
            margin-bottom: 18px;
        }
        .history-box .h-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 6px;
        }
        .history-box p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.65;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 18px;
        }
        .info-item {
            background: var(--bg-card2);
            border-radius: var(--radius-sm);
            padding: 10px 12px;
        }
        .info-item .i-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 3px;
        }
        .info-item .i-val {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .risk-bar { margin-bottom: 10px; }
        .risk-label {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 5px;
        }
        .risk-track {
            height: 7px;
            background: var(--bg-card2);
            border-radius: 99px;
            overflow: hidden;
        }
        .risk-fill { height: 100%; border-radius: 99px; transition: width 1.2s ease; }
        .rf-green  { background: linear-gradient(90deg, #22c55e, #4ade80); }
        .rf-yellow { background: linear-gradient(90deg, #eab308, #facc15); }
        .rf-orange { background: linear-gradient(90deg, #f97316, #fb923c); }
        .rf-red    { background: linear-gradient(90deg, #ef4444, #f87171); }
        .rf-purple { background: linear-gradient(90deg, #a855f7, #c084fc); }

        .bars-section { margin-bottom: 18px; }
        .bars-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .filter-bar {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 0 24px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .filter-btn {
            background: var(--bg-card);
            border: 1.5px solid var(--border);
            border-radius: 99px;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-body);
        }
        .filter-btn:hover { border-color: var(--accent); color: var(--text); }
        .filter-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }

        .steroid-count {
            text-align: center;
            padding: 0 24px 24px;
            font-size: 13px;
            color: var(--text-muted);
        }
        .steroid-count strong { color: var(--accent); font-size: 20px; font-family: var(--font-head); }

        .product-card.hidden { display: none; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-logo">GYM<span>PLANNER</span></div>
    <ul class="nav-links">
        <li><a href="index.php">🏠 Plany</a></li>
        <li><a href="sterydy.php" class="active">💉 Sterydy</a></li>
        <li><a href="suplementy.php">💊 Suplementy</a></li>
        <li><a href="witaminy.php">🌿 Witaminy</a></li>
        <li><a href="cykle.php">🔄 Cykle</a></li>
    </ul>
    <button class="nav-burger" onclick="toggleMenu()">☰</button>
</nav>

<section class="subpage-hero">
    <div class="subpage-badge">⚠️ Tylko informacyjnie</div>
    <h1 class="subpage-title">STERYDY <span>ANABOLICZNE</span></h1>
    <p class="subpage-desc">Kompendium wiedzy o sterydach anabolicznych — historia, działanie, efekty, ryzyko. Wyłącznie edukacyjnie.</p>
</section>

<div class="disclaimer">
    ⚠️ <strong>Uwaga:</strong> Sterydy anaboliczne są substancjami kontrolowanymi. Strona ma charakter wyłącznie edukacyjny i informacyjny. Nie zachęcamy do ich stosowania.
</div>

<div class="steroid-count">
    Baza zawiera <strong id="visibleCount">10</strong> sterydów
</div>

<!-- FILTRY -->
<div class="filter-bar">
    <button class="filter-btn active" onclick="filterSteroids('all', this)">Wszystkie</button>
    <button class="filter-btn" onclick="filterSteroids('doustny', this)">💊 Doustne</button>
    <button class="filter-btn" onclick="filterSteroids('iniekcja', this)">💉 Iniekcja</button>
    <button class="filter-btn" onclick="filterSteroids('masa', this)">💪 Na masę</button>
    <button class="filter-btn" onclick="filterSteroids('rzezba', this)">🔥 Na rzeźbę</button>
    <button class="filter-btn" onclick="filterSteroids('lagodny', this)">🟢 Łagodne</button>
    <button class="filter-btn" onclick="filterSteroids('silny', this)">🔴 Silne</button>
</div>

<section class="products-section">
    <div class="products-grid">

        <!-- 1. TESTOSTERON ENANTHATE -->
        <div class="product-card" data-tags="iniekcja masa lagodny">
            <div class="steroid-banner sb-orange">
                <div class="banner-left">
                    <span class="banner-emoji">🏆</span>
                    <span class="banner-type">Iniekcja · Podstawowy</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">100</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Testosteron Enanthate</div>
                    <div class="product-tag good">Podstawowy</div>
                </div>
                <div class="product-aka">Testosterone Enanthate · od 1954</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Testosteron enanthate to syntetyczna forma naturalnego testosteronu. Opracowany w latach 50. XX wieku, jest do dziś jednym z najczęściej przepisywanych sterydów w medycynie — stosowany w terapii zastępczej testosteronem (TRT). W kulturystyce uważany za idealny "baza" dla każdego cyklu.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Iniekcja domięśniowa</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">4-5 dni</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">300-600mg/tyg</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">12-16 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">100</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Tak ⚠️</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost masy</span><span>80%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:80%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost siły</span><span>75%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:75%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>35%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:35%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💪 Duży przyrost masy</span>
                        <span class="effect-pill good">⚡ Wzrost siły</span>
                        <span class="effect-pill good">🔄 Lepsza regeneracja</span>
                        <span class="effect-pill good">😴 Poprawa snu</span>
                        <span class="effect-pill bad">⚠️ Retencja wody</span>
                        <span class="effect-pill bad">⚠️ Ginekomastia (bez AI)</span>
                        <span class="effect-pill bad">⚠️ Supresja własnego TEST</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. TRENBOLON -->
        <div class="product-card" data-tags="iniekcja masa rzezba silny">
            <div class="steroid-banner sb-red">
                <div class="banner-left">
                    <span class="banner-emoji">🔥</span>
                    <span class="banner-type">Iniekcja · Ekstremalny</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">500</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Trenbolon</div>
                    <div class="product-tag danger">Ekstremalny</div>
                </div>
                <div class="product-aka">Trenbolone Acetate / Enanthate · 1967</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Stworzony dla bydła hodowlanego pod nazwą Finajet przez Roussel-UCLAF w 1967 roku. Nigdy nie zatwierdzony dla ludzi, jednak stał się symbolem kulturystyki lat 80. i 90. Jest 5x silniejszy od testosteronu pod względem anabolicznym i androgennym.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Iniekcja domięśniowa</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">Acet: 3 dni / Enan: 7 dni</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">200-500mg/tyg</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">8-12 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">500</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Brak ✅</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost masy</span><span>90%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:90%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Spalanie tłuszczu</span><span>85%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:85%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>85%</span></div><div class="risk-track"><div class="risk-fill rf-red" style="width:85%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💪 Ogromna sucha masa</span>
                        <span class="effect-pill good">🔥 Spalanie tłuszczu</span>
                        <span class="effect-pill good">💎 Twarda rzeźba</span>
                        <span class="effect-pill bad">⚠️ Tren-cough</span>
                        <span class="effect-pill bad">⚠️ Nocne poty</span>
                        <span class="effect-pill bad">⚠️ Agresja</span>
                        <span class="effect-pill bad">⚠️ Problemy z sercem</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. PRIMOBOLAN -->
        <div class="product-card" data-tags="iniekcja doustny rzezba lagodny">
            <div class="steroid-banner sb-green">
                <div class="banner-left">
                    <span class="banner-emoji">💎</span>
                    <span class="banner-type">Iniekcja / Oral · Łagodny</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">88</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Primobolan</div>
                    <div class="product-tag good">Łagodny</div>
                </div>
                <div class="product-aka">Metenolone Enanthate · Schering · 1962</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Opracowany przez Schering w 1962 r. Stosowany medycznie przy niedożywieniu i anemii. Znany jako "złoty steryd" Arnolda Schwarzeneggera. Wysoka cena i łagodność czyni go popularnym wśród osób publicznych i aktorów.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Iniekcja / Doustny</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">10-14 dni</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">400-800mg/tyg</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">10-14 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">88</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Brak ✅</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost masy</span><span>45%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:45%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Zachowanie masy na redukcji</span><span>90%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:90%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>30%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:30%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💪 Zachowanie masy</span>
                        <span class="effect-pill good">💎 Twarda jakość</span>
                        <span class="effect-pill good">🛡️ Odporność</span>
                        <span class="effect-pill bad">⚠️ Bardzo drogi</span>
                        <span class="effect-pill bad">⚠️ Dużo podróbek</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. HALOTESTIN -->
        <div class="product-card" data-tags="doustny silny">
            <div class="steroid-banner sb-red">
                <div class="banner-left">
                    <span class="banner-emoji">⚡</span>
                    <span class="banner-type">Doustny · Ekstremalny</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">1900</div>
                    <div class="banner-score-label">Androgen</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Halotestin</div>
                    <div class="product-tag danger">Bardzo silny</div>
                </div>
                <div class="product-aka">Fluoksymesteron · Upjohn · 1956</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Stworzony przez Upjohn w 1956 r. Stosowany w leczeniu raka piersi i hipogonadyzmu. W latach 70-80 popularny wśród ciężarowców olimpijskich dla dramatycznego wzrostu siły bez dużego przyrostu masy. Ze względu na toksyczność dziś prawie nie stosowany.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Doustny (17α)</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">6-8 godzin</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">10-40mg/dzień</div></div>
                    <div class="info-item"><div class="i-label">Cykl max</div><div class="i-val">2-4 tygodnie</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">1900</div></div>
                    <div class="info-item"><div class="i-label">Hepatotoksyczność</div><div class="i-val">Ekstremalna ☠️</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost siły</span><span>99%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:99%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost masy</span><span>25%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:25%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>98%</span></div><div class="risk-track"><div class="risk-fill rf-red" style="width:98%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">⚡ Ekstremalny wzrost siły</span>
                        <span class="effect-pill good">🔥 Agresywność</span>
                        <span class="effect-pill bad">⚠️ Uszkodzenie wątroby</span>
                        <span class="effect-pill bad">⚠️ Skrajna agresja</span>
                        <span class="effect-pill bad">⚠️ Łysienie</span>
                        <span class="effect-pill bad">⚠️ Problemy z sercem</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. DIANABOL -->
        <div class="product-card" data-tags="doustny masa silny">
            <div class="steroid-banner sb-blue">
                <div class="banner-left">
                    <span class="banner-emoji">💙</span>
                    <span class="banner-type">Doustny · Klasyczny</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">210</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Dianabol</div>
                    <div class="product-tag danger">Klasyczny</div>
                </div>
                <div class="product-aka">Methandrostenolone · Ciba · 1958</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Dianabol to legenda kulturystyki — stworzony przez dr Johna Zieglera dla amerykańskich olimpijczyków w odpowiedzi na radziecką dominację w podnoszeniu ciężarów w latach 50. Przez dekady był najpopularniejszym steroidem na świecie. Arnold Schwarzenegger i większość kulturystów złotej ery stosowała go regularnie.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Doustny (17α)</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">3-6 godzin</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">20-50mg/dzień</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">4-6 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">60</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Wysoka ⚠️</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost masy</span><span>92%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:92%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost siły</span><span>88%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:88%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>70%</span></div><div class="risk-track"><div class="risk-fill rf-orange" style="width:70%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💪 Szybki przyrost masy (+5kg/mies)</span>
                        <span class="effect-pill good">⚡ Ogromny wzrost siły</span>
                        <span class="effect-pill good">🔄 Szybka regeneracja</span>
                        <span class="effect-pill bad">⚠️ Duża retencja wody</span>
                        <span class="effect-pill bad">⚠️ Hepatotoksyczność</span>
                        <span class="effect-pill bad">⚠️ Ginekomastia</span>
                        <span class="effect-pill bad">⚠️ Trądzik</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. WINSTROL -->
        <div class="product-card" data-tags="doustny iniekcja rzezba">
            <div class="steroid-banner sb-purple">
                <div class="banner-left">
                    <span class="banner-emoji">🟣</span>
                    <span class="banner-type">Oral / Iniekcja · Rzeźba</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">320</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Winstrol</div>
                    <div class="product-tag medium">Rzeźba</div>
                </div>
                <div class="product-aka">Stanozolol · Winthrop · 1962</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Stanozolol zyskał światową sławę gdy Ben Johnson został zdyskwalifikowany na Olimpiadzie w Seulu 1988 po wykryciu tego środka. Stosowany w medycynie przy anemii i obrzęku naczynioruchowym. Popularny w sporcie wytrzymałościowym ze względu na wzrost RBC bez retencji wody.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Oral / Depot</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">Oral: 9h / Inj: 24h</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">25-50mg/dzień</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">6-8 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">30</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Brak ✅</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Rzeźba i definicja</span><span>90%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:90%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost siły</span><span>70%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:70%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>65%</span></div><div class="risk-track"><div class="risk-fill rf-orange" style="width:65%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💎 Twarda definicja</span>
                        <span class="effect-pill good">⚡ Wzrost siły bez masy</span>
                        <span class="effect-pill good">🚫 Brak retencji wody</span>
                        <span class="effect-pill bad">⚠️ Ból stawów</span>
                        <span class="effect-pill bad">⚠️ Hepatotoksyczność</span>
                        <span class="effect-pill bad">⚠️ Łysienie</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. ANAVAR -->
        <div class="product-card" data-tags="doustny rzezba lagodny">
            <div class="steroid-banner sb-yellow">
                <div class="banner-left">
                    <span class="banner-emoji">🌟</span>
                    <span class="banner-type">Doustny · Łagodny</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">630</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Anavar</div>
                    <div class="product-tag good">Łagodny</div>
                </div>
                <div class="product-aka">Oxandrolone · Searle · 1964</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Anavar stworzony przez Searle Laboratories w 1964 r. Stosowany medycznie przy leczeniu HIV/AIDS, oparzeniach i osteoporozie. Nazywany "steroidem dla kobiet" ze względu na wyjątkowo niskie ryzyko virilizacji. Jeden z najdroższych sterydów na rynku.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Doustny (17α)</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">9-10 godzin</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">40-80mg/dzień</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">6-8 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">24</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Brak ✅</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Rzeźba i spalanie tłuszczu</span><span>85%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:85%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost siły</span><span>60%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:60%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>30%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:30%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">🔥 Spalanie tłuszczu</span>
                        <span class="effect-pill good">💎 Twarda rzeźba</span>
                        <span class="effect-pill good">✅ Niska toksyczność</span>
                        <span class="effect-pill good">👩 Bezpieczny dla kobiet</span>
                        <span class="effect-pill bad">⚠️ Bardzo drogi</span>
                        <span class="effect-pill bad">⚠️ Dużo podróbek</span>
                        <span class="effect-pill bad">⚠️ Supresja TEST</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 8. DECA DURABOLIN -->
        <div class="product-card" data-tags="iniekcja masa lagodny">
            <div class="steroid-banner sb-cyan">
                <div class="banner-left">
                    <span class="banner-emoji">🔵</span>
                    <span class="banner-type">Iniekcja · Masa</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">125</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Deca Durabolin</div>
                    <div class="product-tag medium">Masa</div>
                </div>
                <div class="product-aka">Nandrolone Decanoate · Organon · 1962</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Nandrolon dekanian stworzony przez Organon w 1962 r. Przez lata był jednym z najpopularniejszych sterydów na świecie. Stosowany medycznie przy osteoporozie i anemii. Słynie z właściwości leczących stawy — wiele starszych kulturystów stosuje go wyłącznie dla ulgi bólowej.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Iniekcja domięśniowa</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">6-12 dni</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">200-400mg/tyg</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">12-16 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">37</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Niska ✅</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost masy</span><span>78%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:78%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Zdrowie stawów</span><span>95%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:95%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>45%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:45%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💪 Solidny przyrost masy</span>
                        <span class="effect-pill good">🦴 Leczenie stawów</span>
                        <span class="effect-pill good">🔄 Regeneracja</span>
                        <span class="effect-pill bad">⚠️ Deca Dick (ED)</span>
                        <span class="effect-pill bad">⚠️ Supresja prolaktyny</span>
                        <span class="effect-pill bad">⚠️ Długie wykrywanie (18 mies)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 9. BOLDENON (EQ) -->
        <div class="product-card" data-tags="iniekcja masa lagodny">
            <div class="steroid-banner sb-green">
                <div class="banner-left">
                    <span class="banner-emoji">🐎</span>
                    <span class="banner-type">Iniekcja · Wytrzymałość</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">100</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Boldenon (EQ)</div>
                    <div class="product-tag good">Wytrzymałość</div>
                </div>
                <div class="product-aka">Boldenone Undecylenate · Equipoise · 1960</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Boldenon pierwotnie stworzony jako długodziałający Dianabol dla koni wyścigowych — stąd nazwa Equipoise (EQ). W kulturystyce ceniony za stopniowy, jakościowy przyrost masy bez retencji wody oraz dramatyczny wzrost apetytu i liczby czerwonych krwinek.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Iniekcja domięśniowa</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">14 dni</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">400-800mg/tyg</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">16-20 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">50</div></div>
                    <div class="info-item"><div class="i-label">Aromatyzacja</div><div class="i-val">Niska ✅</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wytrzymałość (RBC)</span><span>88%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:88%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Jakość masy</span><span>75%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:75%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>40%</span></div><div class="risk-track"><div class="risk-fill rf-yellow" style="width:40%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💪 Jakościowa masa</span>
                        <span class="effect-pill good">🏃 Wzrost wytrzymałości</span>
                        <span class="effect-pill good">🍽️ Ogromny apetyt</span>
                        <span class="effect-pill bad">⚠️ Długi cykl (16-20 tyg)</span>
                        <span class="effect-pill bad">⚠️ Zgęstnienie krwi</span>
                        <span class="effect-pill bad">⚠️ Trądzik</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 10. ANADROL -->
        <div class="product-card" data-tags="doustny masa silny">
            <div class="steroid-banner sb-pink">
                <div class="banner-left">
                    <span class="banner-emoji">💥</span>
                    <span class="banner-type">Doustny · Masa</span>
                </div>
                <div class="banner-right">
                    <div class="banner-score">320</div>
                    <div class="banner-score-label">Anabolik</div>
                </div>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Anadrol</div>
                    <div class="product-tag danger">Masa</div>
                </div>
                <div class="product-aka">Oxymetholone · Syntex · 1960</div>
                <div class="history-box">
                    <div class="h-title">📖 Historia i zastosowanie</div>
                    <p>Anadrol stworzony przez Syntex w 1960 r. do leczenia anemii i osteoporozy. Jest jednym z najsilniejszych doustnych sterydów pod względem przyrostu masy — 20+ kg w 6 tygodni to nie rzadkość, choć większość to woda. Stosowany jako kickstart na początku długich cykli.</p>
                </div>
                <div class="info-grid">
                    <div class="info-item"><div class="i-label">Typ</div><div class="i-val">Doustny (17α)</div></div>
                    <div class="info-item"><div class="i-label">Półtrwanie</div><div class="i-val">8-9 godzin</div></div>
                    <div class="info-item"><div class="i-label">Dawka typowa</div><div class="i-val">50-100mg/dzień</div></div>
                    <div class="info-item"><div class="i-label">Cykl</div><div class="i-val">4-6 tygodni</div></div>
                    <div class="info-item"><div class="i-label">Androgen</div><div class="i-val">45</div></div>
                    <div class="info-item"><div class="i-label">Hepatotoksyczność</div><div class="i-val">Wysoka ⚠️</div></div>
                </div>
                <div class="bars-section">
                    <div class="bars-title">Profil działania:</div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost masy (brutto)</span><span>99%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:99%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Wzrost siły</span><span>92%</span></div><div class="risk-track"><div class="risk-fill rf-green" style="width:92%"></div></div></div>
                    <div class="risk-bar"><div class="risk-label"><span>Ryzyko zdrowotne</span><span>82%</span></div><div class="risk-track"><div class="risk-fill rf-red" style="width:82%"></div></div></div>
                </div>
                <div class="product-effects">
                    <div class="effects-title">Efekty i skutki uboczne:</div>
                    <div class="effect-list">
                        <span class="effect-pill good">💪 Szybki przyrost masy</span>
                        <span class="effect-pill good">⚡ Ekstremalny wzrost siły</span>
                        <span class="effect-pill bad">⚠️ Ogromna retencja wody</span>
                        <span class="effect-pill bad">⚠️ Uszkodzenie wątroby</span>
                        <span class="effect-pill bad">⚠️ Wysokie ciśnienie</span>
                        <span class="effect-pill bad">⚠️ Brak apetytu</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<footer>
    <p>GymPlanner &copy; <?php echo date('Y'); ?> · Zbudowane przez <strong>Patryk Myśliwek</strong> 💪</p>
</footer>

<script>
function toggleMenu() {
    document.querySelector('.nav-links').classList.toggle('open');
}

function filterSteroids(tag, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const cards = document.querySelectorAll('.product-card');
    let visible = 0;

    cards.forEach(card => {
        if (tag === 'all') {
            card.classList.remove('hidden');
            visible++;
        } else {
            const tags = card.dataset.tags || '';
            if (tags.includes(tag)) {
                card.classList.remove('hidden');
                visible++;
            } else {
                card.classList.add('hidden');
            }
        }
    });

    document.getElementById('visibleCount').textContent = visible;
}
</script>
</body>
</html>