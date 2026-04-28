<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Witaminy — GymPlanner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAWIGACJA -->
<nav class="navbar">
    <div class="nav-logo">GYM<span>PLANNER</span></div>
    <ul class="nav-links">
        <li><a href="index.php">🏠 Plany</a></li>
        <li><a href="sterydy.php">💉 Sterydy</a></li>
        <li><a href="suplementy.php">💊 Suplementy</a></li>
        <li><a href="witaminy.php" class="active">🌿 Witaminy</a></li>
        <li><a href="cykle.php">🔄 Cykle</a></li>
    </ul>
    <button class="nav-burger" onclick="toggleMenu()">☰</button>
</nav>

<!-- HERO -->
<section class="subpage-hero">
    <div class="subpage-badge">🌿 Zdrowie i regeneracja</div>
    <h1 class="subpage-title">WITAMINY <span>I MINERAŁY</span></h1>
    <p class="subpage-desc">Witaminy i minerały których każdy aktywny sportowiec potrzebuje. Bez nich żaden trening nie przyniesie maksymalnych efektów.</p>
</section>

<!-- KARTY WITAMIN -->
<section class="products-section">
    <div class="products-grid">

        <!-- WITAMINA D3 -->
        <div class="product-card">
            <div class="product-icon">☀️</div>
            <div class="product-header">
                <div class="product-name">Witamina D3</div>
                <div class="product-tag good">Niezbędna</div>
            </div>
            <div class="product-aka">Cholekalcyferol</div>
            <p class="product-desc">
                Witamina D3 jest produkowana przez skórę pod wpływem promieni słonecznych. 
                W Polsce większość populacji ma jej niedobory przez większość roku. 
                Dla sportowców jest kluczowa — wpływa na siłę mięśni, odporność, 
                zdrowie kości i poziom testosteronu.
            </p>
            <div class="product-effects">
                <div class="effects-title">Co daje:</div>
                <div class="effect-list">
                    <span class="effect-pill good">💪 Wzrost siły mięśni</span>
                    <span class="effect-pill good">🦴 Zdrowie kości</span>
                    <span class="effect-pill good">🛡️ Wzmocnienie odporności</span>
                    <span class="effect-pill good">😴 Lepsza jakość snu</span>
                    <span class="effect-pill good">⚡ Wyższy poziom testosteronu</span>
                    <span class="effect-pill good">🧠 Poprawa nastroju</span>
                </div>
            </div>
            <div class="product-stats">
                <div class="pstat">
                    <span class="pstat-val">2000 IU</span>
                    <span class="pstat-key">Dawka dzienna</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">z K2</span>
                    <span class="pstat-key">Łączyć z</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">cały rok</span>
                    <span class="pstat-key">Stosowanie</span>
                </div>
            </div>
            <div class="product-how">
                <div class="how-title">Jak stosować:</div>
                <p class="how-desc">2000-4000 IU dziennie z posiłkiem zawierającym tłuszcz. Zawsze łączyć z witaminą K2-MK7 dla lepszego wchłaniania.</p>
            </div>
        </div>

        <!-- MAGNEZ -->
        <div class="product-card">
            <div class="product-icon">🔋</div>
            <div class="product-header">
                <div class="product-name">Magnez</div>
                <div class="product-tag good">Regeneracja</div>
            </div>
            <div class="product-aka">Magnesium Bisglycinate / Citrate</div>
            <p class="product-desc">
                Magnez bierze udział w ponad 300 reakcjach enzymatycznych w organizmie. 
                Sportowcy tracą go intensywnie przez pot podczas treningów. Niedobór 
                magnezu objawia się skurczami mięśni, problemami ze snem i chronicznym 
                zmęczeniem. Absolutna podstawa suplementacji.
            </p>
            <div class="product-effects">
                <div class="effects-title">Co daje:</div>
                <div class="effect-list">
                    <span class="effect-pill good">😴 Lepsza jakość snu</span>
                    <span class="effect-pill good">💪 Redukcja skurczów</span>
                    <span class="effect-pill good">🔄 Szybsza regeneracja</span>
                    <span class="effect-pill good">🧠 Redukcja stresu</span>
                    <span class="effect-pill good">❤️ Zdrowie serca</span>
                    <span class="effect-pill good">⚡ Produkcja energii ATP</span>
                </div>
            </div>
            <div class="product-stats">
                <div class="pstat">
                    <span class="pstat-val">300mg</span>
                    <span class="pstat-key">Dawka dzienna</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">wieczór</span>
                    <span class="pstat-key">Kiedy brać</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">cały rok</span>
                    <span class="pstat-key">Stosowanie</span>
                </div>
            </div>
            <div class="product-how">
                <div class="how-title">Jak stosować:</div>
                <p class="how-desc">300mg przed snem. Najlepsza forma to biglicynian lub cytrynian magnezu — unikaj tlenku magnezu (słabo wchłanialny).</p>
            </div>
        </div>

        <!-- WITAMINA C -->
        <div class="product-card">
            <div class="product-icon">🍊</div>
            <div class="product-header">
                <div class="product-name">Witamina C</div>
                <div class="product-tag good">Odporność</div>
            </div>
            <div class="product-aka">Kwas Askorbinowy</div>
            <p class="product-desc">
                Witamina C to silny antyoksydant który chroni komórki przed stresem 
                oksydacyjnym powstającym podczas intensywnych treningów. Wspiera syntezę 
                kolagenu niezbędnego dla stawów i ścięgien. Skraca czas regeneracji 
                i wzmacnia układ odpornościowy.
            </p>
            <div class="product-effects">
                <div class="effects-title">Co daje:</div>
                <div class="effect-list">
                    <span class="effect-pill good">🛡️ Silna odporność</span>
                    <span class="effect-pill good">🦴 Zdrowie stawów</span>
                    <span class="effect-pill good">🔄 Szybsza regeneracja</span>
                    <span class="effect-pill good">💪 Synteza kolagenu</span>
                    <span class="effect-pill good">⚡ Wchłanianie żelaza</span>
                    <span class="effect-pill good">🌟 Antyoksydant</span>
                </div>
            </div>
            <div class="product-stats">
                <div class="pstat">
                    <span class="pstat-val">500mg</span>
                    <span class="pstat-key">Dawka dzienna</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">z posiłkiem</span>
                    <span class="pstat-key">Kiedy brać</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">cały rok</span>
                    <span class="pstat-key">Stosowanie</span>
                </div>
            </div>
            <div class="product-how">
                <div class="how-title">Jak stosować:</div>
                <p class="how-desc">500-1000mg dziennie z posiłkiem. W okresie wzmożonego wysiłku lub choroby można zwiększyć do 2000mg. Bezpieczna w wyższych dawkach.</p>
            </div>
        </div>

        <!-- CYNK -->
        <div class="product-card">
            <div class="product-icon">⚙️</div>
            <div class="product-header">
                <div class="product-name">Cynk</div>
                <div class="product-tag good">Testosteron</div>
            </div>
            <div class="product-aka">Zinc Bisglycinate</div>
            <p class="product-desc">
                Cynk jest niezbędny do produkcji testosteronu i hormonu wzrostu. 
                Sportowcy bardzo często mają jego niedobory przez intensywne pocenie. 
                Wpływa na libido, siłę mięśni i odporność. Jeden z ważniejszych 
                minerałów dla każdego aktywnego mężczyzny.
            </p>
            <div class="product-effects">
                <div class="effects-title">Co daje:</div>
                <div class="effect-list">
                    <span class="effect-pill good">⚡ Wyższy testosteron</span>
                    <span class="effect-pill good">💪 Siła i masa mięśni</span>
                    <span class="effect-pill good">🛡️ Odporność</span>
                    <span class="effect-pill good">🔄 Regeneracja</span>
                    <span class="effect-pill good">😴 Jakość snu</span>
                </div>
            </div>
            <div class="product-stats">
                <div class="pstat">
                    <span class="pstat-val">15mg</span>
                    <span class="pstat-key">Dawka dzienna</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">wieczór</span>
                    <span class="pstat-key">Kiedy brać</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">cały rok</span>
                    <span class="pstat-key">Stosowanie</span>
                </div>
            </div>
            <div class="product-how">
                <div class="how-title">Jak stosować:</div>
                <p class="how-desc">15-30mg przed snem, najlepiej z magnezem (ZMA). Nie brać z wapniem — blokuje wchłanianie. Forma biglicynian najlepsza.</p>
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