(function () {
    'use strict';
    var STORAGE_KEY = 'routemate_coins_v1_' + (window.RM_UID || 0);
    var PX_PER_COIN = 500;
    var DAILY_CAP   = 500;
    var MAX_FLYING  = 1;

    var chip = document.getElementById('coinChip');
    if (!chip) { return; }

    var elTotal    = document.getElementById('coinTotal');
    var elPanelTot = document.getElementById('coinPanelTotal');
    var elToday    = document.getElementById('coinToday');
    var elBar      = document.getElementById('coinProgress');
    var elHint     = document.getElementById('coinHint');

    var reduceMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function todayKey() {
        var d = new Date();
        return d.getFullYear() + '-' + (d.getMonth() + 1) + '-' + d.getDate();
    }

    function load() {
        var state = { total: 0, today: 0, day: todayKey() };
        try {
            var raw = window.localStorage.getItem(STORAGE_KEY);
            if (raw) {
                var parsed = JSON.parse(raw);
                state.total = Math.max(0, parseInt(parsed.total, 10) || 0);
                state.today = Math.max(0, parseInt(parsed.today, 10) || 0);
                state.day   = parsed.day || state.day;
            }
        } catch (e) {}
        if (state.day !== todayKey()) { state.day = todayKey(); state.today = 0; }
        return state;
    }

    function save() {
        try { window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) {}
    }

    var state = load();
    var shown = state.total;
    var flying = 0;
    var lastY = window.pageYOffset || 0;
    var progressPx = 0;
    var ticking = false;

    function format(n) { return n.toLocaleString('id-ID'); }

    function render() {
        elTotal.textContent = format(shown);
        elPanelTot.textContent = format(state.total);
        elToday.textContent = state.today + ' / ' + DAILY_CAP;
        var capped = state.today >= DAILY_CAP;
        var pct = capped ? 100 : Math.min(100, Math.round((progressPx / PX_PER_COIN) * 100));
        elBar.style.width = pct + '%';
        elBar.setAttribute('aria-valuenow', pct);
        elHint.textContent = capped
            ? 'Batas harian tercapai. Kembali lagi besok untuk koin baru.'
            : 'Gulir ke bawah untuk mendapat koin berikutnya.';
    }

    function bump() {
        chip.classList.remove('coin-bump');
        void chip.offsetWidth;
        chip.classList.add('coin-bump');
    }

    function land() {
        shown = Math.min(state.total, shown + 1);
        render();
        bump();
    }

    function flyCoin() {
        if (reduceMotion || flying >= MAX_FLYING) { land(); return; }
        var target = chip.getBoundingClientRect();
        var coin = document.createElement('span');
        coin.className = 'coin-fly';
        coin.setAttribute('aria-hidden', 'true');
        coin.innerHTML = '<i class="bi bi-coin"></i>';
        document.body.appendChild(coin);
        var startX = window.innerWidth - 56;
        var startY = window.innerHeight - 96;
        var dx = (target.left + target.width / 2) - (startX + 18);
        var dy = (target.top + target.height / 2) - (startY + 18);
        coin.style.left = startX + 'px';
        coin.style.top  = startY + 'px';
        flying++;
        var anim = coin.animate([
            { transform: 'translate(0, 0) scale(0.6)', opacity: 0 },
            { transform: 'translate(0, -18px) scale(0.9)', opacity: 1, offset: 0.2 },
            { transform: 'translate(' + dx + 'px, ' + dy + 'px) scale(0.55)', opacity: 0.9 }
        ], { duration: 1600, easing: 'ease-in-out', fill: 'forwards' });
        anim.onfinish = function () { flying--; coin.remove(); land(); };
    }

    function award(count) {
        for (var i = 0; i < count; i++) {
            if (state.today >= DAILY_CAP) { break; }
            state.total++;
            state.today++;
            flyCoin();
        }
        save();
    }

    function onScroll() {
        ticking = false;
        var y = window.pageYOffset || 0;
        var delta = y - lastY;
        lastY = y;
        if (delta <= 0 || state.today >= DAILY_CAP) { render(); return; }
        progressPx += Math.min(delta, PX_PER_COIN);
        if (progressPx >= PX_PER_COIN) {
            var coins = Math.floor(progressPx / PX_PER_COIN);
            progressPx -= coins * PX_PER_COIN;
            award(coins);
        }
        render();
    }

    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
    }, { passive: true });

    window.addEventListener('storage', function (e) {
        if (e.key === STORAGE_KEY) { state = load(); shown = state.total; render(); }
    });

    render();
})();