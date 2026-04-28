<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cykle — GymPlanner</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="navbar_style.css">
    <style>
        .product-card { padding: 0; overflow: hidden; }
        .cycle-banner {
            width: 100%;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 70px;
            position: relative;
            overflow: hidden;
        }
        .cycle-banner.green  { background: linear-gradient(135deg, #052e1a, #0a4a28); }
        .cycle-banner.yellow { background: linear-gradient(135deg, #2e1a05, #4a3208); }
        .cycle-banner.red    { background: linear-gradient(135deg, #2e0505, #4a0a0a); }
        .cycle-banner-label {
            position: absolute;
            bottom: 12px; right: 16px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
        }
        .product-card-body { padding: 28px; }
        .cycle-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }
        .info-item {
            background: var(--bg-card2);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
        }
        .info-item .i-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        .info-item .i-val {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }
        .pct-box {
            background: rgba(16,185,129,0.08);
            border: 1px solid rgba(16,185,129,0.25);
            border-radius: var(--radius-sm);
            padding: 16px 18px;
            margin-bottom: 20px;
        }
        .pct-box .p-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #4ade80;
            margin-bottom: 10px;
        }
        .pct-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: var(--text-muted);
        }
        .pct-row:last-child { border-bottom: none; }
        .pct-row span:last-child { color: #4ade80; font-weight: 600; }
        .risk-bar { margin-bottom: 14px; }
        .risk-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
        }
        .risk-track {
            height: 8px;
            background: var(--bg-card2);
            border-radius: 99px;
            overflow: hidden;
        }
        .risk-fill { height: 100%; border-radius: 99px; }
        .risk-fill.low    { background: #4ade80; }
        .risk-fill.medium { background: #fb923c; }
        .risk-fill.high   { background: #f87171; }
        .risk-fill.extreme{ background: #dc2626; }
        .tips-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .tips-list li {
            font-size: 13px;
            color: var(--text-muted);
            padding: 8px 12px;
            background: var(--bg-card2);
            border-radius: var(--radius-sm);
            border-left: 3px solid var(--accent);
            line-height: 1.5;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-logo">GYM<span>PLANNER</span></div>
    <ul class="nav-links">
        <li><a href="index.php">🏠 Plany</a></li>
        <li><a href="sterydy.php">💉 Sterydy</a></li>
        <li><a href="suplementy.php">💊 Suplementy</a></li>
        <li><a href="witaminy.php">🌿 Witaminy</a></li>
        <li><a href="cykle.php" class="active">🔄 Cykle</a></li>
    </ul>
    <button class="nav-burger" onclick="toggleMenu()">☰</button>
</nav>

<section class="subpage-hero">
    <div class="subpage-badge">⚠️ Tylko informacyjnie</div>
    <h1 class="subpage-title">CYKLE <span>STERYDOWE</span></h1>
    <p class="subpage-desc">Szczegółowe informacje o cyklach sterydowych — protokoły, dawkowanie, PCT i porady bezpieczeństwa. Wyłącznie edukacyjnie.</p>
</section>

<div class="disclaimer">
    ⚠️ <strong>Uwaga:</strong> Stosowanie sterydów anabolicznych bez nadzoru lekarskiego jest niebezpieczne i w wielu krajach nielegalne. Strona ma charakter wyłącznie edukacyjny.
</div>

<section class="products-section">
    <div class="products-grid">

        <!-- CYKL STARTOWY -->
        <div class="product-card">
            <div class="cycle-banner green">
                🟢
                <span class="cycle-banner-label">BEGINNER CYCLE</span>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Cykl Startowy</div>
                    <div class="product-tag good">Początkujący</div>
                </div>
                <div class="product-aka">Testosteron Enanthate Only Cycle</div>
                <p class="product-desc">
                    Najprostszy i najbezpieczniejszy cykl dla osób zaczynających przygodę ze sterydami. 
                    Oparty wyłącznie na testosteronie — jednej substancji, co pozwala łatwo kontrolować 
                    ewentualne skutki uboczne i ocenić reakcję organizmu.
                </p>

                <div class="cycle-info-grid">
                    <div class="info-item">
                        <div class="i-label">Czas trwania</div>
                        <div class="i-val">12 tygodni</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Poziom trudności</div>
                        <div class="i-val">Początkujący</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Iniekcje</div>
                        <div class="i-val">2x w tygodniu</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Spodziewany przyrost</div>
                        <div class="i-val">6-10 kg masy</div>
                    </div>
                </div>

                <div class="cycle-timeline">
                    <div class="cycle-title">📅 Harmonogram cyklu:</div>
                    <div class="cycle-weeks">
                        <div class="week-row">
                            <span class="week-num">Tyg 1-12</span>
                            <span class="week-sub">Testosteron Enanthate</span>
                            <span class="week-dose">500mg/tyg</span>
                        </div>
                        <div class="week-row">
                            <span class="week-num">Tyg 1-12</span>
                            <span class="week-sub">Anastrozole (AI)</span>
                            <span class="week-dose">0.5mg co 2 dni</span>
                        </div>
                        <div class="week-row pct">
                            <span class="week-num">Tyg 14-18</span>
                            <span class="week-sub">PCT — Nolvadex</span>
                            <span class="week-dose">40/40/20/20mg</span>
                        </div>
                    </div>
                </div>

                <div class="pct-box">
                    <div class="p-title">🛡️ Protokół PCT (Post Cycle Therapy)</div>
                    <div class="pct-row"><span>Tydzień 1-2</span><span>Nolvadex 40mg/dzień</span></div>
                    <div class="pct-row"><span>Tydzień 3-4</span><span>Nolvadex 20mg/dzień</span></div>
                    <div class="pct-row"><span>Przez cały PCT</span><span>Witamina D3 + Cynk</span></div>
                    <div class="pct-row"><span>Cel PCT</span><span>Przywrócenie osi HPTA</span></div>
                </div>

                <div class="risk-bar">
                    <div class="risk-label"><span>Ryzyko zdrowotne</span><span>40/100</span></div>
                    <div class="risk-track"><div class="risk-fill medium" style="width:40%"></div></div>
                </div>
                <div class="risk-bar">
                    <div class="risk-label"><span>Efektywność</span><span>75/100</span></div>
                    <div class="risk-track"><div class="risk-fill low" style="width:75%"></div></div>
                </div>

                <div style="margin-top:20px;">
                    <div class="effects-title">Wskazówki bezpieczeństwa:</div>
                    <ul class="tips-list">
                        <li>💉 Rób badania krwi przed, w trakcie i po cyklu</li>
                        <li>🏥 Zawsze miej AI (inhibitor aromatazy) pod ręką</li>
                        <li>💊 Nigdy nie pomijaj PCT — to kluczowe dla zdrowia</li>
                        <li>🚫 Minimum 2 lata treningu przed pierwszym cyklem</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CYKL NA MASĘ -->
        <div class="product-card">
            <div class="cycle-banner yellow">
                🟡
                <span class="cycle-banner-label">BULKING CYCLE</span>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Cykl na Masę</div>
                    <div class="product-tag medium">Zaawansowany</div>
                </div>
                <div class="product-aka">Testosteron + Trenbolon Stack</div>
                <p class="product-desc">
                    Klasyczny cykl masowy łączący testosteron z trenbolonem. Jeden z najpopularniejszych 
                    stacków wśród zaawansowanych kulturystów. Zapewnia ogromny przyrost suchej masy 
                    mięśniowej przy jednoczesnym spalaniu tłuszczu.
                </p>

                <div class="cycle-info-grid">
                    <div class="info-item">
                        <div class="i-label">Czas trwania</div>
                        <div class="i-val">12 tygodni</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Poziom trudności</div>
                        <div class="i-val">Zaawansowany</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Iniekcje</div>
                        <div class="i-val">3x w tygodniu</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Spodziewany przyrost</div>
                        <div class="i-val">12-18 kg masy</div>
                    </div>
                </div>

                <div class="cycle-timeline">
                    <div class="cycle-title">📅 Harmonogram cyklu:</div>
                    <div class="cycle-weeks">
                        <div class="week-row">
                            <span class="week-num">Tyg 1-12</span>
                            <span class="week-sub">Testosteron Enanthate</span>
                            <span class="week-dose">500mg/tyg</span>
                        </div>
                        <div class="week-row">
                            <span class="week-num">Tyg 1-10</span>
                            <span class="week-sub">Trenbolon Enanthate</span>
                            <span class="week-dose">400mg/tyg</span>
                        </div>
                        <div class="week-row">
                            <span class="week-num">Tyg 1-12</span>
                            <span class="week-sub">Cabergoline (Caber)</span>
                            <span class="week-dose">0.25mg 2x/tyg</span>
                        </div>
                        <div class="week-row pct">
                            <span class="week-num">Tyg 14-18</span>
                            <span class="week-sub">PCT — Nolvadex + Clomid</span>
                            <span class="week-dose">protokół PCT</span>
                        </div>
                    </div>
                </div>

                <div class="pct-box">
                    <div class="p-title">🛡️ Protokół PCT</div>
                    <div class="pct-row"><span>Tydzień 1-2</span><span>Nolvadex 40mg + Clomid 50mg</span></div>
                    <div class="pct-row"><span>Tydzień 3-4</span><span>Nolvadex 20mg + Clomid 25mg</span></div>
                    <div class="pct-row"><span>Przez cały PCT</span><span>HCG opcjonalnie</span></div>
                    <div class="pct-row"><span>Badania krwi</span><span>Po 6 tygodniach od PCT</span></div>
                </div>

                <div class="risk-bar">
                    <div class="risk-label"><span>Ryzyko zdrowotne</span><span>75/100</span></div>
                    <div class="risk-track"><div class="risk-fill high" style="width:75%"></div></div>
                </div>
                <div class="risk-bar">
                    <div class="risk-label"><span>Efektywność</span><span>95/100</span></div>
                    <div class="risk-track"><div class="risk-fill low" style="width:95%"></div></div>
                </div>

                <div style="margin-top:20px;">
                    <div class="effects-title">Wskazówki bezpieczeństwa:</div>
                    <ul class="tips-list">
                        <li>🩺 Obowiązkowe badania lipidogramu i morfologii</li>
                        <li>💊 Cabergoline chroni przed podniesieniem prolaktyny</li>
                        <li>🚫 Nie dla osób z problemami sercowo-naczyniowymi</li>
                        <li>⏰ Minimum 3-4 lata treningu przed tym cyklem</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CYKL NA RZEŹBĘ -->
        <div class="product-card">
            <div class="cycle-banner red">
                🔴
                <span class="cycle-banner-label">CUTTING CYCLE</span>
            </div>
            <div class="product-card-body">
                <div class="product-header">
                    <div class="product-name">Cykl na Rzeźbę</div>
                    <div class="product-tag danger">Cutting</div>
                </div>
                <div class="product-aka">Testosteron + Primobolan Stack</div>
                <p class="product-desc">
                    Cykl cutting oparty na testosteronie i primobolanie. Idealny do zachowania 
                    masy mięśniowej podczas deficytu kalorycznego. Primobolan słynie z minimalnych 
                    skutków ubocznych i wysokiej jakości mięśni bez retencji wody.
                </p>

                <div class="cycle-info-grid">
                    <div class="info-item">
                        <div class="i-label">Czas trwania</div>
                        <div class="i-val">14 tygodni</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Poziom trudności</div>
                        <div class="i-val">Średniozaawansowany</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Iniekcje</div>
                        <div class="i-val">2x w tygodniu</div>
                    </div>
                    <div class="info-item">
                        <div class="i-label">Cel</div>
                        <div class="i-val">Redukcja tłuszczu</div>
                    </div>
                </div>

                <div class="cycle-timeline">
                    <div class="cycle-title">📅 Harmonogram cyklu:</div>
                    <div class="cycle-weeks">
                        <div class="week-row">
                            <span class="week-num">Tyg 1-14</span>
                            <span class="week-sub">Testosteron Enanthate</span>
                            <span class="week-dose">300mg/tyg</span>
                        </div>
                        <div class="week-row">
                            <span class="week-num">Tyg 1-14</span>
                            <span class="week-sub">Primobolan Enanthate</span>
                            <span class="week-dose">600mg/tyg</span>
                        </div>
                        <div class="week-row">
                            <span class="week-num">Tyg 1-14</span>
                            <span class="week-sub">Anastrozole (AI)</span>
                            <span class="week-dose">0.25mg co 2 dni</span>
                        </div>
                        <div class="week-row pct">
                            <span class="week-num">Tyg 16-20</span>
                            <span class="week-sub">PCT — Nolvadex</span>
                            <span class="week-dose">40/40/20/20mg</span>
                        </div>
                    </div>
                </div>

                <div class="pct-box">
                    <div class="p-title">🛡️ Protokół PCT</div>
                    <div class="pct-row"><span>Tydzień 1-2</span><span>Nolvadex 40mg/dzień</span></div>
                    <div class="pct-row"><span>Tydzień 3-4</span><span>Nolvadex 20mg/dzień</span></div>
                    <div class="pct-row"><span>Dieta PCT</span><span>Nadwyżka kaloryczna +200 kcal</span></div>
                    <div class="pct-row"><span>Trening PCT</span><span>Zmniejszona intensywność</span></div>
                </div>

                <div class="risk-bar">
                    <div class="risk-label"><span>Ryzyko zdrowotne</span><span>45/100</span></div>
                    <div class="risk-track"><div class="risk-fill medium" style="width:45%"></div></div>
                </div>
                <div class="risk-bar">
                    <div class="risk-label"><span>Efektywność na rzeźbę</span><span>88/100</span></div>
                    <div class="risk-track"><div class="risk-fill low" style="width:88%"></div></div>
                </div>

                <div style="margin-top:20px;">
                    <div class="effects-title">Wskazówki bezpieczeństwa:</div>
                    <ul class="tips-list">
                        <li>🥗 Deficyt kaloryczny max 500 kcal — nie głoduj</li>
                        <li>💪 Utrzymuj intensywny trening siłowy przez cały cykl</li>
                        <li>💰 Uważaj na podróbki Primobolan — to najczęściej fałszowany steryd</li>
                        <li>🩺 Badaj poziom testosteronu po zakończeniu PCT</li>
                    </ul>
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
</script>
</body>
</html>