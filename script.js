// ===========================
// STAN APLIKACJI
// ===========================
const state = {
    currentDays: null,
    currentDayIndex: 0,
    planData: null,
};

// ===========================
// EMOJI DLA GRUP MIĘŚNI
// ===========================
const muscleEmoji = {
    'klatka':       '💪',
    'plecy':        '🔙',
    'nogi':         '🦵',
    'barki':        '🏋️',
    'biceps':       '💪',
    'triceps':      '🦾',
    'brzuch':       '🔥',
    'cardio':       '❤️',
    'full body':    '⚡',
    'default':      '🏋️',
};

function getMuscleEmoji(muscle) {
    if (!muscle) return muscleEmoji.default;
    const key = Object.keys(muscleEmoji).find(k => muscle.toLowerCase().includes(k));
    return key ? muscleEmoji[key] : muscleEmoji.default;
}

// ===========================
// WYBÓR PLANU
// ===========================
document.querySelectorAll('.plan-card').forEach(card => {
    card.addEventListener('click', () => {
        const days = parseInt(card.dataset.days);
        selectPlan(days, card);
    });
});

function selectPlan(days, card) {
    // Animacja zaznaczenia
    document.querySelectorAll('.plan-card').forEach(c => c.classList.remove('active'));
    card.classList.add('active');

    state.currentDays = days;
    state.currentDayIndex = 0;

    hidePlanContent();
    showLoader();

    fetch(`get_plan.php?days=${days}`)
        .then(res => res.json())
        .then(data => {
            hideLoader();
            if (data.error) {
                showError(data.error);
                return;
            }
            state.planData = data;
            renderPlan(data);
        })
        .catch(err => {
            hideLoader();
            showError('Błąd połączenia z serwerem. Sprawdź czy XAMPP działa.');
            console.error(err);
        });
}

