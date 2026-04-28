<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suplementy — GymPlanner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAWIGACJA -->
<nav class="navbar">
    <div class="nav-logo">GYM<span>PLANNER</span></div>
    <ul class="nav-links">
        <li><a href="index.php">🏠 Plany</a></li>
        <li><a href="sterydy.php">💉 Sterydy</a></li>
        <li><a href="suplementy.php" class="active">💊 Suplementy</a></li>
        <li><a href="witaminy.php">🌿 Witaminy</a></li>
        <li><a href="cykle.php">🔄 Cykle</a></li>
    </ul>
    <button class="nav-burger" onclick="toggleMenu()">☰</button>
</nav>

<!-- HERO -->
<section class="subpage-hero">
    <div class="subpage-badge">✅ Legalne i bezpieczne</div>
    <h1 class="subpage-title">SUPLE <span>DIETY</span></h1>
    <p class="subpage-desc">Sprawdzone suplementy które realnie wspierają Twoje wyniki na siłowni. Bez ściemy — tylko to co działa.</p>
</section>

<!-- KARTY SUPLEMENTÓW -->
<section class="products-section">
    <div class="products-grid">

        <!-- KREATYNA -->
        <div class="product-card">
            <div class="product-icon">⚡</div>
            <div class="product-header">
                <div class="product-name">Kreatyna</div>
                <div class="product-tag good">Numer 1</div>
            </div>
            <div class="product-aka">Creatine Monohydrate</div>
            <p class="product-desc">
                Kreatyna to jeden z najlepiej przebadanych suplementów w historii sportu. 
                Zwiększa zasoby fosfokreatyny w mięśniach, co pozwala na regenerację ATP 
                podczas intensywnych ćwiczeń. Skuteczna, tania i całkowicie bezpieczna. 
                Polecana każdemu kto trenuje siłowo.
            </p>
            <div class="product-effects">
                <div class="effects-title">Co daje:</div>
                <div class="effect-list">
                    <span class="effect-pill good">⚡ Wzrost siły o 5-15%</span>
                    <span class="effect-pill good">💪 Przyrost masy mięśniowej</span>
                    <span class="effect-pill good">🔄 Szybsza regeneracja</span>
                    <span class="effect-pill good">🧠 Wsparcie funkcji mózgu</span>
                    <span class="effect-pill good">✅ Całkowicie bezpieczna</span>
                    <span class="effect-pill good">💰 Bardzo tania</span>
                </div>
            </div>
            <div class="product-stats">
                <div class="pstat">
                    <span class="pstat-val">5g</span>
                    <span class="pstat-key">Dawka dzienna</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">4 tyg</span>
                    <span class="pstat-key">Efekty po</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">cały rok</span>
                    <span class="pstat-key">Stosowanie</span>
                </div>
            </div>
            <div class="product-how">
                <div class="how-title">Jak stosować:</div>
                <p class="how-desc">5g dziennie, najlepiej po treningu z węglowodanami. Nie trzeba robić fazy ładowania. Pić dużo wody.</p>
            </div>
        </div>

        <!-- CYTRULINA -->
        <div class="product-card">
            <div class="product-icon">🍋</div>
            <div class="product-header">
                <div class="product-name">Cytrulina</div>
                <div class="product-tag good">Pompa mięśniowa</div>
            </div>
            <div class="product-aka">L-Citrulline / Citrulline Malate</div>
            <p class="product-desc">
                Cytrulina to aminokwas który w organizmie przekształca się w argininę, 
                zwiększając produkcję tlenku azotu. Skutkuje to lepszym ukrwieniem mięśni, 
                większą pompą mięśniową i lepszą wytrzymałością. Popularna jako składnik 
                przedtreningówek.
            </p>
            <div class="product-effects">
                <div class="effects-title">Co daje:</div>
                <div class="effect-list">
                    <span class="effect-pill good">🔥 Ogromna pompa mięśniowa</span>
                    <span class="effect-pill good">💪 Lepsza wytrzymałość</span>
                    <span class="effect-pill good">🔄 Redukcja zakwasów</span>
                    <span class="effect-pill good">❤️ Wsparcie układu krążenia</span>
                    <span class="effect-pill good">⚡ Więcej energii na treningu</span>
                    <span class="effect-pill good">✅ Bezpieczna</span>
                </div>
            </div>
            <div class="product-stats">
                <div class="pstat">
                    <span class="pstat-val">6-8g</span>
                    <span class="pstat-key">Dawka dzienna</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">60 min</span>
                    <span class="pstat-key">Przed treningiem</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">cały rok</span>
                    <span class="pstat-key">Stosowanie</span>
                </div>
            </div>
            <div class="product-how">
                <div class="how-title">Jak stosować:</div>
                <p class="how-desc">6-8g na 60 minut przed treningiem. Najlepiej w formie cytrulina malat 2:1. Można łączyć z kreatyną.</p>
            </div>
        </div>

        <!-- WPC80 -->
        <div class="product-card">
            <div class="product-icon">🥛</div>
            <div class="product-header">
                <div class="product-name">WPC 80</div>
                <div class="product-tag good">Podstawa</div>
            </div>
            <div class="product-aka">Whey Protein Concentrate 80%</div>
            <p class="product-desc">
                WPC 80 to koncentrat białka serwatkowego zawierający 80% białka. 
                Produkowany podczas wytwarzania sera — jest produktem ubocznym mleka. 
                Szybko wchłanialne białko idealne po treningu. Zawiera naturalnie 
                występujące immunoglobuliny i laktoferynę wspierające odporność.
            </p>
            <div class="product-effects">
                <div class="effects-title">Co daje:</div>
                <div class="effect-list">
                    <span class="effect-pill good">💪 Budowa masy mięśniowej</span>
                    <span class="effect-pill good">🔄 Regeneracja po treningu</span>
                    <span class="effect-pill good">⚡ Szybkie wchłanianie</span>
                    <span class="effect-pill good">🛡️ Wsparcie odporności</span>
                    <span class="effect-pill good">💰 Tanie źródło białka</span>
                    <span class="effect-pill bad">⚠️ Nie dla nietolerancji laktozy</span>
                </div>
            </div>
            <div class="product-stats">
                <div class="pstat">
                    <span class="pstat-val">30g</span>
                    <span class="pstat-key">Porcja</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">~24g</span>
                    <span class="pstat-key">Białka/porcję</span>
                </div>
                <div class="pstat">
                    <span class="pstat-val">cały rok</span>
                    <span class="pstat-key">Stosowanie</span>
                </div>
            </div>
            <div class="product-how">
                <div class="how-title">Jak stosować:</div>
                <p class="how-desc">1-2 porcje dziennie. Najlepiej zaraz po treningu z wodą lub mlekiem. Można dodać do owsianki lub shake'a.</p>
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