// ===========================
// RENDEROWANIE PLANU
// ===========================
function renderPlan(data) {
    const { plan, days, stats } = data;

    // Nagłówek
    const header = document.getElementById('plan-header');
    header.innerHTML = `
        <h2>${plan.name}</h2>
        <p>${plan.description || 'Kompleksowy plan treningowy dostosowany do Twoich możliwości.'}</p>
        <span class="difficulty-badge ${plan.difficulty || 'sredni'}">
            ${difficultyIcon(plan.difficulty)} ${capitalizeFirst(plan.difficulty || 'Średni')}
        </span>
    `;
    header.classList.add('visible');

    // Statystyki
    const statsBar = document.getElementById('stats-bar');
    statsBar.innerHTML = `
        <div class="stat-item">
            <span class="stat-num">${stats.total_days}</span>
            <span class="stat-desc">Dni treningowych</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">${stats.total_exercises}</span>
            <span class="stat-desc">Ćwiczeń</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">${stats.total_reps || 0}</span>
            <span class="stat-desc">Powtórzeń łącznie</span>
        </div>
    `;
    statsBar.classList.add('visible');

    // Zakładki dni
    const tabsContainer = document.getElementById('day-tabs');
    tabsContainer.innerHTML = '';
    days.forEach((day, i) => {
        const tab = document.createElement('button');
        tab.className = 'day-tab' + (i === 0 ? ' active' : '');
        tab.textContent = `Dzień ${day.day_number}: ${day.name}`;
        tab.addEventListener('click', () => switchDay(i));
        tabsContainer.appendChild(tab);
    });
    tabsContainer.classList.add('visible');

    // Bloki ćwiczeń
    const section = document.getElementById('exercises-section');
    section.innerHTML = '';
    days.forEach((day, i) => {
        const block = document.createElement('div');
        block.className = 'day-block' + (i === 0 ? ' active' : '');
        block.id = `day-block-${i}`;
        block.innerHTML = `
            <div class="day-title">Dzień ${day.day_number} — ${day.name}</div>
            <span class="day-focus">${day.focus || 'Trening ogólnorozwojowy'}</span>
            <div class="exercises-grid" id="grid-${i}">
                ${day.exercises.map(ex => renderExerciseCard(ex)).join('')}
            </div>
        `;
        section.appendChild(block);
    });
    section.classList.add('visible');

    // Podpinanie kart do modalu
    section.querySelectorAll('.exercise-card').forEach(card => {
        card.addEventListener('click', () => {
            const exId = card.dataset.exid;
            const allExercises = state.planData.days.flatMap(d => d.exercises);
            const ex = allExercises.find(e => String(e.id) === String(exId));
            if (ex) openModal(ex);
        });
    });
section.classList.remove('plan-2','plan-3','plan-4','plan-5');
document.getElementById('plan-header').classList.remove('plan-2','plan-3','plan-4','plan-5');
document.getElementById('day-tabs').classList.remove('plan-2','plan-3','plan-4','plan-5');

const planClass = 'plan-' + state.currentDays;
section.classList.add(planClass);
document.getElementById('plan-header').classList.add(planClass);
document.getElementById('day-tabs').classList.add(planClass);
    // Scroll do planu
    setTimeout(() => {
        document.getElementById('plan-header').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
}

// ===========================
// KARTA ĆWICZENIA HTML
// ===========================
function renderExerciseCard(ex) {
    const emoji = getMuscleEmoji(ex.muscle_group);
    const imgContent = ex.image_url
        ? `<img src="${ex.image_url}" alt="${ex.name}" class="exercise-img" onerror="this.outerHTML='<div class=\\'exercise-img-placeholder\\'>${emoji}</div>'">`
        : `<div class="exercise-img-placeholder">${emoji}</div>`;

    return `
        <div class="exercise-card" data-exid="${ex.id}">
            <div style="position:relative;">
                ${imgContent}
                ${ex.muscle_group ? `<span class="exercise-muscle-tag">${ex.muscle_group}</span>` : ''}
            </div>
            <div class="exercise-body">
                <div class="exercise-name">${ex.name}</div>
                <div class="exercise-desc">${truncate(ex.description, 80)}</div>
                <div class="exercise-meta">
                    <div class="meta-pill highlight">
                        <span class="icon">🔁</span> ${ex.sets} serie
                    </div>
                    <div class="meta-pill highlight">
                        <span class="icon">⚡</span> ${ex.reps} powt.
                    </div>
                    <div class="meta-pill">
                        <span class="icon">⏱️</span> ${ex.rest_seconds}s przerwy
                    </div>
                </div>
                ${ex.notes ? `<div class="exercise-notes">📝 ${ex.notes}</div>` : ''}
            </div>
        </div>
    `;
}

// ===========================
// PRZEŁĄCZANIE DNI
// ===========================
function switchDay(index) {
    state.currentDayIndex = index;

    document.querySelectorAll('.day-tab').forEach((tab, i) => {
        tab.classList.toggle('active', i === index);
    });

    document.querySelectorAll('.day-block').forEach((block, i) => {
        block.classList.remove('active');
    });

    // Krótkie opóźnienie żeby animacja się resetowała
    setTimeout(() => {
        const activeBlock = document.getElementById('day-block-' + index);
        if (activeBlock) {
            activeBlock.classList.add('active');
            // Reset animacji na kartach
            activeBlock.querySelectorAll('.exercise-card').forEach(card => {
                card.style.animation = 'none';
                card.offsetHeight; // wymusza reset
                card.style.animation = '';
            });
        }
    }, 50);
}

// ===========================
// MODAL
// ===========================
function openModal(ex) {
    const overlay = document.getElementById('modal-overlay');
    const emoji = getMuscleEmoji(ex.muscle_group);

    const imgHtml = ex.image_url
        ? `<img src="${ex.image_url}" alt="${ex.name}" class="modal-img" onerror="this.outerHTML='<div class=\\'modal-img-placeholder\\'>${emoji}</div>'">`
        : `<div class="modal-img-placeholder">${emoji}</div>`;

    overlay.querySelector('.modal').innerHTML = `
        <button class="modal-close" onclick="closeModal()">✕</button>
        ${imgHtml}
        <div class="modal-content">
            <div class="modal-category">${ex.category || 'Ćwiczenie'} · ${ex.muscle_group || ''}</div>
            <div class="modal-title">${ex.name}</div>
            <div class="modal-desc">${ex.description || 'Brak opisu.'}</div>
            <div class="modal-stats">
                <div class="modal-stat">
                    <span class="ms-val">${ex.sets}</span>
                    <span class="ms-key">Serie</span>
                </div>
                <div class="modal-stat">
                    <span class="ms-val">${ex.reps}</span>
                    <span class="ms-key">Powtórzenia</span>
                </div>
                <div class="modal-stat">
                    <span class="ms-val">${ex.rest_seconds}s</span>
                    <span class="ms-key">Przerwa</span>
                </div>
            </div>
            ${ex.notes ? `
                <div class="modal-notes-title">Wskazówki</div>
                <div class="modal-notes-body">${ex.notes}</div>
            ` : ''}
        </div>
    `;

    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modal-overlay').classList.remove('open');
    document.body.style.overflow = '';
}

document.getElementById('modal-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
});

// ===========================
// LOADER / ERROR / RESET UI
// ===========================
function showLoader() {
    document.getElementById('loader').classList.add('visible');
    document.getElementById('error-box').classList.remove('visible');
}

function hideLoader() {
    document.getElementById('loader').classList.remove('visible');
}

function showError(msg) {
    const box = document.getElementById('error-box');
    box.querySelector('.error-msg').textContent = msg;
    box.classList.add('visible');
}

function hidePlanContent() {
    document.getElementById('plan-header').classList.remove('visible');
    document.getElementById('stats-bar').classList.remove('visible');
    document.getElementById('day-tabs').classList.remove('visible');
    document.getElementById('exercises-section').classList.remove('visible');
    document.getElementById('error-box').classList.remove('visible');
}

// ===========================
// HELPERS
// ===========================
function truncate(str, n) {
    if (!str) return '';
    return str.length > n ? str.slice(0, n) + '…' : str;
}

function capitalizeFirst(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function difficultyIcon(d) {
    if (!d) return '⚡';
    if (d === 'latwy')  return '🟢';
    if (d === 'sredni') return '🟡';
    if (d === 'trudny') return '🔴';
    return '⚡';
}